<?php

namespace App\Controller\Year2026;

use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2026/days/04')]
class Day04Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $barcodes = $this->lines($fileName);

        return array_sum(array_map(fn($barcode) => $this->period($barcode), $barcodes));
    }

    protected function part02(string $fileName): int {
        $barcodes = $this->lines($fileName);
        $barcode = implode($barcodes);
        return $this->period($barcode);
    }

    private function period(string $barcode) {
        $known = $this->knownColors($barcode);
        $period = 1;

        while ($period < strlen($barcode)) {
            if ($this->fits($known, $period)) return $period;
            $period++;
        }

        return $period;
    }

    /**
     * Alle posities met een bekende kleur (alles behalve '?'), één keer verzameld.
     *
     * @return array<array{int, string}> lijst van [index, kleur]
     */
    private function knownColors(string $barcode): array {
        $known = [];

        foreach (str_split($barcode) as $index=>$value) {
            if ($value !== '?') $known[] = [$index, $value];
        }

        return $known;
    }

    /**
     * @param array<array{int, string}> $known
     */
    private function fits(array $known, int $period): bool {
        // $slots[$i] = de kleur op instructie $i, '?' zolang nog niet bepaald.
        $slots = str_repeat('?', $period);

        foreach ($known as [$index, $char]) {
            $slot = $index % $period;
            if ($slots[$slot] !== '?' && $slots[$slot] !== $char) return false;

            $slots[$slot] = $char;
        }

        return true;
    }

    private function lines(string $fileName): array {
        $file = @file($fileName);
        return array_filter(array_map('trim', $file), fn($line) => $line !== '');
    }
}
