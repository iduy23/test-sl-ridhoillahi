@props(['title' => ''])

<x-layouts.app :title="$title">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ $title }}</h3>
    <div>{{ $actions ?? '' }}</div>
  </div>

  {{ $slot }}
</x-layouts.app>
