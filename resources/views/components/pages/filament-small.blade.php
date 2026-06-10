@props([
  'title' => '',
  'description' => '',
  'actions' => [],
])
@if($title)
  <div class="mt-10">
    <div class="mx-auto max-w-4xl sm:px-6 lg:px-8 text-center">
      <div class="px-5 py-12 overflow-hidden bg-white shadow-md md:py-5 sm:rounded-lg">
        <div class="text-3xl font-bold">{{$title}}</div>
        @if($description)
          <div class="markdown">
            {{Str::markdown($description)}}
          </div>
        @endif
      </div>
    </div>
  </div>
@endif
<div class="px-5 py-8 md:px-0">
    <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
        <div class="px-5 py-12 bg-white shadow-md md:py-5 sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
</div>
