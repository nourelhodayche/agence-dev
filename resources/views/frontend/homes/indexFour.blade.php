@extends('frontend.layouts.app')
@section('title', 'Index Four')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/css/style-pink.css') }}">
@endsection
@section('content')

    <!-- header area -->
    @include('frontend.includes.headers.headerFour')
    <!-- header area end -->

    <!-- ==== topbar start ==== -->
<div class="topbar d-none d-lg-block">
    <div class="container custom-container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-7">
                <div class="topbar__list-wrapper">
                    <ul class="topbar__list">
                        <li class="d-none d-xl-flex">Besoin de conseils en digital ?<a href="/"> Cliquez ici </a>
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
    <div class="banner-area bg-relative banner-area-1 banner-area-8 pd-bottom-100 bg-cover"
        style="background-image: url('{{ asset('assets/img/home-8/1.png') }}');">
        <div class="container pt-xl-5 pb-xl-5">
            <div class="row">
                <div class="col-lg-6 align-self-center">
                    <div class="banner-inner pe-xl-5 pt-4 pt-lg-0">
                        <h2 class="title wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.6s">Owning a
                            <span>Piece</span> Of The Internet's History
                        </h2>
                        <p class="content pe-xl-5 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.9s">
                            And
                            In Order To Make A Business, Brand Advertising And Marketing Plays An Important Role. Similarly,
                            In Making Cultivation Business Are Necessary Brand Advertising.</p>
                        <a class="btn btn-base wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.6s"
                            href="{{ route('about') }}">Découvrez qui nous sommes<i class="fa fa-plus"></i></a>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5 col-md-8 offset-xl-2 order-lg-6">
                    <div class="mt-5 mt-lg-0 ms-4 ms-lg-0 wow animated fadeInRight" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <img class="main-img" src="{{ asset('assets/img/home-8/2.png') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- banner end -->
    <!-- about area start -->
    <div class="about-area pd-top-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-thumb-inner pe-xl-5 me-xl-5 wow animated fadeInLeft" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <img class="main-img" src="{{ asset('assets/img/home-8/7.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-6 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="section-title mt-5 mt-lg-0">
                        <h2 class="title">Your unique piece of the blockchain</h2>
                        <p class="content mb-4 mb-xl-5">Lorem ipsum dolor sit amet consectetur. Gravida vulputate vel nec
                            nisi sit nunc. Hendrerit sagittis donec eleifend ipsum quam</p>
                        <div class="box-shadow p-4 pb-0">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="single-counter-inner media">
                                        <div class="thumb media-left pe-4">
                                            <img src="{{ asset('assets/img/home-8/3.png') }}" alt="img">
                                        </div>
                                        <div class="media-body">
                                            <h2 class="mb-1"><span class="counter">2540</span>+</h2>
                                            <p class="mb-0">Project Done</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single-counter-inner media">
                                        <div class="thumb media-left pe-4">
                                            <img src="{{ asset('assets/img/home-8/4.png') }}" alt="img">
                                        </div>
                                        <div class="media-body">
                                            <h2 class="mb-1"><span class="counter">100</span>k+</h2>
                                            <p class="mb-0">Project Win</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single-counter-inner media">
                                        <div class="thumb media-left pe-4">
                                            <img src="{{ asset('assets/img/home-8/5.png') }}" alt="img">
                                        </div>
                                        <div class="media-body">
                                            <h2 class="mb-1"><span class="counter">10</span>+</h2>
                                            <p class="mb-0">Glorious Years</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single-counter-inner media">
                                        <div class="thumb media-left pe-4">
                                            <img src="{{ asset('assets/img/home-8/6.png') }}" alt="img">
                                        </div>
                                        <div class="media-body">
                                            <h2 class="mb-1"><span class="counter">8255</span>+</h2>
                                            <p class="mb-0">Active Clients</p>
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
    <!-- brows-cat area start -->
    <div class="brows-cat-area bg-relative pd-top-100 pd-bottom-90">
        <div class="container">
            <div class="section-title">
                <div class="row">
                    <div class="col-md-8">
                        <h2 class="title">Browse by category</h2>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a class="btn btn-base mt-lg-0" href="{{ route('projectOne') }}">All Category <i
                                class="fa fa-plus"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="thumb">
                                <img class="w-100" src="{{ asset('assets/img/home-8/8.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="thumb mb-2">
                                <img class="w-100" src="{{ asset('assets/img/home-8/9.png') }}" alt="img">
                            </div>
                            <div class="thumb">
                                <img class="w-100" src="{{ asset('assets/img/home-8/10.png') }}" alt="img">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="thumb">
                                <img class="w-100" src="{{ asset('assets/img/home-8/11.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="thumb mb-2">
                                <img class="w-100" src="{{ asset('assets/img/home-8/12.png') }}" alt="img">
                            </div>
                            <div class="thumb">
                                <img class="w-100" src="{{ asset('assets/img/home-8/13.png') }}" alt="img">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="thumb">
                                <img class="w-100" src="{{ asset('assets/img/home-8/14.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="thumb mb-2">
                                <img class="w-100" src="{{ asset('assets/img/home-8/15.png') }}" alt="img">
                            </div>
                            <div class="thumb">
                                <img class="w-100" src="{{ asset('assets/img/home-8/16.png') }}" alt="img">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="thumb">
                                <img class="w-100" src="{{ asset('assets/img/home-8/17.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="thumb mb-2">
                                <img class="w-100" src="{{ asset('assets/img/home-8/18.png') }}" alt="img">
                            </div>
                            <div class="thumb">
                                <img class="w-100" src="{{ asset('assets/img/home-8/19.png') }}" alt="img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- brows-cat area end -->
    <!-- collectibs area start -->
    <div class="collectibs-area bg-relative  bg-gray pd-top-100 pd-bottom-90">
        <div class="container">
            <div class="section-title wow animated fadeInUp" data-wow-duration="0.8s">
                <div class="row">
                    <div class="col-lg-6 align-self-center">
                        <h2 class="title">Creating a new era of collectibles</h2>
                        <p class="content">Lorem ipsum dolor sit amet consectetur. Gravida vulputate vel nec nisi sit nunc.
                            Hendrerit sagittis donec</p>
                        <a class="btn btn-base" href="{{ route('about') }}">Découvrez qui nous sommes<i class="fa fa-plus"></i></a>
                    </div>
                    <div class="col-lg-6 text-lg-end d-lg-block d-none">
                        <img src="{{ asset('assets/img/home-8/23.png') }}" alt="img">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative text-center border-radius-5 mb-4 bg-white wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/20.png') }}" alt="img">
                            <span class="position-top-left"><img src="{{ asset('assets/img/home-8/24.png') }}"
                                    alt="img"></span>
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-4">NFT Market Tracker</h5>
                            <a class="btn btn-border-gray" href="{{ route('serviceDetails') }}">Découvrez qui nous sommes<i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative text-center border-radius-5 mb-4 bg-white wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/21.png') }}" alt="img">
                            <span class="position-top-left"><img src="{{ asset('assets/img/home-8/25.png') }}"
                                    alt="img"></span>
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-4">Digital Authentication Services</h5>
                            <a class="btn btn-border-gray" href="{{ route('serviceDetails') }}">Découvrez qui nous sommes<i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative text-center border-radius-5 mb-4 bg-white wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/22.png') }}" alt="img">
                            <span class="position-top-left"><img src="{{ asset('assets/img/home-8/26.png') }}"
                                    alt="img"></span>
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-4">Auction House</h5>
                            <a class="btn btn-border-gray" href="{{ route('serviceDetails') }}">Découvrez qui nous sommes<i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- collectibs area end -->
    <!-- collectibs area start -->
    <div class="collectibs-area bg-relative pd-top-100">
        <div class="container">
            <div class="section-title text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-6 align-self-center">
                        <h2 class="title">Make Your Mark On The Blockchain</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative border-radius-5 mb-4 p-4 pb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/27.png') }}" alt="img">
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-2">Crypto Canvas Creator</h5>
                            <p class="mb-0">Restaurant Supervisor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative border-radius-5 mb-4 p-4 pb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/28.png') }}" alt="img">
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-2">Crypto Canvas Creator</h5>
                            <p class="mb-0">Restaurant Supervisor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative border-radius-5 mb-4 p-4 pb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/29.png') }}" alt="img">
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-2">Crypto Canvas Creator</h5>
                            <p class="mb-0">Restaurant Supervisor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative border-radius-5 mb-4 p-4 pb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/30.png') }}" alt="img">
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-2">Crypto Canvas Creator</h5>
                            <p class="mb-0">Restaurant Supervisor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative border-radius-5 mb-4 p-4 pb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/31.png') }}" alt="img">
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-2">Crypto Canvas Creator</h5>
                            <p class="mb-0">Restaurant Supervisor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="box-shadow bg-relative border-radius-5 mb-4 p-4 pb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.9s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/32.png') }}" alt="img">
                        </div>
                        <div class="details p-4">
                            <h5 class="mb-2">Crypto Canvas Creator</h5>
                            <p class="mb-0">Restaurant Supervisor</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- collectibs area end -->
    <!-- saller area start -->
    <div class="saller-area bg-relative pd-top-100">
        <div class="container">
            <div class="section-title">
                <div class="row">
                    <div class="col-md-6 align-self-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <h2 class="title">Best Sellers</h2>
                    </div>
                    <div class="col-md-6 text-lg-end d-lg-block d-none">
                        <a class="btn btn-base" href="#">All Saller <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <ul class="saller-area-inner">
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/34.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@Jeromeell</h6>
                        <p class="mb-0">$102</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/35.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@MarvinKinney</h6>
                        <p class="mb-0">$320</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/36.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@kavendbre</h6>
                        <p class="mb-0">$5045</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/37.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@kadervar</h6>
                        <p class="mb-0">$52</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/38.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@MarvinKinney</h6>
                        <p class="mb-0">$105</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/39.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@MarvinKinney</h6>
                        <p class="mb-0">$5045</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/40.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@gfugney</h6>
                        <p class="mb-0">$5045</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/41.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@Guyawkins</h6>
                        <p class="mb-0">$532</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/42.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@ArlenecCoy</h6>
                        <p class="mb-0">$98</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/43.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@MarvinKinney</h6>
                        <p class="mb-0">$5045</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/44.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@ArlenecCoy</h6>
                        <p class="mb-0">$99</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/45.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@Eleanorena</h6>
                        <p class="mb-0">$5045</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/46.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@MarvinKinney</h6>
                        <p class="mb-0">$5045</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/33.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@Darleneob</h6>
                        <p class="mb-0">$750</p>
                    </div>
                </li>
                <li class="media single-saller-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="media-left pe-2">
                        <img class="border-radius-50" src="{{ asset('assets/img/home-8/33.png') }}" alt="img">
                    </div>
                    <div class="media-body align-self-center">
                        <h6 class="mb-1">@WRobertfox</h6>
                        <p class="mb-0">$928</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <!-- saller area end -->
    <!-- contact-inner-1 start -->
    <div class="contact-area pd-top-110 ">
        <div class="container">
            <div class="contact-inner-1 mt-0">
                <div class="row justify-content-center">
                    <div class="col-lg-5 wow animated fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <img class="w-100" src="{{ asset('assets/img/home-8/48.png') }}" alt="img">
                    </div>
                    <div class="col-lg-5 wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="section-title mb-0">
                            <h2 class="title">Discover the unique world of NFTs</h2>
                            <div class="accordion accordion-inner mt-3" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            What is an NFT?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Many desktop publishing packages and web page editors now use Lorem Ipsum as
                                            their default model text, search for 'lorem ipsum' will uncover
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            How do I buy an NFT?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Many desktop publishing packages and web page editors now use Lorem Ipsum as
                                            their default model text, search for 'lorem ipsum' will uncover
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            What can I do with an NFT?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Many desktop publishing packages and web page editors now use Lorem Ipsum as
                                            their default model text, search for 'lorem ipsum' will uncover
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFour"
                                            aria-expanded="false" aria-controls="collapseFour">
                                            Are NFTs secure?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse"
                                        aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Many desktop publishing packages and web page editors now use Lorem Ipsum as
                                            their default model text, search for 'lorem ipsum' will uncover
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
    <!-- contact-inner-1 end -->
    <!-- work-process-area start -->
    <div class="work-process-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="section-title text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <h2 class="title">From Virtual To Tangible With NFTs</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-work-process-inner style-3 text-center wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <div class="details">
                            <p class="process-count">Work 01</p>
                            <h5 class="mb-3">Software Research</h5>
                            <p class="content">Research ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                            <a class="btn btn-border-gray" href="#">Read More <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-work-process-inner style-3 text-center wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="details">
                            <p class="process-count">Work 02</p>
                            <h5 class="mb-3">Create Programs</h5>
                            <p class="content">Create ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                            <a class="btn btn-border-gray" href="#">Read More <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-work-process-inner style-3 text-center wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="details">
                            <p class="process-count">Work 03</p>
                            <h5 class="mb-3">Develope Software</h5>
                            <p class="content">Develope ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                            <a class="btn btn-border-gray" href="#">Read More <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- work-process-area end -->
    <!-- testimonial-area start -->
    <div class="testimonial-area pd-top-120 pd-bottom-100"
        style="background-image: url('{{ asset('assets/img/home-8/51.png') }}');">
        <div class="container">
            <div class="section-title style-white">
                <div class="row">
                    <div class="col-lg-5 align-self-center">
                        <h2 class="title">Elevating Digital Art To New Height</h2>
                    </div>
                    <div class="col-lg-7 text-lg-end d-lg-block d-none">
                        <a class="btn btn-base" href="#">All Digital <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="mobile-media-block media bg-white border-radius-5 p-4 mb-4 wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <div class="media-left pe-4 pb-4 pb-md-0">
                            <img src="{{ asset('assets/img/home-8/49.png') }}" alt="img">
                        </div>
                        <div class="media-body">
                            <div class="ratting-inner mb-3">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <p class="mb-4">Lorem ipsum dolor sit amet consectetur. Purus consequat pulvinar tincid unt
                                metus nibh pulvinar purus. Feugiat mi ridiculus ac ac habitasse.</p>
                            <h5>Michle Smith</h5>
                            <h6>Business Manager</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mobile-media-block media bg-white border-radius-5 p-4 mb-4 wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <div class="media-left pe-4 pb-4 pb-md-0">
                            <img src="{{ asset('assets/img/home-8/50.png') }}" alt="img">
                        </div>
                        <div class="media-body">
                            <div class="ratting-inner mb-3">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <p class="mb-4">Lorem ipsum dolor sit amet consectetur. Purus consequat pulvinar tincid unt
                                metus nibh pulvinar purus. Feugiat mi ridiculus ac ac habitasse.</p>
                            <h5>Jessica Lee</h5>
                            <h6>Business Manager</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- testimonial-area start -->
    <!-- creator-area start -->
    <div class="creator-area pd-top-115">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-title text-center">
                        <h2 class="title">Connect with your favorite creators</h2>
                    </div>
                </div>
            </div>
            <div class="creator-slider owl-carousel slider-control-dots">
                <div class="item">
                    <div class="single-creator-inner text-center">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/52.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="social-media">
                                <li>
                                    <a href="#">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                            <h5>Dianne Russell</h5>
                            <p class="mb-0">Python Developer</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-creator-inner text-center">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/53.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="social-media">
                                <li>
                                    <a href="#">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                            <h5>Kathryn Murphy</h5>
                            <p class="mb-0">Php Developer</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-creator-inner text-center">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/54.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="social-media">
                                <li>
                                    <a href="#">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                            <h5>Marvin McKinney</h5>
                            <p class="mb-0">Wordpress Developer</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-creator-inner text-center">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/55.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="social-media">
                                <li>
                                    <a href="#">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                            <h5>Cameron Williamson</h5>
                            <p class="mb-0">Joomla Developer</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-creator-inner text-center">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/52.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="social-media">
                                <li>
                                    <a href="#">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                            <h5>Dianne Russell</h5>
                            <p class="mb-0">Python Developer</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-creator-inner text-center">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/home-8/53.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="social-media">
                                <li>
                                    <a href="#">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                            <h5>Kathryn Murphy</h5>
                            <p class="mb-0">Php Developer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- creator-area start -->
    <!-- blog-area start -->
    <div class="blog-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="section-title">
                <div class="row">
                    <div class="col-lg-5">
                        <h2 class="title">Unlock the value of your digital creations</h2>
                    </div>
                    <div class="col-lg-7 text-lg-end align-self-center">
                        <a class="btn btn-base" href="{{ route('blog') }}">More Blogs <i
                                class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/56.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta ps-0">
                                <li><i class="far fa-user"></i> By Admin</li>
                                <li><i class="far fa-folder-open"></i> Category</li>
                            </ul>
                            <h5 class="mb-3"><a href="{{ route('blogDetails') }}">Transforming the world of ownership
                                    with
                                    NFTs</a></h5>
                            <p class="mb-3">Melbourne is simply is dumiomy is text Lorem Ipsum is simply</p>
                            <a class="btn btn-border-base" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/57.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta ps-0">
                                <li><i class="far fa-user"></i> By Admin</li>
                                <li><i class="far fa-folder-open"></i> Category</li>
                            </ul>
                            <h5 class="mb-3"><a href="{{ route('blogDetails') }}">The future of collecting is here with
                                    NFTs</a>
                            </h5>
                            <p class="mb-3">Melbourne is simply is dumiomy is text Lorem Ipsum is simply</p>
                            <a class="btn btn-border-base" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-list wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <img class="border-radius-5" src="{{ asset('assets/img/home-8/58.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <ul class="blog-meta ps-0">
                                <li><i class="far fa-user"></i> By Admin</li>
                                <li><i class="far fa-folder-open"></i> Category</li>
                            </ul>
                            <h5 class="mb-3"><a href="{{ route('blogDetails') }}">The new standard for digital
                                    ownership</a></h5>
                            <p class="mb-3">Melbourne is simply is dumiomy is text Lorem Ipsum is simply</p>
                            <a class="btn btn-border-base" href="{{ route('blogDetails') }}">Read More <i
                                    class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- blog-area start -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerFour')
    <!-- footer area end -->
@endsection
