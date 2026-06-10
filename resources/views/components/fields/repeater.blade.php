@props([
  'fields' => [],
  'data' => [],
])

@foreach ($fields as $field)

  @if($field['field'] == "Grid")
    @if(array_key_exists('children', $field))  
      <div class="grid mb-3 grid-cols-{{ array_key_exists('children', $field) ? count($field['children']) : "1" }}">
        <x-fields.repeater :fields="$field['children']"  />

        @forelse ($data as $item)
          @foreach ($field['children'] as $child)
            <div class="border print-border-gray text-center px-5 py-3">
              @if(array_key_exists('type', $child) && $child['type'] == "url")
                <a target="_blank" class="print-text-blue underline" href="{{$item[$child['id']] ?? ""}}">{{$item[$child['id']] ?? ""}}</a>
              @else
                {{$item[$child['id']] ?? ''}}
              @endif
            </div>
          @endforeach
        @empty
          <div class="border print-border-gray text-center px-5 py-3 col-span-{{ array_key_exists('children', $field) ? count($field['children']) : "1" }}">
            {{ "No Data Entered" }}
          </div>
        @endforelse
      </div>
    @endif
  @else
    <div class="border-2 print-border-gray print-bg-gray text-center px-5 py-3 font-bold">
      {{ array_key_exists('label', $field) ? $field['label'] : ( array_key_exists('id', $field) ? __('profile.'.$field['id']) : "" )}}
    </div>    
    
  @endif

@endforeach
