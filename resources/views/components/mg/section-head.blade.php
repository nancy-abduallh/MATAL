@props([
    'eyebrow' => null,
    'badge' => null,
    'icon' => null,
    'title',
    'text' => null,
    'subtitle' => null,
    'align' => 'center',
    'href' => null,
    'linkLabel' => null,
])

@php
    $pill = $badge ?? $eyebrow;
    $lead = $subtitle ?? $text;
    $isRight = $align !== 'center';
@endphp

<div {{ $attributes->merge([
    'class' => 'doc-reveal mb-10 sm:mb-14 ' . (
        $href
            ? 'flex flex-col md:flex-row md:items-end md:justify-between gap-6 text-right'
            : ($isRight ? 'text-right' : 'text-center')
    ),
]) }}>
    <div class="{{ $href ? 'min-w-0 max-w-3xl' : ($isRight ? 'max-w-3xl' : 'mx-auto max-w-3xl') }}">
        @if($pill)
            <span class="doc-badge mb-4">
                <span class="doc-badge-dot" aria-hidden="true"></span>
                @if($icon)
                    <i class="fa-solid {{ $icon }} text-xs shrink-0" aria-hidden="true"></i>
                @endif
                <span>{{ $pill }}</span>
            </span>
        @endif

        <h2 class="doc-heading">{{ $title }}</h2>

        @if($lead)
            <p class="doc-subtitle mt-4 {{ $isRight || $href ? 'ms-0' : 'mx-auto' }}">{{ $lead }}</p>
        @endif
    </div>

    @if($href && $linkLabel)
        <div class="shrink-0 self-start md:self-end">
            <a href="{{ $href }}" class="doc-btn-secondary">
                <span>{{ $linkLabel }}</span>
                <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
            </a>
        </div>
    @endif
</div>
