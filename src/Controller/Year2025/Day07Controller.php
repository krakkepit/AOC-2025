<?php

namespace App\Controller\Year2025;

use App\Entity\Direction;
use App\Entity\Grid;
use App\Entity\Coordinate;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025')]
class Day07Controller extends AbstractController
{
    #[Route('/days/07/tests/01')]
    public function show_part01(): Response
    {
        $example = $this->part01("2025/day07_example.txt");
        $test = $this->part01("2025/day07_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/07/tests/02')]
    public function show_part02(): Response
    {
        $example = $this->part02("2025/day07_example.txt");
        $test = $this->part02("2025/day07_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private static function part01(string $fileName): int {
        $grid = Grid::fromFile($fileName);

        $start = $grid->find("S");

        return self::traverse($grid, $start);
    }

    private static function part02(string $fileName): int {
        $grid = Grid::fromFile($fileName);
        $start = $grid->find("S");

        return self::traverse_p2($grid, $start);
    }

    private static function traverse(Grid $grid, Coordinate $coordinate): int {
        if (!$grid->isOnGrid($coordinate))
            return 0;

        $value = $grid->get($coordinate);
        if ($value == "^")
            return 1 + self::traverse($grid, $coordinate->Traverse(Direction::East)) + self::traverse($grid, $coordinate->Traverse(Direction::West));

        if ($value == "|")
            return 0;
        if ($value != "S")
            $grid->set($coordinate, "|");

        return self::traverse($grid, $coordinate->Traverse(Direction::South));
    }

    private static function traverse_p2(Grid $grid, Coordinate $coordinate): int {
        $cols = [];
        $paths = array_fill(0, $grid->cols, 0);
        $x = $coordinate->x;

        $paths[$x] = 1;
        $cols[] = $x;

        for ($r = 0; $r < $grid->rows; $r++) {
            $newCols = [];
            foreach ($cols as $c) {
                $f = $paths[$c];

                if ($grid->get(new Coordinate($c, $r)) == "^") {;
                    $paths[$c] = 0; $paths[$c - 1] += $f; $paths[$c + 1] += $f;
                    $newCols[(string)($c - 1)] = $c - 1; $newCols[(string)($c + 1)] = $c + 1;
                }
                else {
                    $newCols[(string)$c] = $c;
                }
            }

            $cols = $newCols;
        }

        return from($paths)->sum();
    }
}
