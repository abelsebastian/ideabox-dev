{{-- <h2 class="text-xl font-semibold leading-tight text-gray-800">
    {{ $title ?? null }}
</h2> --}}
@if($title)
  <div class="flex p-6 bg-white border-b flex-0 sm:items-center sm:justify-between sm:py-8 sm:px-10">
      <div class="flex-1 min-w-0">
          <div class="flex flex-wrap items-center font-medium">
              <div>
                <a class="text-blue-500 whitespace-nowrap">
                  {{Str::of($title)->explode('|')[0]}}
                </a>
              </div>
          </div>
          <div class="mt-2">
              <h2 class="text-2xl font-extrabold leading-7 tracking-tight truncate md:text-3xl sm:leading-10">
                {{Str::of($title)->explode('|')[1]}}
              </h2>
          </div>
      </div>
      <div class="flex flex-wrap items-center justify-end flex-1">
        @if( method_exists($this, 'getActions') )
          @if($actions = $this->getActions())
            @foreach ($actions as $action)

              <button wire:click="{{$action['action']}}()" class="flex items-center px-5 py-2 mx-2 my-1 text-sm leading-normal rounded-full {{$action['class']}}" role="menuitem" tabindex="-1" id="menu-item-0">
                <x-dynamic-component :component="'tabler.'.$action['icon']" class="w-5 h-5 text-white" ></x-dynamic-component>
                <span class="ml-3">
                  {{$action['label']}}
                </span>
              </button>

            @endforeach
          @endif
        @endif
      </div>
  </div>
@endif
<div class="py-8">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="px-5 py-12 overflow-hidden bg-white shadow-md md:px-12 md:py-5 sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
</div>
