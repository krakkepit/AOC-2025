<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Base class for a single Advent of Code puzzle.
 *
 * A puzzle lives in App\Controller\Year{YYYY}\Day{DD}Controller, sets its URL prefix
 * with #[Route('/{YYYY}/days/{DD}')] and only implements part01() and part02().
 * The input files are read from public/{YYYY}/day{DD}_example.txt and _test.txt.
 */
abstract class PuzzleController extends AbstractController
{
    /** True while the example input is being solved, false for the real input. */
    protected bool $isExample = false;

    abstract protected function part01(string $fileName): int|string;

    abstract protected function part02(string $fileName): int|string;

    #[Route('/tests/01')]
    public function show_part01(): Response
    {
        return $this->show($this->part01(...));
    }

    #[Route('/tests/02')]
    public function show_part02(): Response
    {
        return $this->show($this->part02(...));
    }

    private function show(callable $part): Response
    {
        $this->isExample = true;
        $example = $part($this->inputFile('example'));

        $this->isExample = false;
        $test = $part($this->inputFile('test'));

        return $this->render('example_and_test.html.twig', [
            'example' => $example,
            'test' => $test,
        ]);
    }

    private function inputFile(string $type): string
    {
        if (!preg_match('/\\\\Year(\d{4})\\\\Day(\d{2})Controller$/', static::class, $m)) {
            throw new \LogicException(sprintf(
                '%s must live in App\Controller\YearYYYY and be named DayDDController.',
                static::class
            ));
        }

        return sprintf('%s/day%s_%s.txt', $m[1], $m[2], $type);
    }
}
