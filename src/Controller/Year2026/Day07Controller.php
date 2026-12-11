<?php

namespace App\Controller\Year2026;

use App\Controller\PuzzleController;
use App\Entity\Coordinate;
use App\Entity\Fraction;
use App\Entity\Vector;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Eén regel uit de instructies. Welke keys er zijn, hangt af van 'type':
 *
 *   "A is at 10606,13707"   → ['type' => 'at',      'name' => 'A', 'at' => Coordinate(10606, 13707)]
 *   "B is +17,-161 from A"  → ['type' => 'offset',  'name' => 'B', 'offset' => Vector(17, -161), 'from' => 'A']
 *   "D is between E and B"  → ['type' => 'between', 'name' => 'D', 'first' => 'E', 'second' => 'B']
 *
 * @phpstan-type Location array{type: 'at', name: string, at: Coordinate}
 *     | array{type: 'offset', name: string, offset: Vector, from: string}
 *     | array{type: 'between', name: string, first: string, second: string}
 *
 * Een vergelijking: som van (factor × onbekende) = (x, y). Zie equations().
 * @phpstan-type Equation array{terms: array<string, Fraction>, x: Fraction, y: Fraction}
 */
#[Route('/2026/days/07')]
class Day07Controller extends PuzzleController
{
    private array $known = [];

    protected function part01(string $fileName): string {
        $items = $this->parseLocations($fileName);

        $this->known = [];
        $shovel = $this->locate('SHOVEL', $items);

        return "$shovel->x,$shovel->y";
    }

    protected function part02(string $fileName): string {
        $items = $this->parseLocations($fileName);

        if ($this->isExample) return '';

        $x = $this->solve('X', $this->equations($items));
        if ($x === null) {
            throw new \RuntimeException('X ligt niet eenduidig vast');
        }

        return "$x[0],$x[1]";
    }

    /**
     * Zet elke regel om naar een vergelijking: een som van (factor × onbekende) = een constante, voor x en y.
     * De factoren zijn voor x en y gelijk, alleen de constante verschilt.
     *
     *   "A is at 3,4"            →  A           = (3, 4)
     *   "B is +1,-2 from A"      →  B - A       = (1, -2)
     *   "Z is between X and Y"   →  2Z - X - Y  = (0, 0)
     *
     * @param array<string, list<Location>> $items alle regels, met de naam als key
     * @return list<Equation>
     */
    private function equations(array $items): array {
        $equations = [];

        foreach ($items as $rules) {
            foreach ($rules as $item) {
                $terms = [];
                switch ($item['type']) {
                    case 'at':
                        $terms[$item['name']] = 1;
                        $x = $item['at']->x;
                        $y = $item['at']->y;
                        break;
                    case 'offset':
                        $terms[$item['name']] = 1;
                        $terms[$item['from']] = ($terms[$item['from']] ?? 0) - 1;
                        $x = $item['offset']->dx;
                        $y = $item['offset']->dy;
                        break;
                    case 'between':
                        $terms[$item['name']] = 2;
                        $terms[$item['first']] = ($terms[$item['first']] ?? 0) - 1;
                        $terms[$item['second']] = ($terms[$item['second']] ?? 0) - 1;
                        $x = 0;
                        $y = 0;
                        break;
                }

                $equations[] = [
                    'terms' => array_map(fn(int $f) => new Fraction($f), array_filter($terms)),
                    'x' => new Fraction($x),
                    'y' => new Fraction($y),
                ];
            }
        }

        return $equations;
    }

    /**
     * Lost het stelsel op met Gauss-Jordan-eliminatie en geeft de positie van $name terug.
     *
     * Per vergelijking:
     *   1. Vul alle onbekenden in waarvoor we al een "pivot" hebben (een vergelijking die met die onbekende begint).
     *   2. Blijft er niets over, dan was de vergelijking overbodig (of in tegenspraak met de rest).
     *   3. Anders wordt de eerste overgebleven onbekende een nieuwe pivot: deel zo dat zijn factor 1 is,
     *      en haal hem weg uit alle eerdere pivots.
     * Aan het eind ligt $name vast als zijn pivot geen andere onbekenden meer bevat: dan staat er "name = (x, y)".
     *
     * @param list<Equation> $equations
     * @return array{Fraction, Fraction}|null de x en y van $name, of null als die niet eenduidig vastligt
     */
    private function solve(string $name, array $equations): ?array {
        /** @var array<string, Equation> $pivots */
        $pivots = [];

        foreach ($equations as $equation) {
            foreach (array_keys($equation['terms']) as $variable) {
                if (isset($pivots[$variable]) && isset($equation['terms'][$variable])) {
                    $equation = $this->subtract($equation, $pivots[$variable], $equation['terms'][$variable]);
                }
            }

            if ($equation['terms'] === []) {
                if (!$equation['x']->isZero() || !$equation['y']->isZero()) {
                    throw new \RuntimeException('De regels spreken elkaar tegen');
                }
                continue;
            }

            $pivot = array_key_first($equation['terms']);
            $equation = $this->scale($equation, $equation['terms'][$pivot]);

            foreach ($pivots as $other => $row) {
                if (isset($row['terms'][$pivot])) {
                    $pivots[$other] = $this->subtract($row, $equation, $row['terms'][$pivot]);
                }
            }
            $pivots[$pivot] = $equation;
        }

        $row = $pivots[$name] ?? null;
        if ($row === null || count($row['terms']) !== 1) {
            return null;
        }

        return [$row['x'], $row['y']];
    }

    /**
     * $equation - $factor × $other
     *
     * @param Equation $equation
     * @param Equation $other
     * @return Equation
     */
    private function subtract(array $equation, array $other, Fraction $factor): array {
        foreach ($other['terms'] as $variable => $coefficient) {
            $value = ($equation['terms'][$variable] ?? new Fraction(0))->sub($factor->mul($coefficient));
            if ($value->isZero()) {
                unset($equation['terms'][$variable]);
            } else {
                $equation['terms'][$variable] = $value;
            }
        }
        $equation['x'] = $equation['x']->sub($factor->mul($other['x']));
        $equation['y'] = $equation['y']->sub($factor->mul($other['y']));

        return $equation;
    }

    /**
     * Deelt de hele vergelijking door $divisor.
     *
     * @param Equation $equation
     * @return Equation
     */
    private function scale(array $equation, Fraction $divisor): array {
        $equation['terms'] = array_map(fn(Fraction $f) => $f->div($divisor), $equation['terms']);
        $equation['x'] = $equation['x']->div($divisor);
        $equation['y'] = $equation['y']->div($divisor);

        return $equation;
    }


    /**
     * Zoekt de coördinaat van $name met behulp van zijn regels.
     *
     * @param array<string, list<Location>> $items alle regels, met de naam als key
     * @return Coordinate|null null als $name niet te bepalen is
     */
    private function locate(string $name, array $items): Coordinate {
        if (array_key_exists($name, $this->known)) {
            return $this->known[$name];
        }

        foreach ($items[$name] ?? [] as $item) {
            switch ($item['type']) {
                case 'at':
                    $loc = $item['at'];
                    break;
                case 'offset':
                    $loc = $this->locate($item['from'], $items)->move($item['offset']);
                    break;
                case 'between':
                    $first = $this->locate($item['first'], $items);
                    $second = $this->locate($item['second'], $items);
                    $loc = new Coordinate(intdiv($first->x + $second->x, 2), intdiv($first->y + $second->y, 2));
                    break;
            }
        }

        $this->known[$name] = $loc;
        return $loc;
    }

    /**
     * Leest alle regels in, gegroepeerd per naam.
     *
     * @return array<string, list<Location>> alle regels, met de naam als key (een naam kan meerdere regels hebben)
     */
    private function parseLocations(string $fileName): array {
        $items = [];

        foreach (@file($fileName) as $line) {
            $line = trim($line);
            if ($line === '') continue;

            $location = $this->parseLine($line);
            $items[$location['name']][] = $location;
        }

        return $items;
    }

    /**
     * Zet één regel om naar een Location (zie het type bovenaan de class).
     *
     * @return Location
     */
    private function parseLine(string $line): array {
        if (preg_match('/^(\w+) is at (-?\d+),(-?\d+)$/', $line, $m)) {
            return ['type' => 'at', 'name' => $m[1], 'at' => new Coordinate((int)$m[2], (int)$m[3])];
        }
        if (preg_match('/^(\w+) is ([+-]\d+),([+-]\d+) from (\w+)$/', $line, $m)) {
            return ['type' => 'offset', 'name' => $m[1], 'offset' => new Vector((int)$m[2], (int)$m[3]), 'from' => $m[4]];
        }
        if (preg_match('/^(\w+) is between (\w+) and (\w+)$/', $line, $m)) {
            return ['type' => 'between', 'name' => $m[1], 'first' => $m[2], 'second' => $m[3]];
        }

        throw new \UnexpectedValueException("Onbekende regel: $line");
    }
}
