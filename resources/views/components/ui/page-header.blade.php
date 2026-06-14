@props([
    'title',
    'subtitle' => null,
    'actions' => null,
    'eyebrow' => 'Aidplus',
    'meta' => null,
])

<section class="aidplus-page-header">
    <div class="aidplus-page-header-copy">
        <p class="aidplus-eyebrow mb-2">{{ $eyebrow }}</p>
        <h1 class="aidplus-page-title mb-2">{{ $title }}</h1>
        @if($subtitle)
            <p class="aidplus-page-subtitle mb-0">{{ $subtitle }}</p>
        @endif
        @if($meta)
            <div class="aidplus-page-meta">{{ $meta }}</div>
        @endif
    </div>

    @if($actions)
        <div class="aidplus-page-actions">
            {{ $actions }}
        </div>
    @endif
</section>
