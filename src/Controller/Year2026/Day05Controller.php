<?php

namespace App\Controller\Year2026;

use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

/**
 * @phpstan-type Button array{
 *     type: 'append'|'multiply'|'divide'|'replace'|'oct'|'bksp',
 *     a: ?string,
 *     b: ?string,
 * }
 */
#[Route('/2026/days/05')]
class Day05Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $buttons = $this->parseButtons($fileName);

        return array_sum($this->reachable($buttons, maxPresses: 3));
    }


    protected function part02(string $fileName): int {
        $buttons = $this->parseButtons($fileName);

        return array_sum($this->reachable($buttons, maxValue: 9999));
    }

    /**
     * Breadth-first search over de waarden van het scherm, te beginnen bij 0.
     *
     * Elke waarde wordt hoogstens één keer bezocht. Met een $maxValue zijn er dus maar
     * $maxValue + 1 mogelijke waarden en stopt de zoektocht vanzelf, ook zonder $maxPresses.
     * Per laag van de BFS wordt één keer extra gedrukt, zodat $maxPresses ook te begrenzen is.
     *
     * @param list<Button> $buttons de knoppen uit parseButtons()
     * @param int|null $maxPresses hoe vaak je maximaal drukt, null = onbeperkt
     * @param int|null $maxValue de hoogste waarde die het scherm kan tonen; een knop die daarboven
     *                           zou uitkomen doet niets. null = geen grens
     * @return list<int> elke bereikbare waarde precies één keer, inclusief de start 0
     */
    private function reachable(array $buttons, ?int $maxPresses = null, ?int $maxValue = null): array {
        if ($maxPresses === null && $maxValue === null) {
            throw new \InvalidArgumentException('Zonder $maxPresses of $maxValue stopt de zoektocht mogelijk nooit.');
        }

        $visited = [0 => true];
        $layer = [0];

        for ($presses = 0; $layer !== [] && ($maxPresses === null || $presses < $maxPresses); $presses++) {
            $next = [];
            foreach ($layer as $value) {
                foreach ($buttons as $button) {
                    $new = $this->press($value, $button);
                    if ($maxValue !== null && $new > $maxValue) continue; // knop doet niets
                    if (isset($visited[$new])) continue;

                    $visited[$new] = true;
                    $next[] = $new;
                }
            }
            $layer = $next;
        }

        return array_keys($visited);
    }

    /**
     * Wat er gebeurt met het scherm als je op $button drukt.
     *
     * @param int $value de waarde die het scherm nu toont
     * @param Button $button de knop waarop gedrukt wordt, zoals parseButtons() hem teruggeeft
     *   - append:   'a' = de cijfers die erachter komen
     *   - multiply: 'a' = waarmee vermenigvuldigd wordt
     *   - divide:   'a' = waardoor gedeeld wordt (naar beneden afgerond)
     *   - replace:  'a' = het cijfer dat vervangen wordt, 'b' = waardoor
     *   - oct, bksp: geen 'a' of 'b' (null)
     * @return int de waarde die het scherm daarna toont
     */
    private function press(int $value, array $button): int {
        return match ($button['type']) {
            'append'   => $value * 10 + $button['a'],      // $button['a']
            'multiply' => $value * $button['a'],     // $button['a']
            'divide'   => intdiv($value, $button['a']),     // $button['a']
            'replace'  => str_replace($button['a'], $button['b'], (string)$value),   // $button['a'], $button['b']
            'oct'      => decoct($value),
            'bksp'     => intdiv($value, 10),
        };
    }

    /**
     * @return list<Button>
     */
    private function parseButtons(string $fileName): array {
        $line = trim(@file_get_contents($fileName));
        preg_match_all('/\[([^\]]+)\]/', $line, $matches);

        return array_map(fn(string $label) => match (true) {
            (bool)preg_match('/^(\d+)$/', $label, $m)          => ['type' => 'append',   'a' => $m[1], 'b' => null],
            (bool)preg_match('/^\*(\d+)$/', $label, $m)        => ['type' => 'multiply', 'a' => $m[1], 'b' => null],
            (bool)preg_match('/^\/(\d+)$/', $label, $m)        => ['type' => 'divide',   'a' => $m[1], 'b' => null],
            (bool)preg_match('/^(\d+)->(\d+)$/', $label, $m)   => ['type' => 'replace',  'a' => $m[1], 'b' => $m[2]],
            $label === 'oct'                                   => ['type' => 'oct',      'a' => null,  'b' => null],
            $label === 'bksp'                                  => ['type' => 'bksp',     'a' => null,  'b' => null],
            default => throw new \UnexpectedValueException("Onbekende knop: [$label]"),
        }, $matches[1]);
    }
}
