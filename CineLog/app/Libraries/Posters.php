<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use DomainException;
use RuntimeException;

class Posters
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
            throw new DomainException('Poster harus berupa gambar dengan ukuran maksimal 2 MB.');
        }

        $extension = strtolower($file->getClientExtension());
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;
        $type = self::TYPES[$extension] ?? null;
        $dimensions = @getimagesize($file->getTempName());
        if ($type === null || ! is_array($dimensions) || $type[0] !== $file->getMimeType() || $type[1] !== $dimensions[2]) {
            throw new DomainException('Pilih poster JPG, PNG, atau WebP dengan isi yang sesuai ekstensi.');
        }
        if ($dimensions[0] > 4096 || $dimensions[1] > 4096 || $dimensions[0] * $dimensions[1] > 12_000_000) {
            throw new DomainException('Resolusi poster terlalu besar. Gunakan gambar yang lebih kecil.');
        }

        $data = file_get_contents($file->getTempName(), false, null, 0, self::LIMIT + 1);
        $image = $data === false || strlen($data) > self::LIMIT ? false : @imagecreatefromstring($data);
        if ($image === false) {
            throw new DomainException('Isi gambar poster rusak atau tidak bisa dibaca.');
        }

        $directory = $this->directory();
        if (! is_dir($directory)) {
            @mkdir($directory, 0750, true);
        }
        if (realpath($directory) !== $directory || ! is_writable($directory)) {
            throw new RuntimeException('Direktori poster tidak dapat digunakan.');
        }

        $name = bin2hex(random_bytes(16)) . '.' . $extension;
        $path = $directory . DIRECTORY_SEPARATOR . $name;
        imagesavealpha($image, true);
        $saved = match ($extension) {
            'jpg'  => @imagejpeg($image, $path, 88),
            'png'  => @imagepng($image, $path, 9),
            'webp' => @imagewebp($image, $path, 88),
        };
        $size = $saved ? @filesize($path) : false;
        if (! $size || $size > self::LIMIT) {
            $this->remove($name);
            if ($size > self::LIMIT) {
                throw new DomainException('Poster hasil pemrosesan melebihi 2 MB. Pilih gambar yang lebih kecil.');
            }

            throw new RuntimeException('Poster belum dapat disimpan.');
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
        $file = $this->resolve($name);
        if ($file !== null && ! @unlink($file[0])) {
            log_message('warning', 'CineLog tidak dapat membersihkan salah satu poster lama.');
        }
    }

    private function directory(): string
    {
        return rtrim(WRITEPATH, '\\/') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'posters';
    }
}
