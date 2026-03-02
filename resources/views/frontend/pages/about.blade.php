@extends('frontend.layouts.app')
@section('title', 'About')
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
    <div class="breadcrumb-area bg-cover" style="background-image: url('{{ asset('assets/img/assets/img/home-14/banner/banner-shape.png') }}');">
        <div class="container">
            <div class="breadcrumb-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <h2 class="page-title">À propos de DevCreativ</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>À propos de DevCreativ</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->


    <!-- about area start -->
    <div class="about-area pd-top-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-thumb-inner pe-xl-5 me-xl-5 wow animated fadeInLeft" data-wow-duration="0.8s">

                        <img class="animate-img-2 left_image_bounce" src="{{ asset('assets/img/about/3.png') }}"
                            alt="img">
                        <img class="animate-img-3 top_image_bounce" src="{{ asset('assets/img/banner/5.svg') }}"
                            alt="img">
                        <img class="main-img" src="{{ asset('assets/img/blog/6.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="section-title wow animated fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.3s">

                    <div class="details">
                        <h2 class="title">
                            <a >
À propos de <span>Dev</span>Creativ
                            </a>
                        </h2>
                        <br>

                        <p class="content mb-4 mb-xl-5">Bienvenue sur le site officiel de DevCreativ, votre partenaire digital de confiance.

Nous sommes une agence web dynamique et créative spécialisée dans le développement de solutions numériques innovantes et sur mesure.
Notre objectif principal est d’accompagner les entreprises,
marques et entrepreneurs dans leur transformation digitale en leur proposant des services performants, adaptés à leurs besoins réels.</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="blog-area pd-top-120 pd-bottom-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 mx-auto">

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="thumb">
                        <img src="assets/img/blog/1.png" alt="img" />
                    </div>
                    <div class="details">
                        <h2 class="title">
                            <a >
🌐 Qui sommes-nous ?
                            </a>
                        </h2>
                        <br>

                        <p>
DevCreativ est une jeune agence dynamique spécialisée dans la création de solutions numériques sur mesure. Notre mission est d'accompagner les entreprises, marques et entrepreneurs dans leur transformation digitale, en leur proposant des services innovants, performants et entièrement adaptés à leurs besoins spécifiques.                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div class="details">
                        <h2 class="title">
                            <a >
💼 Nos services
                            </a>
                        </h2>
                        <br>

                        <p>
                        Nous offrons une gamme variée de services web professionnels, chacun décliné en trois packs clairs et accessibles pour répondre à tous les budgets et toutes les ambitions. Que vous soyez une startup en pleine croissance ou une entreprise établie, vous trouverez une solution adaptée à votre projet.
<br>
Et si aucun pack ne correspond parfaitement à vos besoins ? Pas de souci : vous pouvez sélectionner l’option "Autre" et personnaliser votre propre pack via notre formulaire de demande — parce que chaque client est unique, et chaque projet mérite une solution sur mesure.

                    </p>

</div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div class="details">
                        <h2 class="title">
                            <a >
✉ Un contact facile et fluide
                            </a>
                        </h2>
                        <br>

                        <p>
Nous avons mis en place un formulaire de contact intuitif permettant aux utilisateurs de nous écrire facilement pour poser leurs questions, demander des précisions ou obtenir un devis personnalisé. Notre équipe se fera un plaisir de vous répondre dans les plus brefs délais.


                    </p>

</div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div class="details">
                        <h2 class="title">
                            <a >
📰 Restez informés avec notre newsletter

                            </a>
                        </h2>
                        <br>

                        <p>
En vous abonnant à notre newsletter, vous recevrez directement par email toutes les actualités, nouveautés, offres spéciales et conseils utiles pour développer votre présence en ligne. Ne manquez rien de l’évolution de DevCreativ et du monde du digital.

                    </p>

</div>
                </div>







            </div>
        </div>
    </div>
</div>
    <!-- about area end -->
    <!-- service area start -->
    {{-- <div class="service-area bg-relative pd-top-100">
        <img class="position-bottom-left top_image_bounce" src="{{ asset('assets/img/icon/4.png') }}" alt="img">
        <div class="container">
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">CREATIVE SERVICES</h6>
                <h2 class="title">Your Partner In <span>Digital</span> Success</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service-icon/1.png') }}" alt="img">
                        </div>
                        <div class="details">
                        <h5>
                                <a href="{{ route('serviceOne') }}"> Création de site web</a>
                            </h5>
                            <p>* Création de site vitrine, e-commerce ou blog
* Design moderne et responsive (mobile,tablette)
<br>
* Achat du nom de domaine et hébergement inclus<br>
* Intégration des pages essentielles :accueil,services,contact<br>
* Optimisation SEO (référencement Google)<br>
* Sécurité(certificat SSL, protection contre les attaques)<br>
* Formation pour gérer le site en autonomie<br>
* Support technique après livraison</p>
                            <a class="btn btn-border-base" href="{{ route('serviceOne') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service-icon/2.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceTwo') }}">Google Ads</a></h5>
                            <p>*Analyse des objectifs marketing et audit des besoins
                                <br>
*Recherche approfondie des mots-clés les plus pertinents
<br>
*Création et rédaction des annonces attractives
<br>
*Paramétrage des campagnes
<br>
*Suivi des conversions
<br>
*Analyse des performances et rapport détaillé
<br>
*Gestion du budget publicitaire pour un maximum de ROI
<br>
*Conseils stratégiques pour améliorer les résultats
</p>
                            <a class="btn btn-border-base" href="{{ route('serviceTwo') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="assets/img/service-icon/1.png" alt="img" />
                        </div>
                        <div class="details">
                        <h5><a href="{{ route('serviceThree') }}">Meta Ads </a></h5>
                            <p>*Mise en place d’une stratégie publicitaire sur mesure
<br>
*Création des visuels (images, carrousels, vidéos courtes)
<br>
*Rédaction des textes et des accroches percutantes
<br>
*Ciblage précis : sexe, âge, centres d’intérêt, zones géographiques
<br>
*Installation du pixel Facebook pour le suivi des conversions
<br>
*Rapport des résultats et recommandations mensuelles
<br>
*Gestion de l’engagement (réponses aux commentaires)</p>
                            <a class="btn btn-border-base" href="{{ route('serviceThree') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="assets/img/service-icon/1.png" alt="img" />
                        </div>
                        <div class="details">
                        <h5>
                                <a href="{{ route('serviceFour') }}">Community Management</a>
                            </h5>
                            <p>
                            Diagnostic et audit des réseaux sociaux existants
<br>
Élaboration d’un calendrier éditorial mensuel
<br>
Création des publications
<br>
Gestion quotidienne des réseaux sociaux
<br>
Modération et interaction avec la communauté (réponses aux messages et commentaires)
<br>
Organisation de jeux concours et campagnes d’engagement
<br>
Analyse des statistiques et reporting mensuel
<br>
Conseil stratégique pour améliorer l’image de marque
                            </p>
                            <a class="btn btn-border-base" href="{{ route('serviceFour') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="assets/img/service-icon/1.png" alt="img" />
                        </div>
                        <div class="details">
                            <h5>
                                <a href="{{ route('serviceDetails') }}"> ????????</a>
                            </h5>
                            <p>*
                                <br>
<p>*
<br>
*
<br>
*
<br>
*
<br>
*
<br>
*
<br>
* </p>
                            <a class="btn btn-border-base" href="{{ route('serviceDetails') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/service-icon/3.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}">????????? </a></h5>
                            <p>*
<br>
*<br>
*<br>
*<br>
*<br>
*<br>
*</p>
                            <a class="btn btn-border-base" href="{{ route('serviceDetails') }}">Touch More <i
                                    class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- service area end -->

    <!-- team area start -->
    {{-- <div class="team-area bg-relative pd-top-120 pd-bottom-90">
        <div class="container"> --}}
            {{-- <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">MEET OUR EXPERTS</h6>
                <h2 class="title">Your Partner In <span>Digital</span> Success</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/team/1.png') }}" alt="img">
                            <ul class="team-social-inner">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Devon Lane</a></h5>
                            <p>Merketing Department</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/team/2.png') }}" alt="img">
                            <ul class="team-social-inner">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Darrell Steward</a></h5>
                            <p>It Department</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/team/3.png') }}" alt="img">
                            <ul class="team-social-inner">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('projectDetails') }}">Bessie Cooper</a></h5>
                            <p>Software Department</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- team area end -->
    <!-- counter area start -->
    {{-- <div class="counter-area bg-relative bg-cover pd-top-110 pd-bottom-100"
        style="background-image: url('{{ asset('assets/img/bg/5.png') }}');">
        <div class="container pd-bottom-90">
            <div class="row">
                <div class="col-lg-3">
                    <div class="single-counter-inner wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/5.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-4 mb-2"><span class="counter">200</span>+</h2>
                        <p class="text-white">Team member</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="single-counter-inner wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/6.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-4 mb-2"><span class="counter">10</span>k+</h2>
                        <p class="text-white">Team member</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="single-counter-inner wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/7.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-4 mb-2"><span class="counter">200</span>+</h2>
                        <p class="text-white">Team member</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="single-counter-inner wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.9s">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/icon/8.svg') }}" alt="img">
                        </div>
                        <h2 class="text-white mt-4 mb-2"><span class="counter">200</span>+</h2>
                        <p class="text-white">Team member</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- counter area end -->
    <!-- contact-inner-1 start -->
    <div class="contact-area">
        <div class="container">
            <div class="contact-inner-1 wow animated fadeInLeft" data-wow-duration="0.8s">
                <img class="top_image_bounce animate-img-1" src="{{ asset('assets/img/banner/2.png') }}" alt="img">
                <img class="top_image_bounce animate-img-2" src="{{ asset('assets/img/about/6.png') }}" alt="img">
                <div class="row">
                    <div class="col-lg-8">
                        <img class="w-100" src="{{ asset('assets/img/bg/4.png') }}" alt="img">
                    </div>
                    <div class="col-lg-4">
                        <div class="section-title mb-0 wow animated fadeInUp" data-wow-duration="0.8s"
                            data-wow-delay="0.3s">
                            <h6 class="sub-title">GET IN TOUCH</h6>
                            <h2 class="title">Bringing Your <span>Vision</span> To Life</h2>
                            <p class="content">For your car we will do everything advice design in us repairs and
                                maintenance. We are the some preferred.</p>
                            <form class="mt-4">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="single-input-inner style-border">
                                            <input type="text" placeholder="Your Name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="single-input-inner style-border">
                                            <input type="text" placeholder="Your Email">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="single-input-inner style-border">
                                            <input type="text" placeholder="Your Phone">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="single-input-inner style-border">
                                            <input type="text" placeholder="Your Subject">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="single-input-inner style-border">
                                            <textarea placeholder="Message"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <a class="btn btn-black mt-0 w-100 border-radius-5" href="#">Submit now</a>
                                    </div>
                                </div>
                            </form>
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
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">OUR SIMPLE PROCESS</h6>
                <h2 class="title">World <span>Best Step</span> Our It Process</h2>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="single-work-process-inner wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb mb-3">
                            <img src="{{ asset('assets/img/icon/9.svg') }}" alt="img">
                        </div>
                        <div class="details">
                            <p class="process-count">Work 01</p>
                            <h5 class="mb-3">Software Research</h5>
                            <p class="content">Research ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-work-process-inner wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb mb-3">
                            <img src="{{ asset('assets/img/icon/10.svg') }}" alt="img">
                        </div>
                        <div class="details">
                            <p class="process-count">Work 02</p>
                            <h5 class="mb-3">Create Programs</h5>
                            <p class="content">Create ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-work-process-inner wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb mb-3">
                            <img src="{{ asset('assets/img/icon/11.svg') }}" alt="img">
                        </div>
                        <div class="details">
                            <p class="process-count">Work 03</p>
                            <h5 class="mb-3">Develope Software</h5>
                            <p class="content">Develope ipsum dolor sit consec tetur sed diam in the aliquam tempor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-work-process-inner wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.9s">
                        <div class="thumb mb-3">
                            <img src="{{ asset('assets/img/icon/12.svg') }}" alt="img">
                        </div>
                        <div class="details">
                            <p class="process-count">Work 04</p>
                            <h5 class="mb-3">Shop software</h5>
                            <p class="content">Shop ipsum dolor sit consec tetur Malesuada sed diam in the aliquam tempor
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- work-process-area end -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection
