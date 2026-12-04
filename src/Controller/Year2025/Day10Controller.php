<?php

namespace App\Controller\Year2025;

use App\Entity\Coordinate;
use App\Entity\Square;
use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025/days/10')]
class Day10Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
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

    protected function part02(string $fileName): int {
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
