@props(['title', 'value', 'icon' => 'fa-chart-line', 'tone' => 'primary'])
<div class="col-sm-6 col-xl-3">
    <div class="aidplus-stat-card tone-{{ $tone }}">
        <div>
            <div class="aidplus-stat-label">{{ $title }}</div>
            <div class="aidplus-stat-value">{{ $value }}</div>
        </div>
        <span class="aidplus-stat-icon"><i class="fas {{ $icon }}"></i></span>
    </div>
</div>
