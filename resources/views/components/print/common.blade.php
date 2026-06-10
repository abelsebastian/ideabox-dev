@props([
  'field' => [],
  'application' => [],
  'last' => false
])

@if(array_key_exists('field', $field))

  @if($field['field'] == "Section")

    <table style="margin-bottom:25px">
      <tr>
        <td style="border: none; text-align:center;"> 
          {{-- Section Heading --}}
          <h2 style="color: #f26522;">
            {{$field['id']}}
          </h2>
        </td>
      </tr>
      <tr>
        <td style="border: none; padding:0;">
          {{-- Section Children --}}
          <x-print.children :field="$field" :application="$application" />
        </td>
      </tr>
    </table>
    
    @if(!$last)
      <page_break></page_break>
    @endif

  @elseif($field['field'] == "Placeholder")
    <table style="margin-bottom:10px;">
      <tr>
        <td style="text-align: center; font-size: 12px; font-style: italic; border: none; padding:0; padding-bottom: 10px;">
          {{$field['id']}}
        </td>
      </tr>
    </table>
  @elseif($field['field'] == "Grid")
    <table style="margin-bottom:0px;">
      <tr>
        <td style="border:none; padding: 0;">
          <x-print.children :field="$field" :application="$application" />
        </td>
      </tr>
    </table>
  @elseif($field['field'] == "Repeater")

    <table style="margin-bottom:10px;">
      <tr>
        <th>
          {{ array_key_exists('label', $field) ? $field['label'] : ( array_key_exists('id', $field) ? __('profile.'.$field['id']) : "" )}}
        </th>
      </tr>
      <tr>
        <td style="border:none; padding: 0;">
          @if(array_key_exists('children', $field))  
            <x-print.repeater :fields="$field['children']" :data="$application->{$field['id']}" />
          @endif
        </td>
      </tr>
    </table>

  @else

    <table>
      <tr>
        <td style="width: 300px;">      
          <strong>
            {{ array_key_exists('label', $field) ? $field['label'] : ( array_key_exists('id', $field) ? __('profile.'.$field['id']) : "" )}}          
          </strong>  
        </td>
        <td >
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
        </td>
      </tr>
    </table>

  @endif

@endif
