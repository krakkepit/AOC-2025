<?php

namespace App\Controller\Year2026;

use App\Controller\PuzzleController;
use App\Entity\Grid;
use App\Entity\Direction;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2026/days/03')]
class Day03Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $grid = Grid::fromFile($fileName);

        $possibleTopLefts = $grid->getCoords(fn($coord) =>
            $grid->get($coord) === '#'
            && $coord->x < $grid->width - 1
            && $coord->y < $grid->height - 1
        );

        $count = 0;
        foreach ($possibleTopLefts as $topLeft) {
            for ($ribbe = 1; $topLeft->x + $ribbe < $grid->width; $ribbe++) {
                $topRight = $topLeft->Traverse(Direction::East, $ribbe);
                $bottomLeft = $topLeft->Traverse(Direction::South, $ribbe);
                $bottomRight = $topLeft->Traverse(Direction::SouthEast, $ribbe);

                if (array_all([$topRight, $bottomLeft, $bottomRight], fn($coord) => $grid->isOnGrid($coord) && $grid->get($coord) === '#')) $count++;
            }
        }

        return $count;
    }

    protected function part02(string $fileName): int {
        $grid = Grid::fromFile($fileName);

        $possibleTopLefts = $grid->getCoords(fn($coord) =>
            $grid->get($coord) === '#'
            && $coord->x < $grid->width - 1
            && $coord->y < $grid->height - 1
        );

        $count = 0;
        foreach ($possibleTopLefts as $topLeft) {
            for ($ribbe = 1; $topLeft->x + $ribbe < $grid->width; $ribbe++) {
                for ($tilt = 0; $topLeft->y + $tilt < $grid->height - 1; $tilt++) {
                    $topRight = $topLeft->Traverse(Direction::East, $ribbe)->Traverse(Direction::South, $tilt);
                    $bottomRight = $topRight->Traverse(Direction::South, $ribbe)->Traverse(Direction::West, $tilt);
                    $bottomLeft = $topLeft->Traverse(Direction::South, $ribbe)->Traverse(Direction::West, $tilt);

                    if (array_all([$topRight, $bottomLeft, $bottomRight], fn($coord) => $grid->isOnGrid($coord) && $grid->get($coord) === '#')) $count++;
                }
            }
        }

        return $count;
    }
}
