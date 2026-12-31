<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Tests;

use PHPUnit\Framework\TestCase;
use Survos\BakuContracts\Hydrator;
use Survos\BakuContracts\Mesh;
use Survos\BakuContracts\PlaybackPack;
use Survos\BakuContracts\Request\PlaybackPackRequest;
use Survos\BakuContracts\Request\PreviewRequest;
use Survos\BakuContracts\Request\ProgramRunRequest;
use Survos\BakuContracts\Request\RenderFrameRequest;
use Survos\BakuContracts\Request\WatchRequest;
use Survos\BakuContracts\SceneDelta;
use Survos\BakuContracts\SessionId;
use Symfony\Component\Validator\Validation;

final class ContractsTest extends TestCase
{
    /** A snapshot shaped like the one Baku 0.7.5 sent for a puppet scene, cut down. */
    private const SNAPSHOT = [
        'schema' => 'baku.scene-delta/1', 'revision' => 1, 'frame' => 24, 'frame_start' => 1, 'frame_end' => 151, 'fps' => 24.0,
        'blend_path' => '/x/stock.blend',
        'camera' => ['aspect' => 1.7777777910232544, 'lens_mm' => 40.0, 'location' => [0.0, -2.955, 1.2655], 'name' => 'purse',
            'matrix_world' => [1, 0, 0, 0, 0, 0.0169, 0.9999, 0, 0, -0.9999, 0.0169, 0, 0, -2.955, 1.2655, 1]],
        'cameras' => [['name' => 'purse', 'lens_mm' => 40.0, 'sensor_width_mm' => 36.0, 'is_active' => true, 'is_ortho' => false, 'clip_start' => 0.1, 'clip_end' => 100.0, 'ortho_scale' => 6.0, 'matrix_world' => []]],
        'objects' => [['name' => 'ANTIPHOLUS.torso', 'visible' => true, 'mesh_hash' => 'ab12', 'material_rgba' => [0.8, 0.2, 0.2, 1.0], 'poly_count' => 96,
            'matrix_world' => [1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 1, 0, 0.5, 0.25, 1.0, 1], 'object_type' => 'MESH', 'parent' => 'ANTIPHOLUS', 'collections' => ['cast']]],
        'removed' => [],
        'meshes' => [['mesh_hash' => 'ab12', 'bytes' => 1024]],
        'outliner' => [['name' => 'ANTIPHOLUS', 'object_type' => 'ARMATURE', 'parent' => null, 'collections' => ['cast']]],
        'a_field_from_a_newer_baku' => 1,
    ];

    public function testSnapshotHydratesWithNestedDtosAndIgnoresUnknownFields(): void
    {
        $d = SceneDelta::fromArray(self::SNAPSHOT);
        self::assertSame(24, $d->frame);
        self::assertSame('purse', $d->camera?->name);
        self::assertEqualsWithDelta(40.0, $d->camera->lensMm, 1e-9);
        self::assertSame([0.5, 0.25, 1.0], $d->objects[0]->position());
        self::assertSame('ANTIPHOLUS', $d->objects[0]->parent);
        self::assertSame(1024, $d->meshBytes());
        self::assertSame('ARMATURE', $d->outliner[0]->objectType);
        self::assertTrue($d->cameras[0]->isActive);
        self::assertEqualsWithDelta(28.41, $d->cameras[0]->fovY(), 0.01); // 40 mm on a 36 mm sensor at 16:9
    }

    public function testADeltaLeavesUnsentFieldsNullAndRoundTrips(): void
    {
        $d = SceneDelta::fromArray(['revision' => 2, 'frame' => 30, 'objects' => [['name' => 'A', 'matrix_world' => array_fill(0, 16, 0.0)]]]);
        self::assertNull($d->camera);
        self::assertNull($d->objects[0]->meshHash);
        self::assertNull($d->cameras);
        self::assertSame(['revision' => 2, 'frame' => 30, 'objects' => [['name' => 'A', 'matrix_world' => array_fill(0, 16, 0.0)]], 'removed' => [], 'meshes' => []],
            Hydrator::toWire($d));
    }

    public function testRequestsSerializeToTheirCommandAndWireNames(): void
    {
        self::assertSame('session.watch', Hydrator::command(new WatchRequest()));
        self::assertSame(['interval_ms' => 40, 'once' => true], Hydrator::toWire(new WatchRequest(40, true)));
        self::assertSame(['frame_start' => 1, 'frame_end' => 48], Hydrator::toWire(new PlaybackPackRequest(1, 48)));
        self::assertSame(['frame' => 4, 'path' => '/x/a.png', 'preset' => 'workbench', 'file_format' => 'PNG', 'attach' => 'none'],
            Hydrator::toWire(new RenderFrameRequest(frame: 4, path: '/x/a.png', preset: 'workbench', fileFormat: 'PNG')));
    }

    public function testAssertAttributesValidateRequests(): void
    {
        $v = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        self::assertCount(0, $v->validate(new WatchRequest(40)));
        self::assertCount(1, $v->validate(new WatchRequest(5)));
        self::assertCount(1, $v->validate(new PreviewRequest(32)));
        self::assertCount(1, $v->validate(new PlaybackPackRequest(1, 5000)));
        self::assertCount(0, $v->validate(new PlaybackPackRequest(1, 4096)));
        $bad = $v->validate(new RenderFrameRequest(path: 'stills/a.png', preset: 'fancy', width: 2));
        self::assertCount(3, $bad);
    }

    public function testProgramRunRequest(): void
    {
        $r = (new ProgramRunRequest(path: '/w/tumble.blood', includeQa: false))->withArgs(['x' => 1.5, 'loop' => false]);
        self::assertSame('program.run', Hydrator::command($r));
        self::assertSame(['path' => '/w/tumble.blood', 'args' => ['x=1.5', 'loop=false'], 'include_qa' => false], Hydrator::toWire($r));

        $v = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        self::assertCount(0, $v->validate($r));
        self::assertCount(1, $v->validate(new ProgramRunRequest()));
        self::assertCount(1, $v->validate(new ProgramRunRequest(code: 'a', plugin: '/c/p.dylib')));
        self::assertCount(4, $v->validate(new ProgramRunRequest(code: 'a', args: ['=x'], render: 'out.png', size: '1280', views: 'spin')));
    }

    public function testSessionIds(): void
    {
        self::assertTrue(SessionId::isValid('stills-75a5ac14851dbba38fdba981'));
        self::assertFalse(SessionId::isValid('../etc/passwd'));
        self::assertFalse(SessionId::isValid(str_repeat('a', 65)));
        self::assertSame(64, strlen(SessionId::for('stills', str_repeat('a', 80))));
        self::assertTrue(SessionId::isValid(SessionId::for('stills', 'scene 02/b')));
    }

    public function testMeshDecodesAndRejectsBadBuffers(): void
    {
        $bytes = pack('VV', 3, 1).pack('g9', 0, 0, 0, 1, 0, 0, 0, 1, 0).pack('g9', 0, 0, 1, 0, 0, 1, 0, 0, 1).pack('V3', 0, 1, 2).pack('C', 0b111);
        $m = Mesh::decode($bytes);
        self::assertSame([3, 1], [$m->vertices, $m->triangles]);
        self::assertSame([0, 1, 2], $m->indices);
        self::assertSame(1.0, $m->positions[3]);
        self::assertSame([7], $m->edges);

        $this->expectException(\InvalidArgumentException::class);
        Mesh::decode(substr($bytes, 0, -1));
    }

    public function testPlaybackPackReadsATransform(): void
    {
        $pack = PlaybackPack::fromArray(['frame_start' => 1, 'frame_end' => 2, 'frame_count' => 2, 'binary_bytes' => 128,
            'offsets' => ['transforms' => 0], 'animated_objects' => [['name' => 'A', 'index' => 0]]]);
        $bin = pack('g16', ...array_fill(0, 16, 0.0)).pack('g16', 1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 1, 0, 2, 3, 4, 1);
        self::assertSame([2.0, 3.0, 4.0], \array_slice($pack->transform($bin, 1, 0), 12, 3));
        self::assertSame('A', $pack->animatedObjects[0]->name);
    }
}
