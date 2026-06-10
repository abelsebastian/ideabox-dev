@props([
  'field' => [],
  'application' => [],
  'open' => false,
])
<div>
  @if(array_key_exists('field', $field))

    @if($field['field'] == "Section")
      <div class="border print-border-gray mb-5" x-data="{open: {{$open ? "true" : "false"}}}">
        <div @click="open = !open" class="cursor-pointer hover:bg-gray-400 print-border-gray  px-5 py-3 font-bold flex justify-between" :class="open ? 'bg-gray-400' : 'print-bg-gray'">
          <div>
            {{$field['id']}}
          </div>
          <div x-text="open?'-':'+'"></div>
        </div>
        <div class="" x-ref="{{ Str::slug($field['id']) }}" :class=" open ? 'p-3'  : 'max-h-0 overflow-hidden' ">
          <x-fields.children :field="$field" :application="$application" />
        </div>
      </div>
    @elseif($field['field'] == "Placeholder")
      
    @elseif($field['field'] == "Grid")
    
      <x-fields.children :field="$field" :application="$application" />

    @elseif($field['field'] == "Repeater")
      <div class=" text-center px-5 py-3 font-bold">
        {{ array_key_exists('label', $field) ? $field['label'] : ( array_key_exists('id', $field) ? __('profile.'.$field['id']) : "" )}}
      </div>

      @if(array_key_exists('children', $field))  
        <x-fields.repeater :fields="$field['children']" :data="$application->{$field['id']}" />
      @endif
    @else

      <div class="flex">
        <div class="w-1/2 border px-5 py-3 font-semibold">        
          {{ array_key_exists('label', $field) ? $field['label'] : ( array_key_exists('id', $field) ? __('profile.'.$field['id']) : "" )}}
        </div>
        <div class="w-1/2 border px-5 py-3">
          @if($field['field'] == "MultiSelect")
            {{ implode(', ', $application->{$field['id']}) }}
          @elseif($field['field'] == "Toggle")
            {{ $application->{$field['id']} ? "Yes" : "No" }}
          @elseif($field['field'] == "FileUpload")
            @php
              $paths = explode( '/', $application->{$field['id']}  );
            @endphp
            @if ($application->{$field['id']})
              <a target="_blank" href="{{ URL::signedRoute('storage', [ $paths[1], $paths[2] ] ) }}" class="print-text-blue underline">View</a>
            @else
              Not Uploaded
            @endif
          @else
            @if(array_key_exists('type', $field) && $field['type'] == "url")
              <a target="_blank" class="print-text-blue underline" href="{{ $application->{$field['id']} }}">{{ $application->{$field['id']} }}</a>
            @else
              {{ $application->{$field['id']} ?? "No Data Entered" }}
            @endif
          @endif
        </div>
      </div>
      <x-fields.children :field="$field" :application="$application" />

    @endif

  @endif

</div>
