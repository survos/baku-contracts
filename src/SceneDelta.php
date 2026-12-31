<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/**
 * One session.watch frame (`baku.scene-delta/1`). The first is a full snapshot; later ones patch it. `revision` counts
 * this subscription's deltas from 1. A null field was not sent and keeps its previous value, except `camera` in a
 * frame that sends `"camera": null`, which clears it (hasCamera tells them apart).
 */
final readonly class SceneDelta
{
    public const SCHEMA = 'baku.scene-delta/1';

    /**
     * @param list<SceneObject>        $objects
     * @param list<string>             $removed
     * @param list<MeshRef>            $meshes
     * @param list<Camera>|null        $cameras
     * @param list<OutlinerEntry>|null $outliner
     */
    public function __construct(
        public int $revision,
        public ?string $schema = null,
        public ?int $frame = null,
        #[Wire('blend_path')] public ?string $blendPath = null,
        public ?Camera $camera = null,
        #[Wire(list: SceneObject::class)] public array $objects = [],
        public array $removed = [],
        #[Wire(list: MeshRef::class)] public array $meshes = [],
        #[Wire(list: Camera::class)] public ?array $cameras = null,
        #[Wire(list: OutlinerEntry::class)] public ?array $outliner = null,
        #[Wire('frame_start')] public ?int $frameStart = null,
        #[Wire('frame_end')] public ?int $frameEnd = null,
        public ?float $fps = null,
    ) {
    }

    public static function fromArray(array $frame): self
    {
        return Hydrator::hydrate(self::class, $frame);
    }

    /** Raw bytes that follow this frame on the wire, in order. */
    public function meshBytes(): int
    {
        return array_sum(array_map(static fn (MeshRef $m): int => $m->bytes, $this->meshes));
    }
}
