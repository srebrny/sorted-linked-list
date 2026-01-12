<?php

declare(strict_types=1);

namespace App;

use App\Contracts\LinkedSortedListInterface;
use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use JsonException;
use JsonSerializable;

abstract class BaseLinkedSortedList implements LinkedSortedListInterface, Countable, IteratorAggregate, JsonSerializable
{
    protected int $count = 0;

    /**
     * @var self::TYPE_* $type
     * @var string $type
     */
    protected string $type;

    /**
     * @var self::DUPLICATES_* $duplicatesPolicy
     * @var string $duplicatesPolicy
     */

    protected string $duplicatesPolicy;

    protected ?Node $head = null;

    /**
     * Optional comparator:
     *  - for ints: defaults to numeric compare
     *  - for strings: defaults to lexicographic compare
     *
     * Signature: fn(int|string $a, int|string $b): int  (-1/0/1)
     *
     * @var null|callable(int|string, int|string): int
     */
    protected $comparator;

    public function isEmpty(): bool
    {
        return $this->count === 0;
    }

    public function count(): int
    {
        return $this->count;
    }

    public function valueType(): string
    {
        return $this->type;
    }

    public function duplicatesPolicy(): string
    {
        return $this->duplicatesPolicy;
    }

    /**
     * @throws JsonException
     */
    public function jsonSerialize(): string
    {
        return json_encode($this->toArray(), JSON_THROW_ON_ERROR);
    }

    public function toArray(): array
    {
        $current = $this->head;
        $result = [];
        while ($current) {
            $result[] = $current->value;
            $current = $current->next;
        }
        return $result;
    }

    public function clear(): void
    {
        $this->head = null;
        $this->count = 0;
    }

    protected function assertType(int|string $value): void
    {
        if ($this->type === LinkedSortedList::TYPE_INT && !is_int($value)) {
            throw new InvalidArgumentException('This list holds only int values.');
        }
        if ($this->type === LinkedSortedList::TYPE_STRING && !is_string($value)) {
            throw new InvalidArgumentException('This list holds only string values.');
        }
    }

    protected function compare(int|string $a, int|string $b): int
    {
        /** @var callable $cmp */
        $cmp = $this->comparator;

        $result = $cmp($a, $b);

        // normalize comparator result to -1/0/1
        if ($result < 0) {
            return -1;
        }
        if ($result > 0) {
            return 1;
        }
        return 0;
    }

    public function contains(int|string $value): bool
    {
        $this->assertType($value);

        $curr = $this->head;
        while ($curr !== null) {
            $cmp = $this->compare($value, $curr->value);

            if ($cmp === 0) {
                return true;
            }
            if ($cmp < 0) {
                return false; // early exit
            }
            $curr = $curr->next;
        }
        return false;
    }
}
