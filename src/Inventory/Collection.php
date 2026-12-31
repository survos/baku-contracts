<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

/** A collection: the objects directly in it and its child collections, by name. */
final readonly class Collection
{
    /**
     * @param list<string> $objects
     * @param list<string> $children
     */
    public function __construct(
        public string $name,
        public array $objects = [],
        public array $children = [],
        public ?string $library = null,
    ) {
    }
}
