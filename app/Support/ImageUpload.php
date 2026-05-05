<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUpload
{
    /**
     * Store an image under public/storage/<dir> and compress it to JPEG.
     *
     * - Requires GD; if GD is unavailable, stores the original file as-is.
     * - Returns a relative path like "<dir>/<filename>.jpg" to be used with asset('storage/'.$path).
     */
    public static function storeCompressedPublic(
        UploadedFile $file,
        string $dir,
        int $maxWidth = 1600,
        int $maxHeight = 1600,
        int $targetMaxBytes = 650_000,
        int $startQuality = 78,
        int $minQuality = 50
    ): string {
        $dir = trim($dir, "/\\");
        $destDir = public_path('storage' . DIRECTORY_SEPARATOR . $dir);

        if (!is_dir($destDir)) {
            @mkdir($destDir, 0755, true);
        }

        // If GD is unavailable, store without compression.
        if (!function_exists('imagecreatetruecolor') || !function_exists('imagejpeg')) {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $name = Str::uuid()->toString() . '.' . $ext;
            $file->move($destDir, $name);
            return $dir . '/' . $name;
        }

        $mime = (string) ($file->getMimeType() ?: '');
        $srcPath = $file->getRealPath();
        if (!$srcPath) {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $name = Str::uuid()->toString() . '.' . $ext;
            $file->move($destDir, $name);
            return $dir . '/' . $name;
        }

        $src = null;
        if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
            $src = @imagecreatefromjpeg($srcPath);
        } elseif ($mime === 'image/png') {
            $src = @imagecreatefrompng($srcPath);
        } else {
            // Unknown mime; store original.
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $name = Str::uuid()->toString() . '.' . $ext;
            $file->move($destDir, $name);
            return $dir . '/' . $name;
        }

        if (!$src) {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $name = Str::uuid()->toString() . '.' . $ext;
            $file->move($destDir, $name);
            return $dir . '/' . $name;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $scale = 1.0;
        if ($w > 0 && $h > 0) {
            $scale = min(1.0, $maxWidth / $w, $maxHeight / $h);
        }

        $newW = max(1, (int) floor($w * $scale));
        $newH = max(1, (int) floor($h * $scale));

        $dst = imagecreatetruecolor($newW, $newH);
        // White background for PNG transparency.
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefilledrectangle($dst, 0, 0, $newW, $newH, $white);

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);

        imagedestroy($src);

        $quality = $startQuality;
        $jpegData = '';
        while (true) {
            ob_start();
            imagejpeg($dst, null, $quality);
            $jpegData = (string) ob_get_clean();

            if (strlen($jpegData) <= $targetMaxBytes || $quality <= $minQuality) {
                break;
            }
            $quality -= 6;
        }

        imagedestroy($dst);

        $name = Str::uuid()->toString() . '.jpg';
        $destPath = $destDir . DIRECTORY_SEPARATOR . $name;
        file_put_contents($destPath, $jpegData);

        return $dir . '/' . $name;
    }
}

