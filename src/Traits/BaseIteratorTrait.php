<?php

declare(strict_types=1);

namespace App\Traits;

use RuntimeException;
use Traversable;

trait BaseIteratorTrait
{
    public function getIterator(): Traversable
    {
        $i = 0;
        $current = $this->head;
        while ($current !== null) {
            yield $i++ => $current->value;
            $current = $current->next;
        }
    }

    public function first(): int|string
    {
        if ($this->head === null) {
            throw new RuntimeException('List is empty');
        }

        return $this->head->value;
    }

    public function last(): int|string
    {
        if ($this->head === null) {
            throw new RuntimeException('List is empty');
        }

        $current = $this->head;
        while ($current->next !== null) {
            $current = $current->next;
        }

        return $current->value;
    }
}
