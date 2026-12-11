<?php

namespace App\Entity;

/**
 * Een verschuiving in 2D, bijvoorbeeld "+17,-161". Geen positie: gebruik Coordinate::Move() om hem toe te passen.
 */
final class Vector
{
    function __construct(public int $dx, public int $dy)
    {
    }

    function __toString(): string
    {
        return sprintf('[%+d, %+d]', $this->dx, $this->dy);
    }
}
