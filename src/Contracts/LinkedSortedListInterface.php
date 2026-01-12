<?php

namespace App\Contracts;

use Traversable;

interface LinkedSortedListInterface
{
    public function insert(int|string $value): bool;

    public function remove(int|string $value): bool;

    public function clear();

    public function isEmpty(): bool;

    public function jsonSerialize(): mixed;

    public function getIterator(): Traversable;

    public function toArray(): array;

    public function first(): int|string;

    public function last(): int|string;
}
