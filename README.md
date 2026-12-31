# survos/baku-contracts

Framework-free DTOs for the objects [Baku](https://github.com/anomalyco/baku) sessions send and take: the scene a
`session.watch` streams, its objects, cameras and mesh buffers, playback packs, sessions, render results, errors,
and the requests that produce them. Use them to type a viewer, a relay or an agent tool without depending on a
client.

| Class | Wire |
|---|---|
| `SceneDelta`, `SceneObject`, `Camera`, `OutlinerEntry`, `MeshRef` | `baku.scene-delta/1` (snapshot and deltas) |
| `Mesh` | the raw mesh buffer that follows a watch frame (`Mesh::decode()`) |
| `PlaybackPack`, `Track`, `Armature` | `baku.playback-pack/1` header, plus `transform()` to read the binary |
| `Inventory\Inventory` with `Datablock`, `Library`, `Image`, `Collection`, `ObjectEntry`, `SceneEntry`, `Provenance`, `IdCode` | what a Blender project holds, read from a .blend by survos/blend or from a session by survos/baku, plus where the file came from |
| `SessionEntry`, `RenderResult`, `ProgramResult`, `ErrorBody` | `session.list` rows, `render.frame` and `program.run` results, command errors |
| `Request\WatchRequest`, `SetFrameRequest`, `PreviewRequest`, `PlaybackPackRequest`, `RenderFrameRequest`, `ProgramRunRequest` | command parameters, each naming its command with `#[Command]` |
| `SessionId` | session names: 1–64 of `[A-Za-z0-9._-]` |

## Attributes

- `#[Wire('matrix_world')]` names a parameter's JSON key when it isn't the snake_case of its name, and
  `#[Wire(list: Camera::class)]` types a list. `Hydrator::hydrate(SceneDelta::class, $frame)` and
  `Hydrator::toWire($dto)` use them, so one hydrator builds every DTO. Unknown keys are ignored (Baku adds fields
  over time), and a missing optional key stays null: in a delta, null means "not sent, keep the old value".
- `#[Command('render.frame')]` names the command a request DTO sends: `$socket->send($session, $request)`.
- The request DTOs carry Symfony Validator constraints (`#[Assert\Range]`, `#[Assert\Choice]`, an absolute-path
  `#[Assert\Regex]`, a frame-range `#[Assert\IsTrue]`). `symfony/validator` is only suggested: PHP resolves an
  attribute class only when it's read, so the package works without it, and an app that has it gets the checks.

```php
$v = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
count($v->validate(new RenderFrameRequest(path: 'stills/a.png')));   // 1: render.frame needs an absolute path
```
