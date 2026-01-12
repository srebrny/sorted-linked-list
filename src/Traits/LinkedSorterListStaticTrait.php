<?php

declare(strict_types=1);

namespace App\Traits;

use App\Contracts\LinkedSortedListInterface;
use App\LinkedSortedList;

trait LinkedSorterListStaticTrait
{
    public static function forInts(
        string $duplicatesPolicy = LinkedSortedList::DUPLICATES_ALLOW,
        ?callable $comparator = null
    ): LinkedSortedListInterface {
        return new LinkedSortedList(LinkedSortedList::TYPE_INT, $duplicatesPolicy, $comparator);
    }

    public static function forStrings(
        string $duplicatesPolicy = LinkedSortedList::DUPLICATES_ALLOW,
        ?callable $comparator = null
    ): LinkedSortedListInterface {
        return new self(LinkedSortedList::TYPE_STRING, $duplicatesPolicy, $comparator);
    }
}
