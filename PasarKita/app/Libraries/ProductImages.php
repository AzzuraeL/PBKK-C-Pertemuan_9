<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use DomainException;
use RuntimeException;

final class ProductImages
{
    private const LIMIT = 2 * 1024 * 1024;
    private const TYPES = [
        'jpg'  => ['image/jpeg', IMAGETYPE_JPEG],
        'png'  => ['image/png', IMAGETYPE_PNG],
        'webp' => ['image/webp', IMAGETYPE_WEBP],
    ];

    public function store(?UploadedFile $file): ?string
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! $file->isValid() || $file->hasMoved() || $file->getSize() > self::LIMIT) {
            throw new DomainException('Gambar produk harus berukuran maksimal 2 MB.');
        }

        $extension = strtolower($file->getClientExtension());
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;
        $type = self::TYPES[$extension] ?? null;
        $dimensions = @getimagesize($file->getTempName());
        if ($type === null || ! is_array($dimensions) || $type[0] !== $file->getMimeType() || $type[1] !== $dimensions[2]) {
            throw new DomainException('Gunakan file gambar JPG, PNG, atau WebP yang valid.');
        }

        $data = file_get_contents($file->getTempName(), false, null, 0, self::LIMIT + 1);
        $image = $data === false || strlen($data) > self::LIMIT ? false : @imagecreatefromstring($data);
        if ($image === false) {
            throw new DomainException('Isi gambar produk tidak dapat dibaca.');
        }

        $dir = $this->directory();
        if (! is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        if (realpath($dir) !== $dir || ! is_writable($dir)) {
            throw new RuntimeException('Direktori unggahan produk tidak dapat ditulis.');
        }

        $name = bin2hex(random_bytes(16)) . '.' . $extension;
        $path = $dir . DIRECTORY_SEPARATOR . $name;
        imagesavealpha($image, true);
        $saved = match ($extension) {
            'jpg'  => @imagejpeg($image, $path, 88),
            'png'  => @imagepng($image, $path, 9),
            'webp' => @imagewebp($image, $path, 88),
        };
        if (! $saved || (@filesize($path) ?: 0) > self::LIMIT) {
            $this->remove($name);
            throw new DomainException('Gambar produk gagal diproses atau melebihi 2 MB.');
        }

        return $name;
    }

    public function resolve(?string $name): ?array
    {
        if ($name === null || preg_match('/\A[0-9a-f]{32}\.(jpg|png|webp)\z/', $name, $match) !== 1) {
            return null;
        }
        $path = $this->directory() . DIRECTORY_SEPARATOR . $name;
        if (realpath($path) !== $path || ! is_file($path)) {
            return null;
        }

        return [$path, self::TYPES[$match[1]][0]];
    }

    public function remove(?string $name): void
    {
        $resolved = $this->resolve($name);
        if ($resolved !== null) {
            @unlink($resolved[0]);
        }
    }

    private function directory(): string
    {
        return rtrim(WRITEPATH, '\\/') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'products';
    }
}
