@props([
    'story',
    'size' => 'a6', // 'a6' or 'business-card'
    'idPrefix' => 'qr-artwork',
    'isBatch' => false,
    'qrSvgHtml' => null,
])

@php
    $isA6 = $size === 'a6';
    $qrSvg = $qrSvgHtml;

    if (! $qrSvg) {
        $qrSvg = $story->generateQrSvg();
    }
    $qrSvg = preg_replace('/<\?xml.*?\?>/i', '', (string) $qrSvg);

    $badgeText = $story->occasion
        ? trim(($story->occasion->icon ? $story->occasion->icon . ' ' : '') . $story->occasion->name)
        : $story->story_type->label();

    $sizeClasses = $isA6
        ? ($isBatch ? 'w-[105mm] h-[148mm] px-[15mm] py-[19mm]' : 'w-[105mm] min-h-[148mm] px-[15mm] py-[19mm]')
        : ($isBatch ? 'w-[90mm] h-[55mm] px-[11mm] py-[8mm]' : 'w-[90mm] min-h-[55mm] px-[11mm] py-[8mm]');

    $shapeClasses = $isBatch
        ? 'rounded-none shadow-none'
        : 'rounded-2xl shadow-xl';
@endphp

<div
    class="print-card-wrapper relative font-body select-none overflow-hidden {{ $sizeClasses }} {{ $shapeClasses }} mx-auto transition-colors duration-200"
    :style="`background-color: ${palette.bg}; color: ${palette.ink}; border: 1px solid ${palette.border};`"
    style="background-color: #FFF5F7; color: #500724; border: 1px solid #F472B6;"
>
    <!-- Large Layered Floral Vector SVG Artwork Layer -->
    <x-story.qr-card-artwork :size="$size" :idPrefix="$idPrefix" />

    <div class="relative z-10 flex flex-col justify-between {{ $isA6 ? 'min-h-[110mm]' : 'min-h-[39mm]' }}">
        <!-- 1. Header / Atelier Branding -->
        <div
            class="text-center pb-2"
            :style="`border-bottom: 1.5px dashed ${palette.border};`"
            style="border-bottom: 1.5px dashed #F472B6;"
        >
            <div class="flex items-center justify-center gap-1.5 mb-1">
                <span class="text-[9px]" :style="`color: ${palette.accentInk};`" aria-hidden="true">&#10022;</span>
                <span
                    class="font-heading font-bold tracking-wider text-xs uppercase"
                    :style="`color: ${palette.accentInk};`"
                    style="color: #BE185D;"
                >
                    Maja Flower Studio
                </span>
                <span class="text-[9px]" :style="`color: ${palette.accentInk};`" aria-hidden="true">&#10022;</span>
            </div>
            <div
                class="inline-block px-3 py-0.5 rounded-full font-mono text-[9px] uppercase tracking-wider font-semibold"
                :style="`background-color: ${palette.badgeBg}; color: ${palette.accentInk}; border: 1px solid ${palette.border};`"
                style="background-color: #FCE7F3; color: #BE185D; border: 1px solid #F472B6;"
            >
                {{ $badgeText }}
            </div>
        </div>

        <!-- 2. Card Core: Names, Date & QR Code -->
        <div class="{{ $isA6 ? 'my-2.5 flex flex-col items-center text-center' : 'my-1.5 flex flex-row items-center justify-between gap-3' }}">
            <!-- Recipient & Sender Info -->
            <div class="{{ $isA6 ? 'mb-2.5 max-w-[74mm]' : 'flex-1 text-left min-w-0' }}">
                <p
                    class="font-mono text-[8.5px] uppercase tracking-widest font-semibold"
                    :style="`color: ${palette.muted};`"
                    style="color: #9D174D;"
                >
                    Untuk Tersayang:
                </p>
                <h3
                    class="font-heading font-bold {{ $isA6 ? 'text-lg leading-snug mt-0.5' : 'text-sm leading-tight truncate mt-0.5' }}"
                    :style="`color: ${palette.accentInk};`"
                    style="color: #BE185D;"
                >
                    {{ $story->recipient_name }}
                </h3>

                <p
                    class="font-mono text-[8.5px] uppercase tracking-widest font-semibold mt-1"
                    :style="`color: ${palette.muted};`"
                    style="color: #9D174D;"
                >
                    Dari:
                </p>
                <p
                    class="font-body font-semibold text-xs {{ $isA6 ? '' : 'truncate' }}"
                    :style="`color: ${palette.ink};`"
                    style="color: #500724;"
                >
                    {{ $story->sender_name }}
                </p>

                @if($story->event_date)
                    <p
                        class="font-mono text-[8.5px] mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full"
                        :style="`background-color: ${palette.badgeBg}; color: ${palette.muted};`"
                        style="background-color: #FCE7F3; color: #9D174D;"
                    >
                        <span>&#128197;</span>
                        <span>{{ $story->event_date->translatedFormat('d F Y') }}</span>
                    </p>
                @endif
            </div>

            <!-- High-Contrast White QR Box -->
            <div class="flex flex-col items-center shrink-0">
                <div
                    class="relative bg-white p-2 rounded-2xl shadow-sm flex items-center justify-center {{ $isA6 ? 'w-32 h-32' : 'w-20 h-20' }}"
                    :style="`border: 2px solid ${palette.border};`"
                    style="border: 2px solid #F472B6;"
                >
                    @if($qrSvg)
                        <div class="w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:object-contain">
                            {!! $qrSvg !!}
                        </div>
                    @else
                        <div class="font-mono text-[9px] text-brand-danger text-center p-1">QR Belum Digenerate</div>
                    @endif
                </div>
                <span
                    class="font-mono text-[7.5px] mt-1 tracking-wider uppercase font-semibold"
                    :style="`color: ${palette.muted};`"
                    style="color: #9D174D;"
                >
                    ID: {{ $story->slug }}
                </span>
            </div>
        </div>

        <!-- 3. Instructions & Footer -->
        <div
            class="text-center pt-2 px-2"
            :style="`border-top: 1.5px dashed ${palette.border};`"
            style="border-top: 1.5px dashed #F472B6;"
        >
            <p class="text-[8.5px] font-body italic leading-tight" :style="`color: ${palette.ink}; opacity: 0.88;`">
                &ldquo;Scan QR Code dengan kamera HP kamu untuk membuka kenangan spesial ini&rdquo;
            </p>
            <p
                class="font-mono text-[7.5px] mt-1 font-bold break-all"
                :style="`color: ${palette.accentInk};`"
                style="color: #BE185D;"
            >
                {{ url('/s/' . $story->slug) }}
            </p>
        </div>
    </div>

    <!-- Scissor / Cutting Guide Marker -->
    <div class="cut-guide absolute inset-0 border border-dashed border-dark/25 pointer-events-none {{ $isBatch ? 'rounded-none' : 'rounded-2xl' }}"></div>
</div>
