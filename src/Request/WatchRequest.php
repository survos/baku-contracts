<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Request;

use Survos\BakuContracts\Attribute\Command;
use Survos\BakuContracts\Attribute\Wire;
use Symfony\Component\Validator\Constraints as Assert;

/** session.watch: a full snapshot, then a delta per change, sampled at most every interval. */
#[Command('session.watch')]
final readonly class WatchRequest
{
    public function __construct(
        #[Wire('interval_ms'), Assert\Range(min: 16, max: 60000)] public int $intervalMs = 100,
        public bool $once = false,
    ) {
    }
}
