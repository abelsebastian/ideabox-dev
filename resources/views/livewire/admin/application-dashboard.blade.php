<div>
  <div class="flex p-6 bg-white border-b flex-0 sm:items-center sm:justify-between sm:py-6 sm:px-10">
    <div class="flex-1 min-w-0">
        <div class="flex flex-wrap items-center font-medium">
            <div>
              <a class="text-blue-500 whitespace-nowrap">
                Dashboard
              </a>
            </div>
        </div>
        <div class="mt-2">
            <h2 class="text-2xl font-extrabold leading-7 tracking-tight truncate md:text-3xl sm:leading-10">
              Applications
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

    </div>
  </div>
  <div class="p-8">

    <div class="grid md:grid-cols-3 gap-5">

      @foreach (range(1, 1) as $item)
        <div class="p-5 rounded-md bg-white shadow-md">
          <div class="font-bold mb-5 capitalize text-2xl">Idea Box</div>
          <table class="w-full">
            <tbody class="divide-y">
              <tr class="">
                <td class="capitalize font-bold py-3">All</td>
                <td class=" text-red-500 font-bold text-center py-3">
                 
                  @if($applications->has('ideabox'))

                    {{ $applications['ideabox']->map(function($item){ return count($item); })->reduce(function ($carry, $item) { return $carry + $item; }) }}

                    {{-- @if($applications['ideabox']->has($status))
                      {{$applications['ideabox'][$status]->count() ?? 0}}
                    @else
                      0
                    @endif --}}

                  @else
                    0
                  @endif

                </td>
                <td class="text-right py-3">
                  <a href="{{route('admin.applications.list', ['type' => 'ideabox'])}}" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md">View</a>
                </td>
              </tr> 

              @foreach (['pending', 'evaluated', 'expert', 'cohort'] as $status)
                <tr class="">
                  <td class="capitalize font-bold py-3">{{$status}}</td>
                  <td class=" text-red-500 font-bold text-center py-3">
                    @if($applications->has('ideabox'))
                      @if($applications['ideabox']->has($status))
                        {{$applications['ideabox'][$status]->count() ?? 0}}
                      @else
                        0
                      @endif
                    @else
                      0
                    @endif
                  </td>
                  <td class="text-right py-3">
                    <a href="{{route('admin.applications.list', ['status' => $status, 'type' => 'ideabox'])}}" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md">View</a>
                  </td>
                </tr>  
              @endforeach
            </tbody>
          </table>
        </div>
      @endforeach

    </div>
    <div class="mt-10">
  <div class="text-2xl font-bold mb-5">District Wise Applications</div>

  <div class="grid md:grid-cols-3 gap-5">
    @foreach ($districtCounts as $district => $count)
      <div class="p-5 rounded-md bg-white shadow-md">

        <div class="font-bold mb-3 text-xl capitalize">
          {{ $district }}
        </div>

        <div class="text-red-500 font-bold text-3xl mb-4">
          {{ $count }}
        </div>

        <div class="text-right">
          <a href="{{ route('admin.applications.list', ['district' => $district]) }}"
             class="px-6 py-1 bg-blue-400 text-white rounded-full shadow-md">
            View
          </a>
        </div>

      </div>
    @endforeach
  </div>
</div>
    
    
    {{-- @foreach ($applications as $type => $status_item)
      <div class="font-bold mb-5 capitalize text-2xl">{{$type}}</div>
      <div class="grid md:grid-cols-4 mb-5">
        @foreach ($status_item as $status => $application_items)
          <div class="bg-white rounded-md shadow px-5 py-8">
            <div class="capitalize font-bold">{{$status}}</div>
            <div class="flex justify-between items-end">
              <a href="{{route('admin.applications.list', ['status' => $status, 'type' => $type])}}" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md">View</a>
              <div class="text-5xl text-red-500 font-bold text-right">
                {{$application_items->count()}}
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endforeach --}}
  </div>
</div>