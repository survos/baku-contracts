<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

use Survos\BakuContracts\Attribute\Wire;

/**
 * A scene's settings and its top collection. $collection is the scene's own (master) collection: its objects and
 * child collections are what the scene shows.
 */
final readonly class SceneEntry
{
    public function __construct(
        public string $name,
        #[Wire('frame_start')] public ?int $frameStart = null,
        #[Wire('frame_end')] public ?int $frameEnd = null,
        public ?float $fps = null,
        public ?int $width = null,
        public ?int $height = null,
        public ?string $camera = null,
        public ?string $world = null,
        public ?string $engine = null,
        public ?Collection $collection = null,
    ) {
    }
}
