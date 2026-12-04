<?php

namespace App\Controller\Year2025;

use App\Entity\Coordinate3D;
use App\Entity\Pair;
use App\Controller\PuzzleController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/2025/days/08')]
class Day08Controller extends PuzzleController
{
    protected function part01(string $fileName): int {
        return self::execute($fileName, $this->isExample ? 10 : 1000);
    }

    protected function part02(string $fileName): int {
        return self::execute($fileName);
    }

    private static function execute(string $fileName, int $connectionCount = PHP_INT_MAX): int {
        $points = self::parseCoordinates($fileName);
        $cliques = [];
        foreach ($points as $point) {
            $cliques[$point->__toString()] = [$point];
        }

        //Shifting heap met punten met max size $connectionCount
        $heap = new \SplPriorityQueue();
        foreach (self::combinations($points) as $pair) {
            $dist = $pair->first->straightLineDistance($pair->second);
            $heap->insert($pair, $dist);
            if ($heap->count() > $connectionCount) {
                $heap->extract(); // verwijder de grootste
            }
        }

        $topPairs = array_reverse(iterator_to_array($heap));

        foreach ($topPairs as $pair) {
            $f = $cliques[$pair->first->__toString()];

            //Already connected
            if (from($f)->any(fn($point) => $point->equals($pair->second)))
                continue;

            $s = $cliques[$pair->second->__toString()];
            array_push($f, ...$s);
            $f = from($f)->distinct(fn($point) => $point->__toString())->toArray();
            if (count($f) == count($points))
                return $pair->first->x * $pair->second->x;

            //propagate
            foreach ($f as $p) $cliques[$p->__toString()] = $f;
        }

        return from($cliques)
            ->distinct(fn($clique) => implode(", ", from($clique)->select(fn($point) => $point->__toString())->toArray()))
            ->select(fn($clique) => count($clique))
            ->orderByDescending()
            ->take(3)
            ->aggregate(fn($acc, $item) => $acc * $item, 1);
    }

    /**
     * @param string $fileName
     * @return array<Coordinate3D>
     */
    private static function parseCoordinates(string $fileName): array
    {
        $file = @file($fileName);

        $points = [];
        foreach ($file as $line) {
            $split = explode(",", $line);
            $coordinate = new Coordinate3D($split[0], $split[1], $split[2]);
            $points[] = $coordinate;
        }

        return $points;
    }

    /**
     * @param array<Coordinate3D> $points
     * @return iterable<Pair>
     */
    private static function combinations(array $points): iterable {
        for ($i = 0; $i < count($points); $i++) {
            $first = $points[$i];

            for ($j = $i + 1; $j < count($points); $j++) {
                $second = $points[$j];

                yield new Pair($first, $second);
            }
        }
    }
}
