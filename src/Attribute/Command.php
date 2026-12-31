<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Attribute;

/** The Baku command a request DTO sends, such as `session.watch` or `render.frame`. */
#[\Attribute(\Attribute::TARGET_CLASS)]
final readonly class Command
{
    public function __construct(public string $name)
    {
    }
}
