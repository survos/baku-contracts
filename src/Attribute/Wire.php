<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Attribute;

/**
 * The JSON key a constructor parameter reads from and writes to, when it isn't the snake_case of its name.
 * $list names the DTO class of each item of a list (cameras, objects, meshes …).
 */
#[\Attribute(\Attribute::TARGET_PARAMETER | \Attribute::TARGET_PROPERTY)]
final readonly class Wire
{
    /** @param class-string|null $list */
    public function __construct(public ?string $name = null, public ?string $list = null)
    {
    }
}
