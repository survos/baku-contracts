<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/** One row of session.list: a running session has a pid and a socket; a parked one has neither until it resumes. */
final readonly class SessionEntry
{
    public function __construct(
        public string $session,
        public string $state,
        public ?int $pid = null,
        #[Wire('started_at')] public ?float $startedAt = null,
        public ?bool $socket = null,
    ) {
    }

    public function isRunning(): bool
    {
        return 'running' === $this->state;
    }
}
