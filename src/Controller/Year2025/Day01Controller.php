<?php

namespace App\Controller\Year2025;

use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025/days/01')]
class Day01Controller extends PuzzleController
{
    private int $max = 100;
    private int $start = 50;

    protected function part01(string $fileName): int {
        $file = @file($fileName);
        $current = $this->start;
        $count = 0;

        foreach ($file as $line) {
            $val = (int) substr($line, 1);
            if ($line[0] === "L") $current -= $val;
            else $current += $val;

            if ($current % $this->max == 0)
                $count++;
        }

        return $count;
    }

    protected function part02(string $fileName): int {
        $file = @file($fileName);
        $current = $this->start;
        $count = 0;

        foreach ($file as $line) {
            $val = (int) substr($line, 1);
//            echo " < " . $current;
            $prevCount = $count;

            if ($line[0] === "L")
                $val *= -1;

//            echo " + " . $val;
            $remainder = abs($val) % $this->max;
            $div = intval(abs($val) / $this->max);
            if ($val > 0) {
                //Over 100
                if ($current + $remainder >= $this->max)
                    $count++;
            }
            else {
                // Below 0
                if ($current > 0 && $current <= $remainder)
                    $count++;
            }

            $count += $div;

            $current += $val;
            $current %= $this->max;
            while ($current < 0)
                $current += $this->max;

//            $diff = $count - $prevCount;
//            $diffMsg = $diff > 0 ? ("(Count + " . $diff . ")") : "";
//            echo " = " . $current . $diffMsg . " >";
        }

        return $count;
    }
}
