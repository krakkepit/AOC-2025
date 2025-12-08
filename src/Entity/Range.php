<?php

namespace App\Entity;

final class Range
{
    public function __construct(public int $min, public int $max)
    {
    }

    public function isInRange(int $num): bool {
        return $num >= $this->min && $num <= $this->max;
    }

    public function numbers(): array {
        return range($this->min, $this->max);
    }

    public function size(): int {
        return $this->max < $this->min
            ? 0
            :  $this->max - $this->min + 1;
    }

    public function isEmpty(): bool {
        return $this->size() === 0;
    }

    public function join(self $other): self {
        $lower = max($other->min, $this->min);
        $upper = min($other->max, $this->max);

        return new self($lower, $upper);
    }

    public static function inclusive(int $first, int $second): self {
        return new self($first, $second);
    }

    public static function upperExclusive(int $first, int $second): self {
        return new self($first, $second - 1);
    }

    public static function lowerExclusive(int $first, int $second): self {
        return new self($first + 1, $second);
    }

    public static function exclusive(int $first, int $second): self {
        return new self($first + 1, $second - 1);
    }

    public function merge(self $other): self
    {
        if (!$this->overlapsOrTouches($other)) {
            throw new \LogicException('Ranges do not overlap or touch.');
        }

        return new self(
            min($this->min, $other->min),
            max($this->max, $other->max)
        );
    }

    /**
     * Overlap of direct grenzend (bv: 1-5 + 6-10)
     */
    public function overlapsOrTouches(self $other): bool
    {
        return $other->min <= $this->max + 1
            && $other->max >= $this->min - 1;
    }

    public function __toString(): string {
        return "[$this->min - $this->max]" ;
    }
}
