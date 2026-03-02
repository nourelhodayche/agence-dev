@extends('frontend.layouts.app')
@section('title', 'Index Three')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/css/style-sky-blue.css') }}">
@endsection
@section('content')

    <!-- header area -->
    @include('frontend.includes.headers.headerThree')
    <!-- header area end -->

    <!-- ==== topbar start ==== -->
<div class="topbar d-none d-lg-block">
    <div class="container custom-container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-7">
                <div class="topbar__list-wrapper">
                    <ul class="topbar__list">
                        <li class="d-none d-xl-flex">Besoin de conseils en digital ?<a href="{{ route('Contact') }}"> Cliquez ici </a>
                        </li>
                        <li><a href="mailto:n.yche@devcreativ.com"><i class="fas fa-envelope"></i>n.yche@devcreativ.com</a>
                        </li>
                        <li><a href="tel:2305-587-3407"><i class="fas fa-phone-alt"></i>+2(305)
                                587-3407</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="topbar__items justify-content-end">
                    {{-- <div class="select-country">
                        <select name="country" class="country-select select single-select">
                            <option data-flag="fi-gb-eng">English</option>
                            <option data-flag="fi-us">Spanish</option>

                        </select>
                    </div>
                    <div class="select-currency">
                        <select name="currency" class="currency-select select single-select">
                            <option value="usd">USD</option>
                            <option value="gbp">GBP</option>
                            <option value="aud">AUD</option>
                            <option value="euro">Euro</option>
                        </select>
                    </div> --}}
                    <div class="social">
                        <a href="https://www.facebook.com/" target="_blank" aria-label="Partagez-nous sur Facebook"
                            title="facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        {{-- <a href="https://vimeo.com/" target="_blank" aria-label="share us on vimeo" title="vimeo">
                            <i class="fab fa-vimeo-v"></i>
                        </a> --}}
                        <a href="https://x.com/" target="_blank" aria-label="Partagez-nous sur X" title="X (twitter)">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/" target="_blank" aria-label="Partagez-nous sur LinkedIn"
                            title="linkedin">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- page title start -->
    <div class="banner-area bg-relative banner-area-2 pb-0 bg-cover"
        style="background-image: url('{{ asset('assets/img/banner-5/5.png') }}');">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 pb-xl-5 align-self-center">
                    <div class="banner-inner pe-xl-4 pb-5">
                        <h6 class="bg-base text-white subtitle wow animated fadeInLeft" data-wow-duration="0.8s"
                            data-wow-delay="0.3s">Nous façonnons l’avenir du digital</h6>
                        <h2 class="title text-white wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.6s">
                            Empowering Your Business With Artificial</h2>
                        <p class="content pe-xl-4 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.9s">
                            And In Order To Make A Business, Brand Advertising And Marketing Plays An Important Role.
                            Similarly, In</p>
                        <a class="btn btn-border-base wow animated fadeInLeft" data-wow-duration="0.8s"
                            data-wow-delay="0.6s" href="{{ route('about') }}">Découvrez qui nous sommes<i class="fa fa-plus"></i></a>
                        <div class="d-inline-block align-self-center wow animated fadeInLeft" data-wow-duration="0.8s"
                            data-wow-delay="0.7s">
                            <a class="video-play-btn-hover" href="https://www.youtube.com/watch?v=2elCJ7n3yuk">
                                <img src="{{ asset('assets/img/video.svg') }}" alt="img">
                                <h6 class="text-white d-inline-block">What is a web agency?</h6>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-9 align-self-end wow animated fadeInRight" data-wow-duration="0.8s"
                    data-wow-delay="0.3s">
                    <div class="banner-thumb-2 mt-4 mt-lg-0">
                        <div class="main-img-wrap">
                            <img class="banner-animate-img banner-animate-img-1 left_image_bounce"
                                src="{{ asset('assets/img/banner-5/4.png') }}" alt="img">
                            <img class="banner-animate-img banner-animate-img-3 top_image_bounce"
                                src="{{ asset('assets/img/banner-5/3.png') }}" alt="img">
                            <img class="main-img" src="{{ asset('assets/img/banner-5/1.png') }}" alt="img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- banner end -->
    <!-- about area start -->
    <div class="about-area pd-top-120 pd-bottom-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="about-thumb-inner">
                        <img class="animate-img-3 z-index-2 top_image_bounce" src="{{ asset('assets/img/about/20.png') }}"
                            alt="img">
                        <img class="main-img" src="{{ asset('assets/img/about/21.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-6 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="section-title mb-0 ps-xl-5">
                        <h6 class="sub-title">ABOUT COMPANY</h6>
                        <h2 class="title">Experience intelligence like never before</h2>
                        <p class="content mb-4">You can access SaaS applications through a web browser or mobile app, as
                            long as you have an internet connection.</p>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="single-list-inner style-check style-heading style-check mb-3">
                                    <li><i class="fas fa-check-circle"></i> Mistakes To Avoid to the</li>
                                    <li><i class="fas fa-check-circle"></i> Your Startup industry stan</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="single-list-inner style-check style-heading style-check mb-3">
                                    <li><i class="fas fa-check-circle"></i> Mistakes To Avoid to the</li>
                                    <li><i class="fas fa-check-circle"></i> Your Startup industry stan</li>
                                </ul>
                            </div>
                        </div>
                        <a class="btn btn-base border-radius-5" href="{{ route('about') }}">Découvrez qui nous sommes<i
                                class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about area end -->
    <!-- service area start -->
    <div class="service-area bg-gray bg-relative pd-top-120 pd-bottom-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">Our Best Service</h6>
                        <h2 class="title">Unlocking The Potential Of Data With Ai</h2>
                    </div>
                </div>
            </div>
            <div class="row custom-no-gutter">
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner-3 single-service-inner-3-left wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="{{ asset('assets/img/service-icon/7.svg') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3"><a href="{{ route('serviceDetails') }}">AI Consult</a></h5>
                            <p class="mb-0">Aliquam eros justo, posuere loborti inh thi viverra coin design here laoreet
                                min ouimatti posuere lorem</p>
                        </div>
                    </div>
                    <div class="single-service-inner-3 single-service-inner-3-left wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="{{ asset('assets/img/service-icon/8.svg') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3"><a href="{{ route('serviceDetails') }}">Data Mind</a></h5>
                            <p class="mb-0">Aliquam eros justo, posuere loborti inh thi viverra coin design here laoreet
                                min ouimatti posuere lorem</p>
                        </div>
                    </div>
                    <div class="single-service-inner-3 single-service-inner-3-left mb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="{{ asset('assets/img/service-icon/9.svg') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3"><a href="{{ route('serviceDetails') }}">IntelliSense</a></h5>
                            <p class="mb-0">Aliquam eros justo, posuere loborti inh thi viverra coin design here laoreet
                                min ouimatti posuere lorem</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 bg-blue-right d-lg-inline-block d-none">
                    <div class="service-thumb service-middle-section align-self-end wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <img src="{{ asset('assets/img/about/22.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner-3 single-service-inner-3-right wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="{{ asset('assets/img/service-icon/10.svg') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3"><a href="{{ route('serviceDetails') }}">Neural Solutions</a></h5>
                            <p class="mb-0">Aliquam eros justo, posuere loborti inh thi viverra coin design here laoreet
                                min ouimatti posuere lorem</p>
                        </div>
                    </div>
                    <div class="single-service-inner-3 single-service-inner-3-right wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="{{ asset('assets/img/service-icon/11.svg') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3"><a href="{{ route('serviceDetails') }}">Wise Logic</a></h5>
                            <p class="mb-0">Aliquam eros justo, posuere loborti inh thi viverra coin design here laoreet
                                min ouimatti posuere lorem</p>
                        </div>
                    </div>
                    <div class="single-service-inner-3 single-service-inner-3-right mb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.9s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="{{ asset('assets/img/service-icon/12.svg') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3"><a href="{{ route('serviceDetails') }}">Smart Vision</a></h5>
                            <p class="mb-0">Aliquam eros justo, posuere loborti inh thi viverra coin design here laoreet
                                min ouimatti posuere lorem</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- service area end -->
    <!-- case-study-area start -->
    <div class="case-study-area pd-top-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">WORK GALLERY</h6>
                        <h2 class="title">Artificial Intelligence Real Results</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 col-md-6">
                    <div class="single-case-study-inner style-2 wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service/11.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Mind Tech</a></h5>
                            <a class="cat" href="#">Las vegas</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="single-case-study-inner style-2 wow animated fadeInUp" data-wow-duration="0.8s"
                                data-wow-delay="0.3s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/service/12.png') }}" alt="img">
                                </div>
                                <div class="details">
                                    <h5><a href="{{ route('projectDetails') }}">Wise Mind</a></h5>
                                    <a class="cat" href="#">Las vegas</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="single-case-study-inner style-2 wow animated fadeInUp" data-wow-duration="0.8s"
                                data-wow-delay="0.3s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/service/13.png') }}" alt="img">
                                </div>
                                <div class="details">
                                    <h5><a href="{{ route('projectDetails') }}">Tecnology Farms</a></h5>
                                    <a class="cat" href="#">Las vegas</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-case-study-inner style-2 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service/12.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Neural Logic.</a></h5>
                            <a class="cat" href="#">California</a>
                        </div>
                    </div>
                    <div class="single-case-study-inner style-2 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service/15.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">AI Farms</a></h5>
                            <a class="cat" href="#">California</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- case-study-area start -->
    <!-- about area start -->
    <div class="about-area about-area-margin-bottom pd-top-120">
        <div class="container">
            <div class="box-shadow bg-white z-index-2 border-radius-5 p-xl-5 p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about-thumb-inner pe-xl-5 pb-5 me-xl-4 wow animated fadeInLeft"
                            data-wow-duration="0.8s" data-wow-delay="0.3s">
                            <img class="animate-img-4 top_image_bounce z-index-2"
                                src="{{ asset('assets/img/about/24.png') }}" alt="img">
                            <img class="main-img" src="{{ asset('assets/img/about/23.png') }}" alt="img">
                            <a class="video-play-btn-hover z-index-2"
                                href="https://www.youtube.com/watch?v=2elCJ7n3yuk"><img
                                    src="{{ asset('assets/img/video.svg') }}" alt="img"></a>
                        </div>
                    </div>
                    <div class="col-lg-6 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="section-title mt-5 mt-lg-0 mb-0">
                            <h6 class="sub-title">ABOUT COMPANY</h6>
                            <h2 class="title">Innovation Through Is Intelligence</h2>
                            <p class="content">Aliquam eros justo, posuere in lobortis non, viverra laoreet augue. Sed des
                                mattisi fermentum ullamcorper risus sollicitudin vel. Fusce nec egestas leo mattis oui
                                fermentum dui.</p>
                            <p class="small-title">Vestibulum molestie pharetra dictum Integer interdum gravida urna sed
                                fringilla dolor maximus.</p>
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <div class="image-hover-rotate border-1 p-4 border-radius-5 text-center">
                                        <div class="thumb mb-3">
                                            <img class="rotate-img" src="{{ asset('assets/img/about/25.png') }}"
                                                alt="img">
                                        </div>
                                        <div class="details">
                                            <h6 class="mb-0">Cyber synapse</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="image-hover-rotate border-1 p-4 border-radius-5 text-center">
                                        <div class="thumb mb-3">
                                            <img class="rotate-img" src="{{ asset('assets/img/about/26.png') }}"
                                                alt="img">
                                        </div>
                                        <div class="details">
                                            <h6 class="mb-0">Cyber synapse</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="image-hover-rotate border-1 p-4 border-radius-5 text-center">
                                        <div class="thumb mb-3">
                                            <img class="rotate-img" src="{{ asset('assets/img/about/27.png') }}"
                                                alt="img">
                                        </div>
                                        <div class="details">
                                            <h6 class="mb-0">Cyber synapse</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about area end -->
    <!-- team area start -->
    <div class="team-area bg-relative pd-top-120 pd-bottom-90"
        style="background-image: url('{{ asset('assets/img/bg/15.png') }}');">
        <div class="container pd-top-120">
            <div class="row">
                <div class="col-lg-5">
                    <div class="section-title style-white wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">MEET OUR EXPERTS</h6>
                        <h2 class="title">Innovation Through Is Intelligence</h2>
                    </div>
                </div>
            </div>
            <div class="team-slider owl-carousel slider-control-square slider-control-right-top">
                <div class="item">
                    <div class="single-team-inner text-center border-radius-5 bg-white">
                        <div class="thumb bg-gray border-radius-5">
                            <img src="{{ asset('assets/img/team/1.png') }}" alt="img">
                            <ul class="team-social-inner border-radius-5">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('teamDetails') }}">Devon Lane</a></h5>
                            <p>SEO Department</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-team-inner text-center border-radius-5 bg-white">
                        <div class="thumb bg-gray border-radius-5">
                            <img src="{{ asset('assets/img/team/2.png') }}" alt="img">
                            <ul class="team-social-inner border-radius-5">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('teamDetails') }}">Darrell Steward</a></h5>
                            <p>It Department</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-team-inner text-center border-radius-5 bg-white">
                        <div class="thumb bg-gray border-radius-5">
                            <img src="{{ asset('assets/img/team/3.png') }}" alt="img">
                            <ul class="team-social-inner border-radius-5">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('teamDetails') }}">Bessie Cooper</a></h5>
                            <p>Software Department</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- team area end -->
    <!-- work-process-area start -->
    <div class="work-process-area bg-position-right pd-top-120 pd-bottom-90"
        style="background-image: url('{{ asset('assets/img/bg/16.png') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-title text-center pb-5 wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">WORK PROCESS</h6>
                        <h2 class="title">Empowering Your Business With Artificial</h2>
                    </div>
                </div>
            </div>
            <div class="work-process-area-inner-2">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="single-work-process-inner style-2 text-center wow animated fadeInUp"
                            data-wow-duration="0.8s">
                            <img class="line-img" src="{{ asset('assets/img/about/29.png') }}" alt="img">
                            <div class="thumb mb-3">
                                <img src="{{ asset('assets/img/icon/36.svg') }}" alt="img">
                            </div>
                            <div class="details">
                                <h5 class="mb-3">Assessment</h5>
                                <p class="content">Research ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="single-work-process-inner style-2 text-center wow animated fadeInUp"
                            data-wow-duration="0.8s" data-wow-delay="0.3s">
                            <img class="line-img" src="{{ asset('assets/img/about/30.png') }}" alt="img">
                            <div class="thumb mb-3">
                                <img src="{{ asset('assets/img/icon/37.svg') }}" alt="img">
                            </div>
                            <div class="details">
                                <h5 class="mb-3">Implementationplanning</h5>
                                <p class="content">Create ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="single-work-process-inner style-2 text-center wow animated fadeInUp"
                            data-wow-duration="0.8s" data-wow-delay="0.6s">
                            <img class="line-img" src="{{ asset('assets/img/about/29.png') }}" alt="img">
                            <div class="thumb mb-3">
                                <img src="{{ asset('assets/img/icon/38.svg') }}" alt="img">
                            </div>
                            <div class="details">
                                <h5 class="mb-3">Capabilities</h5>
                                <p class="content">Develope ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="single-work-process-inner style-2 text-center wow animated fadeInUp"
                            data-wow-duration="0.8s" data-wow-delay="0.9s">
                            <div class="thumb mb-3">
                                <img src="{{ asset('assets/img/icon/39.svg') }}" alt="img">
                            </div>
                            <div class="details">
                                <h5 class="mb-3">Innovation</h5>
                                <p class="content">Shop ipsum dolor sit consec tetur Malesuada sed diam in the</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- work-process-area end -->
    <!-- testimonial-area start -->
    <div class="testimonial-area bg-left-50 pd-top-120 pd-bottom-90"
        style="background-image: url('{{ asset('assets/img/about/28.png') }}');">
        <div class="row">
            <div class="col-xl-5 col-lg-7 offset-xl-5 offset-lg-4">
                <div class="bg-white box-shadow border-radius-5 p-xl-5 p-4 wow animated fadeInUp"
                    data-wow-duration="0.8s">
                    <div class="section-title">
                        <h6 class="sub-title">TESTIMONIAL</h6>
                        <h2 class="title">Revolutionizing The <br> Future With Ai</h2>
                    </div>
                    <ul class="nav testimonial-tab nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                                type="button" role="tab" aria-controls="home" aria-selected="true">
                                <img src="{{ asset('assets/img/testimonial/12.png') }}" alt="img">
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab"
                                data-bs-target="#profile" type="button" role="tab" aria-controls="profile"
                                aria-selected="false">
                                <img src="{{ asset('assets/img/testimonial/12.png') }}" alt="img">
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact"
                                type="button" role="tab" aria-controls="contact" aria-selected="false">
                                <img src="{{ asset('assets/img/testimonial/12.png') }}" alt="img">
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel"
                            aria-labelledby="home-tab">
                            <h4 class="pt-xl-5 pt-4">Albert Flores</h4>
                            <p>Senior Manager</p>
                            <p class="pb-0 border-top-1 pt-3 mt-3">It is a long established fact that a reader will be
                                distracted by the readable content of a page when looking at its layout.</p>
                        </div>
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <h4 class="pt-xl-5 pt-4">Alex Flores</h4>
                            <p>Senior Manager</p>
                            <p class="pb-0 border-top-1 pt-3 mt-3">It is a long established fact that a reader will be
                                distracted by the readable content of a page when looking at its layout.</p>
                        </div>
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <h4 class="pt-xl-5 pt-4">Robart Downly</h4>
                            <p>Senior Designer</p>
                            <p class="pb-0 border-top-1 pt-3 mt-3">It is a long established fact that a reader will be
                                distracted by the readable content of a page when looking at its layout.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- testimonial-area start -->
    <!-- blog-area start -->
    <div class="blog-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">RECENT BLOG</h6>
                        <h2 class="title">Discover a World of Sustainable Alternatives</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list style-3 wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/blog/4.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta">
                                <li><span><img src="{{ asset('assets/img/testimonial/1.png') }}" alt="img"></span>
                                    Admin</li>
                                <li><i class="far fa-calendar-alt"></i> Category</li>
                            </ul>
                            <h5 class="mb-3"><a href="{{ route('blogDetails') }}">Transforming businesses, one pixel at
                                    a
                                    time</a></h5>
                            <p>Lorem ipsum dolor sit consectetur Malesuada sed diam in the aliquam</p>
                            <div class="btn-wrap text-end pe-2">
                                <a class="read-more-text" href="{{ route('blogDetails') }}">Read More <i
                                        class="fa fa-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list style-3 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/blog/5.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta">
                                <li><span><img src="{{ asset('assets/img/testimonial/1.png') }}" alt="img"></span>
                                    Admin</li>
                                <li><i class="far fa-calendar-alt"></i> Category</li>
                            </ul>
                            <h5 class="mb-3"><a href="{{ route('blogDetails') }}">The Importance of a Strong Digital
                                    for
                                    Strategy</a></h5>
                            <p>Lorem ipsum dolor sit consectetur Malesuada sed diam in the aliquam</p>
                            <div class="btn-wrap text-end pe-2">
                                <a class="read-more-text" href="{{ route('blogDetails') }}">Read More <i
                                        class="fa fa-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list style-3 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/blog/6.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta">
                                <li><span><img src="{{ asset('assets/img/testimonial/1.png') }}" alt="img"></span>
                                    Admin</li>
                                <li><i class="far fa-calendar-alt"></i> Category</li>
                            </ul>
                            <h5 class="mb-3"><a href="{{ route('blogDetails') }}">Creating Engaging Content: A Guide
                                    for
                                    Digital</a></h5>
                            <p>Lorem ipsum dolor sit consectetur Malesuada sed diam in the aliquam</p>
                            <div class="btn-wrap text-end pe-2">
                                <a class="read-more-text" href="{{ route('blogDetails') }}">Read More <i
                                        class="fa fa-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- blog-area start -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerThree')
    <!-- footer area end -->
@endsection
