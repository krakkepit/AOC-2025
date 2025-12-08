<?php

namespace App\Entity;

/**
 * @template TFirst
 * @template TSecond
 */
final readonly class Pair
{
    /**
     * @param TFirst  $first
     * @param TSecond $second
     */
    public function __construct(
        public mixed $first,
        public mixed $second
    ) {}
}
