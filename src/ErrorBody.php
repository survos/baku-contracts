<?php

declare(strict_types=1);

namespace Survos\BakuContracts;

use Survos\BakuContracts\Attribute\Wire;

/** A command's `error`: a stable code (VALIDATION_ERROR, UNKNOWN_COMMAND …), a message, and how to fix it. */
final readonly class ErrorBody
{
    public function __construct(
        public string $code,
        public string $message,
        #[Wire('fix_hint')] public ?string $fixHint = null,
        public ?bool $retryable = null,
        public ?array $details = null,
    ) {
    }
}
