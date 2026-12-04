<?php

namespace App\Controller\Year2025;

use App\Entity\Grid;
use App\Entity\Coordinate;
use App\Entity\Range;
use App\Entity\Ranges;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025')]
class Day05Controller extends AbstractController
{
    #[Route('/days/05/tests/01')]
    public function show_part01(): Response
    {
        $example = $this->part01("2025/day05_example.txt");
        $test = $this->part01("2025/day05_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    #[Route('/days/05/tests/02')]
    public function show_part02(): Response
    {
        $example = $this->part02("2025/day05_example.txt");
        $test = $this->part02("2025/day05_test.txt");

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test
        ]);
    }

    private static function part01(string $fileName): int {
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

    private static function part02(string $fileName): int {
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
