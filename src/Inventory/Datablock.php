<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

/**
 * One Blender data block: its type ("Object", "Mesh", "Material"), its two-letter ID code ("OB"), its name, and the
 * library it is linked from (null when it lives in this file). Names are unique per type within one library. $users
 * comes only from a session: Blender saves every user count as 0.
 */
final readonly class Datablock
{
    public function __construct(
        public string $type,
        public string $code,
        public string $name,
        public ?string $library = null,
        public ?int $users = null,
    ) {
    }

    public function key(): string
    {
        return $this->code.':'.$this->name.(null === $this->library ? '' : ' @ '.$this->library);
    }
}
