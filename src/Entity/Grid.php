<?php

namespace App\Entity;

use InvalidArgumentException;
use YaLinqo\Enumerable;

final class Grid
{
    private array $grid = [];
    public int $rows;
    public int $cols;
    function __construct(string $fileName) {
        $file = @file($fileName);
        if (empty($file)) {
            throw new InvalidArgumentException("Grid input is empty");
        }

        $this->rows = 0;

        $y = 0;

        $func = from(mb_str_split($file[0]))->count(fn($c) => $c == " ") > 1
            ? fn($l) => explode(" ", $l)
            : fn($l) => str_split($l);
        foreach($file as $line) {
            $x = 0;
            foreach ($func($line) as $char) {
                $coordinate = new Coordinate($x, $y);
                if ($char != "\n" && $char != " " && $char != "")
                {
                    $this-> set($coordinate, $char);
                    $x++;
                }
            }
            if ($x > $this->rows)
                $this->rows = $x;
            $y++;
        }

        $this->cols = $y;
    }

    public function getCoords(): array {
        $arr = [];
        for($j = 0; $j < $this->cols; $j++) {
            for($i = 0; $i < $this->rows; $i++) {
                $arr[] = new Coordinate($i, $j);
            }
        }

        return $arr;
    }

    public function neighbours(Coordinate $coordinate): Enumerable {
        $coords = $coordinate->Neighbours();

        return from($coords)
            ->where(fn($c) => $this->isOnGrid($c));
    }

    public function get(Coordinate $coordinate): string {
        if (!$this->isOnGrid($coordinate)) {
            throw new InvalidArgumentException("Grid $coordinate is not on grid");
        }

        return $this->grid[$coordinate->x][$coordinate->y];
    }

    public function set(Coordinate $coordinate, string $value): void {
        $this->grid[$coordinate->x][$coordinate->y] = $value;
    }

    public function find(string $value): Coordinate {
        return from($this->getCoords())->first(fn($coordinate) => $this->get($coordinate) === $value);
    }

    public function isOnGrid(Coordinate $coordinate): bool {
        return $coordinate->x >= 0 && $coordinate->x < $this->rows
            && $coordinate->y >= 0 && $coordinate->y < $this->cols;
    }

    /**
     * @return iterable<iterable<string>>
     */
    public function columns(): array {
        return from($this->getCoords())
            ->groupBy(fn($c) => $c->x)
            ->select(fn($coords) => from($coords)->select(fn($coordinate) => $this->get($coordinate))->toArray())
            ->toArray();
    }

    public function __toString(): string {
        $level = 0;
        $out = "";
        foreach ($this->getCoords() as $coordinate) {
            if ($coordinate->y > $level) {
                $out .= "\n";
                $level++;
            }

            $out .= $this->get($coordinate) . "\t";
        }

        return nl2br($out . "\n");
    }
}
