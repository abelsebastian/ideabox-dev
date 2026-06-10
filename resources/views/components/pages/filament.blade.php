@props([
  'title' => '',
  'actions' => [],
])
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
                {{Str::of($title)->explode('|')[1] ?? ''}}
              </h2>
          </div>
      </div>
      <div class="flex flex-wrap items-center justify-end flex-1">
        
        <div wire:loading>
          <svg class="w-5 h-5 mr-3 -ml-1 text-blue-400 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
        </div>

        @if( method_exists($this, 'getActions') )
          
          @foreach ($actions as $action)

            <button wire:click="{{$action['action']}}()" class="flex items-center px-5 py-2 mx-2 my-1 text-sm leading-normal rounded-full {{$action['class']}}" role="menuitem" tabindex="-1" id="menu-item-0">
              <x-dynamic-component :component="'tabler.'.$action['icon']" class="w-5 h-5 text-white" ></x-dynamic-component>
              <span class="ml-3">
                {{$action['label']}}
              </span>
            </button>

          @endforeach
          
        @endif
      </div>
  </div>
@endif
<div class="px-5 py-8 md:px-0">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="px-5 py-12 overflow-hidden bg-white shadow-md md:py-5 sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
</div>
