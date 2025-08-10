<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>4D Tech Laravel CRUD</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
    <meta name="csrf-token" content="{{ csrf_token() }}">
  

  <!-- Favicons --> 
  <link href="{{asset('public/assets/img/favicon.png')}}" rel="icon">
  <link href="{{asset('public/assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->

  <link href="{{asset('public/assets/otherassets/vendor/aos/aos.css')}}" rel="stylesheet">
  <!-- <link href="{{asset('public/assets/otherassets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet"> -->
	<link rel="stylesheet" href="{{asset('public/assets/bootstrap/bootstrap-5.3.0/css/bootstrap.css')}}">
	<link rel="stylesheet" href="{{asset('public/assets/bootstrap/bootstrap-5.3.0/css/bootstrap.min.css')}}">
  <link href="{{asset('public/assets/otherassets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{asset('public/assets/otherassets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
  <link href="{{asset('public/assets/otherassets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
  <link href="{{asset('public/assets/otherassets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{asset('public/assets/otherassets/css/style.css')}}" rel="stylesheet">
   <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('public/assets/fontawesome-free-6.3.0/css/all.min.css')}}">
  
  <!-- --------------------------------------------------------- -->
   <link href='http://fonts.googleapis.com/css?family=Lato:400,700' rel='stylesheet' type='text/css'>
  <!-- Ajax or JQuery File -->
  <script src="{{asset('public/assets/ajax&jquery/jquery-3.6.4.js')}}"></script>
  <!-- --------------------------------------------------------- -->
  <!-- toastr Message -->
  <link rel="stylesheet" href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css">

</head>

<body>
  
    <!-- ======= Header ======= -->
     @include('layouts.header')
    <!-- End Header -->
  
	  <!-- main content-->
    @yield('content')


    <!-- ======= Footer ======= -->
    <!-- End Footer -->

    <!-- ======= Footer ======= -->
    @include('layouts.footer')

    <!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script src="{{asset('public/assets/bootstrap/bootstrap-5.3.0/js/bootstrap.js')}}"></script>
  <!-- Vendor JS Files --> 
  <script src="{{asset('public/assets/otherassets/vendor/aos/aos.js')}}"></script>
  <script src="{{asset('public/assets/otherassets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('public/assets/otherassets/vendor/glightbox/js/glightbox.min.js')}}"></script>
  <script src="{{asset('public/assets/otherassets/vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
  <script src="{{asset('public/assets/otherassets/vendor/swiper/swiper-bundle.min.js')}}"></script>
  <script src="{{asset('public/assets/otherassets/vendor/php-email-form/validate.js')}}"></script>

  <!-- Template Main JS File -->
  <script src="{{asset('public/assets/otherassets/js/main.js')}}"></script>
  <!-- toastr Message -->
  <script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>


</body>

</html>