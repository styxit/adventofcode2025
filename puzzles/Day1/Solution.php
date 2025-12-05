<?php

namespace Puzzles\Day1;

use Styxit\Input;
use Styxit\PuzzleSolutionInterface;

class Solution implements PuzzleSolutionInterface
{
    /**
     * Find the solution for part 1.
     */
    public function solution1(Input $input): int
    {
        $dialPosition = 50;

        $positions = $input->collection()
            ->map(function (string $rotationInstruction) {
                // Turn rotation instruction into steps (integers).
                $steps = (int) substr($rotationInstruction, 1);
                $direction = substr($rotationInstruction, 0, 1);

                return $direction === 'R' ? $steps : -$steps;
            })
            ->map(function (int $rotation) use (&$dialPosition) {
                // Rotate the dial.
                $dialPosition = (int) (($dialPosition + $rotation) % 100);

                return $dialPosition;
            });

        // Count how many times the dial points to 0.
        return $positions->filter(fn (int $position) => $position === 0)->count();
    }

    /**
     * Find the solution for part 2.
     */
    public function solution2(Input $input): int
    {
        return 0;
    }
}
