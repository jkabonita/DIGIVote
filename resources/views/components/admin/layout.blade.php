@props([
    'title' => 'Admin',
    'hideHeader' => false,
])

@php
    // Allows passing an $actions slot from the caller.
@endphp

@include('admin.layout', [
    'title' => $title,
    'hideHeader' => $hideHeader,
    'actions' => $actions ?? null,
    'slot' => $slot,
])

