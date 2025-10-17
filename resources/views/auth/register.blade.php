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

  <title>ELP APP - Sign Up</title>

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="{{ asset('build/lib/remixicon/fonts/remixicon.css') }}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('build/assets/css/style.min.css') }}">
</head>
<body class="page-sign">

  <div class="card card-sign">
    <div class="card-header">
      <a href="{{ route('dashboard') }}" class="header-logo mb-4">ELP APP</a>
      <h3 class="card-title">Create Account</h3>
      <p class="card-text">Please fill in the information below to create your account.</p>
    </div><!-- card-header -->
    
    <div class="card-body">
      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
          <label class="form-label">Full Name</label>
          <input type="text" 
                 class="form-control @error('name') is-invalid @enderror" 
                 name="name" 
                 value="{{ old('name') }}" 
                 placeholder="Enter your full name"
                 required 
                 autofocus 
                 autocomplete="name">
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label class="form-label">Username</label>
          <input type="text" 
                 class="form-control @error('username') is-invalid @enderror" 
                 name="username" 
                 value="{{ old('username') }}" 
                 placeholder="Enter your username"
                 required 
                 autocomplete="username">
          @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label class="form-label">Email address</label>
          <input type="email" 
                 class="form-control @error('email') is-invalid @enderror" 
                 name="email" 
                 value="{{ old('email') }}" 
                 placeholder="Enter your email address"
                 required 
                 autocomplete="email">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label class="form-label">Password</label>
          <input type="password" 
                 class="form-control @error('password') is-invalid @enderror" 
                 name="password" 
                 placeholder="Enter your password"
                 required 
                 autocomplete="new-password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label class="form-label">Confirm Password</label>
          <input type="password" 
                 class="form-control @error('password_confirmation') is-invalid @enderror" 
                 name="password_confirmation" 
                 placeholder="Confirm your password"
                 required 
                 autocomplete="new-password">
          @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="terms" required>
            <label class="form-check-label" for="terms">
              I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a>
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-sign">Create Account</button>
      </form>

      <div class="divider"><span>or sign up with</span></div>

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
      </div><!-- row -->
    </div><!-- card-body -->
    
    <div class="card-footer">
      Already have an account? <a href="{{ route('login') }}">Sign In</a>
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
