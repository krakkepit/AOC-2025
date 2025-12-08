<?php

namespace App\Entity;

enum Direction
{
    case North;
    case NorthEast;
    case East;
    case SouthEast;
    case South;
    case SouthWest;
    case West;
    case NorthWest;
}
