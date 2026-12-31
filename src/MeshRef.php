<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/** A mesh buffer that follows a watch frame: `bytes` raw bytes, keyed by the BLAKE3 hash of the whole payload. */
final readonly class MeshRef
{
    public function __construct(#[Wire('mesh_hash')] public string $hash, public int $bytes)
    {
    }
}
