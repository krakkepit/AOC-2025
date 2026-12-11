<?php

namespace App\Entity;

/**
 * Een exacte breuk (teller / noemer), zodat je bij delen geen afrondfouten krijgt zoals met intdiv of floats.
 * Altijd vereenvoudigd, met een positieve noemer. Objecten veranderen niet: elke bewerking geeft een nieuwe Fraction.
 */
final class Fraction
{
    public readonly int $num;
    public readonly int $den;

    function __construct(int $num, int $den = 1)
    {
        if ($den === 0) {
            throw new \DivisionByZeroError('Noemer mag niet 0 zijn');
        }
        if ($den < 0) {
            [$num, $den] = [-$num, -$den];
        }
        $gcd = self::gcd(abs($num), $den);
        $this->num = intdiv($num, $gcd);
        $this->den = intdiv($den, $gcd);
    }

    function add(Fraction $other): Fraction {
        return new Fraction($this->num * $other->den + $other->num * $this->den, $this->den * $other->den);
    }

    function sub(Fraction $other): Fraction {
        return new Fraction($this->num * $other->den - $other->num * $this->den, $this->den * $other->den);
    }

    function mul(Fraction $other): Fraction {
        return new Fraction($this->num * $other->num, $this->den * $other->den);
    }

    function div(Fraction $other): Fraction {
        return new Fraction($this->num * $other->den, $this->den * $other->num);
    }

    function isZero(): bool {
        return $this->num === 0;
    }

    function isInteger(): bool {
        return $this->den === 1;
    }

    function equals(Fraction $other): bool {
        return $this->num === $other->num && $this->den === $other->den;
    }

    function __toString(): string
    {
        return $this->den === 1 ? "$this->num" : "$this->num/$this->den";
    }

    private static function gcd(int $a, int $b): int {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return $a === 0 ? 1 : $a;
    }
}
