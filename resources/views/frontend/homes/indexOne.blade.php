@extends('frontend.layouts.app')
@section('title', 'Index One')
@section('content')

    <!-- header area -->
    @include('frontend.includes.headers.headerOne')
    <!-- header area end -->

    <!-- banner start -->
    <div class="banner-14 banner-area bg-relative banner-area-1 pd-bottom-100 bg-cover"
        style="background-image: url('{{ asset('assets/img/home-14/banner/banner-bg.png') }}');">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-8 col-xl-6">
                    <div class="banner-inner">
                        <h6 class="subtitle wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.3s">
                            Nous façonnons l’avenir du digital</h6>
                            <h2 class="title wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.6s">
                                Donnez <span>vie </span> <br>
                                à vos <span>Projets Digitaux</span> avec <span>élégance</span> & <span>simplicité</span>
                            </h2>
                        <p class="content pe-xl-5 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.9s">
                            Dans le monde des affaires d'aujourd'hui, la demande de
                            solution informatiques efficaces et rentables n’a jamais
                            été aussi cruciale.
                        </p>
                        <a class="btn btn-base wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.6s"
                            href="{{ route('about') }}">Découvrir</a>
                        <div class="d-inline-block align-self-center wow animated fadeInLeft" data-wow-duration="0.8s"
                            data-wow-delay="0.7s">
                            <a class="video-play-btn-hover " href="https://www.youtube.com/watch?v=2elCJ7n3yuk">
                                <img src="{{ asset('assets/img/video.svg') }}" alt="img">
                                <h6 class="d-inline-block">C'est quoi une Agence Web ?</h6>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img class="animate-img-1 top_image_bounce" src="{{ asset('assets/img/banner/2.png') }}" alt="img">
        <img class="animate-img-2 left_image_bounce" src="{{ asset('assets/img/banner/5.svg') }}" alt="img">
        <div class="banner-14-thumb">
            <img src="{{ asset('assets/img/home-14/banner/banner-thumb.png') }}" alt="Image">
        </div>
        <div class="banner-13-thumb-sm">
            <img src="{{ asset('assets/img/home-14/banner/banner-shape.png') }}" alt="Image">
        </div>
        <img src="{{ asset('assets/img/home-14/banner/sketch.png') }}" alt="Image" class="sketch">
        <img src="{{ asset('assets/img/home-14/banner/triangle.png') }}" alt="Image" class="triangle">
    </div>
    <!-- banner end -->
    <!-- partner start -->
    <div class="partner-14">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="partner__inner">
                        <div class="partner__slider owl-carousel">
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/one.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/two.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/three.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/four.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/five.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/six.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/one.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/two.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/three.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/four.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/five.png') }}" alt="Image">
                            </div>
                            <div class="partner__slider-single">
                                <img src="{{ asset('assets/img/home-14/partner/six.png') }}" alt="Image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- / partner end -->
    <!-- about area start -->
    <div class="about-area pd-top-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-thumb-inner pe-xl-5 me-xl-5 wow animated fadeInLeft" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <img class="animate-img-1 top_image_bounce" src="{{ asset('assets/img/about/2.png') }}"
                            alt="img">
                        <img class="animate-img-2 left_image_bounce" src="{{ asset('assets/img/about/3.png') }}"
                            alt="img">
                        <img class="animate-img-3 top_image_bounce" src="{{ asset('assets/img/banner/5.svg') }}"
                            alt="img">
                        <img class="animate-img-3 ac-5 top_image_bounce" src="{{ asset('assets/img/about/34.png') }}"
                            alt="img">
                        <img class="animate-img-3 ac-6 top_image_bounce" src="{{ asset('assets/img/about/35.png') }}"
                            alt="img">
                        <img class="main-img" src="{{ asset('assets/img/about/about-14.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-6 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="section-title mt-5 mb-0 mt-lg-0">
                        <h6 class="sub-title text-uppercase">Nous façonnons l’avenir du digital</h6>
                        <h2 class="title"><span>Nous sommes une équipe</span> fiable, innovante et passionnée de <span>solutions IT.</span>
                        </h2>
                        <p class="content mb-4 mb-xl-5">Depuis notre création, nous accompagnons les entreprises dans leur transformation
                            digitale grâce à des solutions technologiques sur mesure. Notre approche est centrée sur l’innovation,
                            la transparence et la sécurité pour répondre aux enjeux d’aujourd’hui et de demain.</p>
                        <div class="row tr-g">
                            <div class="col-md-6 col-lg-12 col-xxl-6">
                                <div class="single-about-inner">
                                    <div class="thumb mb-3">
                                        <img src="{{ asset('assets/img/icon/2.png') }}" alt="img">
                                    </div>
                                    <div class="details">
                                        <h5 class="fw-bold">Notre Ambition</h5>
                                        <p>Offrir des services technologiques performants qui simplifient la vie de nos clients tout en stimulant leur croissance.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-12 col-xxl-6">
                                <div class="single-about-inner">
                                    <div class="thumb mb-3">
                                        <img src="{{ asset('assets/img/icon/3.png') }}" alt="img">
                                    </div>
                                    <div class="details fw-bold">
                                        <h5>Notre Mission</h5>
                                        <p>Concevoir et déployer des solutions numériques fiables, évolutives et adaptées à chaque besoin spécifique.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="about-area-on">
                            <div class="about-si">
                                <p><i class="fas fa-check-circle"></i>Aucun frais caché.</p>
                            </div>
                            <div class="about-si">
                                <p><i class="fas fa-check-circle"></i>Sécurité 100% garantie.</p>
                            </div>
                        </div>
                        <div class="about-area-of">
                            <div class="area-left">
                                <a class="btn btn-base mt-0 wow animated fadeInLeft" data-wow-duration="0.8s"
                                    data-wow-delay="0.6s" href="{{ route('about') }}">À propos</a>
                            </div>
                            <div class="area-right">
                                <div class="img-gp-wrap">
                                    <div class="img-gp">
                                        <img src="{{ asset('assets/img/about/37.png') }}" alt="Image">
                                        <img src="{{ asset('assets/img/about/38.png') }}" alt="Image">
                                        <img src="{{ asset('assets/img/about/36.png') }}" alt="Image">
                                    </div>
                                    <h5>1.9M+</h5>
                                </div>
                                <p class="mb-0">Plus de 5000 retours d’expérience clients</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about area end -->
    <!-- service area start -->
    <div class="service-area bg-relative pd-top-100">
        <img class="position-bottom-left top_image_bounce" src="{{ asset('assets/img/icon/4.png') }}" alt="img">
        <div class="container">
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">Nous façonnons l’avenir du digital</h6>
                <h2 class="title"><span> Nos services,</span> Conçus pour répondre à vos besoins.</h2>
            </div>
            <div class="row">
                @foreach($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ $service->icon ? asset('storage/' . $service->icon) : asset('assets/img/service-icon/2.png') }}" alt="{{ $service->title }}">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route($service->redirect_route) }}">{{ $service->title }}</a></h5>
                            <p>{!! nl2br(e($service->description)) !!}</p>
                            <a href="{{ route($service->redirect_route) }}">
Obtenir le service
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="20" viewBox="0 0 34 20" fill="none">
                                    <circle cx="24" cy="10" r="9.5" stroke="#BDC2C6" />
                                    <path d="M26.4333 10.5303C26.7262 10.2374 26.7262 9.76256 26.4333 9.46967L21.6603 4.6967C21.3674 4.40381 20.8925 4.40381 20.5996 4.6967C20.3068 4.98959 20.3068 5.46447 20.5996 5.75736L24.8423 10L20.5996 14.2426C20.3068 14.5355 20.3068 15.0104 20.5996 15.3033C20.8925 15.5962 21.3674 15.5962 21.6603 15.3033L26.4333 10.5303ZM-4.85367e-08 10.75L25.903 10.75L25.903 9.25L4.85367e-08 9.25L-4.85367e-08 10.75Z" fill="#246BFD" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- service area end -->
    <!-- faq area start -->
    <!-- <div class="faq-area faq-area-margin-top bg-cover pd-top-90 pd-bottom-110"
        style="background-image: url('{{ asset('assets/img/bg/3.png') }}');">
        <div class="container">
            <div class="row pd-top-120">
                <div class="col-xl-6 col-lg-6 col-md-8 order-lg-last d-none d-lg-block">
                    <div class="about-thumb-inner pt-lg-3 wow animated fadeInLeft" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <img class="main-img" src="{{ asset('assets/img/faq/one.png') }}" alt="img">
                        <img class="an-img top_image_bounce" src="{{ asset('assets/img/faq/two.png') }}" alt="img">
                        <img class="an-img-two top_image_bounce" src="{{ asset('assets/img/faq/three.png') }}"
                            alt="img">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="section-title mb-0">
                        <h6 class="sub-title">Designing for the future</h6>
                        <h2 class="title"><span>We are Experts</span> Security
                            <span>& Data</span> Management
                        </h2>
                        <p class="content">In today's competitive business, the demand for efficient
                            solutions has never been more critical.
                        </p>
                    </div>
                    <div class="accordion accordion-inner style-2 accordion-icon-left" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Network Security & Protection
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Accelerate innovation with world-class tech teams We'll
                                    match you to an entire remote team .
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Browser Safety & Farewell
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Accelerate innovation with world-class tech teams We'll
                                    match you to an entire remote team .
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Infrastructure Technology
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Accelerate innovation with world-class tech teams We'll
                                    match you to an entire remote team .
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- faq area end -->
    <!-- counter area start -->




    <div class="counter-area bg-relative bg-cover pd-top-110 pd-bottom-100"
        style="background-image: url('{{ asset('assets/img/bg/5.png') }}');">
        <div class="container pd-bottom-90">
            <div class="row">
                <div class="col-lg-3 col-md-6 wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="single-counter-inner">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/5.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-4 mb-2"><span class="counter">200</span>+</h2>
                        <p class="text-white">Solutions mobiles créées</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="single-counter-inner">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/6.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-4 mb-2"><span class="counter">10</span>k+</h2>
                        <p class="text-white">Services numériques délivrés</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div class="single-counter-inner">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/7.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-4 mb-2"><span class="counter">100</span>+</h2>
                        <p class="text-white">Réseaux connectés</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.9s">
                    <div class="single-counter-inner">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/8.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-4 mb-2"><span class="counter">200</span>+</h2>
                        <p class="text-white">Clients à l’international</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- counter area end -->
    <!-- case area start -->
    <section class="case-area">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-11">
                    <div class="row tc-p">
                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                            <div class="case__single wow animated fadeInUp" data-wow-duration="0.8s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/steps/one-l.png') }}" alt="Image">
                                </div>
                                <div class="details">
                                    <div class="int">
                                        <h6><a href="{{ route('project') }}">Site web vitrine</a></h6>
                                    </div>
                                    <div class="tag">
                                        <p>Restaurant Local</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                            <div class="case__single wow animated fadeInUp" data-wow-duration="0.8s"
                                data-wow-delay="0.3s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/steps/two-l.png') }}" alt="Image">
                                </div>
                                <div class="details">
                                    <div class="int">
                                        <h6><a href="{{ route('projectOne') }}">Campagne Meta Ads</a></h6>
                                    </div>
                                    <div class="tag">
                                        <p>Un Salon de Beauté</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                            <div class="case__single wow animated fadeInUp" data-wow-duration="0.8s"
                                data-wow-delay="0.6s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/steps/three-l.png') }}" alt="Image">
                                </div>
                                <div class="details">
                                    <div class="int">
                                        <h6><a href="{{ route('projectTwo') }}">Publicité Google Ads</a></h6>
                                    </div>
                                    <div class="tag">
                                        <p>Une Auto-école</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                            <div class="case__single wow animated fadeInUp" data-wow-duration="0.8s"
                                data-wow-delay="0.9s">
                                <div class="thumb">
                                    <img src="{{ asset('assets/img/steps/four-l.png') }}" alt="Image">
                                </div>
                                <div class="details">
                                    <div class="int">
                                        <h6><a href="{{ route('projectDetails') }}">Community Management</a></h6>
                                    </div>
                                    <div class="tag">
                                        <p>Une Boutique de Mode</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- case area end -->
    <!-- total area start -->
    <!-- <section class="total-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-6">
                    <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">Designing for the future</h6>
                        <h2 class="title text-capitalize"><span>Become totally</span> secured
                            <span>by</span> Following 3 <span>steps</span>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="row tc-p">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="total-single wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/steps/two.png') }}" alt="Image">
                            <span>01</span>
                        </div>
                        <div class="content">
                            <h4>Choose Security Package</h4>
                            <p>Far far away, behind the word mountains
                                and Consonantia, there live the
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="total-single wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/steps/one.png') }}" alt="Image">
                            <span>02</span>
                        </div>
                        <div class="content">
                            <h4>Prepare for security test</h4>
                            <p>Far far away, behind the word mountains
                                and Consonantia, there live the
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="total-single wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/steps/three.png') }}" alt="Image">
                            <span>03</span>
                        </div>
                        <div class="content">
                            <h4>Get the result & solution</h4>
                            <p>Far far away, behind the word mountains
                                and Consonantia, there live the
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- total area end -->
    <!-- contact-inner-1 start -->
    <div class="contact-area">
        <div class="container">
            <div class="contact-inner-1">
                <div class="row align-items-center tc-p">
                    <div class="col-lg-6 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="contact-inner">
                            <h6 class="subtitle wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.3s">
                               Nous façonnons l’avenir du digital</h6>
                            <h2 class="title wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.6s">
                                Donnez <span>vie </span> <br>
                                à vos<span>Projets Digitaux</span> avec <span>élégance</span> & <span>simplicité</span>
                            </h2>
                            <p class="content pe-xl-5 wow animated fadeInLeft" data-wow-duration="0.8s"
                                data-wow-delay="0.9s">Dans le monde des affaires d'aujourd'hui,
                                la recherche de solutions informatiques performantes et économiques est plus importante que jamais.
                            </p>
                            <div class="contact-single-wrapper">
                                <div class="contact-single">
                                    <div class="th">
                                        <img src="{{ asset('assets/img/icon/6.png') }}" alt="Image">
                                    </div>
                                    <div class="con">
                                        <p>Organisations et <br>
                                            réalisations reconnues
                                        </p>
                                    </div>
                                </div>
                                {{-- <div class="contact-single">
                                    <div class="th">
                                        <img src="{{ asset('assets/img/icon/7.png') }}" alt="Image">
                                    </div>
                                    <div class="con">
                                        <p>Organizations and <br>
                                            recognized work
                                        </p>
                                    </div>
                                </div> --}}
                            </div>
                            <ul class="mt-3">
                                <li><i class="fas fa-check"></i>Solutions techniques dédiées</li>
                            </ul>
                            <a class="btn btn-base btn-white wow animated fadeInLeft mt-5" data-wow-duration="0.8s"
                                data-wow-delay="0.6s" href="{{ route('contact') }}">Découvrir</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-5 offset-xl-1 wow animated fadeInRight" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="section-title mb-0">
                            <h6 class="sub-title">Contactez-nous</h6>
                            <h2 class="title">N’hésitez pas de nous contacter</h2>
                            <p class="content">Nous sommes disponibles pour répondre à toutes vos questions.</p>
                            <form class="mt-4" action="{{ route('contact.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="source" value="homepage">
                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="single-input-inner style-border">
                                            <input type="text" name="nom" placeholder="Votre Nom" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="single-input-inner style-border">
                                            <input type="text" name="prenom" placeholder="Votre Prénom" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="single-input-inner style-border">
                                            <input type="email" name="email" placeholder="Votre Email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="single-input-inner style-border">
                                            <input type="text" name="contact" placeholder="Votre Téléphone" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="single-input-inner style-border">
                                            <textarea name="message" placeholder="Message" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-black mt-0 w-100 border-radius-5">Envoyer le message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-img" style="background-image: url('{{ asset('assets/img/bg/contact-bg.png') }}');"></div>
    </div>
    <!-- contact-inner-1 end -->
    <!-- team area start -->
    <!-- <div class="team-area bg-relative pd-top-90">
        <div class="container">
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">MEET OUR EXPERTS</h6>
                <h2 class="title">We've <span>Exclusive Team</span> member</h2>
            </div>
            <div class="row bs-t">
                <div class="col-lg-3 col-md-6 col-xl-3">
                    <div class="single-team-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/team/11.png') }}" alt="img">
                            <ul class="team-social-inner">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('teamDetails') }}">Devon Lane</a></h5>
                            <p>Merketing Department</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-xl-3">
                    <div class="single-team-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/team/12.png') }}" alt="img">
                            <ul class="team-social-inner">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('teamDetails') }}">Darrell Steward</a></h5>
                            <p>It Department</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-xl-3">
                    <div class="single-team-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/team/13.png') }}" alt="img">
                            <ul class="team-social-inner">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('teamDetails') }}">Bessie Cooper</a></h5>
                            <p>Software Department</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-xl-3">
                    <div class="single-team-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.9s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/team/14.png') }}" alt="img">
                            <ul class="team-social-inner">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-youtube"></i></a></li>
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
            <div class="row">
                <div class="col-12">
                    <div class="text-center mt-5">
                        <a class="btn btn-base" href="{{ route('team') }}">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- team area end -->
    <!-- pricing-area start -->
    <!-- <div class="pricing-area bg-gray pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-5">
                    <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h6 class="sub-title">Pricing plan</h6>
                        <h2 class="title text-capitalize">Our <span>business pricing</span> plan
                            you <span>might like</span>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-3 pa-o wow animated fadeInUp" data-wow-duration="0.8s">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        <h5>Starter</h5>
                        <ul>
                            <li><i class="fa fa-check"></i> service One</li>
                            <li><i class="fa fa-check"></i>Branding & Identity</li>
                            <li><i class="fa fa-check"></i>Email Marketing & Automation</li>
                            <li><i class="fa fa-check"></i>E-commerce Solutions</li>
                            <li class="hide"><i class="fa fa-check"></i>Social Media Management</li>
                            <li class="hide"><i class="fa fa-check"></i>Video & Animation Production </li>
                        </ul>
                        <a class="btn btn-black border-radius border-radius-0 w-100" href="{{ route('pricing') }}">Get
                            Started</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-3 price-active pa-t wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        <h5>Professional</h5>
                        <ul>
                            <li><i class="fa fa-check"></i> service One</li>
                            <li><i class="fa fa-check"></i>Branding & Identity</li>
                            <li><i class="fa fa-check"></i>Email Marketing & Automation</li>
                            <li><i class="fa fa-check"></i>E-commerce Solutions</li>
                            <li class="hide"><i class="fa fa-check"></i>Social Media Management</li>
                            <li class="hide"><i class="fa fa-check"></i>Video & Animation Production </li>
                        </ul>
                        <a class="btn btn-black border-radius border-radius-0 w-100" href="{{ route('pricing') }}">Get
                            Started</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-3 pa-h wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        <h5>Enterprise</h5>
                        <ul>
                            <li><i class="fa fa-check"></i> service One</li>
                            <li><i class="fa fa-check"></i>Branding & Identity</li>
                            <li><i class="fa fa-check"></i>Email Marketing & Automation</li>
                            <li><i class="fa fa-check"></i>E-commerce Solutions</li>
                            <li class="hide"><i class="fa fa-check"></i>Social Media Management</li>
                            <li class="hide"><i class="fa fa-check"></i>Video & Animation Production </li>
                        </ul>
                        <a class="btn btn-black border-radius border-radius-0 w-100" href="{{ route('pricing') }}">Get
                            Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- pricing-area start -->
    <!-- blog-area start -->
    <div class="blog-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="section-title wow animated fadeInUp" data-wow-duration="0.8s">
                <div class="row">
                    <div class="col-lg-7">
                        <h6 class="sub-title">Articles récents du Blog</h6>
                        <h2 class="title">Blog & <span>Actualités </span></h2>
                    </div>
                    <div class="col-lg-5 text-lg-end align-self-end">
                        <a class="btn btn-base" href="{{ route('blog') }}">Voir la suite</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="single-blog-list wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/blog/4.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta p-0">
                                <li> Blog</li>

                            </ul>
                            <h4 class="mb-3"><a href="{{ route('blogList') }}"> Pourquoi votre entreprise a besoin d’un site web professionnel en 2025 ?</a></h4>
                            <a class="btn btn-border-base" href="{{ route('blogList') }}">Lire Plus<i
                                    class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single-blog-list wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/blog/5.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta p-0">
                                <li> Blog</li>
                            </ul>
                            <h4 class="mb-3"><a href="{{ route('blogGrid') }}">Google Ads ou Meta Ads : que choisir pour votre business ?</a></h4>
                        <br>
                            <a class="btn btn-border-base" href="{{ route('blogGrid') }}">Lire Plus <i
                                    class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- blog-area end -->
    <!-- footer area -->
    @include('frontend.includes.footers.footerOne')
    <!-- footer area end -->
@endsection



<!-- <style>
:root {
    --rose: #f02c96;
    --mauve: #6b3ca7;
    --blur: 12px;
}

#cookie-banner {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.98);
    border-radius: 22px;
    padding: 28px;
    box-shadow: 0 20px 40px rgba(240, 44, 150, 0.1);
    text-align: center;
    z-index: 9999;
    max-width: 380px;
    width: 90vw;
    font-family: 'Segoe UI', system-ui, sans-serif;
    animation: elegantAppear 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    border: 1px solid rgba(240, 44, 150, 0.15);
    backdrop-filter: blur(var(--blur));
    overflow: hidden;
}

@keyframes elegantAppear {
    0% { opacity: 0; transform: translate(-50%, 20%) scale(0.96); }
    100% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
}

.cookie-icon {
    font-size: 56px;
    margin: 0 auto 12px;
    animation: cookieFloat 3s ease-in-out infinite;
    filter: drop-shadow(0 4px 10px rgba(240, 44, 150, 0.2));
}

@keyframes cookieFloat {
    0%, 100% { transform: translateY(0) rotate(-2deg); }
    50% { transform: translateY(-8px) rotate(2deg); }
}

#cookie-banner h3 {
    background: linear-gradient(45deg, var(--rose), var(--mauve));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    font-size: 22px;
    margin: 0 0 14px;
    font-weight: 700;
    letter-spacing: -0.3px;
}

#cookie-banner p {
    color: #555;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 24px;
    padding: 0 10px;
}

#cookie-banner .buttons {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    gap: 10px;
    margin-top: 18px;
}

#cookie-banner button {
    border: none;
    padding: 12px 20px;
    border-radius: 14px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    position: relative;
    overflow: hidden;
    will-change: transform, box-shadow;
}

#cookie-banner .accept {
    background: linear-gradient(135deg, var(--rose), var(--mauve));
    color: white;
    box-shadow: 0 6px 20px rgba(240, 44, 150, 0.25);
}

#cookie-banner .accept:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 10px 30px rgba(240, 44, 150, 0.35);
}

#cookie-banner .decline {
    background: rgba(255, 255, 255, 0.9);
    color: var(--mauve);
    border: 2px solid rgba(107, 60, 167, 0.3);
    backdrop-filter: blur(4px);
}

#cookie-banner .settings {
    background: rgba(240, 44, 150, 0.06);
    color: var(--mauve);
    border: 2px dashed rgba(240, 44, 150, 0.3);
}

/* Effet de bordure chromée */
.glow-effect {
    position: absolute;
    top: -100%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg,
        transparent 25%,
        rgba(240, 44, 150, 0.1) 50%,
        transparent 75%);
    animation: shine 4s infinite;
    pointer-events: none;
}

@keyframes shine {
    100% { transform: translateY(200%) rotate(15deg); }
}

/* Animation de fermeture */
@keyframes elegantDisappear {
    100% { opacity: 0; transform: translate(-50%, -60%) scale(0.96); }
}

/* === ANIMATIONS DES BOUTONS === */
#cookie-banner button {
    position: relative;
    border: none;
    padding: 12px 20px;
    border-radius: 14px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition:
        transform 0.2s ease,
        box-shadow 0.3s ease,
        filter 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    overflow: hidden;
}

#cookie-banner button::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at center, rgba(255,255,255,0.3), transparent 70%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

#cookie-banner button:hover::before {
    opacity: 1;
    animation: glowPulse 2s infinite ease-in-out;
}

#cookie-banner button:active {
    transform: scale(0.97);
    filter: brightness(0.95);
}

@keyframes glowPulse {
    0%, 100% {
        opacity: 0.6;
    }
    50% {
        opacity: 1;
    }
}
</style>

<div id="cookie-banner">
    <div class="glow-effect"></div>
    <div class="cookie-icon">🍪</div>
    <h3>Vos Préférences</h3>
    <p>Notre site utilise des cookies essentiels et des cookies d'analyse pour améliorer votre expérience utilisateur.</p>
    <div class="buttons">
        <button class="accept" onclick="acceptCookies()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 6L9 17l-5-5"/>
            </svg>
            Accepter
        </button>
        <button class="decline" onclick="declineCookies()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
            Refuser
        </button>
        <button class="settings" onclick="openSettings()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z"/>
            </svg>
            Options
        </button>
    </div>
</div>

<script>
function acceptCookies() {
    setCookiePreference('true');
}

function declineCookies() {
    setCookiePreference('false');
}

function openSettings() {

    // Implémentation personnalisée ici
}

function setCookiePreference(value) {
    localStorage.setItem("cookiesAccepted", value);
    const banner = document.getElementById('cookie-banner');
    banner.style.animation = 'elegantDisappear 0.4s forwards';
    setTimeout(() => banner.remove(), 400);
}

// Vérification initiale
if (!localStorage.getItem("cookiesAccepted")) {
    document.body.style.overflow = 'hidden';
    document.body.appendChild(document.getElementById('cookie-banner'));
}

// Gestion du focus pour l'accessibilité
document.addEventListener('keydown', (e) => {
    const banner = document.getElementById('cookie-banner');
    if (e.key === 'Escape' && banner) {
        setCookiePreference('false');
    }
});
</script> -->
