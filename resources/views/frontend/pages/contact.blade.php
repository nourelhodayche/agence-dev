@extends('frontend.layouts.app')
@section('title', 'Contact Us')
@section('hide_footerOne') {{-- active la condition --}} @endsection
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
                        <li class="d-none d-xl-flex">Besoin de conseils en digital ?<a href="{{ route('contact') }}"> Cliquez ici </a>
                        </li>
                        <li><a href="n.yche@devcreativ.com"><i class="fas fa-envelope"></i>n.yche@devcreativ.com</a>
                        </li>
                        <li><a href="tel:+212 7 10 47 39 38"><i class="fas fa-phone-alt"></i>+212 7 10 47 39 38</a>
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
                        <h2 class="page-title">Contact Us</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Contact Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- contact area start -->
    <div class="contact-area pd-top-120 pd-bottom-120">
        <div class="container">
            <div class="contact-page-inner bg-gray wow animated fadeInUp" data-wow-duration="0.8s">
                <div class="section-title mb-4 pb-2">
                    <h2 class="title">Une idée en tête ? Parlons-en, on s'occupe du reste.</h2>
                    <p class="content mb-0">
                        Vous avez une question ou un projet ? N'hésitez pas à nous contacter. Notre équipe vous répondra dans les plus brefs délais.
                    </p>
                </div>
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
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="source" value="contact">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="single-input-inner">
                                <input type="text" name="nom" placeholder="Votre Nom" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="single-input-inner">
                                <input type="text" name="prenom" placeholder="Votre Prénom" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="single-input-inner">
                                <input type="email" name="email" placeholder="Votre Email" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="single-input-inner">
                                <input type="text" name="contact" placeholder="Votre Téléphone" required />
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="single-input-inner">
                                <textarea name="message" placeholder="Message" required></textarea>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-base border-radius-5">
                                Envoyer le message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- contact area end -->
    <!-- contact list start -->
    {{-- <div class="contact-page-list">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="media single-contact-list wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="media-left">
                            <img src="assets/img/icon/13.svg" alt="img" />
                        </div>
                        <div class="media-body">
                            <h5>Contacts us</h5>
                            <h6>88 01234 2345 12</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="media single-contact-list wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="media-left">
                            <img src="assets/img/icon/14.svg" alt="img" />
                        </div>
                        <div class="media-body">
                            <h5>Your Email</h5>
                            <h6>Comism@mail.com</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="media single-contact-list wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="media-left">
                            <img src="assets/img/icon/15.svg" alt="img" />
                        </div>
                        <div class="media-body">
                            <h5>Location</h5>
                            <h6>99 united,America</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact list start --> --}}
    <!-- map start -->
    {{-- <div class="contact-g-map">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d29208.601361499546!2d90.3598076!3d23.7803374!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1589109092857!5m2!1sen!2sbd"></iframe>
    </div> --}}
    <!-- map end -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection

@section('hide_footer') {{-- Cela active le test dans le layout --}}
@endsection
