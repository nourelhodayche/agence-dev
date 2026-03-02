@extends('frontend.layouts.app')
@section('title', 'Blog List')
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
    <div class="breadcrumb-area bg-cover" style="background-image: url('{{ asset('assets/img/bg/16.png') }}');">
        <div class="container">
            <div class="breadcrumb-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <h2 class="page-title">Blog 1</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Blog 1</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- blog area start -->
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
                            <a href="{{ route('blogDetails') }}">
                                Pourquoi votre entreprise a besoin d’un site web professionnel en 2025 ?
                            </a>
                        </h2>
                        <br>
                        <h3>Introduction</h3>
                        <p>
                            En 2025, la présence en ligne n’est plus une option, mais une nécessité. Avec l’évolution rapide des technologies et des comportements d’achat, un site web professionnel est devenu un pilier central pour toute entreprise qui souhaite prospérer.
                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div >
                        <h3 >1. Crédibilité et image de marque</h3>
                        <p>
                            Un site web bien conçu inspire confiance. Il montre que votre entreprise est sérieuse, structurée et à jour avec les tendances numériques.
                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div>
                        <h3 >
                            <a >2. Disponibilité 24h/24 et accessibilité mondiale</a>
                        </h3>
                        <p>
                            Contrairement à un magasin physique, votre site est disponible à tout moment. Il permet à vos clients potentiels d’en apprendre plus sur vos services, où qu’ils soient dans le monde.
                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3 >
                            <a >3. Génération de prospects et conversion</a>
                        </h3>
                        <p>
                            Un bon site web ne se contente pas d’informer, il convertit. Grâce à des appels à l’action efficaces, des formulaires bien placés et un contenu pertinent, il transforme les visiteurs en clients.
                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3>
                            <a >4. Amélioration du service client</a>
                        </h3>
                        <p>
                            FAQ, chatbots, formulaires de contact… votre site devient un outil de support client essentiel qui réduit les charges de travail internes.
                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3 >
                            <a >5. Avantage concurrentiel</a>
                        </h3>
                        <p>
                            Un site optimisé et attractif vous différencie de la concurrence. Il montre que vous êtes à la pointe de votre secteur.
                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3 >
                            <a>Conclusion</a>
                        </h3>
                        <p>
                            En 2025, un site web professionnel est bien plus qu’une carte de visite numérique — c’est un moteur de croissance, un outil de communication et un levier stratégique pour votre entreprise.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
    <!-- blog area end -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection
