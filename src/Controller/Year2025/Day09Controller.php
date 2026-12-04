<?php

namespace App\Controller\Year2025;

use App\Entity\Coordinate;
use App\Entity\Square;
use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025/days/09')]
class Day09Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $coordinates = iterator_to_array(self::parseCoordinates($fileName));

        return
            from(self::squares($coordinates))
                ->max(fn($square) => $square->area());
    }

    protected function part02(string $fileName): int {
        $redTiles = iterator_to_array(self::parseCoordinates($fileName));

        $squares = self::squares($redTiles);
        $return = 0;
        foreach ($squares as $square)
        {
//            echo nl2br("\n Square $square \n");
            if ($square->area() < $return)
            {
//                echo nl2br(" too small \n");
                continue;
            }

            for ($a = 0; $a < count($redTiles); $a++) {
                $redTile1 = $redTiles[$a];
                $redTile2 = $redTiles[($a + 1) % count($redTiles)];
                //Denotes an edge in the perimeter
                $otherSquare = new Square($redTile1, $redTile2);
//                echo nl2br("$otherSquare \n");

                //If and only if the inside of the square does not intersect with any perimeter, it is contained within it.
                if ($square->intersects($otherSquare))
                {
//                    echo nl2br("Has intersection with $otherSquare\n");
                    continue 2;
                }
            }

//            echo nl2br("MAX AREA: " . $square->area() . "\n");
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
