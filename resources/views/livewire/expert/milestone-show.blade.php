<div class="p-5">

  <div class="font-bold text-2xl mb-5">Milestones</div>

  <div class="md:w-1/2">
    @forelse ($application->milestones as $milestone)
      <div class="flex ">
        <div class="p-1 bg-blue-400 shadow-md ml-10 mr-4 relative">
          <div class="w-7 h-7 rounded-full bg-white shadow-lg border-4 border-blue-400 absolute -left-2.5 top-7"></div>
        </div>
        <div class="px-2 py-3">
          <div class="p-4 bg-white rounded-md shadow-lg md:w-[50vw] relative">

            <button wire:click.prevent="editMilestone('{{$milestone->hid}}')" class="absolute top-2 right-2 p-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-edit w-4 h-4" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>
            </button>

            <div class="font-bold capitalize mb-2">{{$milestone->name}}</div>

            <div class="flex gap-1 mb-2">
              <div class="bg-blue-500 text-white px-3 py-1 text-xs rounded-full">
                {{\Carbon\Carbon::parse($milestone->start)->toFormattedDateString()}}
              </div>
              <div class="bg-blue-500 text-white px-3 py-1 text-xs rounded-full">
                {{\Carbon\Carbon::parse($milestone->end)->toFormattedDateString()}}
              </div>
            </div>

            <div class="mb-3">
              <div class="text-sm">
                {{$milestone->detail}}
              </div>
            </div>

            @if($milestone->report || $milestone->comment)
              
              @if($milestone->comment)
                <div class="mb-3 text-sm">
                  <div class="font-bold">Applicant Response</div>
                  <div class="">{{$milestone->comment}}</div>
                </div>
              @endif

              @if($milestone->report)
                <div class="mb-3 text-sm">
                  <a href="/storage/{{$milestone->report}}" target="_blank" class="px-4 py-2 bg-green-400 text-white rounded-md">View Report</a>
                </div>
              @endif


            @else
              <div class="p-3">
                <div class="italic text-sm">
                  Application not Responded
                </div>
              </div>
            @endif

          </div>
        </div>
      </div>
    @empty
      <div class="bg-white rounded-lg shadow-lg p-4">
        No Milestones added.
      </div>
    @endforelse

    <div class="mt-5">
      <button wire:click="addMilestone()" class="px-4 py-2 bg-green-400 text-white rounded-md">Add Milestone</button>
    </div>
  </div>

</div>