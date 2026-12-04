<?php

namespace App\Controller\Year2026;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2026')]
class Day02Controller extends AbstractController
{
    #[Route('/days/02/tests/01')]
    public function show_part01(): Response
    {
        $example = $this->part01("2026/day02_example.txt");
        $test = $this->part01("2026/day02_test.txt");
        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/02/tests/02')]
    public function show_part02(): Response
    {
        $example = $this->part02("2026/day02_example.txt");
        $test = $this->part02("2026/day02_test.txt");
        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }


    private function part01(string $fileName): int {
        $file = @file($fileName);

        $line = trim($file[0]);

        $nums = array_map(fn($char) => strpos('roygbv', $char), str_split($line));
        
        $steps = 0;
        $prev = 0;
        foreach ($nums as $curr) {
            $dist = $curr - $prev;
            if ($dist <= 0) $dist += strlen('roygbv');

            $steps += $dist;
            $prev = $curr;
        }

        return $steps;
    }

    private function part02(string $fileName): int {
        $file = @file($fileName);

        $line = trim($file[0]);
        return strlen($line) * 6 - 5;
    }
}
