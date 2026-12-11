<?php

namespace App\Entity;

use _PHPStan_e870ac104\Nette\InvalidArgumentException;

final class Coordinate
{
    function __construct(public int $x, public int $y)
    {
    }

    function Neighbours(): array {
        return [
           new Coordinate($this->x, $this->y - 1),
           new Coordinate($this->x - 1, $this->y - 1),
           new Coordinate($this->x + 1, $this->y - 1),
           new Coordinate($this->x - 1, $this->y),
           new Coordinate($this->x + 1, $this->y),
           new Coordinate($this->x - 1, $this->y + 1),
           new Coordinate($this->x, $this->y + 1),
           new Coordinate($this->x + 1, $this->y + 1),
        ];
    }

    function Traverse(Direction $direction, int $amount = 1): Coordinate {
        return match ($direction) {
            Direction::North => new Coordinate($this->x, $this->y - $amount),
            Direction::NorthEast => new Coordinate($this->x + $amount, $this->y - $amount),
            Direction::East => new Coordinate($this->x + $amount, $this->y),
            Direction::SouthEast => new Coordinate($this->x + $amount, $this->y + $amount),
            Direction::South => new Coordinate($this->x, $this->y + $amount),
            Direction::SouthWest => new Coordinate($this->x - $amount, $this->y + $amount),
            Direction::West => new Coordinate($this->x - $amount, $this->y),
            Direction::NorthWest => new Coordinate($this->x - $amount, $this->y - $amount)
        };
    }

    /**
     * Een nieuwe Coordinate, verschoven met $vector. Deze Coordinate zelf verandert niet.
     */
    function Move(Vector $vector): Coordinate {
        return new Coordinate($this->x + $vector->dx, $this->y + $vector->dy);
    }

    function __toString(): string
    {
        return "[$this->x, $this->y]";
    }
}
