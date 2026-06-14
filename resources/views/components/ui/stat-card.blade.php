@props([
    'title',
    'value',
    'icon' => 'fa-chart-line',
    'tone' => 'primary',
    'detail' => null,
    'delta' => null,
])

<div class="col-sm-6 col-xl-3">
    <div class="aidplus-stat-card tone-{{ $tone }}">
        <div class="aidplus-stat-copy">
            <div class="aidplus-stat-label">{{ $title }}</div>
            <div class="aidplus-stat-value">{{ $value }}</div>
            @if($detail || $delta)
                <div class="aidplus-stat-meta">
                    @if($detail)
                        <span>{{ $detail }}</span>
                    @endif
                    @if($delta)
                        <span class="aidplus-stat-delta">{{ $delta }}</span>
                    @endif
                </div>
            @endif
        </div>
        <span class="aidplus-stat-icon"><i class="fas {{ $icon }}"></i></span>
    </div>
</div>
