<?php

namespace App\Controller\Year2026;

use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2026/days/01')]
class Day01Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $file = @file($fileName);
        $counter = [];

        foreach ($file as $line) {
            $line = trim($line);
            if ($line === '') continue;
            
            $val = (int)$line;
            $counter[$val] = ($counter[$val] ?? 0) + 1; 
        }

        arsort($counter);

        $top3 = array_slice($counter, 0, 3, true);

        return array_product(array_keys($top3));
    }

    protected function part02(string $fileName): int {
       $file = @file($fileName);
        $counter = [];

        foreach ($file as $line) {
            $line = trim($line);
            if ($line === '') continue;
            
            $val = (int)$line;
            $counter[$val] = ($counter[$val] ?? 0) + 1; 
        }

        asort($counter);

        $top3 = array_slice($counter, 0, 3, true);

        return array_product(array_keys($top3));
    }
}
