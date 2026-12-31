<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/** An armature in a playback pack: its deform bones in palette order. */
final readonly class Armature
{
    /** @param list<string> $boneNames */
    public function __construct(
        public string $name,
        #[Wire('bone_count')] public int $boneCount,
        #[Wire('bone_names')] public array $boneNames = [],
    ) {
    }
}
