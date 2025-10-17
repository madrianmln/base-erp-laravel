<!-- Required meta tags -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Meta -->
<meta name="description" content="{{ $metaDescription ?? 'ELP APP - Laravel Application' }}">
<meta name="author" content="{{ $metaAuthor ?? 'ELP APP' }}">

<!-- Favicon -->
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('build/assets/img/favicon.png') }}">

<title>{{ $pageTitle ?? 'ELP APP' }}</title>

<!-- Vendor CSS -->
<link rel="stylesheet" href="{{ asset('build/lib/remixicon/fonts/remixicon.css') }}">
<link rel="stylesheet" href="{{ asset('build/lib/jqvmap/jqvmap.min.css') }}">
<link rel="stylesheet" href="{{ asset('build/lib/apexcharts/apexcharts.css') }}">

<!-- Template CSS -->
<link rel="stylesheet" href="{{ asset('build/assets/css/style.min.css') }}">

<!-- Custom CSS -->
@stack('styles')
