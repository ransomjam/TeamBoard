@props([
    'user',
    'size' => 'md',
])

@php
    $classes = $size === 'lg' ? 'avatar avatar-lg' : 'avatar';
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($user->profile_photo_url)
        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
    @else
        {{ $user->initials }}
    @endif
</span>
