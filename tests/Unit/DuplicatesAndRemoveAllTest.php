<?php

declare(strict_types=1);

use App\LinkedSortedList;

test('we cant inserts when duplicates is not allowed', function () {

    /** @var LinkedSortedList $listWithDuplicates */
    $listWithDuplicates = LinkedSortedList::forInts(LinkedSortedList::DUPLICATES_DISALLOW);

    $listWithDuplicates->insert(10);
    $listWithDuplicates->insert(10);
    expect($listWithDuplicates->insert(10))->toBe(false);
});

test('we can remove multiple elements when we have lists with duplicates', function () {

    /** @var LinkedSortedList $listWithDuplicates */
    $listWithDuplicates = LinkedSortedList::forInts();

    $listWithDuplicates->insert(10);
    $listWithDuplicates->insert(10);
    $listWithDuplicates->insert(10);
    expect($listWithDuplicates->toArray())->toBe([10, 10, 10]);

    $listWithDuplicates->remove(10);
    expect($listWithDuplicates->toArray())->toBe([10, 10]);

    $listWithDuplicates->insert(15);
    $listWithDuplicates->insert(5);

    $listWithDuplicates->removeAll(10);
    expect($listWithDuplicates->toArray())->toBe([5, 15]);
});

test('we can check size and clear whole list', function () {

    /** @var LinkedSortedList $listWithDuplicates */
    $listWithDuplicates = LinkedSortedList::forInts();

    # We cover base policy and valueType

    expect($listWithDuplicates->valueType())->toBe(LinkedSortedList::TYPE_INT);
    expect($listWithDuplicates->duplicatesPolicy())->toBe(LinkedSortedList::DUPLICATES_ALLOW);


    expect($listWithDuplicates->isEmpty())->toBe(true);

    $listWithDuplicates->insert(10);
    $listWithDuplicates->insert(12);
    $listWithDuplicates->insert(14);
    $listWithDuplicates->insert(16);
    $listWithDuplicates->insert(18);

    expect($listWithDuplicates->isEmpty())->toBe(false);

    expect($listWithDuplicates->count())->toBe(5);

    $listWithDuplicates->clear();
    expect($listWithDuplicates->toArray())->toBe([]);
});
