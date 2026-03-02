@extends('frontend.layouts.app')
@section('title', 'Project Details')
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
                        <li><a href="mailto:n.yche@devcreativ.com"><i class="fas fa-envelope"></i>n.yche@devcreativ.com</a>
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
                        <h2 class="page-title"> Publicité Google Ads pour une auto-école
                        </h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li> Publicité Google Ads pour une auto-école
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- project area start -->
    <div class="service-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-12">
                    <div class="td-sidebar service-sidebar wow animated fadeInUp" data-wow-duration="1s ">
                        <div class="widget widget_info">
                            <h5 class="widget-title">
                                <i class="fas fa-arrow-right"></i> Génération de leads via Google Ads – AutoSchool Express
                            </h5>
                            <div class="widget-info-inner">
                                <h6>Clients</h6>
                                <p> AutoSchool Express</p>
                                <h6>Category</h6>
                                <p>Google Ads</p>
                                <h6>Date</h6>
                                <p>5 mars 2024</p>
                                <h6>Location</h6>
                                <p> Lyon, France</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="blog-details-page-content">
                        <div class="single-blog-inner mb-0 wow animated fadeInUp" data-wow-duration="1s ">
                            <div class="thumb">
                                <img src="assets/img/service/17.png" alt="img" />
                            </div>
                            <div class="details">
                                <h4>
                                Description du projet :
                                </h4>
                                <p>
                                Mise en place d’une stratégie Google Ads complète
                                pour attirer des élèves potentiels.
                                Nous avons défini des mots-clés locaux, rédigé des annonces persuasives,
                                et lancé des campagnes Search & Display. La page de destination
                                a également été optimisée pour la conversion.
                                </p>

                                <h4>Résultats obtenus :</h4>
                                <p>
                               * Plus de 120 leads/mois
                                 <br>
                               * Taux de clic (CTR) de 8,2%
                                 <br>
                               * Coût par conversion réduit de 25% en 3 semaines
                                </p>
                                <h4>Fonctionnalités clés :</h4>
                                <p>
                               * Recherche et sélection de mots-clés locaux pertinents
                                 <br>
                               * Création d’annonces attractives pour Search & Display
<br>
                               * Ciblage géographique précis (zone urbaine autour de Lyon)
<br>
                               * Optimisation de la page de destination pour la conversion
<br>
                               * Suivi des performances et ajustements en temps réel
<br>
                               * Réduction du coût par lead grâce à l’A/B testing
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- project area end -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection
