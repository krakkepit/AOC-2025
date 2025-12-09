<?php

namespace App\Entity;

class Square
{
    public Coordinate $topLeft;
    public Coordinate $topRight;
    public Coordinate $bottomRight;
    public Coordinate $bottomLeft;

    public function __construct(private Coordinate $first, private Coordinate $second) {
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

    public function collidesWith(self $other): bool {
        $aIsToTheRightOfB = $this->getLeft() >= $other->getRight();
//        if ($aIsToTheRightOfB) echo nl2br("$this is to the right of $other \n");
        $aIsToTheLeftOfB = $this->getRight() <= $other->getLeft();
//        if ($aIsToTheLeftOfB) echo nl2br("$this is to the left of $other \n");
        $aIsAboveB = $this->getBottom() <= $other->getTop();
//        if($aIsAboveB) echo nl2br("$this is above $other \n");
        $aIsBelowB = $this->getTop() >= $other->getBottom();
//        if($aIsBelowB) echo nl2br("$this is below $other \n");

        return !($aIsToTheRightOfB
            || $aIsToTheLeftOfB
            || $aIsAboveB
            || $aIsBelowB);
    }

    public function __toString() {
        return "[$this->first | $this->second]";
    }
}
