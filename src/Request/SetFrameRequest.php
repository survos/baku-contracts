<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Request;

use Survos\BakuContracts\Attribute\Command;

/** scene.set_frame: evaluate the scene at a frame and wake every watcher. Needs control (local, or a control peer). */
#[Command('scene.set_frame')]
final readonly class SetFrameRequest
{
    public function __construct(public int $frame)
    {
    }
}
