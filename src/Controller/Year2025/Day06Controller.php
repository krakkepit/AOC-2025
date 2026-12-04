<?php

namespace App\Controller\Year2025;

use App\Entity\Grid;
use App\Entity\Coordinate;
use App\Entity\Range;
use App\Entity\Ranges;
use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025/days/06')]
class Day06Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $grid = Grid::fromFile($fileName);
        $count = 0;
        echo nl2br("\n width: $grid->width, height: $grid->height \n");

        foreach ($grid->columns() as $column) {
            $item = from($column)->last();
            $ints = from(array_slice($column, 0, count($column) - 1))->select(fn($str) => (int)$str)->toArray(); //skip last

            $columnTotal = $ints[0];
            foreach(from($ints)->skip(1)->toArray() as $int) {
                switch(trim($item)) {
                    case "*":
                        $columnTotal *= $int;
                        break;
                    case "+":
                        $columnTotal += $int;
                        break;
                    case "-":
                        $columnTotal -= $int;
                        break;
                    case "/":
                        $columnTotal /= $int;
                        break;
                    default:
                        echo "This should never happen: `$item`";
                }
            }

//            echo nl2br("\n $columnTotal");
            $count += $columnTotal;
        }

        return $count;
    }

    protected function part02(string $fileName): int {
        $file = @file($fileName);
        $numbers = array_slice($file, 0, count($file) - 1);
        $operators = from($file)->last();

        $return = 0;
        $problemCharIndex = 0;
        $maxIndex = from($numbers)->max(fn($str) => strlen($str)) - 1;
        do {
            $whiteSpaceIndex = from($numbers)->max(fn($str) => strpos($str, " ", $problemCharIndex));
            if ($whiteSpaceIndex < 0)
                $whiteSpaceIndex = from($numbers)->max(fn($str) => strlen($str));
            $operator = $operators[$problemCharIndex];

            $ints = [];
            for ($i = $whiteSpaceIndex - 1; $i >= $problemCharIndex; $i--) {
                $str = "";
                foreach ($numbers as $string)
                {
                    if (strlen($string) > $i && $string[$i] != " ")
                        $str .= $string[$i];
                }

                $int = (int)$str;
                if ($int != 0) {
                    $ints[] = $int;
                }
            }
            $columnTotal = $ints[0];
            foreach(from($ints)->skip(1)->toArray() as $int) {
                switch(trim($operator)) {
                    case "*":
                        $columnTotal *= $int;
                        break;
                    case "+":
                        $columnTotal += $int;
                        break;
                    case "-":
                        $columnTotal -= $int;
                        break;
                    case "/":
                        $columnTotal /= $int;
                        break;
                    default:
                        echo "This should never happen: `$operator`";
                }
            }

            $return += $columnTotal;

            $nextProblemCharIndex = $whiteSpaceIndex + 1;
            $problemCharIndex = $nextProblemCharIndex;
        }
        while ($problemCharIndex <= $maxIndex);

        return $return;
    }
}
