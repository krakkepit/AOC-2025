<?php

namespace App\Entity;

class Square
{
    public Coordinate $topLeft;
    public Coordinate $topRight;
    public Coordinate $bottomRight;
    public Coordinate $bottomLeft;

    public function __construct(Coordinate $first, Coordinate $second) {
        $minX = min($first->x, $second->x);
        $maxX = max($first->x, $second->x);
        $minY = min($first->y, $second->y);
        $maxY = max($first->y, $second->y);

        $this->topLeft = new Coordinate($minX, $minY);
        $this->topRight = new Coordinate($maxX, $minY);
        $this->bottomRight = new Coordinate($maxX, $maxY);
        $this->bottomLeft = new Coordinate($minX, $maxY);
    }

    public function getLeft(): int {
        return $this->topLeft->x;
    }

    public function getRight(): int {
        return $this->topRight->x;
    }

    public function getTop(): int {
        return $this->topLeft->y;
    }

    public function getBottom():int {
        return $this->bottomLeft->y;
    }

    public function width(): int {
        return $this->getRight() - $this->getLeft() + 1;
    }

    public function height(): int {
        return $this->getBottom() - $this->getTop() + 1;
    }

    public function area(): int {
        return $this->width() * $this->height();
    }

    public function intersects(self $other): bool {
        $aIsToTheRightOfB = $this->getLeft() >= $other->getRight();
        $aIsToTheLeftOfB = $this->getRight() <= $other->getLeft();
        $aIsAboveB = $this->getBottom() <= $other->getTop();
        $aIsBelowB = $this->getTop() >= $other->getBottom();

        return !($aIsToTheRightOfB
            || $aIsToTheLeftOfB
            || $aIsAboveB
            || $aIsBelowB);
    }

    public function __toString() {
        return "[$this->topLeft | $this->bottomRight]";
    }
}
