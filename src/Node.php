<?php

declare(strict_types=1);

namespace App;

/**
 * Internal node for handline value and reference to next node.
 * @internal
 */
final class Node
{
    public int|string $value;
    public ?Node $next;

    public function __construct(int|string $value, ?self $next)
    {
        $this->value = $value;
        $this->next = $next;
    }
}
