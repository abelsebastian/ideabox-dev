@props([
  'name' => 'otp',
])
<div >
  <script>
    window.otpForm = function() {
      return {
        length: 6,
        value: '',
        data: Array(6).map(item => ''),
        handleInput(e) {
          const input = e.target;
          const inputs = [].slice.call(input.parentElement.querySelectorAll('input[type=tel]'));

          this.value = inputs.map(item => item.value).join('');
  
          if (input.nextElementSibling && input.value) {
            input.nextElementSibling.focus();
            input.nextElementSibling.select();
          }
          else{
            if(this.value && this.value.length == this.length){
              //all cell entered can submit data
              {{$slot}}
            }          
          }

        },
        handlePaste(e) {
          const input = e.target;
          const inputs = [].slice.call(input.parentElement.querySelectorAll('input[type=tel]'));

          const paste = e.clipboardData.getData("text");
          
          var count = 0;
          this.$nextTick(() =>{
            inputs.map(item => {
              item.value = paste[count++];
            });
            this.value = paste;
          });

        },
        handleBackspace(e) {
          const input = e.target;
          const inputs = [].slice.call(input.parentElement.querySelectorAll('input[type=tel]'));

          const index = input.getAttribute('data-index');
          if(index>0) inputs[index-1].focus();
        },
        init(){
          this.$nextTick(() =>{
            this.$el.querySelector('input[type=tel]').focus();
          });
        },
        verifyOtp(){
          if(this.value && this.value.length == this.length){
              //all cell entered can submit data
              {{$slot}}
          }  
        }


        
      };
    }
  </script>

  <div x-data="otpForm()" id="{{$name}}"  x-ref="{{$name}}" class="px-2 mt-5">
    <div class="flex flex-row justify-center text-center pb-3">
      <template x-for="(input, index) in length" :key="index">
        <input
            type="tel"
            maxlength="1"
            class="m-2 border h-10 w-10 text-center form-control rounded" 
            :data-index="index"
            :x-ref="index"
            x-on:input="handleInput($event)"
            x-on:paste="handlePaste($event)"
            x-on:keydown.backspace="$event.target.value || handleBackspace($event)"
        />
      </template>
    </div>

    <button type="button" x-on:click="verifyOtp()" class="px-5 py-2 rounded-full bg-green-500 text-white shadow-md">
      Verify
    </button>
  </div>
  
  
</div>