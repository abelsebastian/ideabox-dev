<div>
  <x-pages.filament-small title="Link Unique ID">

    <div class="text-2xl font-bold mb-3 text-center">
      I am a Startup?.
    </div>
    <div class="text-center mb-5">
      Link your KSUM unique id to avail schemes exclusive to unique id startups
    </div>
      
    @if($enterUid)

      @if($enterOtp)
        <div class="p-5 space-y-4 md:w-1/2 mx-auto text-center">

          <h1 class="text-2xl font-bold">OTP Verification</h1>
          <div class="flex flex-col mt-4 px-5">
              <span>Enter the OTP you received via the email registered with your KSUM Unique ID</span>
          </div>

          <x-otp>@this.checkOtp(this.value);</x-otp>
          
        </div>
      @else
        <form wire:submit.prevent="checkUid()" class="p-5 space-y-4 md:w-1/2 mx-auto">

          <div class="text-left">
            <label class="block font-bold text-sm" for="uid">KSUM Unique ID<label>
            <input wire:model="uid" type="text" placeholder="DIPPxxxx/yyyy/KSUMzzzz"
                class="w-full px-4 py-2 mt-2 border rounded-md focus:outline-none @error('uid') ring-1 ring-red-500 @enderror focus:ring-1 focus:ring-blue-600 ">
            @error('uid') <span class="error text-xs text-red-500 inline-block mt-1">{{ $message }}</span> @enderror
          </div>
          
          <div class="flex items-baseline justify-end">
            <x-btn type="submit" >Link Unique ID</x-btn>
          </div>  
          
        </form>
      @endif

    @else
      <div class="text-center mb-10">
        <button wire:click="askUid()" type="button" wire:loading.attr="disabled" wire:loading.class="cursor-not-allowed" class="inline-flex items-center px-4 py-2 font-semibold leading-6 text-sm shadow rounded-md text-white bg-indigo-500 hover:bg-indigo-400 transition ease-in-out duration-150 " >
          Link Unique ID Now
        </button>
      </div>

      @if(!$uid_status)
        <div class="text-2xl font-bold mb-3 text-center">
          I am a Induvidual Entrepreneur?.
        </div>
        <div class="text-center mb-5">
          Avail schemes provided Induvidual Entrepreneur.
        </div>
        <div class="text-center mb-5">
          <button wire:click="confirmNoUid()" type="button" wire:loading.attr="disabled" wire:loading.class="cursor-not-allowed" class="inline-flex items-center px-4 py-2 font-semibold leading-6 text-sm shadow rounded-md text-white bg-indigo-500 hover:bg-indigo-400 transition ease-in-out duration-150 " >
            Continue without Unique ID
          </button>
        </div>
      @endif
    @endif

    <div class="pt-5">
      <div class="text-center mb-3">
        <a href="{{route('logout')}}" class="px-5 py-2 rounded-full bg-red-700 text-white shadow-md">
           Logout
        </a>
      </div>
    </div>

  </x-pages.filament-small>
</div>