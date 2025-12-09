<?php

namespace App\Controller;

use App\Entity\Coordinate;
use App\Entity\Grid;
use App\Entity\Square;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class Day09Controller extends AbstractController
{
    #[Route('/days/09/tests/01')]
    public function show_part01(): Response
    {
        $example = self::part01("day09_example.txt");
        $test = self::part01("day09_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/09/tests/02')]
    public function show_part02(): Response
    {
        $example = self::part02("day09_example.txt");
        $test = self::part02("day09_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private static function part01(string $fileName): int {
        $coordinates = iterator_to_array(self::parseCoordinates($fileName));

        return
            from(self::squares($coordinates))
                ->max(fn($square) => $square->area());
    }

    private static function part02(string $fileName): int {
        $redTiles = iterator_to_array(self::parseCoordinates($fileName));

        $squares = self::squares($redTiles);
        $return = 0;
        foreach ($squares as $square)
        {
//            echo nl2br("\n Square $square \n");
            if ($square->area() < $return)
            {
//                echo " too small";
                continue;
            }

            for ($a = 0; $a < count($redTiles); $a++) {
                $redTile1 = $redTiles[$a];
                $redTile2 = $redTiles[($a + 1) % count($redTiles)];
//                echo nl2br("$redTile1 - $redTile2\n");
                $otherSquare = new Square($redTile1, $redTile2);

                if ($square->collidesWith($otherSquare))
                {
//                    echo nl2br("Collides with $otherSquare\n");
                    continue 2;
                }
            }


//            echo" JOOO";
            $return = $square->area();
        }
        return $return;
    }

    private static function parseCoordinates(string $fileName): iterable {
        $file = @file($fileName);
        foreach ($file as $line) {
            $exploded = explode(",", $line);
            yield new Coordinate($exploded[0], $exploded[1]);
        }
    }

    /**
     * @param array<Coordinate> $coordinates
     * @return iterable<Square>
     */
    private static function squares(array $coordinates): iterable {
        for ($i = 0; $i < count($coordinates); $i++) {
            $first = $coordinates[$i];

            for ($j = $i + 1; $j < count($coordinates); $j++) {
                $second = $coordinates[$j];

                yield new Square($first, $second);
            }
        }
    }
}
