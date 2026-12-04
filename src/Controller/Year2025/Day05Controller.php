<?php

namespace App\Controller\Year2025;

use App\Entity\Grid;
use App\Entity\Coordinate;
use App\Entity\Range;
use App\Entity\Ranges;
use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025/days/05')]
class Day05Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        $file = @file($fileName);

        $freshIds = self::freshIds($file);
        $availableIds = self::availableIds($file);
        $count = 0;

        foreach ($availableIds as $availableId) {
            if (from($freshIds)->any(fn($range) => $range->isInRange($availableId))) {
                $count++;
            }
        }

        return $count;
    }

    protected function part02(string $fileName): int {
        $file = @file($fileName);

        $freshIds = self::freshIds($file);
        $ranges = Ranges::new($freshIds);

        foreach($ranges as $range)
            echo $range;

        return $ranges->size();
    }

    private static function freshIds(array $file): array
    {
        $arr = [];

        $options = from($file)
            ->takeWhile(fn($c) => $c != " ")
            ->toArray();

        foreach ($options as $option) {
            $split = explode("-", $option);
            if (count($split) != 2)
                continue;

            $first = (int)$split[0];
            $last = (int)$split[1];

            $arr[] = Range::inclusive($first, $last);
        }

        return $arr;
    }

    private static function availableIds(array $file): array
    {
        $skipped = count(self::freshIds($file)) + 1;

        return from($file)
            ->skip($skipped)
            ->select(fn($c) => (int)$c)
            ->toArray();
    }
}
