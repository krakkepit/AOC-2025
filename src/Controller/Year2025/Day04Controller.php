<?php

namespace App\Controller\Year2025;

use App\Entity\Grid;
use App\Entity\Coordinate;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025')]
class Day04Controller extends AbstractController
{
    #[Route('/days/04/tests/01')]
    public function show_part01(): Response
    {
        $example = $this->part01("2025/day04_example.txt");
        $test = $this->part01("2025/day04_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/04/tests/02')]
    public function show_part02(): Response
    {
        $example = $this->part02("2025/day04_example.txt");
        $test = $this->part02("2025/day04_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private function part01(string $fileName): int {
        $grid = Grid::fromFile($fileName);

        return from($grid->getCoords())
            -> count(fn($c) => $this->isAccessible($c, $grid));
    }

    private function part02(string $fileName): int {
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
