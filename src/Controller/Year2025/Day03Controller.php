<?php

namespace App\Controller\Year2025;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use function Webmozart\Assert\Tests\StaticAnalysis\startsWith;

#[Route('/2025')]
class Day03Controller extends AbstractController
{
    #[Route('/days/03/tests/01')]
    public function show_part01(): Response
    {
        $example = $this->part01("2025/day03_example.txt");
        $test = $this->part01("2025/day03_test.txt");
//        $test = 0;
        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/03/tests/02')]
    public function show_part02(): Response
    {
        $example = $this->part02("2025/day03_example.txt");
        $test = $this->part02("2025/day03_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private function part01(string $fileName): int {
        $file = @file($fileName);

        return from($file)
            -> sum(fn($line) => $this->solve($line, 2));
    }

    private function part02(string $fileName): int {
        $file = @file($fileName);

        return from($file)
            -> sum(fn($line) => $this->solve($line, 12));
    }

    private function solve(string $value, int $len): int {
        if ($len == 0)
            return 0;

        $digits = str_split(trim($value));
        $max = 0;
        $idealI = 0;
        for ($i = 0; $i < count($digits) - $len + 1; $i++) {
            $number = $digits[$i];
            if ($number > $max) {
                $max = $number;
                $idealI = $i;
            }
        }
//        echo "(Max: " . $max . ", Ideal: " . $idealI . ") ";
        return pow(10, $len - 1) * $max + $this->solve(substr($value, $idealI + 1), $len - 1);
    }
}
