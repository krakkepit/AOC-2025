<?php

namespace App\Controller\Year2025;

use App\Entity\Grid;
use App\Entity\Coordinate;
use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025/days/04')]
class Day04Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $grid = Grid::fromFile($fileName);

        return from($grid->getCoords())
            -> count(fn($c) => $this->isAccessible($c, $grid));
    }

    protected function part02(string $fileName): int {
        $grid = Grid::fromFile($fileName);
        $count = 0;

        do {
            $change = false;

            $accessible = from($grid->getCoords())
                ->where(fn($c) => $this->isAccessible($c, $grid))
                ->toArray();

            foreach ($accessible as $coordinate) {
                $count++;
                $grid->set($coordinate, '.');
                $change = true;
            }
        }
        while ($change);

        return $count;
    }

    private function isAccessible(Coordinate $coordinate, Grid $grid): bool {
        if ($grid->get($coordinate) != '@')
            return false;

        $rollsNear = from($grid->Neighbours($coordinate))
            -> where(fn($c) => $grid->get($c) == '@')
            -> toArray();

        return count($rollsNear) < 4;
    }
}
