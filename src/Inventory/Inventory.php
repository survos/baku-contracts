<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

use Survos\BakuContracts\Attribute\Wire;
use Survos\BakuContracts\Hydrator;

/**
 * What a Blender project holds, from either source: survos/blend reads it from a .blend file with no Blender, and
 * survos/baku asks a running Baku session for the same shape. A file gives the saved state; a session gives the scene
 * as it is now.
 *
 * $counts has every data block type present with how many there are, local and linked together. $bytes and $sha256
 * describe the file as read (null for a session); $provenance is whatever the caller knows about where it came from,
 * added with withProvenance().
 */
final readonly class Inventory
{
    /**
     * @param array<string, int> $counts
     * @param list<Library>      $libraries
     * @param list<SceneEntry>   $scenes
     * @param list<Collection>   $collections
     * @param list<ObjectEntry>  $objects
     * @param list<Image>        $images
     * @param list<Datablock>    $datablocks  every data block, objects and images included
     */
    public function __construct(
        public string $source,
        #[Wire('blender_version')] public ?string $blenderVersion = null,
        public array $counts = [],
        #[Wire(list: Library::class)] public array $libraries = [],
        #[Wire(list: SceneEntry::class)] public array $scenes = [],
        #[Wire(list: Collection::class)] public array $collections = [],
        #[Wire(list: ObjectEntry::class)] public array $objects = [],
        #[Wire(list: Image::class)] public array $images = [],
        #[Wire(list: Datablock::class)] public array $datablocks = [],
        public ?int $bytes = null,
        public ?string $sha256 = null,
        public ?Provenance $provenance = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return Hydrator::hydrate(self::class, $data);
    }

    public function toArray(): array
    {
        return Hydrator::toWire($this);
    }

    public function withProvenance(Provenance $provenance): self
    {
        return new self($this->source, $this->blenderVersion, $this->counts, $this->libraries, $this->scenes,
            $this->collections, $this->objects, $this->images, $this->datablocks, $this->bytes, $this->sha256, $provenance);
    }

    /** @return list<Datablock> */
    public function ofType(string $type): array
    {
        return array_values(array_filter($this->datablocks, static fn (Datablock $d) => $d->type === $type));
    }

    public function object(string $name): ?ObjectEntry
    {
        foreach ($this->objects as $o) {
            if ($o->name === $name && null === $o->library) {
                return $o;
            }
        }

        return null;
    }

    /** @return list<Image> images Blender would draw pink */
    public function missingImages(): array
    {
        return array_values(array_filter($this->images, static fn (Image $i) => $i->isMissing()));
    }

    /** @return list<Library> */
    public function missingLibraries(): array
    {
        return array_values(array_filter($this->libraries, static fn (Library $l) => false === $l->found));
    }
}
