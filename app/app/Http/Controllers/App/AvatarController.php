<?php

namespace App\Http\Controllers\App;

use App\Enums\ImageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\AvatarRequest;
use App\Models\Image;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Imagick;
use Throwable;

class AvatarController extends Controller
{
    public function show(Request $request)
    {
        $image = $request->user()->avatarImage;

        abort_unless($image && Storage::disk('local')->exists($image->processed_path), 404);

        return Storage::disk('local')->response(
            $image->processed_path,
            headers: ['Cache-Control' => 'no-store']
        );
    }

    public function store(AvatarRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $upload = $validated['image'];
        $metadata = array_map('intval', $validated['metadata']);
        $originalPath = null;
        $processedPath = null;

        try {
            if (!extension_loaded('imagick')) {
                throw ValidationException::withMessages(
                    ['image' => 'O processamento de imagens não está disponível.']
                );
            }

            $source = new Imagick($upload->getRealPath());
            $source->setIteratorIndex(0);
            $source->autoOrient();
            $width = $source->getImageWidth();
            $height = $source->getImageHeight();

            if ($metadata['original_width'] !== $width || $metadata['original_height'] !== $height) {
                throw ValidationException::withMessages(
                    ['metadata' => 'As dimensões enviadas não correspondem à imagem.']
                );
            } elseif (
                $metadata['crop_x'] + $metadata['crop_width'] > $width
                || $metadata['crop_y'] + $metadata['crop_height'] > $height
            ) {
                throw ValidationException::withMessages(
                    ['metadata' => 'A seleção do recorte ultrapassa os limites da imagem.']
                );
            }

            $uuid = (string) Str::uuid();
            $extension = match ($upload->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $originalPath = "images/originals/{$uuid}.{$extension}";
            $processedPath = "images/processed/{$uuid}.webp";

            if (!Storage::disk('local')->put($originalPath, file_get_contents($upload->getRealPath()))) {
                throw new \RuntimeException('Unable to store original image.');
            }

            $source->cropImage(
                $metadata['crop_width'],
                $metadata['crop_height'],
                $metadata['crop_x'],
                $metadata['crop_y']
            );
            $source->setImagePage(0, 0, 0, 0);
            $source->thumbnailImage(400, 400, true, true);
            $canvas = new Imagick();
            $canvas->newImage(400, 400, 'white', 'webp');
            $canvas->compositeImage(
                $source,
                Imagick::COMPOSITE_DEFAULT,
                intdiv(400 - $source->getImageWidth(), 2),
                intdiv(400 - $source->getImageHeight(), 2)
            );
            $canvas->setImageFormat('webp');
            $canvas->setImageCompressionQuality(85);

            if (!Storage::disk('local')->put($processedPath, $canvas->getImageBlob())) {
                throw new \RuntimeException('Unable to store processed image.');
            }

            $source->clear();
            $canvas->clear();
            $previousImage = $request->user()->avatarImage;
            $image = Image::create([
                'original_path' => $originalPath,
                'processed_path' => $processedPath,
                'type' => ImageType::Avatar,
                'metadata' => $metadata,
            ]);
            $request->user()->avatarImage()->associate($image);
            $request->user()->save();

            if ($previousImage) {
                Storage::disk('local')->delete([
                    $previousImage->original_path,
                    $previousImage->processed_path,
                ]);
                $previousImage->delete();
            }

            return response()->json(['url' => route('app.avatar.show'), 'image_id' => $image->id]);
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            if ($originalPath) {
                Storage::disk('local')->delete($originalPath);
            }

            if ($processedPath) {
                Storage::disk('local')->delete($processedPath);
            }

            report($exception);

            return $this->generalError('Não foi possível processar a imagem enviada.');
        }
    }
}
