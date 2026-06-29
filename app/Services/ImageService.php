<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Exception;
use Illuminate\Http\UploadedFile;
use Cloudinary\Transformation\Resize;

class ImageService
{

    protected Cloudinary $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary(
            config('cloudinary.cloud_url') // from config/cloudinary.php
        );
    }

    /**
     * Upload image to Cloudinary and return public_id & url.
     */
    public function upload(UploadedFile $file, string $folder = 'uploads'): array
    {
        try {
            $upload = $this->cloudinary->uploadApi()->upload(
                $file->getRealPath(),
                ['folder' => $folder]
            );

            return [
                'public_id' => $upload['public_id'] ?? null,
                'url'       => $upload['secure_url'] ?? null,
            ];
        } catch (Exception $e) {
            throw new Exception("Cloudinary upload failed: " . $e->getMessage());
        }
    }

    /**
     * Delete image from Cloudinary using public_id.
     */
    public function delete(string $publicId): bool
    {
        $result = Cloudinary::destroy($publicId);
        return isset($result['result']) && $result['result'] === 'ok';
    }

    /**
     * Generate a transformed image URL.
     *
     * @param string $publicId  The Cloudinary public_id
     * @param int|null $width   Desired width
     * @param int|null $height  Desired height
     * @param string $fit       Crop/resize mode (fill, fit, scale, etc.)
     * @return string
     */
    public function url(string $publicId, ?int $width = null, ?int $height = null, string $fit = 'fill'): string
    {
        $image = $this->cloudinary->image($publicId);

        if ($width || $height) {
            $resize = Resize::fill()->width($width)->height($height);

            if ($fit === 'thumbnail') {
                $resize = Resize::thumbnail()->width($width)->height($height);
            }

            $image = $image->resize($resize);
        }

        return $image->toUrl();
    }
//End
}
