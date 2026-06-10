@extends('layouts.backend.base')

@section('content')
<section class="w-full h-screen bg-blue-50">
  <div class="container flex flex-col items-center justify-center h-full mx-auto">
    <div class="px-5 py-16 text-center bg-white rounded-md shadow-md sm:w-1/3">
      <h1 class="mb-5 text-4xl font-bold text-red-500">Permission Denied</h1>
      <p class="text-gray-800">
        You have performed an unauthorized action
      </p>
      <p class="my-5 text-gray-500">
        Access to this page have been restricted by administrator
      </p>
      <a href="/" class="px-3 py-2 text-sm inline-flex items-center rounded-full shadow bg-green-400 text-white">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <line x1="5" y1="12" x2="11" y2="18"></line>
          <line x1="5" y1="12" x2="11" y2="6"></line>
        </svg>
        {{__("Take me home")}}
      </a>
    </div>
  </div>
</section>
@endsection