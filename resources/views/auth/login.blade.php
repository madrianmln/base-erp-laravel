<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Meta -->
  <meta name="description" content="">
  <meta name="author" content="ELP APP">

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('build/assets/img/favicon.png') }}">

  <title>ELP APP - Sign In</title>

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="{{ asset('build/lib/remixicon/fonts/remixicon.css') }}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('build/assets/css/style.min.css') }}">
  <style type="text/css">
		.img-logo {
			width: 150px;
			object-fit: contain;
			margin-left: -25px;
		}
	</style>
</head>
<body class="page-sign">

  <div class="card card-sign">
    <div class="card-header">
      <!-- <a href="{{ route('launcher') }}" class="header-logo mb-4">ELP APP</a> -->
      <center>
          <a href="/auth" class="mb-4">
              <img src="{{URL::asset('build/assets/img/logo-elp.png')}}" class="img-logo">
          </a>
      </center>
      <!-- <h3 class="card-title">Sign In</h3>
      <p class="card-text">Welcome back! Please signin to continue.</p> -->
    </div><!-- card-header -->
    
    <div class="card-body">
      <!-- Session Status -->
      @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
          {{ session('status') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
          <label class="form-label">Username or Email</label>
          <input type="text" 
                 class="form-control @error('login') is-invalid @enderror" 
                 name="login" 
                 value="{{ old('login') }}" 
                 placeholder="Enter your username or email"
                 required 
                 autofocus 
                 autocomplete="username">
          @error('login')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label class="form-label d-flex justify-content-between">
            Password 
            <!-- @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}">Forgot password?</a>
            @endif -->
          </label>
          <input type="password" 
                 class="form-control @error('password') is-invalid @enderror" 
                 name="password" 
                 placeholder="Enter your password"
                 required 
                 autocomplete="current-password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- <div class="mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember_me" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember_me">
              Remember me
            </label>
          </div>
        </div> -->

        <button type="submit" class="btn btn-primary btn-sign">Sign In</button>
      </form>

      <!-- <div class="divider"><span>or sign in with</span></div>

      <div class="row gx-2">
        <div class="col">
          <button class="btn btn-facebook" disabled>
            <i class="ri-facebook-fill"></i> Facebook
          </button>
        </div>
        <div class="col">
          <button class="btn btn-google" disabled>
            <i class="ri-google-fill"></i> Google
          </button>
        </div>
      </div> -->
    </div><!-- card-body -->
    
    <div class="card-footer">
      Don't have an account? <a href="{{ route('register') }}">Create an Account</a>
    </div><!-- card-footer -->
  </div><!-- card -->

  <script src="{{ asset('build/lib/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('build/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script>
    'use strict'

    var skinMode = localStorage.getItem('skin-mode');
    if(skinMode) {
      $('html').attr('data-skin', 'dark');
    }
  </script>
</body>
</html>
