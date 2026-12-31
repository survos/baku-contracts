<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/** What render.frame answers: the absolute path of the written image and its size. */
final readonly class RenderResult
{
    public function __construct(
        public string $path,
        public ?int $frame = null,
        public ?int $width = null,
        public ?int $height = null,
        public ?int $bytes = null,
        public ?string $camera = null,
        public ?string $device = null,
        #[Wire('render_ms')] public ?float $renderMs = null,
        public ?int $samples = null,
    ) {
    }

    public static function fromArray(array $result): self
    {
        return Hydrator::hydrate(self::class, $result);
    }
}
