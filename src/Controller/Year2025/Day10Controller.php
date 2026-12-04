<?php

namespace App\Controller\Year2025;

use App\Entity\Coordinate;
use App\Entity\Square;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025')]
class Day10Controller extends AbstractController
{
    #[Route('/days/10/tests/01')]
    public function show_part01(): Response
    {
        $example = self::part01("2025/day10_example.txt");
        $test = self::part01("2025/day10_test.txt");
//        $test = 0;

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/10/tests/02')]
    public function show_part02(): Response
    {
        $example = self::part02("2025/day10_example.txt");
        $test = self::part02("2025/day10_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private static function part01(string $fileName): int {
        $file = @file($fileName);

        $return = 0;
        foreach ($file as $line) {
            $goal = self::parseGoal($line);
//            echo nl2br($goal . "\n");
            $buttons = self::parseButtons($line);
//            echo nl2br(implode(" | ", $buttons) . "\n");

            $num = self::solvePart01($goal, $buttons);
//            echo nl2br($num . "\n\n");
            $return += $num;
        }
        return $return;
    }

    private static function solvePart01(int $goal, array $buttons, int $score = 0) {
        if ($score == $goal) return 0;
        if (count($buttons) == 0)
            return 999999999;

        $first = $buttons[0];
        array_shift($buttons);

        $whenPicking = 1 + self::solvePart01($goal, $buttons, $score ^ $first);
        $whenNotPicking = self::solvePart01($goal, $buttons, $score);

        return min($whenPicking, $whenNotPicking);
    }

    private static function part02(string $fileName): int {
        $return = 0;
        return $return;
    }

    private static function parseGoal(string $line): int {
        $split = explode(' ', $line);
        $goalStr = trim($split[0], "[]");
        return bindec(strtr($goalStr, [
            '.' => '0',
            '#' => '1'
        ]));
    }

    private static function parseButtons(string $line): array {
        $split = explode(' ', $line);
        $goalStr = trim($split[0], "[]");
        $pressesStrings = array_slice($split, 1, count($split) - 2);
        return from($pressesStrings)
            ->select(fn($str) => trim($str, "()"))
            ->select(function($str) use ($goalStr) {
                $kind = array_map(
                    fn($item) => (int)$item,
                    explode(',', $str));
                $result = "";
                for ($i = 0; $i < count(mb_str_split($goalStr)); $i++) {
                    if (in_array($i, $kind)) {
                        $result .= '1';
                    } else $result .= '0';
                }

                return bindec($result);
            })->toArray();
    }
}
