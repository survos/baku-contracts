<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

/** Baku session names: 1-64 characters from [A-Za-z0-9._-], starting with a letter or digit. */
final class SessionId
{
    public const PATTERN = '/^[A-Za-z0-9][A-Za-z0-9._-]{0,63}$/D';

    public static function isValid(string $id): bool
    {
        return 1 === preg_match(self::PATTERN, $id);
    }

    /** A valid id from a prefix and any name, such as a scene key. */
    public static function for(string $prefix, string $name): string
    {
        $id = $prefix.'-'.preg_replace('/[^A-Za-z0-9._-]+/', '-', $name);

        return strlen($id) > 64 ? substr($id, 0, 64) : $id;
    }
}
