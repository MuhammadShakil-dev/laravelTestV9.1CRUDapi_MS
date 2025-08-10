@extends('layouts.master')

@section('content')

  <main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <ol>
          <li><a href="{{url('')}}">Dashboard</a></li>
          <li>Laravel Test</li>
        </ol>
        <h2>Laravel Test</h2>

      </div>
    </section><!-- End Breadcrumbs -->

    
    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">

        <div class="section-title" data-aos="fade-up">
          <h2>Laravel Test</h2>
          <p>Laravel Test for Practice purpose have Bootstrap Laravel Crud and AJAX Laravel CRUD, API and RESTful APIs using Laravel 9.1 </p>
        </div>

        <div class="row">
          <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in">
            <div class="icon-box icon-box-pink">
              <div class="icon"><i class="bx bxl-dribbble"></i></div>
              <h4 class="title"><a href="">Laravel 9.1 CRUD</a></h4>
               <p class="description">Laravel CRUD have the follwing Opertion<br>
                  Laravel 9.1 CRUD Using bootstrap Modal and bootstrap Form <br>
                    </p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="100">
            <div class="icon-box icon-box-cyan">
              <div class="icon"><i class="bx bx-file"></i></div>
              <h4 class="title"><a href="{{route('intro.APIs')}}">Laravel 9.1 CRUD Using AJAX </a></h4>
              <p class="description">CRUD Using AJAX (Sample 1, 2, 3, 4) <br> And also in Sample 2 have Pagination and Live Search</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="200">
            <div class="icon-box icon-box-green">
              <div class="icon"><i class="bx bx-tachometer"></i></div>
              <h4 class="title"><a href="">APIs Using Laravel 9.1</a></h4>
              <p class="description">Test APIs Using Laravel 9 <br> RESTful APIs Using Laravel</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="300">
            <div class="icon-box icon-box-blue">
              <div class="icon"><i class="bx bx-world"></i></div>
              <h4 class="title"><a href="">RESTful APIs Laravel 9.1</a></h4>
              <p class="description">Using <br>
                   1: ['middleware' => 'auth:sanctum'] <br>
                   2: RESTful Get, Post, Update and Delete <br>
                   3: apiResource <br>
                   4: RESTful API File Upload and download 

                  </p>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Services Section -->

  </main><!-- End #main -->
  
  

  @endsection
  


