<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/**
 * What program.run answers: whether the program ran, the compile cache, timings, what it printed, and any previews it
 * rendered (absolute PNG paths). $qa is Baku's scene QA summary, kept as it comes.
 */
final readonly class ProgramResult
{
    /**
     * @param list<string>              $previews
     * @param array<string, mixed>|null $artifacts
     */
    public function __construct(
        public bool $ok,
        public ?string $backend = null,
        #[Wire('cache_hit')] public ?bool $cacheHit = null,
        #[Wire('compile_ms')] public ?float $compileMs = null,
        #[Wire('dlopen_exec_ms')] public ?float $execMs = null,
        #[Wire('render_ms')] public ?float $renderMs = null,
        public ?string $stdout = null,
        public array $previews = [],
        public ?array $artifacts = null,
        public mixed $qa = null,
    ) {
    }

    public static function fromArray(array $result): self
    {
        return Hydrator::hydrate(self::class, $result);
    }
}
