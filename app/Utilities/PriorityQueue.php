<?php

namespace App\Utilities;

use Ds\Heap;

/**
 * Drop-in replacement for Ds\PriorityQueue, which was removed in ext-ds 2.0.
 *
 * @template T
 */
class PriorityQueue
{
    private Heap $heap;

    private int $sequence = 0;

    public function __construct()
    {
        $this->heap = new Heap([], fn (array $a, array $b) => [$a[0], $b[1]] <=> [$b[0], $a[1]]);
    }

    /**
     * @param T $value
     */
    public function push(mixed $value, int $priority): void
    {
        $this->heap->push([$priority, $this->sequence++, $value]);
    }

    /**
     * @return T
     */
    public function pop(): mixed
    {
        return $this->heap->pop()[2];
    }

    public function isEmpty(): bool
    {
        return $this->heap->isEmpty();
    }
}
