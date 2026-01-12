<?php

declare(strict_types=1);

use App\LinkedSortedList;

test('it throws exception when mixing strings and int types', function () {
    $list = LinkedSortedList::forStrings();
    $list->insert(10);
    $list->insert('string');
})->throws(InvalidArgumentException::class, "This list holds only string values.");

test('it throws exception when mixing int and string types', function () {
    $list = LinkedSortedList::forInts();
    $list->insert('string');
    $list->insert(10);
})->throws(InvalidArgumentException::class, "This list holds only int values.");

test('it can add integers and keep them sorted', function () {
    $list = LinkedSortedList::forInts();
    $list->insert(10);
    $list->insert(5);
    $list->insert(7);

    expect($list->toArray())->toBe([5, 7, 10]);
});

test('it cant add non defined policy', function () {
    LinkedSortedList::forInts("TestPolicy2");
})->throws(InvalidArgumentException::class, "Unsupported duplicates policy: TestPolicy");
