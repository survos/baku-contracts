<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

/**
 * An object as saved: its type (MESH, CAMERA, LIGHT, ARMATURE, EMPTY…), the data block it shows ($data, a key such as
 * "ME:Ball"), its parent and its local transform (Euler rotation in radians). This is the saved state, not the
 * evaluated one: modifiers, constraints, drivers and animation are not applied. Baku's session.watch gives those.
 */
final readonly class ObjectEntry
{
    /**
     * @param list<float>  $location
     * @param list<float>  $rotation
     * @param list<float>  $scale
     * @param list<string> $materials material names on the object's slots
     */
    public function __construct(
        public string $name,
        public string $type,
        public ?string $data = null,
        public ?string $parent = null,
        public array $location = [0.0, 0.0, 0.0],
        public array $rotation = [0.0, 0.0, 0.0],
        public array $scale = [1.0, 1.0, 1.0],
        public array $materials = [],
        public ?string $library = null,
    ) {
    }
}
