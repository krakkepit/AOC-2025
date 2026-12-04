<?php

namespace App\Controller\Year2025;

use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;
use function Webmozart\Assert\Tests\StaticAnalysis\startsWith;

#[Route('/2025/days/02')]
class Day02Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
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

    protected function part02(string $fileName): int {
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
