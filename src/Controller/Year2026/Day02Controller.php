<?php

namespace App\Controller\Year2026;

use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2026/days/02')]
class Day02Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $file = @file($fileName);

        $line = trim($file[0]);

        $nums = array_map(fn($char) => strpos('roygbv', $char), str_split($line));
        
        $steps = 0;
        $prev = 0;
        foreach ($nums as $curr) {
            $dist = $curr - $prev;
            if ($dist <= 0) $dist += strlen('roygbv');

            $steps += $dist;
            $prev = $curr;
        }

        return $steps;
    }

    protected function part02(string $fileName): int {
        $file = @file($fileName);

        $line = trim($file[0]);
        return strlen($line) * 6 - 5;
    }
}
