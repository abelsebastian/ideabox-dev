<div>
  <x-modal>
    <x-slot name="title">Map Expert</x-slot>

    {{ $this->form }}

    <x-slot name="buttons">
      <button wire:click="save()" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md">Save</button>
    </x-slot>
  </x-modal>
</div>
