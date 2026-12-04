<?php

namespace App\Controller\Year2025;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025')]
class Day01Controller extends AbstractController
{
    #[Route('/days/01/tests/01')]
    public function show_part01(): Response
    {
        $example = $this->part01("2025/day01_example.txt");
        $test = $this->part01("2025/day01_test.txt");
        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/01/tests/02')]
    public function show_part02(): Response
    {
        $example = $this->part02("2025/day01_example.txt");
        $test = $this->part02("2025/day01_test.txt");
        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private int $max = 100;
    private int $start = 50;

    private function part01(string $fileName): int {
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

    private function part02(string $fileName): int {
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
