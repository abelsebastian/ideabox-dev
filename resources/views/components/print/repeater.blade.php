@props([
  'fields' => [],
  'data' => [],
])

@foreach ($fields as $field)

  @if($field['field'] == "Grid")
    @if(array_key_exists('children', $field))  

      <table style="margin-bottom:0px;">
        <tr>
          <x-print.repeater :fields="$field['children']"  />
        </tr>

        @forelse ($data as $item)
          <tr>
            @foreach ($field['children'] as $child)
              <td class="text-center" style="width : {{ array_key_exists('children', $field) ? 100/count($field['children']) : "100" }}%">
                @if(array_key_exists('type', $child) && $child['type'] == "url")
                  <a target="_blank" class="print-text-blue underline" href="{{$item[$child['id']]}}">{{$item[$child['id']]}}</a>
                @else
                  {{$item[$child['id']] ?? ''}}
                @endif
              </td>
            @endforeach
          </tr>
        @empty
          <tr>
            <td colspan="{{count($field['children'])}}" style="text-align: center;">
              {{ "No Data Entered" }}
            </td>
          </tr>
        @endforelse

      </table>  

    @endif
  @else
    {{-- Repeater Header --}}
    <th>
      {{ array_key_exists('label', $field) ? $field['label'] : ( array_key_exists('id', $field) ? __('profile.'.$field['id']) : "" )}}
    </th>    
  @endif

@endforeach
