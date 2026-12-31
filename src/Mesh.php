<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

/**
 * One evaluated mesh buffer from session.watch (SESSION-WATCH.md), little endian:
 * u32 V, u32 T, f32[3V] positions, f32[3V] normals, u32[3T] triangle indices, u8[T] original-edge masks.
 */
final readonly class Mesh
{
    /**
     * @param list<float> $positions xyz, object local
     * @param list<float> $normals   xyz per vertex
     * @param list<int>   $indices   three per triangle
     * @param list<int>   $edges     per triangle: bit i marks side i -> (i+1)%3 as an original polygon edge
     */
    public function __construct(public int $vertices, public int $triangles, public array $positions, public array $normals,
        public array $indices, public array $edges)
    {
    }

    public static function decode(string $bytes): self
    {
        if (\strlen($bytes) < 8) {
            throw new \InvalidArgumentException('mesh buffer shorter than its header');
        }
        ['v' => $v, 't' => $t] = unpack('Vv/Vt', $bytes);
        if (\strlen($bytes) !== 8 + 24 * $v + 13 * $t) {
            throw new \InvalidArgumentException(sprintf('mesh buffer is %d bytes, not 8 + 24×%d + 13×%d', \strlen($bytes), $v, $t));
        }
        $floats = static fn (int $at, int $n): array => 0 === $n ? [] : array_values(unpack("g$n", $bytes, $at));
        $indices = 0 === $t ? [] : array_values(unpack('V'.(3 * $t), $bytes, 8 + 24 * $v));
        foreach ($indices as $i) {
            if ($i >= $v) {
                throw new \InvalidArgumentException("triangle index $i out of range for $v vertices");
            }
        }

        return new self($v, $t, $floats(8, 3 * $v), $floats(8 + 12 * $v, 3 * $v), $indices,
            0 === $t ? [] : array_values(unpack("C$t", $bytes, 8 + 24 * $v + 12 * $t)));
    }
}
