<?php

namespace Domains\Product\Presentation\Http\Controllers;

use Domains\Product\Application\ProductPhoto;
use Domains\Product\Application\Repositories\ProductRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;

readonly class NoveltyController
{
    public function __construct(private ProductRepositoryInterface $products) {}

    public function save(Request $request, int $product, ProductPhoto $processor): RedirectResponse
    {
        /** @var array{description?:string|null,photo?:UploadedFile|null} $data */
        $data = $request->validate([
            'published' => ['required', 'boolean'],
            'description' => ['nullable', 'string', 'max:10000'],
            'remove' => ['sometimes', 'boolean'],
            'photo' => ['bail', 'nullable', 'file', 'max:10240', 'mimetypes:image/jpeg,image/png,image/webp',
                'prohibited_if:remove,1'],
        ], [
            'photo.uploaded' => 'Ошибка загрузки. Выберите фото размером до 10 МБ.',
            'photo.max' => 'Размер фото не должен превышать 10 МБ.',
            'photo.mimetypes' => 'Выберите изображение JPEG, PNG или WebP.',
            'photo.prohibited_if' => 'Для замены снимите отметку «Удалить фото».',
            'description.max' => 'Сократите описание до 10 000 символов.',
        ]);

        $jpeg = isset($data['photo']) ? $processor->optimize($data['photo']->getPathname()) : null;
        $this->products->saveNovelty(
            $product,
            $request->boolean('published'),
            $data['description'] ?? null,
            $jpeg,
            $request->boolean('remove'),
        );

        return redirect()->route('bakery.product', $product)->with('success', 'Карточка новинки сохранена.');
    }

    public function photo(int $product): Response
    {
        $jpeg = $this->products->photo($product);
        abort_if($jpeg === null, 404);

        return response($jpeg, 200, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, no-store']);
    }
}
