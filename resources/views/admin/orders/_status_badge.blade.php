@php
    // $status bisa berupa string atau instance OrderStatus Enum
    use App\Enums\OrderStatus;
    $enumStatus = $status instanceof OrderStatus
        ? $status
        : (OrderStatus::tryFrom($status) ?? null);
@endphp

@if ($enumStatus)
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $enumStatus->badgeClass() }}">
        {{ $enumStatus->label() }}
    </span>
@else
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
        {{ $status }}
    </span>
@endif
