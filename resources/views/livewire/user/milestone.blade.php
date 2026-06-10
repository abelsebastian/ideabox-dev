<div>
  <div class="flex ">
    <div class="p-1 bg-blue-400 shadow-md ml-10 mr-4 relative">
      <div class="w-7 h-7 rounded-full bg-white shadow-lg border-4 border-blue-400 absolute -left-2.5 top-7"></div>
    </div>
    <form wire:submit.prevent="saveAndStay" class="px-2 py-3">
      <div class="p-4 bg-white rounded-md shadow-lg md:w-[50vw] relative">

        <div class="font-bold capitalize mb-2">{{$model->name}}</div>

        <div class="flex gap-1 mb-2">
          <div class="bg-blue-500 text-white px-3 py-1 text-xs rounded-full">
            {{\Carbon\Carbon::parse($model->start)->toFormattedDateString()}}
          </div>
          <div class="bg-blue-500 text-white px-3 py-1 text-xs rounded-full">
            {{\Carbon\Carbon::parse($model->end)->toFormattedDateString()}}
          </div>
        </div>

        <div class="mb-3">
          <div class="text-sm">
            {{$model->detail}}
          </div>
        </div>

        <div>
          {{$this->form}}

          <div class="flex justify-end pt-12 space-x-2 md:py-5">
            @if ($this->backTitle)
              <button type="button" wire:click.prevent="saveAndBack" class="px-8 py-2 text-blue-500 border border-blue-500 rounded-md hover:bg-blue-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                {{$this->backTitle}}
              </button>
            @endif
            <button type="submit" class="px-8 py-2 text-white bg-blue-500 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
              {{$this->saveTitle}}
            </button>
          </div>
        </div>


      </div>
    </form>
  </div>

  
</div>