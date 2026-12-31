<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/**
 * A visible evaluated mesh object. In a delta only `name` is certain: a transform-only change carries just the
 * matrix, and a missing field keeps its previous value (see SceneState in survos/baku).
 */
final readonly class SceneObject
{
    /** @param list<float>|null $matrixWorld @param list<float>|null $materialRgba @param list<string>|null $collections */
    public function __construct(
        public string $name,
        public ?bool $visible = null,
        #[Wire('matrix_world')] public ?array $matrixWorld = null,
        #[Wire('mesh_hash')] public ?string $meshHash = null,
        #[Wire('material_rgba')] public ?array $materialRgba = null,
        #[Wire('poly_count')] public ?int $polyCount = null,
        #[Wire('object_type')] public ?string $objectType = null,
        public ?string $parent = null,
        public ?array $collections = null,
    ) {
    }

    /** @return list<float>|null the world position, from the matrix's translation column */
    public function position(): ?array
    {
        return null === $this->matrixWorld || 16 !== \count($this->matrixWorld) ? null
            : [$this->matrixWorld[12], $this->matrixWorld[13], $this->matrixWorld[14]];
    }
}
