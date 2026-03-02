@extends('frontend.layouts.app')
@section('title', 'Index Two')
@section('content')

    <!-- header area -->
    @include('frontend.includes.headers.headerTwo')
    <!-- header area end -->
     <!-- ==== topbar start ==== -->
<div class="topbar d-none d-lg-block">
    <div class="container custom-container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-7">
                <div class="topbar__list-wrapper">
                    <ul class="topbar__list">
                        <li class="d-none d-xl-flex">Besoin de conseils en digital ?<a href="{{ route('contact') }}"> Cliquez ici </a>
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
                        <a href="https://www.linkedin.com/" target="_blank" aria-label="sPartagez-nous sur LinkedIn"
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
    <div class="banner-area bg-relative banner-area-2 bg-cover"
        style="background-image: url('{{ asset('assets/img/banner-3/5.png') }}');">
        <img class="bg-img-2" src="{{ asset('assets/img/banner-3/4.png') }}" alt="img">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center">
                    <div class="banner-inner pe-xl-5">
                        <h6 class="subtitle wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.3s">
                            Nous façonnons l’avenir du digital</h6>
                        <h2 class="title wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.6s">
                            Empowering Your <span>Financial</span> Freedom</h2>
                        <p class="content pe-xl-5 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.9s">
                            And In Order To Make A Business, Brand Advertising And Marketing Plays An
                            Important Role. Similarly, In Making Cultivation Business Are Necessary.</p>
                        <a class="btn btn-border-base wow animated fadeInLeft" data-wow-duration="0.8s"
                            data-wow-delay="0.6s" href="{{ route('about') }}">Découvrez qui nous sommes<i class="fa fa-plus"></i></a>
                        <div class="d-inline-block align-self-center wow animated fadeInLeft" data-wow-duration="0.8s"
                            data-wow-delay="0.7s">
                            <a class="video-play-btn-hover" href="https://www.youtube.com/watch?v=2elCJ7n3yuk">
                                <img src="{{ asset('assets/img/video.svg') }}" alt="img">
                                <h6 class="d-inline-block">What is a web agency?</h6>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-10">
                    <div class="banner-thumb-3 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="main-img-wrap">
                            <img class="banner-animate-img banner-animate-img-1 left_image_bounce"
                                src="{{ asset('assets/img/banner-3/2.svg') }}" alt="img">
                            <img class="banner-animate-img banner-animate-img-2 left_image_bounce"
                                src="{{ asset('assets/img/banner-3/3.svg') }}" alt="img">
                            <img class="main-img" src="{{ asset('assets/img/banner-3/1.png') }}" alt="img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- banner end -->
    <!-- service area start -->
    <div class="service-area bg-relative pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">CREATIVE SERVICES</h6>
                        <h2 class="title">Best Destination To Get Your Own <span>Application</span> Developed</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner style-3 wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service-icon/1.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}">Only the best</a></h5>
                            <p>You can access SaaS applications through a web browser or mobile app, as long as you have an
                                internet connection</p>
                            <a class="read-more-text" href="{{ route('serviceDetails') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner style-3 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service-icon/2.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}">Focusing on details</a></h5>
                            <p>You can access SaaS applications through a web browser or mobile app, as long as you have an
                                internet connection</p>
                            <a class="read-more-text" href="{{ route('serviceDetails') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner style-3 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service-icon/3.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}">No flaws here</a></h5>
                            <p>You can access SaaS applications through a web browser or mobile app, as long as you have an
                                internet connection</p>
                            <a class="read-more-text" href="{{ route('serviceDetails') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- service area end -->
    <!-- about area start -->
    <div class="about-area bg-gradient-gray pd-top-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="about-thumb-inner mb-4 mb-lg-0">
                        <img class="main-img" src="{{ asset('assets/img/about/11.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-6 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="section-title mb-0">
                        <h6 class="sub-title">ABOUT US</h6>
                        <h2 class="title">Advancing <span>Beyond</span> Your Expectations</h2>
                        <p class="content mb-4">You can access SaaS applications through a web browser or mobile app, as
                            long as you have an internet connection.</p>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="single-list-inner style-check style-heading style-check mb-3">
                                    <li><i class="fas fa-check-circle"></i> Mistakes To Avoid to the dum</li>
                                    <li><i class="fas fa-check-circle"></i> Your Startup industry stan</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="single-list-inner style-check style-heading style-check mb-3">
                                    <li><i class="fas fa-check-circle"></i> Mistakes To Avoid to the dum</li>
                                    <li><i class="fas fa-check-circle"></i> Your Startup industry stan</li>
                                </ul>
                            </div>
                        </div>
                        <p class="content">SaaS providers typically invest heavily in security measures to protect customer
                            data, such as encryption and multi-factor authentication. However, it is important to research
                            and choose a reputable provider and also to ensure that</p>
                        <a class="btn btn-border-base" href="{{ route('about') }}">Découvrez qui nous sommes<i
                                class="fa fa-plus"></i></a>
                    </div>
                </div>
            </div>
            <div class="bg-base client-border-radius p-xl-5 p-3 mt-5">
                <div class="client-slider owl-carousel">
                    <div class="thumb">
                        <img src="{{ asset('assets/img/client/1.svg') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/client/2.svg') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/client/3.svg') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/client/4.svg') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/client/5.svg') }}" alt="img">
                    </div>
                    <div class="thumb">
                        <img src="{{ asset('assets/img/client/6.svg') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about area end -->
    <!-- pricing-area start -->
    <div class="pricing-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">Pricing plan</h6>
                <h2 class="title">Best plane to get our <span>Services</span></h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="price-header text-center mb-lg-4">
                            <h5>Started</h5>
                            <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        </div>
                        <ul>
                            <li><i class="fa fa-check"></i>service one</li>
                            <li><i class="fa fa-check"></i>Branding & Identity</li>
                            <li><i class="fa fa-check"></i>Email Marketing & Automation</li>
                            <li><i class="fa fa-check"></i>E-commerce Solutions</li>
                            <li class="hide"><i class="fa fa-check"></i>Social Media Management</li>
                            <li class="hide"><i class="fa fa-check"></i>Video & Animation Production </li>
                        </ul>
                        <a class="btn btn-border-gray border-radius-0 w-100" href="{{ route('pricing') }}">Started</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner price-active wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="price-header text-center mb-lg-4">
                            <h5>Professional</h5>
                            <h2 class="mb-3">$29 <sub>/mo</sub></h2>
                        </div>
                        <ul>
                            <li><i class="fa fa-check"></i>service One</li>
                            <li><i class="fa fa-check"></i>Branding & Identity</li>
                            <li><i class="fa fa-check"></i>Email Marketing & Automation</li>
                            <li><i class="fa fa-check"></i>E-commerce Solutions</li>
                            <li class="hide"><i class="fa fa-check"></i>Social Media Management</li>
                            <li class="hide"><i class="fa fa-check"></i>Video & Animation Production </li>
                        </ul>
                        <a class="btn btn-border-gray border-radius-0 w-100" href="{{ route('pricing') }}">Started</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="price-header text-center mb-lg-4">
                            <h5>Enterprise</h5>
                            <h2 class="mb-3">$39 <sub>/mo</sub></h2>
                        </div>
                        <ul>
                            <li><i class="fa fa-check"></i> service One</li>
                            <li><i class="fa fa-check"></i>Branding & Identity</li>
                            <li><i class="fa fa-check"></i>Email Marketing & Automation</li>
                            <li><i class="fa fa-check"></i>E-commerce Solutions</li>
                            <li class="hide"><i class="fa fa-check"></i>Social Media Management</li>
                            <li class="hide"><i class="fa fa-check"></i>Video & Animation Production </li>
                        </ul>
                        <a class="btn btn-border-gray border-radius-0 w-100" href="{{ route('pricing') }}">Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- pricing-area start -->
    <!-- price-process start -->
    <div class="price-process-area pd-top-120">
        <div class="contact-inner-1 contact-inner-2">
            <div class="row">
                <div class="col-lg-6 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <img class="w-100" src="{{ asset('assets/img/about/12.png') }}" alt="img">
                </div>
                <div class="col-lg-4 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div class="section-title mb-0">
                        <h6 class="sub-title">GET IN TOUCH</h6>
                        <h2 class="title mb-4">Smarter Applications For The <span>Smarter</span> Individuals</h2>
                        <div class="media mb-3">
                            <div class="media-left me-3">
                                <img src="{{ asset('assets/img/icon/26.svg') }}" alt="img">
                            </div>
                            <div class="media-body">
                                <h5>Felis in quam volutpat </h5>
                                <p class="mb-0">Lorem ipsum dolor consectetur notte massa sapien samet. Aucibus sed sem
                                    non, mattis commodo nisi.</p>
                            </div>
                        </div>
                        <div class="media mb-3">
                            <div class="media-left me-3">
                                <img src="{{ asset('assets/img/icon/26.svg') }}" alt="img">
                            </div>
                            <div class="media-body">
                                <h5>Sed mi et in neque mattis</h5>
                                <p class="mb-0">Lorem ipsum dolor consectetur notte massa sapien samet. Aucibus sed sem
                                    non, mattis commodo nisi.</p>
                            </div>
                        </div>
                        <div class="media">
                            <div class="media-left me-3">
                                <img src="{{ asset('assets/img/icon/26.svg') }}" alt="img">
                            </div>
                            <div class="media-body">
                                <h5>Commodo adipiscing </h5>
                                <p class="mb-0">Lorem ipsum dolor consectetur notte massa sapien samet. Aucibus sed sem
                                    non, mattis commodo nisi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- price-process end -->
    <!-- testimonial-area start -->
    <div class="testimonial-area pd-top-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-9">
                    <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">CLIENT TALK</h6>
                        <h2 class="title">Our Only Aim Is To Create The <span>Best</span> For You</h2>
                    </div>
                </div>
            </div>
            <div class="testimonial-slider-2 owl-carousel slider-control-dots">
                <div class="item">
                    <div class="single-testimonial-inner style-2">
                        <div class="row">
                            <div class="col-12">
                                <div class="icon mb-2">
                                    <img src="{{ asset('assets/img/icon/25.png') }}" alt="img">
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <p class="designation mb-0">Many desktop publishing packages and web page editors now use
                                    Lorem Ipsum as their default model text</p>
                            </div>
                            <div class="col-sm-4 align-self-center text-sm-end mt-4 mt-sm-0">
                                <div class="thumb d-inline-block">
                                    <img src="{{ asset('assets/img/testimonial/4.png') }}" alt="img">
                                </div>
                            </div>
                            <div class="col-sm-8 mt-4">
                                <h5 class="mb-0">Devon Lane</h5>
                            </div>
                            <div class="col-sm-4 mt-sm-4">
                                <div class="ratting-inner">
                                    <span>Rating:</span>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-testimonial-inner style-2">
                        <div class="row">
                            <div class="col-12">
                                <div class="icon mb-2">
                                    <img src="{{ asset('assets/img/icon/25.png') }}" alt="img">
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <p class="designation mb-0">Many desktop publishing packages and web page editors now use
                                    Lorem Ipsum as their default model text</p>
                            </div>
                            <div class="col-sm-4 align-self-center text-sm-end mt-4 mt-sm-0">
                                <div class="thumb d-inline-block">
                                    <img src="{{ asset('assets/img/testimonial/5.png') }}" alt="img">
                                </div>
                            </div>
                            <div class="col-sm-8 mt-4">
                                <h5 class="mb-0">Devon Lane</h5>
                            </div>
                            <div class="col-sm-4 mt-sm-4">
                                <div class="ratting-inner">
                                    <span>Rating:</span>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-testimonial-inner style-2">
                        <div class="row">
                            <div class="col-12">
                                <div class="icon mb-2">
                                    <img src="{{ asset('assets/img/icon/25.png') }}" alt="img">
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <p class="designation mb-0">Many desktop publishing packages and web page editors now use
                                    Lorem Ipsum as their default model text</p>
                            </div>
                            <div class="col-sm-4 align-self-center text-sm-end mt-4 mt-sm-0">
                                <div class="thumb d-inline-block">
                                    <img src="{{ asset('assets/img/testimonial/4.png') }}" alt="img">
                                </div>
                            </div>
                            <div class="col-sm-8 mt-4">
                                <h5 class="mb-0">Devon Lane</h5>
                            </div>
                            <div class="col-sm-4 mt-sm-4">
                                <div class="ratting-inner">
                                    <span>Rating:</span>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-testimonial-inner style-2">
                        <div class="row">
                            <div class="col-12">
                                <div class="icon mb-2">
                                    <img src="{{ asset('assets/img/icon/25.png') }}" alt="img">
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <p class="designation mb-0">Many desktop publishing packages and web page editors now use
                                    Lorem Ipsum as their default model text</p>
                            </div>
                            <div class="col-sm-4 align-self-center text-sm-end mt-4 mt-sm-0">
                                <div class="thumb d-inline-block">
                                    <img src="{{ asset('assets/img/testimonial/5.png') }}" alt="img">
                                </div>
                            </div>
                            <div class="col-sm-8 mt-4">
                                <h5 class="mb-0">Devon Lane</h5>
                            </div>
                            <div class="col-sm-4 mt-sm-4">
                                <div class="ratting-inner">
                                    <span>Rating:</span>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- testimonial-area start -->
    <!-- work-process-area start -->
    <div class="work-process-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-9">
                    <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">CREATIVE MEMBERS</h6>
                        <h2 class="title">The Best Development <span>Solutions</span> In The Country</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="single-work-process-inner-3 text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h2 class="process-count mb-2 color-base">01.</h2>
                        <h5 class="mb-4">Zero to app in no time</h5>
                        <img src="{{ asset('assets/img/testimonial/6.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-work-process-inner-3 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <h2 class="process-count mb-2 color-base">02.</h2>
                        <h5 class="mb-4">Zero to app in no time</h5>
                        <img src="{{ asset('assets/img/testimonial/7.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-work-process-inner-3 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <h2 class="process-count mb-2 color-base">03.</h2>
                        <h5 class="mb-4">Zero to app in no time</h5>
                        <img src="{{ asset('assets/img/testimonial/8.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-work-process-inner-3 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.9s">
                        <h2 class="process-count mb-2 color-base">04.</h2>
                        <h5 class="mb-4">Zero to app in no time</h5>
                        <img src="{{ asset('assets/img/testimonial/9.png') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- work-process-area end -->
    <!-- counter area start -->
    <div class="counter-area bg-base pd-top-110 pd-bottom-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="single-counter-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/27.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-3 mb-2"><span class="counter">200</span>+</h2>
                        <p class="text-white">Team member</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-counter-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/28.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-3 mb-2"><span class="counter">25</span>k+</h2>
                        <p class="text-white">Winning award</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-counter-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/29.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-3 mb-2"><span class="counter">150</span>+</h2>
                        <p class="text-white">Complete project</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-counter-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.9s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/30.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-3 mb-2"><span class="counter">180</span>+</h2>
                        <p class="text-white">Client review</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- counter area end -->
    <!-- blog-area start -->
    <div class="blog-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="section-title wow animated fadeInUp" data-wow-duration="0.8s">
                <div class="row">
                    <div class="col-lg-7">
                        <h6 class="sub-title">RECENT BLOG</h6>
                        <h2 class="title">Customer Applications At <span>Affordable</span> Prices</h2>
                    </div>
                    <div class="col-lg-5 text-lg-end align-self-end">
                        <a class="btn btn-border-base" href="{{ route('blog') }}">More Blogs</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/blog/4.png') }}" alt="img">
                            <p class="date">31 December,2022</p>
                        </div>
                        <div class="details">
                            <ul class="blog-meta p-0">
                                <li><i class="far fa-user"></i> By Admin</li>
                                <li><i class="far fa-folder-open"></i> Category</li>
                            </ul>
                            <h5 class="mb-4"><a href="{{ route('blogDetails') }}">Transforming businesses, one pixel at
                                    a
                                    time</a></h5>
                            <a class="btn btn-border-base" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/blog/5.png') }}" alt="img">
                            <p class="date">31 November,2022</p>
                        </div>
                        <div class="details">
                            <ul class="blog-meta p-0">
                                <li><i class="far fa-user"></i> By Admin</li>
                                <li><i class="far fa-folder-open"></i> Category</li>
                            </ul>
                            <h5 class="mb-4"><a href="{{ route('blogDetails') }}">The Importance of a Strong Digital
                                    for
                                    Strategy</a></h5>
                            <a class="btn btn-border-base" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/blog/6.png') }}" alt="img">
                            <p class="date">31 December,2022</p>
                        </div>
                        <div class="details">
                            <ul class="blog-meta p-0">
                                <li><i class="far fa-user"></i> By Admin</li>
                                <li><i class="far fa-folder-open"></i> Category</li>
                            </ul>
                            <h5 class="mb-4"><a href="{{ route('blogDetails') }}">Creating Engaging Content: A Guide
                                    for
                                    Digital</a></h5>
                            <a class="btn btn-border-base" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- blog-area end -->
    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection
