@props(['status'])

@php
    $labels = config('sa7bi.service_statuses');
    $label  = $labels[$status] ?? ucfirst($status);
@endphp

<span class="badge status-{{ $status }}">{{ $label }}</span>
