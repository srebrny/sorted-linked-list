<?php

declare(strict_types=1);

namespace App\Traits;

trait LinkedSorterListDefaultComparatorTrait
{
    private function defaultComparatorFor(string $type): callable
    {
        if ($type === self::TYPE_INT) {
            return static fn(int|string $a, int|string $b): int => ($a <=> $b);
        }

        // strings: lexicographic compare; note: case-sensitive by default
        return static fn(int|string $a, int|string $b): int => strcmp((string)$a, (string)$b) <=> 0;
    }
}
