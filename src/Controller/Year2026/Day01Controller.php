<?php

namespace App\Controller\Year2026;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2026')]
class Day01Controller extends AbstractController
{
    #[Route('/days/01/tests/01')]
    public function show_part01(): Response
    {
        $example = $this->part01("2026/day01_example.txt");
        $test = $this->part01("2026/day01_test.txt");
        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/01/tests/02')]
    public function show_part02(): Response
    {
        $example = $this->part02("2026/day01_example.txt");
        $test = $this->part02("2026/day01_test.txt");
        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private function part01(string $fileName): int {
        $file = @file($fileName);
        $counter = [];

        foreach ($file as $line) {
            $line = trim($line);
            if ($line === '') continue;
            
            $val = (int)$line;
            $counter[$val] = ($counter[$val] ?? 0) + 1; 
        }

        arsort($counter);

        $top3 = array_slice($counter, 0, 3, true);

        return array_product(array_keys($top3));
    }

    private function part02(string $fileName): int {
       $file = @file($fileName);
        $counter = [];

        foreach ($file as $line) {
            $line = trim($line);
            if ($line === '') continue;
            
            $val = (int)$line;
            $counter[$val] = ($counter[$val] ?? 0) + 1; 
        }

        asort($counter);

        $top3 = array_slice($counter, 0, 3, true);

        return array_product(array_keys($top3));
    }
}
