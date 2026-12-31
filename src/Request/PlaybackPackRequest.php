<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Request;

use Survos\BakuContracts\Attribute\Command;
use Survos\BakuContracts\Attribute\Wire;
use Symfony\Component\Validator\Constraints as Assert;

/** scene.playback_pack: one self-contained frame range (inclusive, at most 4,096 frames, inside the scene). */
#[Command('scene.playback_pack')]
final readonly class PlaybackPackRequest
{
    public const MAX_FRAMES = 4096;

    public function __construct(
        #[Wire('frame_start')] public ?int $frameStart = null,
        #[Wire('frame_end')] public ?int $frameEnd = null,
        #[Wire('include_skin')] public ?bool $includeSkin = null,
    ) {
    }

    #[Assert\IsTrue(message: 'A playback pack covers frame_start..frame_end, at most 4,096 frames.')]
    public function isRangeValid(): bool
    {
        return null === $this->frameStart || null === $this->frameEnd
            || ($this->frameEnd >= $this->frameStart && $this->frameEnd - $this->frameStart < self::MAX_FRAMES);
    }
}
