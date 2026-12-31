<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

use Survos\BakuContracts\Attribute\Wire;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Where a file came from, kept beside its inventory, never inside the .blend: .blend files almost never record a
 * license. $license is an SPDX identifier where one exists (CC0-1.0, CC-BY-4.0, CC-BY-SA-4.0, CC-BY-NC-4.0) or the
 * source's own wording. $derivedFrom names what the file was made from, such as a museum object's record URL for a prop
 * modelled from its photographs. $sha256 ties the record to one exact file.
 */
final readonly class Provenance
{
    public function __construct(
        #[Wire('source_url')] #[Assert\Url(requireTld: true)] public ?string $sourceUrl = null,
        #[Assert\Length(min: 1)] public ?string $license = null,
        #[Wire('license_url')] #[Assert\Url(requireTld: true)] public ?string $licenseUrl = null,
        public ?string $author = null,
        public ?string $title = null,
        #[Wire('retrieved_at')] #[Assert\DateTime(format: \DateTimeInterface::ATOM)] public ?string $retrievedAt = null,
        #[Assert\Regex(pattern: '/^[0-9a-f]{64}$/')] public ?string $sha256 = null,
        #[Wire('derived_from')] public ?string $derivedFrom = null,
        public ?string $notes = null,
    ) {
    }

    /** True when the license allows use without attribution or sharing terms: CC0 or public domain. */
    public function isUnrestricted(): bool
    {
        return \in_array(strtoupper((string) $this->license), ['CC0-1.0', 'CC0', 'PUBLIC-DOMAIN', 'PDDL-1.0'], true);
    }
}
