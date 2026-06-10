@push('script')
  @if(isset($this->confirmable))
  <script>
    document.addEventListener('DOMContentLoaded', function () { 

      @this.on('confirmDialog', (text) => {
        if(confirm(text)){
          @this.call("{{$this->confirm_action}}");
        }
      });

    })
  </script>
  @endif
@endpush