<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Revolve - Personal Magazine blog Template</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- theme meta -->
    <meta name="theme-name" content="revolve" />

    <!--Favicon-->
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') ?? '#' }}" type="image/x-icon">

    <!-- THEME CSS
 ================================================== -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}">
    <!-- Themify -->
    <link rel="stylesheet" href="{{ asset('plugins/themify/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/slick-carousel/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/slick-carousel/slick.css') }}">
    <!-- Slick Carousel -->
    <link rel="stylesheet" href="{{ asset('plugins/owl-carousel/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/owl-carousel/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/magnific-popup/magnific-popup.css') }}">
    <!-- manin stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="header-top bg-grey justify-content-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-2 col-md-4 text-center d-none d-lg-block">
                    <a class="navbar-brand " href="{{ route('home1') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="img-fluid">
                    </a>
                </div>

                <div class="col-lg-8 col-md-12">
                    <nav class="navbar navbar-expand-lg navigation-2 navigation">
                        <a class="navbar-brand text-uppercase d-lg-none" href="#">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="img-fluid">
                        </a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbar-collapse" aria-controls="navbar-collapse" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="ti-menu"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbar-collapse">
                            <ul id="menu" class="menu navbar-nav mx-auto">
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown"
                                        role="button" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        Home
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('home1') }}">Home 1</a>
                                        <a class="dropdown-item" href="{{ route('home2') }}">Home 2</a>
                                        <a class="dropdown-item" href="{{ route('home3') }}">Home 3</a>
                                        <a class="dropdown-item" href="{{ route('home4') }}">Home 4</a>
                                        <a class="dropdown-item" href="{{ route('home5') }}">Home 5</a>
                                    </div>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2"
                                        role="button" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        Blog Posts
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown2">
                                        <a class="dropdown-item" href="{{ route('blog.standard-fullwidth') }}">Standard
                                            Fullwidth</a>
                                        <a class="dropdown-item"
                                            href="{{ route('blog.standard-left-sidebar') }}">Standard Left
                                            Sidebar</a>
                                        <a class="dropdown-item"
                                            href="{{ route('blog.standard-right-sidebar') }}">Standard Right
                                            Sidebar</a>
                                    </div>
                                </li>

                                <li class="nav-item"><a href="{{ route('about') }}" class="nav-link">About</a></li>
                                <li class="nav-item"><a href="{{ route('fashion') }}" class="nav-link">Category</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown3"
                                        role="button" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        Post Format
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown3">
                                        <a class="dropdown-item" href="{{ route('video') }}">Video Formats</a>
                                        <a class="dropdown-item" href="{{ route('audio') }}">Audio Format</a>
                                        <a class="dropdown-item" href="{{ route('link') }}">Quote Format</a>
                                        <a class="dropdown-item" href="{{ route('gallery') }}">Gallery Format</a>
                                        <a class="dropdown-item" href="{{ route('image') }}">Image Format</a>
                                    </div>
                                </li>

                                <li class="nav-item"><a href="{{ route('contact') }}" class="nav-link">Contact</a>
                                <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link">Admin</a>
                                </li>
                            </ul>

                            <ul class="list-inline mb-0 d-block d-lg-none">
                                <li class="list-inline-item"><a href="#"><i class="ti-facebook"></i></a></li>
                                <li class="list-inline-item"><a href="#"><i class="ti-twitter"></i></a></li>
                                <li class="list-inline-item"><a href="#"><i class="ti-linkedin"></i></a></li>
                                <li class="list-inline-item"><a href="#"><i class="ti-pinterest"></i></a></li>
                            </ul>
                        </div>
                    </nav>
                </div>

                <div class="col-lg-2 col-md-4 col-6">
                    <div class="header-socials-2 text-right d-none d-lg-block">
                        <ul class="list-inline mb-0">
                            <li class="list-inline-item"><a href="#"><i class="ti-facebook"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="ti-twitter"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="ti-linkedin"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="ti-pinterest"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @yield('content')



    @php($posts = isset($posts) ? $posts : false);

    @if ($posts)


            {{ $posts->links() }}

        @else
            <div class="m-auto">
                <div class="pagination mt-5 pt-4">
                    <ul class="list-inline ">
                        <li class="list-inline-item"><a href="#" class="active">1</a></li>
                        <li class="list-inline-item"><a href="#">2</a></li>
                        <li class="list-inline-item"><a href="#">3</a></li>
                        <li class="list-inline-item"><a href="#" class="prev-posts"><i
                                    class="ti-arrow-right"></i></a></li>
                    </ul>
                </div>
            </div>
    @endif


    @php($flage = isset($flage) ? $flage : false);

    @if ($flage)
        @yield('extrafooter')
    @endif

    <div class="footer-btm mt-5 pt-4 border-top">
        <div class="row">
            <div class="col-lg-12">
                <ul class="list-inline footer-socials-2 text-center">
                    <li class="list-inline-item"><a href="#">Privacy policy</a></li>
                    <li class="list-inline-item"><a href="#">Support</a></li>
                    <li class="list-inline-item"><a href="#">About</a></li>
                    <li class="list-inline-item"><a href="#">Contact</a></li>
                    <li class="list-inline-item"><a href="#">Terms</a></li>
                    <li class="list-inline-item"><a href="#">Category</a></li>
                </ul>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="copyright text-center ">
                    @ copyright all reserved to <a href="https://themefisher.com/">themefisher.com</a>-2019
                </div>
            </div>
        </div>
    </div>
    </div>
    </section>


    <!-- THEME JAVASCRIPT FILES
================================================== -->
    <!-- initialize jQuery Library -->
    <script src="{{ asset('plugins/jquery/jquery.js') }}"></script>
    <!-- Bootstrap jQuery -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/popper.min.js') }}"></script>
    <!-- Owl caeousel -->
    <script src="{{ asset('plugins/owl-carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('plugins/slick-carousel/slick.min.js') }}"></script>
    <script src="{{ asset('plugins/magnific-popup/magnific-popup.js') }}"></script>
    <!-- Instagram Feed Js -->
    <script src="{{ asset('plugins/instafeed-js/instafeed.min.js') }}"></script>
    <!-- Google Map -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCC72vZw-6tGqFyRhhg5CkF2fqfILn2Tsw"></script>
    <script src="{{ asset('plugins/google-map/gmap.js') }}"></script>
    <!-- main js -->
    <script src="{{ asset('js/custom.js') }}"></script>


</body>

</html>
