<?php

namespace App\Controller\Year2025;

use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;
use function Webmozart\Assert\Tests\StaticAnalysis\startsWith;

#[Route('/2025/days/03')]
class Day03Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $file = @file($fileName);

        return from($file)
            -> sum(fn($line) => $this->solve($line, 2));
    }

    protected function part02(string $fileName): int {
        $file = @file($fileName);

        return from($file)
            -> sum(fn($line) => $this->solve($line, 12));
    }

    private function solve(string $value, int $len): int {
        if ($len == 0)
            return 0;

        $digits = str_split(trim($value));
        $max = 0;
        $idealI = 0;
        for ($i = 0; $i < count($digits) - $len + 1; $i++) {
            $number = $digits[$i];
            if ($number > $max) {
                $max = $number;
                $idealI = $i;
            }
        }
//        echo "(Max: " . $max . ", Ideal: " . $idealI . ") ";
        return pow(10, $len - 1) * $max + $this->solve(substr($value, $idealI + 1), $len - 1);
    }
}
