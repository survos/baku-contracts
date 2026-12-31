<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

/** An animated object or camera in a playback pack: `index` is its row in the pack's per-frame tables. */
final readonly class Track
{
    public function __construct(public string $name, public int $index)
    {
    }
}
