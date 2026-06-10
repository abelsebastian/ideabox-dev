@props([
  'field' => [],
  'application' => [],
])
@if(array_key_exists('children', $field))
  @foreach ($field['children'] as $child)
    <x-print.common :field="$child" :application="$application" />
  @endforeach
@endif