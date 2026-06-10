<div>
  <div class="p-8">
    <div class="container mx-auto bg-white shadow-md p-5">
      
      @foreach ($fields as $field)
          <x-fields.common :field="$field" :application="$application" />
      @endforeach
      
    </div>
  </div>
  <div class="p-8 pt-0">
    @if($application->status == "pending")

      <div class="grid md:grid-cols-2 gap-5">

        <form wire:submit.prevent="changeFFS" class=" bg-white shadow-md p-8 mb-5">
          <div class="font-bold mb-1">
            Change FFS Program
          </div>
          <select name="ffs" wire:model="ffs_program" class="mb-3 rounded-md">
            <option value="" disabled selected>--select--</option>
            <option value="ideabox">Idea Box</option>
            {{-- <option value="f2">F2</option>
            <option value="f3">F3</option>
            <option value="f4">F4</option> --}}
          </select>

          <select name="sector" wire:model="app_sector" class="mb-3 rounded-md">
            <option value="" disabled selected>--select--</option>
            <option value='Agritech'>Agritech</option>
            <option value='Biotech'>Biotech</option>
            <option value='Block chain'>Block chain</option>
            <option value='Chemical Tech'>Chemical Tech</option>
            <option value='Environment Science & Green Tech'>Environment Science & Green Tech</option>
            <option value='Food Tech'>Food Tech</option>
            <option value='Hardware & Electronics'>Hardware & Electronics</option>
            <option value='Health Care'>Health Care</option>
            <option value='Health Tech'>Health Tech</option>
            <option value='IOT'>IOT</option>
            <option value='IT/Data Science'>IT/Data Science</option>
            <option value='Mobile App'>Mobile App</option>
            <option value='Platform'>Platform</option>
            <option value='Robotics'>Robotics</option>
            <option value='AI/ML'>AI/ML</option>
            <option value='AR/VR'>AR/VR</option>
          </select>

          <div class="text-right">
            <button type="submit" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md ">Save</a>
          </div>
        </form>

        <div class=" bg-white shadow-md p-8 mb-5">
          <div class="text-xl font-bold border-b pb-3 px-3 mb-5">Evaluation</div>
          <button wire:click="openEvaluation()" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md">Evaluate</a>
        </div>

      </div>

    @elseif($application->status == "evaluated")

      <div class="w-1/2 mx-auto bg-white shadow-md p-8 mb-5">
        <div class="text-center">
          <div class="">Score</div>
          <div class="text-5xl font-bold text-red-600 mb-5">{{ $application->score }}</div>

          <button wire:click="openEvaluation()" class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md">Change Score</a>

        </div>

        <div class="mx-auto  mt-2 w-full items-center justify-center flex">
          <form wire:submit.prevent="updateEvaluationMeta" class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Sector
            </label>
            <div class="flex items-center gap-3">

              <select
                  wire:model="evaluation_sector"
                  class="rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500"
              >
                  <option value="">-- Select Sector --</option>

                  <option value="Aerospace and Defense">Aerospace and Defense</option>
                  <option value="Agriculture & Life Sciences">Agriculture & Life Sciences</option>
                  <option value="Banking">Banking</option>
                  <option value="Financial Services and Insurance">Financial Services and Insurance</option>
                  <option value="Climate">Climate</option>
                  <option value="Construction">Construction</option>
                  <option value="Consumer Goods">Consumer Goods</option>
                  <option value="Education">Education</option>
                  <option value="Electronics & Communications">Electronics & Communications</option>
                  <option value="Energy">Energy</option>
                  <option value="Food processing">Food processing</option>
                  <option value="Healthcare">Healthcare</option>
                  <option value="IT/ITeS">IT/ITeS</option>
                  <option value="Media and Entertainment">Media and Entertainment</option>
                  <option value="Retail">Retail</option>
                  <option value="Telecom">Telecom</option>
                  <option value="Mobility">Mobility</option>

              </select>

              <button
                  type="submit"
                  class="px-4 py-2 bg-green-500 text-white rounded-md shadow"
              >
                  Update Sector
              </button>

            </div>
          </form>
        </div>


      </div>





      

    @elseif($application->status == "expert" || $application->status == "cohort")

      <div class=" bg-white shadow-md p-5 mb-5">
        <div class="text-xl font-bold border-b pb-3 px-3 mb-5">Expert Comments</div>

        @forelse($application->comments as $item)
          <div class="rounded-lg p-5 mb-5 border">
            @if($item->status == "completed" && $item->remarks)
              {{-- {{var_dump($item->remarks)}} --}}
              <div class="mb-3">
                <strong>Remarks on Idea/Product details</strong>
                <p>{{$item->remarks['idea']}}</p>
              </div>
              <div class="mb-3">
                <strong>Remarks on Idea/Product evaluation</strong>
                <p>{{$item->remarks['evaluation']}}</p>
              </div>
              <div class="mb-3">
                <strong>Remarks on Proposed Implementation Structure</strong>
                <p>{{$item->remarks['implementation']}}</p>
              </div>
              <div class="mb-3">
                <strong>Remarks on Proposed Financial plans</strong>
                <p>{{$item->remarks['financial']}}</p>
              </div>
              <div class="mb-3">
                <strong>Other Remarks</strong>
                <p>{{$item->remarks['general']}}</p>
              </div>
            @else
              <div class="text-sm italic">
                Comment not entered
              </div>
            @endif
            <div class="border-t mt-5 p-3">
              <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-gray-200 rounded-full"></div>
                <div class="">
                  <div class="font-bold">{{$item->expert?->name}}</div>
                  <div class=" text-xs">{{$item->expert?->designation}}, {{$item->expert?->organisation}}</div>
                </div>
              </div>
            </div>
          </div>
        @empty
          No experts have been mapped
        @endforelse 
      
        <div class="p-8 pt-0">
          <a class="inline-block px-5 py-3 bg-blue-500 text-white hover:bg-blue-600 rounded-md shadow-md" href="{{URL::signedRoute('playbook', ['application' => $application->hid])}}" target="_blank">Download</a>
        </div>
        
      </div>

    @elseif($application->status == "rejected")
      <div class="w-1/2 mx-auto bg-white shadow-md p-8 flex justify-center">
        <span class="inline-block mx-auto bg-red-500 text-white rounded-full py-2 px-8">
          Rejected
        </span>
      </div>
    @endif
    
  </div>

  <x-confirm/>
</div>