<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

/**
 * A linked .blend. $path is as stored ("//sets/escort/Escort.blend" is relative to this file); $resolved is the
 * absolute path the reader tried and $found whether it exists (null when nobody checked).
 */
final readonly class Library
{
    /** @param list<string> $linked sorted keys ("OB:Bench") of every data block that comes from it */
    public function __construct(
        public string $name,
        public string $path,
        public ?string $resolved = null,
        public ?bool $found = null,
        public array $linked = [],
    ) {
    }
}
