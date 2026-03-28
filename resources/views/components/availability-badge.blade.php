@props(['availability'])

@php
    $labels = config('sa7bi.prestataire_availabilities');
    $label  = $labels[$availability] ?? ucfirst($availability);
@endphp

<span class="badge badge-{{ $availability }}">{{ $label }}</span>
