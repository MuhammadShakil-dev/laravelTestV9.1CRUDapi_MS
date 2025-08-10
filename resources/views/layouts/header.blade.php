  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex align-items-center">

      <div class="logo me-auto">
        <h1><a href="{{url('')}}">4D Tech</a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="{{url('')}}"><img src="{{url('public/assets/logo.png')}}" alt="" class="img-fluid"></a> -->
				

      </div>

      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <!-- <li><a class="nav-link scrollto " href="{{url('')}}">Dashboard/Home</a></li> -->
          <li><a class="nav-link scrollto " href="{{url('')}}">Home</a></li>
          <li class="dropdown"><a href=""><span> Laravel 9 CRUD</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a class="nav-link scrollto" href="{{url('view')}}">Bootstrap Modle Sample </a></li>
              <li><a class="nav-link scrollto" href="{{route('users.view')}}">Bootstrap Form Sample</a></li>
              <!-- <li><a class="nav-link scrollto" href="#testimonials">Using AJAX</a></li> -->
              <li class="dropdown"><a href="#"><span>Using AJAX Samples</span> <i class="bi bi-chevron-right"></i></a>
                <ul>
                  <li><a href="{{route('members.view')}}">Using AJAX Sample 1</a></li>
                  <li><a href="{{route('products.view')}}">Using AJAX Sample 2</a></li>
                  <li><a href="{{url('/show_students')}}">Using AJAX Sample 3</a></li>
                  <!-- <li><a href="{{url('/create_f')}}">Using AJAX Sample 4</a></li> -->
                  <li><a href="{{route('frinds.create_f')}}">Using AJAX Sample 4</a></li>
                  <!-- <li><a href="#">Deep Drop Down 5</a></li> -->
                </ul>
              </li>
            </ul>
          </li>

          <li class="dropdown"><a href=""><span>APIs Using Laravel 9</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a class="nav-link scrollto" href="{{route('intro.APIs')}}">intro APIs </a></li>
              <li><a class="nav-link scrollto" href="{{route('show.APIs')}}">Test APIs Using Laravel 9</a></li>
              <li><a class="nav-link scrollto" href="{{route('RESTful.APIs')}}">RESTful APIs Using Laravel 9</a></li>

            </ul> 
          </li>
          
          <!-- <li><a class="nav-link scrollto" href="{{route('show.APIs')}}">API in Laravel</a></li> -->
          
          <!-- <li><a class="nav-link scrollto " href="#Role and permissions">Role and permissions</a></li> -->
          <!-- <li><a class="nav-link scrollto" href="#Payment get way">Payment GetWay</a></li> -->
          <!-- <li><a class="nav-link scrollto" href="#contact">Contact</a></li> -->

        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

      <div class="header-social-links d-flex align-items-center">
        <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
        <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
        <!-- <a href="#" class="instagram"><i class="bi bi-instagram"></i></a> -->
        <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></i></a>
      </div>

    </div>
  </header><!-- End Header -->