<?php

declare(strict_types=1);

use App\LinkedSortedList;

test('we can get array of value elements', function () {
    $list = LinkedSortedList::forInts();
    expect($list->toArray())->toBe([]);
});

test('we can get json of our array', function () {
    $list = LinkedSortedList::forInts();
    expect($list->jsonSerialize())->toBe(json_encode([], JSON_THROW_ON_ERROR));
});

test('we can get iterator and first element of our list', function () {
    $list = LinkedSortedList::forInts();
    $list->insert(13);
    expect($list->first())->toBe(13);

    $list->insert(10);
    expect($list->first())->toBe(10);

    $list->insert(5);
    $collected = [];
    foreach ($list->getIterator() as $v) {
        $collected[] = $v;
    }

    expect($collected)->toBe([5, 10, 13]);

    $list = LinkedSortedList::forStrings();
    $list->first();
})->throws(RuntimeException::class, "List is empty");

test('we can get last element of our list', function () {
    $list = LinkedSortedList::forInts();
    $list->insert(13);
    $list->insert(10);
    expect($list->last())->toBe(13);

    $list = LinkedSortedList::forInts();
    $list->last();
})->throws(RuntimeException::class, "List is empty");

test('we can remove single elements', function () {
    $list = LinkedSortedList::forInts(LinkedSortedList::DUPLICATES_DISALLOW);

    # check if we can remove on empty list
    expect($list->remove(1))->toBe(false);
    $list->insert(50);
    expect($list->remove(50))->toBe(true);

    $list->insert(12);
    expect($list->remove(10))->toBe(false);
    $list->insert(13);
    $list->insert(10);

    $ifRemoved = $list->remove(10);
    expect($list->toArray())->toBe([12, 13]);
    expect($ifRemoved)->toBe(true);

    $ifRemovedAgain = $list->remove(10);
    expect($ifRemovedAgain)->toBe(false);
    expect($list->remove(13))->toBe(true);

    # we try to remove non-existing element with early exit hit
    $list->insert(100);
    $list->insert(115);
    expect($list->remove(110))->toBe(false);

    # we try to remove bigger element what we have is array
    $list->insert(120);
    expect($list->remove(150))->toBe(false);
});

test('we can check if element exists', function () {

    /** @var LinkedSortedList $list */
    $list = LinkedSortedList::forInts(LinkedSortedList::DUPLICATES_DISALLOW);
    expect($list->contains(10))->toBe(false);

    $list->insert(10);
    expect($list->contains(10))->toBe(true);

    # Check early exit hit
    $list->insert(20);
    expect($list->contains(15))->toBe(false);
});
