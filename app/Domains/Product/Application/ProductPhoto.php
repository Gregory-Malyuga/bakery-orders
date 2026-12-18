<?php

namespace Domains\Product\Application;

use Illuminate\Validation\ValidationException;

final class ProductPhoto
{
    public function optimize(string $path): string
    {
        $size = @getimagesize($path);
        if (! $size || ! in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
            || $size[0] * $size[1] > 20000000 || max($size[0], $size[1]) > 10000) {
            throw ValidationException::withMessages([
                'photo' => 'Нужно фото до 20 мегапикселей и до 10 000 пикселей по каждой стороне.',
            ]);
        }
        if (! function_exists('imagecreatefromstring')) {
            throw ValidationException::withMessages(['photo' => 'Обработка фотографий временно недоступна.']);
        }
        $source = @imagecreatefromstring((string) file_get_contents($path));
        if (! $source) {
            throw ValidationException::withMessages(['photo' => 'Не удалось прочитать фото. Выберите другой файл.']);
        }

        $scale = min(1, 960 / max($size[0], $size[1]));
        $width = max(1, (int) round($size[0] * $scale));
        $height = max(1, (int) round($size[1] * $scale));
        $image = imagecreatetruecolor($width, $height);
        imagefill($image, 0, 0, 0xFFFFFF);
        imagecopyresampled($image, $source, 0, 0, 0, 0, $width, $height, $size[0], $size[1]);
        unset($source);
        if ($size[2] === IMAGETYPE_JPEG) {
            $exif = @exif_read_data($path);
            $orientation = is_array($exif) && is_numeric($exif['Orientation'] ?? null)
                ? (int) $exif['Orientation'] : 1;
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($image, IMG_FLIP_HORIZONTAL);
            }
            $angle = match ($orientation) {
                3, 4 => 180,
                5, 8 => 90,
                6, 7 => -90,
                default => 0,
            };
            if ($angle !== 0) {
                $image = imagerotate($image, $angle, 0);
            }
        }

        ob_start();
        try {
            imagejpeg($image, null, 83);
            $jpeg = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        if (! $jpeg) {
            throw ValidationException::withMessages(['photo' => 'Не удалось подготовить фотографию.']);
        }

        return $jpeg;
    }
}
