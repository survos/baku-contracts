<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/**
 * A camera as a snapshot gives it. The active `camera` of a delta has name, lens, aspect, location and matrix; the
 * snapshot's `cameras` list adds the sensor, clipping and projection. Matrices are 16 column-major floats, Blender
 * coordinates (Z up, metres).
 */
final readonly class Camera
{
    /** @param list<float>|null $matrixWorld @param list<float>|null $location */
    public function __construct(
        public string $name,
        #[Wire('lens_mm')] public ?float $lensMm = null,
        #[Wire('matrix_world')] public ?array $matrixWorld = null,
        public ?float $aspect = null,
        public ?array $location = null,
        #[Wire('sensor_width_mm')] public ?float $sensorWidthMm = null,
        #[Wire('ortho_scale')] public ?float $orthoScale = null,
        #[Wire('is_ortho')] public ?bool $isOrtho = null,
        #[Wire('clip_start')] public ?float $clipStart = null,
        #[Wire('clip_end')] public ?float $clipEnd = null,
        #[Wire('is_active')] public ?bool $isActive = null,
    ) {
    }

    /** Vertical field of view in degrees, from lens and sensor (36 mm when the sensor isn't given) and the aspect. */
    public function fovY(float $aspect = 16 / 9): ?float
    {
        if (null === $this->lensMm || $this->lensMm <= 0) {
            return null;
        }
        $sensor = $this->sensorWidthMm ?? 36.0;

        return rad2deg(2 * atan(($sensor / ($this->aspect ?? $aspect)) / (2 * $this->lensMm)));
    }
}
