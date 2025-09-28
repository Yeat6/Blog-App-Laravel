@props(['route'])
@php
    $isActive = request()->routeIs($route) ? 'active text-white' : 'text-white';
@endphp

<li class="nav-item">
    <a class="nav-link {{ $isActive }}" href="{{ route($route) }}">
        {{ $slot }}
    </a>
</li>