<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/**
 * The header of a scene.playback_pack (`baku.playback-pack/1`): a frame range sampled in one call. `offsets` gives
 * byte offsets into the binary that follows: transforms f32[F][O][16], visibility u8[F][O], camera_lenses f32[F][C][2],
 * bone_palettes f32[F][B][16], and with skin, skin_joints, skin_weights, rest_positions, rest_normals. Match
 * `sceneRevision` against the snapshot's; a change makes the pack stale.
 */
final readonly class PlaybackPack
{
    public const SCHEMA = 'baku.playback-pack/1';

    /**
     * @param array<string,int> $offsets
     * @param list<Track>       $animatedObjects
     * @param list<Track>       $animatedCameras
     * @param list<Armature>    $armatures
     * @param list<array>       $skinnedMeshes
     */
    public function __construct(
        #[Wire('frame_start')] public int $frameStart,
        #[Wire('frame_end')] public int $frameEnd,
        #[Wire('frame_count')] public int $frameCount,
        #[Wire('binary_bytes')] public int $binaryBytes,
        public ?string $schema = null,
        #[Wire('scene_revision')] public ?int $sceneRevision = null,
        public ?float $fps = null,
        #[Wire('include_skin')] public bool $includeSkin = false,
        public array $offsets = [],
        #[Wire('animated_objects', list: Track::class)] public array $animatedObjects = [],
        #[Wire('animated_cameras', list: Track::class)] public array $animatedCameras = [],
        #[Wire(list: Armature::class)] public array $armatures = [],
        #[Wire('skinned_meshes')] public array $skinnedMeshes = [],
    ) {
    }

    public static function fromArray(array $header): self
    {
        return Hydrator::hydrate(self::class, $header);
    }

    /** @return list<float> the 16 column-major floats of object $row at frame $f (0-based within the pack) */
    public function transform(string $binary, int $f, int $row): array
    {
        $o = \count($this->animatedObjects);
        $at = ($this->offsets['transforms'] ?? 0) + (($f * $o + $row) * 64);

        return array_values(unpack('g16', $binary, $at));
    }
}
