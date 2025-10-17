<!DOCTYPE html>
<html lang="en">
<head>
  @include('layouts.partials.head')
  @include('layouts.partials.styles')
</head>
<body>

  @include('layouts.partials.sidebar')

  @include('layouts.partials.navbar')

  <div class="main main-app p-3 p-lg-4">
    @yield('content')
    
    @include('layouts.partials.footer')
  </div><!-- main -->

  @include('layouts.partials.scripts')
</body>
</html>