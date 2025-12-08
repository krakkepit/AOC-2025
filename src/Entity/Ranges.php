<?php

namespace App\Entity;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

final class Ranges implements IteratorAggregate
{
    /** @var Range[] */
    public array $collection;

    private function __construct(array $ranges)
    {
        $this->collection = $ranges;
    }

    /**
     * @param iterable<Range> $ranges
     * @return self
     */
    public static function new(iterable $ranges): self
    {
        return new self(self::mergeRanges($ranges));
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->collection);
    }

    public function count(): int
    {
        return count($this->collection);
    }

    /**
     * Som van alle ranges
     */
    public function size(): int|float
    {
        return from($this->collection)
            ->sum(fn($range) => $range->size());
    }

    public function __toString(): string
    {
        return implode('; ', array_map(fn($r) => (string)$r, $this->collection));
    }

    /**
     * @param iterable<Range> $other
     */
    public function merge(iterable $other): self
    {
        $combined = $this->collection;

        foreach ($other as $range) {
            $combined[] = $range;
        }

        return new self(self::mergeRanges($combined));
    }

    /**
     * @param iterable<Range> $other
     */
    public function intersection(iterable $other): self
    {
        $list = [];

        foreach ($other as $range) {
            foreach ($this->collection as $r) {
                $inter = $r->intersection($range);

                if ($inter !== null && !$inter->isEmpty()) {
                    $list[] = $inter;
                }
            }
        }

        return new self(self::mergeRanges($list));
    }

    /**
     * @param iterable<Range> ...$others
     */
    public function except(iterable ...$others): self
    {
        $result = $this->collection;

        foreach ($others as $except) {
            $new = [];

            foreach ($result as $range) {
                $current = [$range];

                foreach ($except as $ex) {
                    $temp = [];

                    foreach ($current as $r) {
                        $parts = $r->except($ex);
                        foreach ($parts as $part) {
                            if (!$part->isEmpty()) {
                                $temp[] = $part;
                            }
                        }
                    }

                    $current = $temp;
                }

                foreach ($current as $c) {
                    $new[] = $c;
                }
            }

            $result = $new;
        }

        return new self(self::mergeRanges($result));
    }

    /**
     * @param Range[] $ranges
     * @return Range[]
     */
    private static function mergeRanges(array $ranges): array
    {
        if (count($ranges) <= 1)
            return $ranges;

        // Sort op start
        usort($ranges, fn($a, $b) => $a->min <=> $b->min);

        $merged = [];
        $current = array_shift($ranges);

        foreach ($ranges as $range) {
            if ($current->overlapsOrTouches($range)) {
                $current = $current->merge($range);
            } else {
                $merged[] = $current;
                $current = $range;
            }
        }

        $merged[] = $current;

        return $merged;
    }


}
