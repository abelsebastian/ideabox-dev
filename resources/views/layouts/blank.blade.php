@extends('layouts.backend.base')

@section('content')
  

  <div class="flex flex-col flex-auto w-full min-w-0 min-h-screen bg-gray-50">

    <div class="">
      {{$slot}}
    </div>

  </div>
@endsection
