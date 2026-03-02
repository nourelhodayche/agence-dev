<!-- search popup start-->
<div class="td-search-popup" id="td-search-popup">
    <form action="#" class="search-form">
        <div class="form-group">
            <input type="text" class="form-control" placeholder="Search.....">
        </div>
        <button type="submit" class="submit-btn"><i class="fa fa-search"></i></button>
    </form>
</div>
<!-- search popup end-->
<div class="body-overlay" id="body-overlay"></div>
<!-- ==== topbar start ==== -->
<div class="topbar d-none d-lg-block">
    <div class="container custom-container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-10">
                <div class="topbar__list-wrapper">
                    <ul class="topbar__list">
                        <li class="d-none d-xl-flex">Besoin de conseils en digital ?<a href="{{ route('contact') }}"> Cliquez ici </a>                        </li>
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

<!-- navbar start -->
<nav class="navbar navbar-area navbar-area-2 navbar-expand-lg bg-white">
    <div class="container nav-container custom-container">
        <div class="responsive-mobile-menu">
            <button class="menu toggle-btn d-block d-lg-none" data-target="#itech_main_menu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="icon-left"></span>
                <span class="icon-right"></span>
            </button>
        </div>
        <div class="logo">
            <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.png') }}" alt="img"></a>
        </div>
        <!-- for navigation menu -->
        @include('frontend.includes.partials.navbar')
        <!-- for header right -->
        <div class="nav-right-part nav-right-part-desktop">
            <a class="btn btn-border-base" href="{{ route('about') }}">Découvrez qui nous sommes<i class="fa fa-plus"></i></a>
            {{-- @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Connexion</a>
                <a href="{{ route('register') }}" class="btn btn-primary">S'inscrire</a>
            @else
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary">Déconnexion</button>
                </form>
            @endguest --}}
        </div>
    </div>
</nav>
<!-- navbar end -->
