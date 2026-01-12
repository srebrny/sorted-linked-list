<?php

declare(strict_types=1);

namespace App;

trait BaseInsertTrait
{
    /**
     * Insert value (keeps list sorted).
     * @return bool true if inserted, false if skipped due to DUPLICATES_DISALLOW
     */
    public function insert(int|string $value): bool
    {
        $this->assertType($value);

        // empty list
        if ($this->head === null) {
            $this->head = new Node($value, null);
            $this->count++;
            return true;
        }

        $cmp = $this->compare($value, $this->head->value);
        if ($cmp < 0) {
            $this->head = new Node($value, $this->head);
            $this->count++;
            return true;
        }

        if ($cmp === 0 && $this->duplicatesPolicy === self::DUPLICATES_DISALLOW) {
            return false;
        }

        // walk until next is greater (or null)
        $prev = $this->head;
        $curr = $this->head->next;

        while ($curr !== null) {
            $cmp = $this->compare($value, $curr->value);

            if ($cmp < 0) {
                $prev->next = new Node($value, $curr);
                $this->count++;
                return true;
            }

            $prev = $curr;
            $curr = $curr->next;
        }

        // append
        $prev->next = new Node($value, null);
        $this->count++;
        return true;
    }
}
