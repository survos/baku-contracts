<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Request;

use Survos\BakuContracts\Attribute\Command;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * render.frame: one still. Overrides (size, samples, engine, camera) are restored after the call. `path` must be
 * absolute: the daemon resolves a relative one against its own directory, not the caller's.
 */
#[Command('render.frame')]
final readonly class RenderFrameRequest
{
    public const PRESETS = ['scene', 'workbench', 'wireframe', 'eevee_fast', 'eevee_full'];

    public function __construct(
        #[Assert\PositiveOrZero] public ?int $frame = null,
        #[Assert\Length(min: 1)] public ?string $camera = null,
        #[Assert\Regex(pattern: '#^/#', message: 'render.frame needs an absolute path.')] public ?string $path = null,
        #[Assert\Choice(choices: self::PRESETS)] public ?string $preset = null,
        #[Assert\Range(min: 4, max: 65536)] public ?int $width = null,
        #[Assert\Range(min: 4, max: 65536)] public ?int $height = null,
        #[Assert\Positive] public ?int $samples = null,
        #[Assert\Choice(choices: ['PNG', 'JPEG', 'OPEN_EXR'])] public ?string $fileFormat = null,
        #[Assert\Choice(choices: ['full', 'small', 'none'])] public string $attach = 'none',
    ) {
    }
}
