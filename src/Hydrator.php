<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Command;
use Survos\BakuContracts\Attribute\Wire;

/**
 * Builds a DTO from Baku's JSON and back, by its constructor: each parameter reads the key its #[Wire] names, else
 * the snake_case of its name (matrixWorld <- matrix_world). A parameter typed as a DTO class is built from its object,
 * #[Wire(list: X::class)] builds a list of X, and a missing key takes the parameter's default. Unknown keys are kept
 * nowhere: Baku adds fields over time, and old clients must ignore them.
 */
final class Hydrator
{
    /** @var array<class-string, list<array{string, string, ?string, ?string, bool, mixed}>> */
    private static array $plans = [];

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public static function hydrate(string $class, array $data): object
    {
        $args = [];
        foreach (self::plan($class) as [$param, $key, $type, $list, $hasDefault, $default]) {
            if (!\array_key_exists($key, $data)) {
                if (!$hasDefault) {
                    throw new \InvalidArgumentException("$class needs \"$key\"");
                }
                $args[$param] = $default;
                continue;
            }
            $v = $data[$key];
            $args[$param] = match (true) {
                null === $v => null,
                null !== $list => array_map(static fn ($item) => \is_array($item) ? self::hydrate($list, $item) : $item, (array) $v),
                null !== $type && \is_array($v) => self::hydrate($type, $v),
                default => $v,
            };
        }

        return new $class(...$args);
    }

    /** The DTO as Baku's JSON: wire keys, nested DTOs as objects, nulls left out. */
    public static function toWire(object $dto): array
    {
        $out = [];
        foreach (self::plan($dto::class) as [$param, $key]) {
            $v = $dto->$param;
            if (null === $v) {
                continue;
            }
            $out[$key] = match (true) {
                \is_object($v) => self::toWire($v),
                \is_array($v) => array_map(static fn ($i) => \is_object($i) ? self::toWire($i) : $i, $v),
                default => $v,
            };
        }

        return $out;
    }

    /** The command a request DTO's #[Command] names. */
    public static function command(object|string $request): string
    {
        $attr = (new \ReflectionClass($request))->getAttributes(Command::class)[0]
            ?? throw new \InvalidArgumentException((\is_object($request) ? $request::class : $request).' has no #[Command]');

        return $attr->newInstance()->name;
    }

    public static function snake(string $name): string
    {
        return strtolower((string) preg_replace('/(?<!^)[A-Z]/', '_$0', $name));
    }

    private static function plan(string $class): array
    {
        if (isset(self::$plans[$class])) {
            return self::$plans[$class];
        }
        $ctor = (new \ReflectionClass($class))->getConstructor();
        $plan = [];
        foreach ($ctor?->getParameters() ?? [] as $p) {
            $wire = ($p->getAttributes(Wire::class)[0] ?? null)?->newInstance();
            $t = $p->getType();
            $type = $t instanceof \ReflectionNamedType && !$t->isBuiltin() ? $t->getName() : null;
            $plan[] = [$p->getName(), $wire?->name ?? self::snake($p->getName()), $type, $wire?->list,
                $p->isDefaultValueAvailable() || $p->allowsNull(), $p->isDefaultValueAvailable() ? $p->getDefaultValue() : null];
        }

        return self::$plans[$class] = $plan;
    }
}
