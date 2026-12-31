<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/** Any scene object (not only visible meshes): its type, parent and direct collections. */
final readonly class OutlinerEntry
{
    /** @param list<string> $collections */
    public function __construct(
        public string $name,
        #[Wire('object_type')] public string $objectType,
        public ?string $parent = null,
        public array $collections = [],
    ) {
    }
}
