<?php

declare(strict_types=1);

namespace Survos\BakuContracts\Inventory;

/**
 * Blender's data block types three ways: the two-letter code a .blend stores at the front of every ID name ("OB"),
 * the type name Blender's Python API uses ("Object"), and bpy's ID.id_type ("OBJECT"). A file reader starts from the
 * code; a session (through bpy) from id_type. Both end at the same Datablock.
 */
final class IdCode
{
    public const TYPES = [
        'AC' => 'Action', 'AR' => 'Armature', 'BR' => 'Brush', 'CA' => 'Camera', 'CF' => 'CacheFile', 'CU' => 'Curve',
        'CV' => 'Curves', 'GD' => 'GreasePencilLegacy', 'GP' => 'GreasePencil', 'GR' => 'Collection', 'IM' => 'Image',
        'KE' => 'Key', 'LA' => 'Light', 'LI' => 'Library', 'LP' => 'LightProbe', 'LS' => 'FreestyleLineStyle',
        'LT' => 'Lattice', 'MA' => 'Material', 'MB' => 'MetaBall', 'MC' => 'MovieClip', 'ME' => 'Mesh', 'MS' => 'Mask',
        'NT' => 'NodeTree', 'OB' => 'Object', 'PA' => 'ParticleSettings', 'PC' => 'PaintCurve', 'PL' => 'Palette',
        'PT' => 'PointCloud', 'SC' => 'Scene', 'SK' => 'Speaker', 'SO' => 'Sound', 'SR' => 'Screen', 'TE' => 'Texture',
        'TX' => 'Text', 'VF' => 'Font', 'VO' => 'Volume', 'WM' => 'WindowManager', 'WO' => 'World', 'WS' => 'WorkSpace',
    ];

    /** bpy ID.id_type => code */
    public const ID_TYPES = [
        'ACTION' => 'AC', 'ARMATURE' => 'AR', 'BRUSH' => 'BR', 'CAMERA' => 'CA', 'CACHEFILE' => 'CF', 'CURVE' => 'CU',
        'CURVES' => 'CV', 'GREASEPENCIL' => 'GD', 'GREASEPENCIL_V3' => 'GP', 'COLLECTION' => 'GR', 'IMAGE' => 'IM',
        'KEY' => 'KE', 'LIGHT' => 'LA', 'LIBRARY' => 'LI', 'LIGHT_PROBE' => 'LP', 'LINESTYLE' => 'LS',
        'LATTICE' => 'LT', 'MATERIAL' => 'MA', 'META' => 'MB', 'MOVIECLIP' => 'MC', 'MESH' => 'ME', 'MASK' => 'MS',
        'NODETREE' => 'NT', 'OBJECT' => 'OB', 'PARTICLE' => 'PA', 'PAINTCURVE' => 'PC', 'PALETTE' => 'PL',
        'POINTCLOUD' => 'PT', 'SCENE' => 'SC', 'SPEAKER' => 'SK', 'SOUND' => 'SO', 'SCREEN' => 'SR', 'TEXTURE' => 'TE',
        'TEXT' => 'TX', 'FONT' => 'VF', 'VOLUME' => 'VO', 'WINDOWMANAGER' => 'WM', 'WORLD' => 'WO', 'WORKSPACE' => 'WS',
    ];

    /** UI-only types an inventory leaves out unless asked for. */
    public const UI_TYPES = ['Screen', 'WindowManager', 'WorkSpace', 'Brush', 'Palette', 'PaintCurve'];

    public static function type(string $code): string
    {
        return self::TYPES[$code] ?? $code;
    }

    public static function fromIdType(string $idType): string
    {
        return self::ID_TYPES[$idType] ?? substr($idType, 0, 2);
    }

    /**
     * A path as Blender stores it, made absolute: "//textures/a.png" is relative to the .blend's directory, an absolute
     * path stays, Windows separators become "/". Anything else (empty, relative without "//") stays unresolved.
     */
    public static function resolve(string $path, string $blendDir): ?string
    {
        if ('' === $path) {
            return null;
        }
        $path = str_replace('\\', '/', $path);
        if (str_starts_with($path, '//')) {
            return rtrim($blendDir, '/').'/'.substr($path, 2);
        }

        return str_starts_with($path, '/') ? $path : null;
    }
}
