@props([
    'title',
    'breadcrumbs' => [],
    'action'      => null,
    'actionRoute' => null,
    'actionLabel' => null,
    'actionIcon'  => null,
])

<div style="margin-bottom: 28px;">

    {{-- Breadcrumb --}}
    @if(count($breadcrumbs))
    <div class="breadcrumb" style="margin-bottom: 10px;">
        @foreach($breadcrumbs as $crumb)
            @if(!$loop->last)
                <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                <span class="breadcrumb-sep">›</span>
            @else
                <span>{{ $crumb['label'] }}</span>
            @endif
        @endforeach
    </div>
    @endif

    {{-- Title + action row --}}
    <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
        <h1 class="font-display" style="font-size:22px; font-weight:800;">
            <a href="{{ url()->current() }}" style="text-decoration:none; color:var(--ink); transition:color 0.2s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink)'">
                {{ $title }}
            </a>
        </h1>

        @if($actionRoute && $actionLabel)
        <a href="{{ $actionRoute }}" class="btn btn-primary btn-sm">
            @if($actionIcon)
                {!! $actionIcon !!}
            @else
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            @endif
            {{ $actionLabel }}
        </a>
        @endif

        {{-- Slot for custom action content --}}
        {{ $slot }}
    </div>
</div>
