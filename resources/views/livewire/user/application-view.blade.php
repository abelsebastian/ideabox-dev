<div>
  <div class="p-8">
    <div class="container mx-auto bg-white shadow-md p-5 mb-5">
      
      @foreach ($fields as $field)
          <x-fields.common :field="$field" :application="$application" />
      @endforeach
      
    </div>

    @if ($application->milestones->count())
        
      <div class="container mx-auto bg-white shadow-md p-5 mb-5">
        
        @forelse ($application->milestones as $milestone)
          @livewire('user.milestone-form', ['model' => $milestone], key($milestone->id))
        @empty
          <div class="bg-white rounded-lg shadow-lg p-4">
            No Milestones added.
          </div>
        @endforelse

      </div>

    @endif

  </div>
  
</div>