@props([
    'title' => 'MATEPALA - Mahasiswa Pencinta Alam',
    'description' => 'MATEPALA adalah organisasi mahasiswa pencinta alam yang berfokus pada kegiatan alam bebas, pelestarian lingkungan, dan pengembangan karakter.',
    'image' => null,
    'type' => 'website'
])

@php
    $appUrl = config('app.url');
    $currentUrl = request()->url();
    $orgName = \App\Models\OrganizationProfile::where('key', 'org_name')->value('value') ?? 'MATEPALA';
    $finalTitle = $title === $orgName ? $title : "{$title} | {$orgName}";
    
    // Default image fallback if none provided
    if (!$image) {
        $logo = \App\Models\OrganizationProfile::where('key', 'org_logo')->first();
        $image = $logo && $logo->value ? \Illuminate\Support\Facades\Storage::url($logo->value) : asset('default-og.jpg');
    }
    
    // Ensure image is absolute URL
    if ($image && !str_starts_with($image, 'http')) {
        $image = $appUrl . $image;
    }
@endphp

<title>{{ $finalTitle }}</title>
<meta name="description" content="{{ Str::limit(strip_tags($description), 160) }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $currentUrl }}">
<meta property="og:title" content="{{ $finalTitle }}">
<meta property="og:description" content="{{ Str::limit(strip_tags($description), 160) }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:site_name" content="{{ $orgName }}">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $currentUrl }}">
<meta property="twitter:title" content="{{ $finalTitle }}">
<meta property="twitter:description" content="{{ Str::limit(strip_tags($description), 160) }}">
<meta property="twitter:image" content="{{ $image }}">

<!-- Canonical -->
<link rel="canonical" href="{{ $currentUrl }}">
