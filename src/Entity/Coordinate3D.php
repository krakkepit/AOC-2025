<?php

namespace App\Entity;

class Coordinate3D
{
    public function __construct(public int $x, public int $y, public int $z)
    {
    }

    public function straightLineDistance(self $other): int {
        return pow($this->x - $other->x, 2) + pow($this->y - $other->y, 2) + pow($this->z - $other->z, 2);
    }

    function __toString(): string
    {
        return "[$this->x, $this->y, $this->z]";
    }

    function equals(self $other): bool {
        return $this->x === $other->x && $this->y === $other->y && $this->z === $other->z;
    }
}
