<?php

declare(strict_types=1);

namespace App;

use App\Traits\BaseIteratorTrait;
use App\Traits\LinkedSorterListDefaultComparatorTrait;
use App\Traits\LinkedSorterListStaticTrait;
use InvalidArgumentException;

/**
 * Sorted linked list (ascending) for either int or string values (not both).
 *
 * - Keeps values sorted on insert
 * - Optional duplicates policy
 * - Iterable, Countable, JSON-serializable
 */
final class LinkedSortedList extends BaseLinkedSortedList
{
    use LinkedSorterListStaticTrait;
    use LinkedSorterListDefaultComparatorTrait;
    use BaseIteratorTrait;
    use BaseRemoveTrait;
    use BaseInsertTrait;

    public const string TYPE_INT = 'int';
    public const string TYPE_STRING = 'string';
    public const string DUPLICATES_ALLOW = 'allow';
    public const string DUPLICATES_DISALLOW = 'disallow';

    private function __construct(string $type, string $duplicatesPolicy, ?callable $comparator)
    {
        if (!in_array($type, [self::TYPE_INT, self::TYPE_STRING], true)) {
            throw new InvalidArgumentException("Unsupported list type: {$type}");
        }

        if (
            !in_array(
                $duplicatesPolicy,
                [self::DUPLICATES_ALLOW, self::DUPLICATES_DISALLOW],
                true
            )
        ) {
            throw new InvalidArgumentException("Unsupported duplicates policy: {$duplicatesPolicy}");
        }

        $this->type = $type;
        $this->duplicatesPolicy = $duplicatesPolicy;
        $this->comparator = $comparator ?? $this->defaultComparatorFor($type);
    }
}
