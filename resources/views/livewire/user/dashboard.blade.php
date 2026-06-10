<div class="p-8">

  @php
    $uid_req = [
      false, false, true, true, true
    ]  
  @endphp

  <div class="grid md:grid-cols-4 gap-5 mb-5">
    @foreach (range(1, 1) as $item)
      <div class="bg-white rounded-md shadow-md p-5">
        <div class="font-bold text-xl text-center mb-3">Apply</div>
        <div class="text-4xl text-center font-black text-red-500 mb-5">Idea Box</div>
        <div class="text-center mb-4">
          @if($uid_req[$item])
            @if(auth()->user()->uid)
              <a href="{{route('user.form.ffs', ['ideabox'])}}" class="px-5 py-2 rounded-full bg-red-700 text-white shadow-md">
                Apply Now
              </a>
            @else
              <div class="text-red-500 font-bold">Ineligible</div>
            @endif
          @else
            <a href="{{route('user.form.ffs', ['ideabox'])}}" class="px-5 py-2 rounded-full bg-red-700 text-white shadow-md">
              Apply Now
            </a>
          @endif
        </div>
      </div>
    @endforeach
  </div>

  <div class="bg-white rounded-md p-5 shadow-md">
    <div class="font-bold text-xl mb-3">My Applications</div>
    @livewire('user.application-table')
  </div>

</div>