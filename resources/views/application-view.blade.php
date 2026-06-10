@extends('layouts.backend.base')

@section('content')
  <div class="w-full">

    <div class="flex items-center justify-center pt-20">
      <img src="/img/logo.svg" alt="" class="h-24">
    </div>

    <div class="p-8">
      <div class="container mx-auto bg-white shadow-md p-5">
        
        @foreach ($fields as $field)
            <x-fields.common :field="$field" :application="$application" :open="true" />
        @endforeach
        
      </div>
    </div>
    
  </div>
@endsection