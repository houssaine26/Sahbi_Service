@props([
    'value',
    'label',
    'color'  => 'c1',
    'icon'   => null,
    'prefix' => '',
    'suffix' => '',
])

<div class="stat-card {{ $color }}">
    <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px;">
        <div style="flex:1; min-width:0;">
            <div class="stat-value">{{ $prefix }}{{ $value }}{{ $suffix }}</div>
            <div class="stat-label">{{ $label }}</div>
        </div>
        @if($icon)
        <div class="stat-icon" style="background: rgba(99,102,241,0.08);">
            {!! $icon !!}
        </div>
        @endif
    </div>
</div>
