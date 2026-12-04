<?php

namespace App\Controller\Year2025;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use function Webmozart\Assert\Tests\StaticAnalysis\startsWith;

#[Route('/2025')]
class Day02Controller extends AbstractController
{
    #[Route('/days/02/tests/01')]
    public function show_part01(): Response
    {
        $example = $this->part01("2025/day02_example.txt");
        $test = $this->part01("2025/day02_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/02/tests/02')]
    public function show_part02(): Response
    {
        $example = $this->part02("2025/day02_example.txt");
        $test = $this->part02("2025/day02_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private function part01(string $fileName): int {
        $file = @file($fileName);
        $line = $file[0];
        $count = 0;
//        echo $line;
        $items = explode(',', $line);
        foreach ($items as $item) {
            $split = explode('-', $item);
            $from = $split[0];
            $to = $split[1];

            while($from <= $to) {
                $fromString = (string)$from;
                if (strlen($fromString) % 2 == 0) {
                    $firstStr = substr($fromString, 0, strlen($fromString) / 2);
                    $secondStr = substr($fromString, strlen($fromString) / 2);
                    if ($firstStr == $secondStr)
                        $count += $from;

                }
                $from++;
            }
        }
        return $count;
    }

    private function part02(string $fileName): int {
        $file = @file($fileName);
        $line = $file[0];
        $count = 0;
        $items = explode(',', $line);
        foreach ($items as $item) {
            $split = explode('-', $item);
            $from = $split[0];
            $to = $split[1];

            while($from <= $to) {
                $fromString = (string)$from;

                if ($this->recurringSubstrings($fromString))
                    $count += $from;

                $from++;
            }
        }
        return $count;
    }

    private function recurringSubstrings(string $value) : bool
    {
        $return = 0;

        $sizeArr = range(1, intVal(strLen($value) / 2));
        foreach ($sizeArr as $size) {
            $subStr = substr($value, 0, $size);
            if (strlen($value) > 1 && $this->isRecurringSubstring($subStr, $value)) {
//                echo " -> " .  $value;
                return true;
            }
        }

        return false;
    }
    private function isRecurringSubstring(string $prefix, string $value): bool
    {
        if ($value == "")
            return true;
//        echo "| Check " . $value . " starts with " . $prefix;
        if (str_starts_with($value, $prefix)) {
            return $this->isRecurringSubstring($prefix, substr($value, strlen($prefix)));
        }
        return false;
    }
}
