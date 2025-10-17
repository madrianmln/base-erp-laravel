<!-- Vendor Scripts -->
<script src="{{ asset('build/lib/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('build/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('build/lib/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('build/lib/chart.js/chart.min.js') }}"></script>
<script src="{{ asset('build/lib/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('build/lib/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<script src="{{ asset('build/lib/apexcharts/apexcharts.min.js') }}"></script>

<!-- Template Scripts -->
<script src="{{ asset('build/assets/js/script.js') }}"></script>
<script src="{{ asset('build/assets/js/db.data.js') }}"></script>
<script src="{{ asset('build/assets/js/db.sales.js') }}"></script>

<!-- Custom Scripts -->
@stack('scripts')
