@props([
    'imagePath' => null,
    'name' => 'Candidate',
    'size' => 'md', // sm, md, lg
    'clickable' => false,
    'class' => '',
])

@php
    $sizeClasses = [
        'sm' => 'width: 34px; height: 34px;',
        'md' => 'width: 44px; height: 44px;',
        'lg' => 'width: 84px; height: 84px;',
    ];
    
    $sizeStyle = $sizeClasses[$size] ?? $sizeClasses['md'];
    
    // Use helper function for safe image URL
    $imageUrl = candidate_image($imagePath);
    $hasRealImage = !empty($imagePath) && image_exists($imagePath);
    
    // Get first letter for placeholder
    $initial = strtoupper(mb_substr(trim($name), 0, 1));
@endphp

@if($hasRealImage && $clickable)
    <button
        type="button"
        class="uvote-candidate-photo-btn {{ $class }}"
        data-bs-toggle="modal"
        data-bs-target="#candidatePhotoModal"
        data-photo-src="{{ $imageUrl }}"
        data-photo-alt="{{ $name }}"
        aria-label="View photo of {{ $name }}"
    >
        <img
            src="{{ $imageUrl }}"
            alt="{{ $name }}"
            class="uvote-candidate-photo uvote-candidate-photo--square"
            style="{{ $sizeStyle }} object-fit: cover;"
            loading="lazy"
            onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMTAwIDEwMCI+PHJlY3Qgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNlOWVjZWYiLz48Y2lyY2xlIGN4PSI1MCIgY3k9IjM1IiByPSIxNSIgZmlsbD0iI2FkYjViZCIvPjxwYXRoIGQ9Ik0gMjUgNzUgUSAyNSA1NSA1MCA1NSBRIDc1IDU1IDc1IDc1IFoiIGZpbGw9IiNhZGI1YmQiLz48L3N2Zz4=';"
        >
    </button>
@elseif($hasRealImage)
    <img
        src="{{ $imageUrl }}"
        alt="{{ $name }}"
        class="uvote-candidate-photo uvote-candidate-photo--square {{ $class }}"
        style="{{ $sizeStyle }} object-fit: cover;"
        loading="lazy"
        onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMTAwIDEwMCI+PHJlY3Qgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNlOWVjZWYiLz48Y2lyY2xlIGN4PSI1MCIgY3k9IjM1IiByPSIxNSIgZmlsbD0iI2FkYjViZCIvPjxwYXRoIGQ9Ik0gMjUgNzUgUSAyNSA1NSA1MCA1NSBRIDc1IDU1IDc1IDc1IFoiIGZpbGw9IiNhZGI1YmQiLz48L3N2Zz4=';"
    >
@else
    <span 
        class="uvote-candidate-photo uvote-candidate-photo--square uvote-candidate-placeholder {{ $class }}" 
        style="{{ $sizeStyle }}"
        aria-hidden="true"
    >
        {{ $initial }}
    </span>
@endif
