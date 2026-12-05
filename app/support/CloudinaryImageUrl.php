<?php

namespace App\Support;

class CloudinaryImageUrl
{
    public static function transform(
        ?string $url,
        int $width,
        ?int $height = null,
        bool $crop = false
    ): ?string {
        if (!$url) {
            return null;
        }

        // Only transform Cloudinary image URLs.
        if (
            !str_contains($url, 'res.cloudinary.com/') ||
            !str_contains($url, '/image/upload/')
        ) {
            return $url;
        }

        $marker = '/image/upload/';
        $position = strpos($url, $marker);

        if ($position === false) {
            return $url;
        }

        $pathAfterUpload = substr($url, $position + strlen($marker));

        // Avoid inserting transformations into an already transformed URL.
        if (!preg_match('#^v\d+/#', $pathAfterUpload)) {
            return $url;
        }

        $transformation = "f_auto,q_auto,w_{$width}";

        if ($height !== null) {
            $transformation .= ",h_{$height}";
            $transformation .= $crop ? ',c_fill' : ',c_limit';
        } else {
            $transformation .= ',c_limit';
        }

        return substr($url, 0, $position + strlen($marker))
            . $transformation . '/'
            . $pathAfterUpload;
    }
}
