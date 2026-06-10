@props(['formAction' => false])

<div>

  @if($formAction)
      <form wire:submit.prevent="{{ $formAction }}">
  @endif

    <div class="px-4 py-5 bg-white sm:p-6 sm:pb-4">
      <div class="sm:flex sm:items-start">
        
        <div class="w-full text-center sm:mt-0 sm:text-left">
          @if(isset($title))
            <h3 class="mb-5 text-lg font-bold leading-6 text-gray-900" id="modal-title">
              {{ $title }}
            </h3>
          @endif
          <div class="mt-2" id="model-content">
            {{ $slot }}
          </div>
        </div>
      </div>
    </div>

    @if(isset($buttons))
      <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
        {{ $buttons }}
      </div>
    @endif

  @if($formAction)
      </form>
  @endif

</div>

