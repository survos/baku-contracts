<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Request;

use Survos\BakuContracts\Attribute\Command;
use Survos\BakuContracts\Attribute\Wire;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * program.run (Baku dev, Blood 0.0.26): compile a Blood program and run it in place on the warm session, changing the
 * live scene. The program defines `pub fn run(s: baku.Scene) needs { baku.Baku } fails { baku.BaError }`.
 *
 * Give exactly one of $code (source), $path (a .blood file) or $plugin (a compiled plugin inside the session's trusted
 * <runtime>/blood-cache). The session compiles code and path itself and caches the plugin by source hash, so the
 * same source with different $args runs without recompiling (1.6 s first, under 1 ms after on Tumble).
 *
 * $args are key=value strings the program reads with baku.arg_str, arg_f32, arg_u32, arg_i32 and arg_bool. Build
 * them from a map with withArgs(). Baku 0.7.5 has no program.run; it runs JavaScript through script.run instead.
 */
#[Command('program.run')]
final readonly class ProgramRunRequest
{
    public const VIEWS = ['four_angles', 'six_angles', 'turntable', 'orbit', 'ortho3'];
    public const DEVICES = ['GPU', 'CPU', 'OPTIX', 'METAL', 'AUTO'];

    /**
     * @param list<string>|null         $inputs     .blend, .glb or .gltf files imported before the program runs
     * @param list<string>|null         $args       key=value arguments
     * @param array<string, mixed>|null $postRender Baku's structured post-render options
     */
    public function __construct(
        #[Assert\Length(min: 1)] public ?string $code = null,
        #[Assert\Length(min: 1)] public ?string $path = null,
        #[Assert\Length(min: 1)] public ?string $plugin = null,
        public ?string $cwd = null,
        public ?string $root = null,
        #[Assert\All([new Assert\Regex(pattern: '/\.(blend|glb|gltf)$/i', message: 'program.run imports .blend, .glb or .gltf inputs.')])]
        public ?array $inputs = null,
        #[Assert\All([new Assert\Regex(pattern: '/^[A-Za-z_][A-Za-z0-9_.-]*=/', message: 'A program argument is key=value.')])]
        public ?array $args = null,
        public ?bool $denoise = null,
        #[Wire('include_qa')] public ?bool $includeQa = null,
        #[Assert\Regex(pattern: '#^/.*\.png$#i', message: 'program.run renders to an absolute .png path.')] public ?string $render = null,
        #[Assert\Choice(choices: self::VIEWS)] public ?string $views = null,
        #[Assert\Regex(pattern: '/^\d+x\d+$/', message: 'size is WxH, such as 1280x720.')] public ?string $size = null,
        #[Assert\Positive] public ?int $spp = null,
        #[Assert\Choice(choices: self::DEVICES)] public ?string $device = null,
        #[Wire('post_render')] public ?array $postRender = null,
    ) {
    }

    #[Assert\IsTrue(message: 'program.run takes exactly one of code, path or plugin.')]
    public function hasOneSource(): bool
    {
        return 1 === (null !== $this->code) + (null !== $this->path) + (null !== $this->plugin);
    }

    /**
     * The same request with $args built from a map: ['x' => 1.5, 'loop' => true] becomes ['x=1.5', 'loop=true'].
     *
     * @param array<string, scalar> $args
     */
    public function withArgs(array $args): self
    {
        $wire = [];
        foreach ($args as $k => $v) {
            $wire[] = $k.'='.(\is_bool($v) ? ($v ? 'true' : 'false') : (string) $v);
        }

        return new self($this->code, $this->path, $this->plugin, $this->cwd, $this->root, $this->inputs, $wire,
            $this->denoise, $this->includeQa, $this->render, $this->views, $this->size, $this->spp, $this->device, $this->postRender);
    }
}
