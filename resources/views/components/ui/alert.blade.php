@props([
    'type' => 'error',
    'timeout' => null,
    'dismissible' => true,
])

@php
    $dismissMs = $timeout !== null ? (int) $timeout : (int) config('app.alert_dismiss_ms', 3000);

    $styles = match ($type) {
        'success' => [
            'wrapper' => 'bg-primary/30 border-secondary/40 text-cream',
            'icon' => 'fa-circle-check text-accent',
            'close' => 'text-accent hover:text-cream',
        ],
        'warning' => [
            'wrapper' => 'bg-brand-amber/15 border-brand-amber/40 text-cream',
            'icon' => 'fa-triangle-exclamation text-brand-amber',
            'close' => 'text-brand-amber hover:text-cream',
        ],
        default => [
            'wrapper' => 'bg-brand-danger/15 border-brand-danger/40 text-cream',
            'icon' => 'fa-triangle-exclamation text-brand-danger',
            'close' => 'text-brand-danger hover:text-cream',
        ],
    };
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-init="if ({{ $dismissMs }} > 0) { setTimeout(() => show = false, {{ $dismissMs }}); }"
    x-transition:enter="transition ease-out duration-300 transform"
    x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-300 transform"
    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
    x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
    role="alert"
    {{ $attributes->merge(['class' => 'p-3.5 rounded-xl border text-xs sm:text-sm flex items-start justify-between gap-3 shadow-lg backdrop-blur-md ' . $styles['wrapper']]) }}
>
    <div class="flex items-start gap-2.5 min-w-0 flex-1">
        <i class="fa-solid {{ $styles['icon'] }} text-base mt-0.5 shrink-0"></i>
        <div class="min-w-0 flex-1 leading-relaxed">
            {{ $slot }}
        </div>
    </div>

    @if($dismissible)
        <button
            type="button"
            @click="show = false"
            class="{{ $styles['close'] }} p-1 transition cursor-pointer shrink-0"
            aria-label="Tutup notifikasi"
        >
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    @endif
</div>
