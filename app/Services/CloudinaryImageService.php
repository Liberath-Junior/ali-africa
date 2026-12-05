<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use RuntimeException;

class CloudinaryImageService
{
    protected Cloudinary $cloudinary;

    public function __construct()
    {
        $url = config('services.cloudinary.url');

        if (empty($url)) {
            throw new RuntimeException(
                'Cloudinary configuration is missing.'
            );
        }

        $this->cloudinary = new Cloudinary($url);
    }

    public function upload(
        string $filePath,
        string $publicId
    ): string {
        if (!file_exists($filePath)) {
            throw new RuntimeException(
                "Image file not found: {$filePath}"
            );
        }

        $result = $this->cloudinary
            ->uploadApi()
            ->upload($filePath, [
                'public_id' => $publicId,
                'overwrite' => true,
                'resource_type' => 'image',
            ]);

        $secureUrl = $result['secure_url'] ?? null;

        if (!$secureUrl) {
            throw new RuntimeException(
                'Cloudinary did not return a secure image URL.'
            );
        }

        return $secureUrl;
    }
}
