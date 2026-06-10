<div>
  <x-modal>
    
    <form wire:submit.prevent="statusBtn" class="">

      <div class="mb-5 text-xl font-bold">
        Evaluation
      </div>
      {{ $this->form }}
      
      <div class="text-right pt-5">
        <button type="submit" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md ">Save</a>
      </div>

    </form>

  </x-modal>

</div>
