<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

/**
 * An image data block. $source is FILE, SEQUENCE, MOVIE, GENERATED, VIEWER or TILED. A packed image carries its pixels
 * inside the .blend, so its path doesn't need to exist.
 */
final readonly class Image
{
    public function __construct(
        public string $name,
        public string $path = '',
        public ?string $source = null,
        public bool $packed = false,
        public ?string $resolved = null,
        public ?bool $found = null,
        public ?string $library = null,
    ) {
    }

    /** An image Blender would show pink: from a file, not packed, and known to be missing. */
    public function isMissing(): bool
    {
        return !$this->packed && false === $this->found && \in_array($this->source, [null, 'FILE', 'SEQUENCE', 'MOVIE', 'TILED'], true);
    }
}
