<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Scripts -->

    @include('includes.head')
    <!-- Styles -->
    @livewireStyles

    <style>
        .hero-section {
            background-image: url('https://asset.gecdesigns.com/img/background-templates/training-session-concept-isometric-background-template-1636896422357-cover.web');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
    </style>
</head>

<body>

    @include('includes.header')
    {{ $slot }}


    {{-- @stack('modals')--}}

    {{-- @livewireScripts --}}
    @include('includes.footer')

    <!-- Copyright Start -->
    <div class="container-fluid copyright text-light py-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a href="#">Ciskaj</a>, All Right Reserved.
                </div>

            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="theme/lib/wow/wow.min.js"></script>
    <script src="theme/lib/easing/easing.min.js"></script>
    <script src="theme/lib/waypoints/waypoints.min.js"></script>
    <script src="theme/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="theme/js/main.js"></script>
</body>

</html>