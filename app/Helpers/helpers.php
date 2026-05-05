<?php

use App\Helpers\ImageHelper;

if (!function_exists('candidate_image')) {
    /**
     * Get candidate image URL with fallback
     * 
     * @param string|null $imagePath
     * @return string
     */
    function candidate_image(?string $imagePath): string
    {
        return ImageHelper::getImageUrl($imagePath, 'candidate');
    }
}

if (!function_exists('party_image')) {
    /**
     * Get party image URL with fallback
     * 
     * @param string|null $imagePath
     * @return string
     */
    function party_image(?string $imagePath): string
    {
        return ImageHelper::getImageUrl($imagePath, 'party');
    }
}

if (!function_exists('image_exists')) {
    /**
     * Check if image file exists
     * 
     * @param string|null $imagePath
     * @return bool
     */
    function image_exists(?string $imagePath): bool
    {
        return ImageHelper::imageExists($imagePath);
    }
}
