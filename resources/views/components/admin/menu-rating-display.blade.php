{{--
    Tampilan rating menu (admin) — pakai MenuItem::displayRating*().

    @props:
        item   — MenuItem (disarankan sudah withCount('ratings'))
        size   — sm | md (default sm)
        showCount — tampilkan jumlah ulasan (default true)
--}}
@props([
    'item',
    'size' => 'sm',
    'showCount' => true,
])

@php
    $textSize = $size === 'md' ? 'text-base' : 'text-sm';
    $starSize = $size === 'md' ? 'text-sm' : 'text-xs';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 {$textSize}"]) }}
      title="{{ $item->displayRatingLabel() }}">
    <i class="fa-solid fa-star text-yellow-400 {{ $starSize }}"></i>
    @if ($item->hasCustomerRatings())
        <span class="font-medium text-gray-700">{{ $item->displayRatingFormatted() }}</span>
        @if ($showCount)
            <span class="text-xs text-gray-400">({{ $item->customerRatingsCount() }})</span>
        @endif
    @else
        <span class="text-gray-400">–</span>
        @if ($showCount)
            <span class="text-xs text-gray-300">belum ada ulasan</span>
        @endif
    @endif
</span>
