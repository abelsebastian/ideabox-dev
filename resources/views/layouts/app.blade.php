@extends('layouts.backend.base')

@section('content')
  @include('layouts.backend.sidebar')

  <div class="flex flex-col flex-auto w-full min-w-0 min-h-screen bg-gray-50">
    @include('layouts.backend.top')

    <div class="">
      {{$slot}}
    </div>

  </div>
@endsection

@push('script')
  <script src="/js/home.js"></script>
@endpush