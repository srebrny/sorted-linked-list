<?php

declare(strict_types=1);

namespace App;

trait BaseRemoveTrait
{
    /**
     * Remove first occurrence of a value.
     * @return bool true if removed
     */
    public function remove(int|string $value): bool
    {
        $this->assertType($value);

        if ($this->head === null) {
            return false;
        }

        $cmpHead = $this->compare($value, $this->head->value);
        if ($cmpHead === 0) {
            $this->head = $this->head->next;
            $this->count--;
            return true;
        }

        // because list is sorted: if value < head, it cannot exist
        if ($cmpHead < 0) {
            return false;
        }

        $prev = $this->head;
        $curr = $this->head->next;

        while ($curr !== null) {
            $cmp = $this->compare($value, $curr->value);

            if ($cmp === 0) {
                $prev->next = $curr->next;
                $this->count--;
                return true;
            }

            // sorted early exit: if value < current, it won't appear later
            if ($cmp < 0) {
                return false;
            }

            $prev = $curr;
            $curr = $curr->next;
        }

        return false;
    }

    /**
     * Remove all occurrences of a value.
     * @return int number removed
     */
    public function removeAll(int|string $value): int
    {
        $this->assertType($value);

        $removed = 0;
        while ($this->remove($value)) {
            $removed++;
        }
        return $removed;
    }
}
