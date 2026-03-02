@extends('frontend.layouts.app')
@section('title', 'Pricing')
@section('content')
    <!-- header area -->
    @include('frontend.includes.headers.headerTwo')
    <!-- header area end -->

    <!-- ==== topbar start ==== -->
<div class="topbar d-none d-lg-block">
    <div class="container custom-container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-10">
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
            <div class="col-12 col-lg-2">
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
    <div class="breadcrumb-area bg-cover" style="background-image: url('{{ asset('assets/img/bg/7.png') }}');">
        <div class="container">
            <div class="breadcrumb-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <h2 class="page-title">Pricing</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Pricing</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- pricing-area start -->
    <div class="pricing-area pd-top-90 pd-bottom-90">
        <div class="container">
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">Pricing plan</h6>
                <h2 class="title">
                    Best plane to get our <span>Services</span>
                </h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-3 wow animated fadeInUp" data-wow-duration="0.8s">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        <h5>Started</h5>
                        <ul>
                            <li>
                                <i class="fa fa-check"></i>Mobile App
                                Development
                            </li>
                            <li>
                                <i class="fa fa-check"></i>Branding &
                                Identity
                            </li>
                            <li>
                                <i class="fa fa-check"></i>Email Marketing &
                                Automation
                            </li>
                            <li>
                                <i class="fa fa-check"></i>E-commerce
                                Solutions
                            </li>
                            <li class="hide">
                                <i class="fa fa-check"></i>Social Media
                                Management
                            </li>
                            <li class="hide">
                                <i class="fa fa-check"></i>Video & Animation
                                Production
                            </li>
                        </ul>
                        <a class="btn btn-black border-radius border-radius-0 w-100" href="#">Started</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-3 price-active wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        <h5>Started</h5>
                        <ul>
                            <li>
                                <i class="fa fa-check"></i>Mobile App
                                Development
                            </li>
                            <li>
                                <i class="fa fa-check"></i>Branding &
                                Identity
                            </li>
                            <li>
                                <i class="fa fa-check"></i>Email Marketing &
                                Automation
                            </li>
                            <li>
                                <i class="fa fa-check"></i>E-commerce
                                Solutions
                            </li>
                            <li class="hide">
                                <i class="fa fa-check"></i>Social Media
                                Management
                            </li>
                            <li class="hide">
                                <i class="fa fa-check"></i>Video & Animation
                                Production
                            </li>
                        </ul>
                        <a class="btn btn-black border-radius border-radius-0 w-100" href="#">Started</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-pricing-inner style-3 wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        <h5>Started</h5>
                        <ul>
                            <li>
                                <i class="fa fa-check"></i>Mobile App
                                Development
                            </li>
                            <li>
                                <i class="fa fa-check"></i>Branding &
                                Identity
                            </li>
                            <li>
                                <i class="fa fa-check"></i>Email Marketing &
                                Automation
                            </li>
                            <li>
                                <i class="fa fa-check"></i>E-commerce
                                Solutions
                            </li>
                            <li class="hide">
                                <i class="fa fa-check"></i>Social Media
                                Management
                            </li>
                            <li class="hide">
                                <i class="fa fa-check"></i>Video & Animation
                                Production
                            </li>
                        </ul>
                        <a class="btn btn-black border-radius border-radius-0 w-100" href="#">Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- pricing-area start -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection
