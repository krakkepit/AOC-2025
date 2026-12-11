<?php

namespace App\Controller\Year2026;

use App\Controller\PuzzleController;
use App\Entity\Coordinate;
use Symfony\Component\Routing\Attribute\Route;

/**
 * @phpstan-type Node array{
 *     id: int,
 *     neighbours: list<int>,
 * }
 */
#[Route('/2026/days/06')]
class Day06Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $nodes = $this->parseNodes($fileName);

        $corners = array_filter($nodes, fn($node) => count($node['neighbours']) === 2);
        
        $dist = $this->distances($nodes, $corners);

        return array_search(max($dist), $dist);
    }

    protected function part02(string $fileName): string {
        $nodes = $this->parseNodes($fileName);
        $corners = array_filter($nodes, fn($node) => count($node['neighbours']) === 2);

        $hoekA = array_first($corners);
        $distHoekA = $this->distances($nodes, [$hoekA]);

        $ribbe = (int)sqrt(count($nodes)) - 1;
        $hoekB = array_first(array_filter($corners, fn($corner) => $distHoekA[$corner['id']] === $ribbe));
        $distHoekB = $this->distances($nodes, [$hoekB]);

        // Het voorbeeld gebruikt andere ankerpunten en vraagt naar lamp 7 in plaats van 2026.
        $anchorsWorld = $this->isExample
            ? [1 => new Coordinate(11, 20), 2 => new Coordinate(10, 22), 3 => new Coordinate(12, 20)]
            : [1 => new Coordinate(47, 30), 2 => new Coordinate(29, 59), 3 => new Coordinate(56, 35)];
        $target = $this->isExample ? 7 : 2026;

        $anchorsLocal = array_map(
            fn(int $id) => $this->localCoordinate($id, $distHoekA, $distHoekB, $ribbe),
            [1 => 1, 2 => 2, 3 => 3],
        );
        $world = $this->toWorld(
            $this->localCoordinate($target, $distHoekA, $distHoekB, $ribbe),
            $anchorsLocal,
            $anchorsWorld,
        );

        return "$world->x,$world->y";
    }

    /**
     * Zet een lokale coördinaat om naar de wereld, op basis van drie lampen waarvan beide posities bekend zijn.
     *
     * De wereld is de lokale grid, gedraaid en/of gespiegeld (matrix M) en daarna verschoven.
     * Verschillen tussen twee punten worden alleen gedraaid/gespiegeld, niet verschoven. Met lamp 1 als anker:
     *   u = lokaal(2) - lokaal(1),  U = wereld(2) - wereld(1)   =>  M·u = U
     *   v = lokaal(3) - lokaal(1),  V = wereld(3) - wereld(1)   =>  M·v = V
     * Dat zijn 4 vergelijkingen met 4 onbekenden, opgelost met de regel van Cramer. Daarna:
     *   wereld(p) = wereld(1) + M·(lokaal(p) - lokaal(1))
     *
     * @param Coordinate $local de lokale positie die je wilt omzetten
     * @param array<int, Coordinate> $anchorsLocal lokale posities van lamp 1, 2 en 3 (id als key)
     * @param array<int, Coordinate> $anchorsWorld wereldposities van lamp 1, 2 en 3 (id als key)
     */
    private function toWorld(Coordinate $local, array $anchorsLocal, array $anchorsWorld): Coordinate {
        $diff = fn(Coordinate $a, Coordinate $b) => new Coordinate($a->x - $b->x, $a->y - $b->y);

        $u = $diff($anchorsLocal[2], $anchorsLocal[1]);
        $v = $diff($anchorsLocal[3], $anchorsLocal[1]);
        $U = $diff($anchorsWorld[2], $anchorsWorld[1]);
        $V = $diff($anchorsWorld[3], $anchorsWorld[1]);

        $det = $u->x * $v->y - $u->y * $v->x;
        if ($det === 0) {
            throw new \LogicException('Lamp 1, 2 en 3 liggen op één lijn; daarmee ligt de oriëntatie niet vast.');
        }

        // M = [[a, b], [c, d]]
        $m = [
            'a' => ($U->x * $v->y - $V->x * $u->y) / $det,
            'b' => ($V->x * $u->x - $U->x * $v->x) / $det,
            'c' => ($U->y * $v->y - $V->y * $u->y) / $det,
            'd' => ($V->y * $u->x - $U->y * $v->x) / $det,
        ];
        foreach ($m as $value) {
            if (!in_array($value, [-1, 0, 1], true)) {
                throw new \LogicException('Geen draaiing of spiegeling gevonden; kloppen de lokale coördinaten wel?');
            }
        }

        $p = $diff($local, $anchorsLocal[1]);

        return new Coordinate(
            $anchorsWorld[1]->x + $m['a'] * $p->x + $m['b'] * $p->y,
            $anchorsWorld[1]->y + $m['c'] * $p->x + $m['d'] * $p->y,
        );
    }

    /**
     * De positie van een lamp in een eigen assenstelsel, berekend uit de afstanden tot twee aangrenzende hoeken.
     *
     * Met hoek A op (0,0) en hoek B op ($ribbe,0) geldt voor een lamp op (x,y):
     *   afstand tot A = x + y
     *   afstand tot B = ($ribbe - x) + y
     * Opgeteld: distA + distB = $ribbe + 2y, dus y = (distA + distB - $ribbe) / 2 en x = distA - y.
     *
     * @param int $id de lamp waarvan je de positie wilt weten
     * @param array<int, int> $distHoekA afstanden vanaf hoek A, uit distances()
     * @param array<int, int> $distHoekB afstanden vanaf hoek B (een hoek naast A), uit distances()
     * @param int $ribbe de lengte van een zijde in stappen: aantal lampen per rij - 1
     */
    private function localCoordinate(int $id, array $distHoekA, array $distHoekB, int $ribbe): Coordinate {
        $y = intdiv($distHoekA[$id] + $distHoekB[$id] - $ribbe, 2);
        $x = $distHoekA[$id] - $y;

        return new Coordinate($x, $y);
    }

    /**
     * Zoekt de lamp precies in het midden van de grid.
     *
     * @param array<int, Node> $nodes alle lampen uit parseNodes(), met het id als key
     * @param array<int, Node> $init de lampen waar de zoektocht begint, bijvoorbeeld de hoeken
     *                               (array_filter houdt de id's als key)
     * @return array<int, int> Distances vanaf de init nodes.
     */
    private function distances(array $nodes, array $init): array {
        $queue = new \SplQueue();

        $dist = [];
        
        foreach ($init as $item) {
            $queue->enqueue($item);
            $dist[$item['id']] = 0;
        }

        while (!$queue->isEmpty()) {
            $curr = $queue->dequeue();

            $neighbours = $curr['neighbours'];
            foreach ($neighbours as $neighbour) {
                if (array_key_exists($neighbour, $dist)) continue;
                $dist[$neighbour] = $dist[$curr['id']] + 1;
                $queue->enqueue($nodes[$neighbour]);
            }
        }

        return $dist;
    }

    /**
     * Leest de handleiding in als lampen met hun buren.
     *
     * Een regel "5-7,6,2" betekent dat lamp 5 verbonden is met 7, 6 en 2. Verbindingen hebben geen
     * richting, dus lamp 7, 6 en 2 krijgen ook 5 als buur, ook al staat dat niet in hun eigen regel.
     * Lampen die alleen rechts van een "-" voorkomen, krijgen ook een node.
     *
     * Voorbeeld: na "7-8" en "8-3" is
     *   $nodes[8] = ['id' => 8, 'neighbours' => [7, 3]]
     *
     * @return array<int, Node> alle lampen, met het id als key
     */
    private function parseNodes(string $fileName): array {
        $nodes = [];

        foreach (@file($fileName) as $line) {
            $line = trim($line);
            if ($line === '') continue;

            [$id, $neighbours] = explode('-', $line);
            foreach (explode(',', $neighbours) as $neighbour) {
                $this->connect($nodes, (int)$id, (int)$neighbour);
                $this->connect($nodes, (int)$neighbour, (int)$id);
            }
        }

        return $nodes;
    }

    /**
     * Voegt $to toe als buur van $from (één richting), en maakt de node aan als die nog niet bestaat.
     *
     * @param array<int, Node> $nodes
     */
    private function connect(array &$nodes, int $from, int $to): void {
        $nodes[$from] ??= ['id' => $from, 'neighbours' => []];

        if (!in_array($to, $nodes[$from]['neighbours'], true)) {
            $nodes[$from]['neighbours'][] = $to;
        }
    }
}
