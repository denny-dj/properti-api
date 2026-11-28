{{--
    Tag OpenGraph/Twitter untuk pratinjau tautan (WhatsApp, Facebook, dll.). Mengisi @stack('meta') di <head> layout.
    Gambar harus URL absolut yang dapat diakses publik.
--}}
@props(['title', 'description' => null, 'image' => null, 'type' => 'website', 'url' => null])
@php
    $description = \Illuminate\Support\Str::limit(trim(strip_tags((string) $description)), 200);
    $image = $image ?: config('concierge.og.default_image');

    if ($image && ! preg_match('#^https?://#i', $image)) {
        $image = url($image);
    }

    $url = $url ?: url()->current();
@endphp
@push('meta')
    <link rel="canonical" href="{{ $url }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:url" content="{{ $url }}">
    @if ($description !== '')
        <meta property="og:description" content="{{ $description }}">
    @endif
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
        <meta property="og:image:alt" content="{{ $title }}">
    @endif
    <meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $title }}">
    @if ($description !== '')
        <meta name="twitter:description" content="{{ $description }}">
    @endif
    @if ($image)
        <meta name="twitter:image" content="{{ $image }}">
    @endif
@endpush
