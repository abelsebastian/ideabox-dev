@props([
  'label',
  'route' => "#",
  'permissions' => '',
])

@if($permissions)
  @can($permissions)
    <a href="{{ Route::has($route) ? route($route) : $route }}" class="flex items-center px-3 py-2 space-x-2 text-gray-400 transition rounded-md hover:text-white hover:bg-white hover:bg-opacity-10">

      @if($slot->toHtml())
        <div>
          {{ $slot }}
        </div>
      @endif

      <div class="flex flex-1">
        {{ $label }}
      </div>
    </a>
  @endcan
@else
  <a href="{{ Route::has($route) ? route($route) : $route }}" class="flex items-center px-3 py-2 space-x-2 text-gray-400 transition rounded-md hover:text-white hover:bg-white hover:bg-opacity-10">

    @if($slot->toHtml())
      <div>
        {{ $slot }}
      </div>
    @endif

    <div class="flex flex-1">
      {{ $label }}
    </div>
  </a>
@endif
