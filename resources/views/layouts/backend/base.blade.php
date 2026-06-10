<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>{{config('app.name')}}</title>
  
  <link rel="shortcut icon" type="image/x-icon" href="/favicon.png">
  <link rel="stylesheet" href="{{mix('css/app.css')}}">
  @livewireStyles
</head>
<body>
  
  <div class="root">

    @yield('content')

  </div>

  @livewireScripts
  <script src="{{mix('js/app.js')}}" defer></script>
  @livewire('livewire-ui-modal')
  <x-livewire-alert::scripts />
  @stack('script')
</body>
</html>