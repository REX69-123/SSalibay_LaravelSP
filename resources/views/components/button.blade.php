@props(['type' => 'primary', 'href' => '#'])

<a href="{{ $href }}" 
   class="btn btn-sm btn-{{ $type }} rounded-pill px-3 shadow-sm transition-all" 
   style="font-size: 0.85rem; font-weight: 500;">
    {{ $slot }}
</a>