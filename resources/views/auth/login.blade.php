
<div class="container mx-auto pt-40">
  <div class="max-w-md mx-auto md:max-w-lg">

    <div class="w-full">

      <form wire:submit.prevent="checkEmail()" class="bg-white py-5 rounded text-center mb-3 shadow-xl">
        <img src="/img/logo.svg" alt="" class="w-32 mx-auto mb-5">
        <h1 class="text-2xl font-bold">Idea Fest</h1>

        <div class="p-5 space-y-4">
          <div class="text-left">
            <label class="block font-bold text-sm" for="email">Email Address<label>
            <input wire:model="email" type="email" placeholder="Enter your Email Address"
              {{$is_otp ? 'disabled' : ''}}
                class="w-full px-4 py-2 mt-2 border rounded-md focus:outline-none @error('email') ring-1 ring-red-500 @enderror focus:ring-1 focus:ring-blue-600 {{ $is_otp ? 'cursor-not-allowed' : ''}}"">
            @error('email') <span class="error text-xs text-red-500 inline-block mt-1">{{ $message }}</span> @enderror
          </div>
          @if(!$is_otp)
            <div class="flex items-baseline justify-end">
              <x-btn loading="{{$loading}}" type="submit" >Login</x-btn>
            </div>  
          @endif
        </div>
        
      </form>

      @if ($is_otp)
        <form  class="bg-white py-5 rounded text-center shadow-xl">
          <h1 class="text-2xl font-bold">OTP Verification</h1>
          <div class="flex flex-col mt-4 px-5">
              <span>Enter the OTP you received via email</span>
          </div>
          
          <x-otp>@this.checkOtp(this.value);</x-otp>
          
          <div class="text-center">
            <svg wire:loading wire:target="checkOtp" class="animate-spin mx-auto h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>

          {{-- <input type="number" name="otp" x-model="value"> --}}

          {{-- <div class="flex justify-center text-center mt-5">
              <a class="flex items-center text-blue-700 hover:text-blue-900 cursor-pointer"><span class="font-bold">Resend OTP</span><i class='bx bx-caret-right ml-1'></i></a>
          </div> --}}
        </form>
      @endif
    </div>
  </div>
  
  
</div>

