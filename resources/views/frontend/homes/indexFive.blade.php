@extends('frontend.layouts.app')
@section('title', 'Index Five')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/css/style-red.css') }}">
@endsection
@section('content')

    <!-- header area -->
    @include('frontend.includes.headers.headerFive')
    <!-- header area end -->


    <!-- ==== topbar start ==== -->
<div class="topbar d-none d-lg-block">
    <div class="container custom-container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-7">
                <div class="topbar__list-wrapper">
                    <ul class="topbar__list">
                        <li class="d-none d-xl-flex"> test  Besoin de conseils en digital ?<a href="#"> Cliquez ici </a>                        </li>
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
                        <a href="https://www.facebook.com/" target="_blank" aria-label="Partagez-nous sur Fcaebook"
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

    <!-- about area start -->
    <div id="about" class="about-area bg-black-ico pd-top-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-thumb-inner pe-xl-5 me-xl-5 wow animated fadeInLeft" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <img class="main-img" src="{{ asset('assets/img/home-10/15.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-6 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="section-title">
                        <h6 class="sub-title bg-none p-0 mb-3 color-base">About Me</h6>
                        <h2 class="title text-white">Best Result User <br> Experience</h2>
                        <p class="content mb-4 mb-xl-5 text-white">I am PHILIP, having professional experience of design
                            100+ clients over the World. I am dedicated to provide best service for you.</p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="single-about-inner-2">
                                    <div class="thumb mb-3">
                                        <img src="{{ asset('assets/img/home-10/13.png') }}" alt="img">
                                    </div>
                                    <div class="details">
                                        <h5 class="text-white">My Ambition</h5>
                                        <p class="text-white">I would like to work as a Graphics Designer in a world famous
                                            company. I want to expand my skill on Graphics Design industry.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-about-inner-2">
                                    <div class="thumb mb-3">
                                        <img src="{{ asset('assets/img/home-10/14.png') }}" alt="img">
                                    </div>
                                    <div class="details">
                                        <h5 class="text-white">My Purpose</h5>
                                        <p class="text-white">I want to be an online trainer who train junior designers for
                                            how can they easily build up their career in design industry.</p>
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
    <!-- inovating area start -->
    <div id="innovating" class="inovating-area pd-top-90">
        <div class="container">
            <div class="border-bottom-2 pb-4 mb-5">
                <div class="row">
                    <div class="col-lg-6">
                        <h2 class="text-white">Innovating For A Better Tomorrow</h2>
                    </div>
                    <div class="col-lg-6 align-self-center">
                        <nav class="inovating-tab text-lg-end mt-4 mt-lg-0">
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home"
                                    aria-selected="true">Experience</button>
                                <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                                    aria-selected="false">Education</button>
                                <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact"
                                    aria-selected="false">Biography</button>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Agiletech Agency</p>
                                    <h6 class="text-white">Framer Designer & Developer</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Huwai Technology</p>
                                    <h6 class="text-white">Web Application Manager</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Softech Agency</p>
                                    <h6 class="text-white">Front and End Developer</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Australia State University</p>
                                    <h6 class="text-white">Bachelor Degree Of information Technology</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Computer Science</p>
                                    <h6 class="text-white">Framer Designer & Developer</h6>
                                    <p class="text-white">Cambridge University / 2004 - 2007</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Bachelor Degree</p>
                                    <h6 class="text-white">Web Application Manager</h6>
                                    <p class="text-white">University of Tokyo / 2008 - 2010</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Master Degree</p>
                                    <h6 class="text-white">Front and End Developer</h6>
                                    <p class="text-white">Harvard University / 2012 - 2015/p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Australia State University</p>
                                    <h6 class="text-white">Bachelor Degree Of information Technology</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Agiletech Agency</p>
                                    <h6 class="text-white">Framer Designer & Developer</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Huwai Technology</p>
                                    <h6 class="text-white">Web Application Manager</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Softech Agency</p>
                                    <h6 class="text-white">Front and End Developer</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="media mb-4">
                                <div class="media-left color-base pe-3">
                                    <i class="fas fa-angle-double-right"></i>
                                </div>
                                <div class="media-body">
                                    <p class="text-white">Australia State University</p>
                                    <h6 class="text-white">Bachelor Degree Of information Technology</h6>
                                    <p class="text-white">2019 - Present</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- inovating area end -->
    <!-- service area start -->
    <div id="service" class="service-area bg-relative pd-top-110 pb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="section-title style-white wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title bg-none p-0 mb-3 color-base">Service</h6>
                        <h2 class="title">Service Offer From Me</h2>
                        <a class="me-2 btn btn-base" href="{{ route('service') }}">All Service <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="single-service-inner bg-gray border-radius-0 wow animated fadeInUp"
                                data-wow-duration="0.8s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/home-10/16.png') }}" alt="img">
                                </div>
                                <div class="details">
                                    <h5 class="text-white"><a href="{{ route('serviceDetails') }}">Website Design</a></h5>
                                    <p class="text-white mb-0">Lorem is Ipsum is simply is design iomyi is text Lorem Ipsum
                                        is simply is our busi Lorem is Ipsum is</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="single-service-inner bg-gray border-radius-0 wow animated fadeInUp"
                                data-wow-duration="0.8s" data-wow-delay="0.3s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/home-10/17.png') }}" alt="img">
                                </div>
                                <div class="details">
                                    <h5 class="text-white"><a href="{{ route('serviceDetails') }}">Logo Design</a></h5>
                                    <p class="text-white mb-0">Lorem is Ipsum is simply is design iomyi is text Lorem Ipsum
                                        is simply is our busi Lorem is Ipsum is</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="single-service-inner bg-gray border-radius-0 wow animated fadeInUp"
                                data-wow-duration="0.8s" data-wow-delay="0.6s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/home-10/18.png') }}" alt="img">
                                </div>
                                <div class="details">
                                    <h5 class="text-white"><a href="{{ route('serviceDetails') }}">Apps Development</a>
                                    </h5>
                                    <p class="text-white mb-0">Lorem is Ipsum is simply is design iomyi is text Lorem Ipsum
                                        is simply is our busi Lorem is Ipsum is</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="single-service-inner bg-gray border-radius-0 wow animated fadeInUp"
                                data-wow-duration="0.8s" data-wow-delay="0.9s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/home-10/19.png') }}" alt="img">
                                </div>
                                <div class="details">
                                    <h5 class="text-white"><a href="{{ route('serviceDetails') }}">Website
                                            Development</a></h5>
                                    <p class="text-white mb-0">Lorem is Ipsum is simply is design iomyi is text Lorem Ipsum
                                        is simply is our busi Lorem is Ipsum is</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- service area end -->
    <!-- about area start -->
    <div id="skill" class="about-area bg-black-ico pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 align-self-center">
                    <div class="about-thumb-inner wow animated fadeInLeft" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <img class="main-img" src="{{ asset('assets/img/home-10/20.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-7 align-self-center wow animated fadeInRight" data-wow-duration="0.8s"
                    data-wow-delay="0.3s">
                    <div class="section-title mt-5 mt-lg-0 mb-0">
                        <h6 class="sub-title bg-none p-0 mb-3 color-base">My skill</h6>
                        <h2 class="title text-white mb-4">My Path to Skill <br> Mastery</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="single-progressbar bg-transparent">
                                    <h6 class="text-white">HTML</h6>
                                    <div class="skill">
                                        <div style="width: 80%" class="skill-bar skill1 wow slideInLeft animated">
                                        </div>
                                        <p class="skill-count1"><span class="counter">80</span> %</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-progressbar bg-transparent">
                                    <h6 class="text-white">Wordpress</h6>
                                    <div class="skill">
                                        <div style="width: 90%" class="skill-bar skill1 wow slideInLeft animated">
                                        </div>
                                        <p class="skill-count1"><span class="counter">90</span> %</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-progressbar bg-transparent">
                                    <h6 class="text-white">Css</h6>
                                    <div class="skill">
                                        <div style="width: 60%" class="skill-bar skill1 wow slideInLeft animated">
                                        </div>
                                        <p class="skill-count1"><span class="counter">60</span> %</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-progressbar bg-transparent">
                                    <h6 class="text-white">After Effects</h6>
                                    <div class="skill">
                                        <div style="width: 75%" class="skill-bar skill1 wow slideInLeft animated">
                                        </div>
                                        <p class="skill-count1"><span class="counter">75</span> %</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-progressbar bg-transparent">
                                    <h6 class="text-white">Java Script</h6>
                                    <div class="skill">
                                        <div style="width: 70%" class="skill-bar skill1 wow slideInLeft animated">
                                        </div>
                                        <p class="skill-count1"><span class="counter">70</span> %</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-progressbar bg-transparent">
                                    <h6 class="text-white">Photoshop</h6>
                                    <div class="skill">
                                        <div style="width: 70%" class="skill-bar skill1 wow slideInLeft animated">
                                        </div>
                                        <p class="skill-count1"><span class="counter">70</span> %</p>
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
    <!-- gallery area start -->
    <div class="gallery-area bg-black-ico bg-relative">
        <div class="container">
            <div class="section-title style-white text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title bg-none p-0 mb-3 color-base">Portfolio</h6>
                <h2 class="title">Meet My Projects</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-case-study-inner style-4 wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-10/21.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="project-details">Tecnology Farms</a></h5>
                            <a class="cat" href="#">Las vegas</a>
                            <a class="right-arrow" href="#"><i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-case-study-inner style-4 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-10/22.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Tecnology Farms</a></h5>
                            <a class="cat" href="#">Las vegas</a>
                            <a class="right-arrow" href="#"><i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-case-study-inner style-4 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-10/23.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Tecnology Farms</a></h5>
                            <a class="cat" href="#">Las vegas</a>
                            <a class="right-arrow" href="#"><i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-case-study-inner style-4 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-10/24.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Tecnology Farms</a></h5>
                            <a class="cat" href="#">Las vegas</a>
                            <a class="right-arrow" href="#"><i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-case-study-inner style-4 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-10/25.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Tecnology Farms</a></h5>
                            <a class="cat" href="#">Las vegas</a>
                            <a class="right-arrow" href="#"><i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-case-study-inner style-4 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.9s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-10/26.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Tecnology Farms</a></h5>
                            <a class="cat" href="#">Las vegas</a>
                            <a class="right-arrow" href="#"><i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- gallery area end -->
    <!-- pricing-area start -->
    <div id="pricing" class="pricing-area pd-top-90 pd-bottom-90">
        <div class="container">
            <div class="section-title text-center style-white wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title bg-transparent p-0">My Pricing Plan</h6>
                <h2 class="title">Best Pricing Plan for You</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-2 bg-gray border-radius-30 wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <h5 class="mb-2 text-white">Logo Design</h5>
                        <h2 class="mb-4 text-white">$19</h2>
                        <ul>
                            <li class="text-white"><i class="far fa-check-circle"></i> 1 Minimalist logo</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Unique design</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Logo transparency</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Printable file</li>
                        </ul>
                        <a class="btn btn-base border-radius w-100" href="#">Choose Plan</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-2 bg-gray border-radius-30 price-active wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <h5 class="mb-2 text-white">Web Design</h5>
                        <h2 class="mb-4 text-white">$29</h2>
                        <ul>
                            <li class="text-white"><i class="far fa-check-circle"></i> 10 Figma design page</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Well organized layer</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Bootstrap 5 grid system</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Easily customizable</li>
                        </ul>
                        <a class="btn btn-base border-radius w-100" href="#">Choose Plan</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-2 bg-gray border-radius-30 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <h5 class="mb-2 text-white">Web Development</h5>
                        <h2 class="mb-4 text-white">$39</h2>
                        <ul>
                            <li class="text-white"><i class="far fa-check-circle"></i> 10 Dynamic page</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Easily customizable</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Bootstrap 5 template</li>
                            <li class="text-white"><i class="far fa-check-circle"></i> Responsive design</li>
                        </ul>
                        <a class="btn btn-base border-radius w-100" href="#">Choose Plan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- pricing-area start -->
    <!-- testimonial-area start -->
    <div id="testimonial" class="testimonial-area bg-gray position-relative pd-top-100 pd-bottom-100 me-xl-5 ms-xl-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="section-title style-white wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title bg-transparent color-base p-0">Testimonials</h6>
                        <h2 class="title">Amazing Feedbacks!</h2>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="single-testimonial-inner style-4 wow animated fadeInUp" data-wow-duration="0.8s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/home-10/28.png') }}" alt="img">
                                </div>
                                <p class="text-white">Contrary popular belief, Lorem in simply random text. It has roots a
                                    piece of classical Latin</p>
                                <div class="ratting-inner mt-3 mb-1">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <h6 class="text-white">Devon Lane</h6>
                                <p class="designation mb-0 text-white">Marketing Coordinator</p>
                                <div class="icon mb-2">
                                    <img src="{{ asset('assets/img/home-10/27.png') }}" alt="img">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="single-testimonial-inner style-4 wow animated fadeInUp" data-wow-duration="0.8s"
                                data-wow-delay="0.3s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/home-10/29.png') }}" alt="img">
                                </div>
                                <p class="text-white">Contrary popular belief, Lorem in simply random text. It has roots a
                                    piece of classical Latin</p>
                                <div class="ratting-inner mt-3 mb-1">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <h6 class="text-white">Devon Lane</h6>
                                <p class="designation mb-0 text-white">Marketing Coordinator</p>
                                <div class="icon mb-2">
                                    <img src="{{ asset('assets/img/home-10/27.png') }}" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-5">
                <div class="client-slider owl-carousel">
                    <div class="thumb">
                        <img src="{{ asset('assets/img/home-10/32.png') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/home-10/33.png') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/home-10/34.png') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/home-10/35.png') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/home-10/32.png') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- testimonial-area start -->
    <!-- blog-area start -->
    <div class="blog-area pd-top-110 pd-bottom-90">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center style-white wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title p-0 bg-transparent">My Blog</h6>
                        <h2 class="title">My Latest Written Blog</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list bg-gray wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb m-3 mb-0">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-10/36.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta ps-0">
                                <li class="text-white"><i class="far fa-user"></i> By Admin</li>
                            </ul>
                            <h5 class="mb-3 text-white"><a href="{{ route('blogDetails') }}">Desining Better Links for
                                    your
                                    upcomming Business</a></h5>
                            <a class="readmore-text text-white" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list bg-gray wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb m-3 mb-0">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-10/37.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta ps-0">
                                <li class="text-white"><i class="far fa-user"></i> By Admin</li>
                            </ul>
                            <h5 class="mb-3 text-white"><a href="{{ route('blogDetails') }}">Desining Better Links for
                                    your
                                    upcomming Business</a></h5>
                            <a class="readmore-text text-white" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list bg-gray wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb m-3 mb-0">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-10/38.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta ps-0">
                                <li class="text-white"><i class="far fa-user"></i> By Admin</li>
                            </ul>
                            <h5 class="mb-3 text-white"><a href="{{ route('blogDetails') }}">Desining Better Links for
                                    your
                                    upcomming Business</a></h5>
                            <a class="readmore-text text-white" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- blog-area start -->
    <!-- contact-area start -->
    <div id="contact" class="contact-area pd-bottom-90">
        <div class="container">
            <div class="bg-gray pd-top-90 pd-bottom-100 pe-xl-5 pe-4 ps-xl-5 ps-4">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-10">
                        <div class="section-title text-center style-white wow animated fadeInUp" data-wow-duration="0.8s">
                            <h6 class="sub-title p-0 bg-transparent">Contact me Today</h6>
                            <h2 class="title">Reach Out to Me with Your Inquiry Now</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="border-2 p-xl-4 p-3">
                            <div class="media mb-3 border-bottom-2 pb-4 mb-4 wow animated fadeInUp"
                                data-wow-duration="0.8s">
                                <div class="media-left me-3">
                                    <img src="{{ asset('assets/img/home-10/39.png') }}" alt="img">
                                </div>
                                <div class="media-body align-self-center">
                                    <h6 class="mb-0 text-white">Email</h6>
                                    <p class="mb-0 fw-400 text-white">Company@mail.com</p>
                                </div>
                            </div>
                            <div class="media mb-3 border-bottom-2 pb-4 mb-4 wow animated fadeInUp"
                                data-wow-duration="0.8s" data-wow-delay="0.3s">
                                <div class="media-left me-3">
                                    <img src="{{ asset('assets/img/home-10/40.png') }}" alt="img">
                                </div>
                                <div class="media-body align-self-center">
                                    <h6 class="mb-0 text-white">Contacts</h6>
                                    <p class="mb-0 fw-400 text-white">012 345 678 9101</p>
                                </div>
                            </div>
                            <div class="media wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                                <div class="media-left me-3">
                                    <img src="{{ asset('assets/img/home-10/41.png') }}" alt="img">
                                </div>
                                <div class="media-body align-self-center">
                                    <h6 class="mb-0 text-white">Location</h6>
                                    <p class="mb-0 fw-400 text-white">99 califo,America</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="single-input-inner border-2">
                                    <input class="bg-transparent text-white border-radius-0" type="text"
                                        placeholder="Your Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-input-inner border-2">
                                    <input class="bg-transparent text-white border-radius-0" type="text"
                                        placeholder="Subject">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="single-input-inner border-2">
                                    <input class="bg-transparent text-white border-radius-0" type="text"
                                        placeholder="Your Email">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="single-input-inner border-2">
                                    <textarea class="bg-transparent text-white border-radius-0" placeholder="Message"></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button class="btn btn-base border-radius-5 w-100">Submit Comment</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact-area start -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerFive')
    <!-- footer area end -->
@endsection
