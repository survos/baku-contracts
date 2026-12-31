<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Request;

use Survos\BakuContracts\Attribute\Command;
use Symfony\Component\Validator\Constraints as Assert;

/** scene.preview: a 640×360 PNG of the active camera at the current frame, from the isolated GPU renderer. */
#[Command('scene.preview')]
final readonly class PreviewRequest
{
    public function __construct(#[Assert\Range(min: 1, max: 16)] public int $samples = 4)
    {
    }
}
