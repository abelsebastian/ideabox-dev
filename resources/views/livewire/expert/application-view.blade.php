<div>
  <div class="p-8">
    <div class="container mx-auto bg-white shadow-md px-5 py-8">
      
      @foreach ($fields as $field)
          <x-fields.common :field="$field" :application="$application" />
      @endforeach
      
    </div>
  </div>
  
  
  <div class="px-8">
    <form wire:submit.prevent="saveComment" class=" mx-auto bg-white shadow-md p-5 mb-5">
      <div class="font-bold mb-2">
        Expert Comments
      </div>

      {{ $this->form }}

      {{-- <textarea required wire:model="remarks" rows="4" class="block p-2.5 mb-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Your remarks..."></textarea> --}}
      <div class="text-right pt-4">
        <button type="submit" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md ">Save</a>
      </div>
    </form>
  </div>
  
  @if($expert_type != "evaluator")
    <div class="px-8 mb-8">
      <div class="bg-white rounded-lg shadow-lg">
        @livewire('expert.milestone-show', ['application' => $application], key($application->hid))
      </div>
    </div>
  @endif

</div>