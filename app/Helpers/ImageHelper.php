<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Get image URL with fallback to placeholder
     * 
     * @param string|null $imagePath The image path from database
     * @param string $type Type of image (candidate, party, user)
     * @return string The asset URL or fallback
     */
    public static function getImageUrl(?string $imagePath, string $type = 'candidate'): string
    {
        if (empty($imagePath)) {
            return self::getFallbackUrl($type);
        }

        $fullPath = public_path('storage/' . $imagePath);
        
        // Check if file exists
        if (!file_exists($fullPath)) {
            return self::getFallbackUrl($type);
        }

        return asset('storage/' . $imagePath);
    }

    /**
     * Get fallback image URL based on type
     * 
     * @param string $type Type of image
     * @return string Fallback image URL
     */
    private static function getFallbackUrl(string $type): string
    {
        // Return data URI for inline SVG placeholder
        switch ($type) {
            case 'candidate':
                return 'data:image/svg+xml;base64,' . base64_encode(self::getCandidatePlaceholderSvg());
            case 'party':
                return 'data:image/svg+xml;base64,' . base64_encode(self::getPartyPlaceholderSvg());
            default:
                return 'data:image/svg+xml;base64,' . base64_encode(self::getDefaultPlaceholderSvg());
        }
    }

    /**
     * Get candidate placeholder SVG
     */
    private static function getCandidatePlaceholderSvg(): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
            <rect width="100" height="100" fill="#e9ecef"/>
            <circle cx="50" cy="35" r="15" fill="#adb5bd"/>
            <path d="M 25 75 Q 25 55 50 55 Q 75 55 75 75 Z" fill="#adb5bd"/>
        </svg>';
    }

    /**
     * Get party placeholder SVG
     */
    private static function getPartyPlaceholderSvg(): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
            <rect width="100" height="100" fill="#e9ecef"/>
            <rect x="30" y="30" width="40" height="40" rx="5" fill="#adb5bd"/>
        </svg>';
    }

    /**
     * Get default placeholder SVG
     */
    private static function getDefaultPlaceholderSvg(): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
            <rect width="100" height="100" fill="#e9ecef"/>
            <text x="50" y="55" font-family="Arial" font-size="14" fill="#6c757d" text-anchor="middle">No Image</text>
        </svg>';
    }

    /**
     * Check if image exists
     * 
     * @param string|null $imagePath
     * @return bool
     */
    public static function imageExists(?string $imagePath): bool
    {
        if (empty($imagePath)) {
            return false;
        }

        $fullPath = public_path('storage/' . $imagePath);
        return file_exists($fullPath);
    }
}
