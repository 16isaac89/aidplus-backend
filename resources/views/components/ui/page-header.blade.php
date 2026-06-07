@props(['title', 'subtitle' => null, 'actions' => null])
<div class="aidplus-page-header mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Aidplus</p>
        <h2 class="aidplus-page-title mb-1">{{ $title }}</h2>
        @if($subtitle)
            <p class="text-muted mb-0">{{ $subtitle }}</p>
        @endif
    </div>
    @if($actions)
        <div class="d-flex gap-2">{{ $actions }}</div>
    @endif
</div>
