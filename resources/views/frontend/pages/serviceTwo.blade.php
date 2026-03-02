@extends('frontend.layouts.app')
@section('title', 'Service Three')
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
                        <br>
                        <br>
                        <h2 class="page-title">Meta Ads</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Meta Ads</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->

{{-- packs start  --}}
     <div class="service-area bg-relative pd-top-100">
        <img class="position-bottom-left top_image_bounce" src="{{ asset('assets/img/icon/4.png') }}" alt="img">
        <div class="container">
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">Nous façonnons l’avenir du digital</h6>
                <h2 class="title"><span>Choisir Votre </span>Pack</h2>
            </div>
            <div class="row">
                @foreach($service->servicePacks as $pack)
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <h2 class="mb-3">{{ number_format($pack->price, 2) }}€ <sub>/mo</sub></h2>
                        </div>
                        <div class="details">
                            <h3><a>Pack {{ $pack->pack_type }}</a></h3>
                            <p>
                                @foreach($pack->features as $feature)
                                * {{ $feature }}<br>
                                @endforeach
                            </p>
                            <a href="{{ route('contact') }}">
                                pour savoir plus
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
    {{-- packs end   --}}



    <!-- service area start -->
    <!-- <div class="service-area bg-relative pd-top-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 pe-5">
                    <div class="single-service-inner-3 single-service-inner-3-left wow animated fadeInUp"
                        data-wow-duration="1s ">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="assets/img/service-icon/7.svg" alt="img" />
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3">
                                <a href="{{ route('serviceDetails') }}">AI Consult</a>
                            </h5>
                            <p class="mb-0">
                                Aliquam eros justo, posuere loborti inh thi
                                viverra coin design here laoreet min
                                ouimatti posuere lorem
                            </p>
                        </div>
                    </div>
                    <div class="single-service-inner-3 single-service-inner-3-left wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="assets/img/service-icon/8.svg" alt="img" />
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3">
                                <a href="{{ route('serviceDetails') }}">Data Mind</a>
                            </h5>
                            <p class="mb-0">
                                Aliquam eros justo, posuere loborti inh thi
                                viverra coin design here laoreet min
                                ouimatti posuere lorem
                            </p>
                        </div>
                    </div>
                    <div class="single-service-inner-3 single-service-inner-3-left mb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="assets/img/service-icon/9.svg" alt="img" />
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3">
                                <a href="{{ route('serviceDetails') }}">IntelliSense</a>
                            </h5>
                            <p class="mb-0">
                                Aliquam eros justo, posuere loborti inh thi
                                viverra coin design here laoreet min
                                ouimatti posuere lorem
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-5">
                    <div class="single-service-inner-3 single-service-inner-3-right wow animated fadeInUp"
                        data-wow-duration="0.8s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="assets/img/service-icon/10.svg" alt="img" />
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3">
                                <a href="{{ route('serviceDetails') }}">Neural Solutions</a>
                            </h5>
                            <p class="mb-0">
                                Aliquam eros justo, posuere loborti inh thi
                                viverra coin design here laoreet min
                                ouimatti posuere lorem
                            </p>
                        </div>
                    </div>
                    <div class="single-service-inner-3 single-service-inner-3-right wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.3s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="assets/img/service-icon/11.svg" alt="img" />
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3">
                                <a href="{{ route('serviceDetails') }}">Wise Logic</a>
                            </h5>
                            <p class="mb-0">
                                Aliquam eros justo, posuere loborti inh thi
                                viverra coin design here laoreet min
                                ouimatti posuere lorem
                            </p>
                        </div>
                    </div>
                    <div class="single-service-inner-3 single-service-inner-3-right mb-0 wow animated fadeInUp"
                        data-wow-duration="0.8s" data-wow-delay="0.6s">
                        <div class="thumb">
                            <div class="thumb-inner">
                                <img src="assets/img/service-icon/12.svg" alt="img" />
                            </div>
                        </div>
                        <div class="details">
                            <h5 class="mb-3">
                                <a href="{{ route('serviceDetails') }}">Smart Vision</a>
                            </h5>
                            <p class="mb-0">
                                Aliquam eros justo, posuere loborti inh thi
                                viverra coin design here laoreet min
                                ouimatti posuere lorem
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- service area end -->


    <!-- service area start -->
 {{-- <div class="service-area bg-relative pd-top-100">
        <img class="position-bottom-left top_image_bounce" src="{{ asset('assets/img/icon/4.png') }}" alt="img">
        <div class="container">
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">Nous façonnons l’avenir du digital</h6>
                <h2 class="title"><span>Choose Your </span> Pack</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        </div>
                        <div class="details">
                            <h3><a href="{{ route('serviceDetails') }}"> Pack Basic</a></h3>
                            <p>* Mise en place d’une campagne simple
                            <br>
                            * Création de 2 visuels + 2 textes
                            <br>
                            * Ciblage basique
                            <br>
                            *Rapport après 15 jours
                            <br>
                            </p>
                            <a href="{{ route('contact') }}">
                            pour savoir plus
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="20"
                                    viewBox="0 0 34 20" fill="none">
                                    <circle cx="24" cy="10" r="9.5" stroke="#BDC2C6" />
                                    <path
                                        d="M26.4333 10.5303C26.7262 10.2374 26.7262 9.76256 26.4333 9.46967L21.6603 4.6967C21.3674 4.40381 20.8925 4.40381 20.5996 4.6967C20.3068 4.98959 20.3068 5.46447 20.5996 5.75736L24.8423 10L20.5996 14.2426C20.3068 14.5355 20.3068 15.0104 20.5996 15.3033C20.8925 15.5962 21.3674 15.5962 21.6603 15.3033L26.4333 10.5303ZM-4.85367e-08 10.75L25.903 10.75L25.903 9.25L4.85367e-08 9.25L-4.85367e-08 10.75Z"
                                        fill="#246BFD" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        </div>
                        <div class="details">
                            <h3><a href="{{ route('serviceDetails') }}">Pack Premium</a></h3>
                            <p>* Tout le Pro
<br>
* Stratégie avancée (remarketing, lookalike audience)
<br>
* Création de vidéos publicitaires
<br>
* Analyse détaillée + consulting
</p>
                            <a href="{{ route('contact') }}">
                            pour savoir plus
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="20"
                                    viewBox="0 0 34 20" fill="none">
                                    <circle cx="24" cy="10" r="9.5" stroke="#BDC2C6" />
                                    <path
                                        d="M26.4333 10.5303C26.7262 10.2374 26.7262 9.76256 26.4333 9.46967L21.6603 4.6967C21.3674 4.40381 20.8925 4.40381 20.5996 4.6967C20.3068 4.98959 20.3068 5.46447 20.5996 5.75736L24.8423 10L20.5996 14.2426C20.3068 14.5355 20.3068 15.0104 20.5996 15.3033C20.8925 15.5962 21.3674 15.5962 21.6603 15.3033L26.4333 10.5303ZM-4.85367e-08 10.75L25.903 10.75L25.903 9.25L4.85367e-08 9.25L-4.85367e-08 10.75Z"
                                        fill="#246BFD" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                        <h2 class="mb-3">$19 <sub>/mo</sub></h2>
                        </div>
                        <div class="details">
                            <h3><a href="{{ route('serviceDetails') }}">Pack Pro</a></h3>
                            <p>* Tout le Basic
<br>
* Gestion de plusieurs audiences
<br>
* Création de 4 visuels + 4 textes
<br>
* Test A/B
<br>
* Rapport hebdomadaire
<br>
</p>
                            <a href="{{ route('contact') }}">
                            pour savoir plus
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="20"
                                    viewBox="0 0 34 20" fill="none">
                                    <circle cx="24" cy="10" r="9.5" stroke="#BDC2C6" />
                                    <path
                                        d="M26.4333 10.5303C26.7262 10.2374 26.7262 9.76256 26.4333 9.46967L21.6603 4.6967C21.3674 4.40381 20.8925 4.40381 20.5996 4.6967C20.3068 4.98959 20.3068 5.46447 20.5996 5.75736L24.8423 10L20.5996 14.2426C20.3068 14.5355 20.3068 15.0104 20.5996 15.3033C20.8925 15.5962 21.3674 15.5962 21.6603 15.3033L26.4333 10.5303ZM-4.85367e-08 10.75L25.903 10.75L25.903 9.25L4.85367e-08 9.25L-4.85367e-08 10.75Z"
                                        fill="#246BFD" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>







            </div>
        </div>
    </div> --}}
    <!-- service area end -->


    <!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Demande de Service</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f6fb;
            margin: 0;
            padding: 0;
        }

        /* Titre */
        .form-title {
            text-align: center;
            margin-top: 2rem;
            font-size: 2rem;
            color: #6b3ca7;
            font-weight: 700;
        }

        /* Conteneur général du formulaire */
        .form-container {
            width: 80%;
            max-width: 900px;
            margin: 1.5rem auto 3rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(107, 60, 167, 0.1);
        }

        form {
            display: grid;
            grid-gap: 1.2rem;
        }

        label {
            font-weight: 600;
            color: #6b3ca7;
            display: block;
            margin-bottom: 0.3rem;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #6b3ca7;
            outline: none;
            box-shadow: 0 0 8px rgba(107, 60, 167, 0.2);
        }

        button[type="submit"] {
            background: #f02c96;
            background: linear-gradient(45deg, #f02c96, #ff5e9c);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s, box-shadow 0.2s;
            margin-top: 1.5rem;
        }

        button[type="submit"]:hover {
            background: #6b3ca7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(107, 60, 167, 0.3);
        }

        select {
            appearance: none;
            background: url("data:image/svg+xml,%3csvg viewBox='0 0 24 24' fill='none' stroke='%236b3ca7' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'/%3e%3c/svg%3e") no-repeat right 1rem center/15px;
        }

        #other-pack-container {
            margin-top: -0.5rem;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .form-container {
                width: 95%;
                padding: 1.5rem;
            }

            button[type="submit"] {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Titre principal -->
    <h1 class="form-title">Veuillez remplir ce formulaire pour bénéficier de ce service. </h1>

    <!-- Formulaire -->
    <div class="form-container">
<form action="{{ route('serviceTwo.store') }}" method="POST">
            @csrf
            <input type="hidden" name="service" value="Meta Ads">

            <label for="nom">Nom :</label>
            <input type="text" name="nom" required>

            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" required>

            <label for="email">Email :</label>
            <input type="email" name="email" required>

            <label for="contact">Contact (téléphone) :</label>
            <input type="text" name="contact" required>

            <label for="pack">Choisissez un pack :</label>
            <select name="pack" id="pack" required onchange="toggleOtherPack(this)">
                <option value="">-- Sélectionnez un pack --</option>
                <option value="Basic">Basic</option>
                <option value="Pro">Pro</option>
                <option value="Premium">Premium</option>
                <option value="Autre">Autre</option>
            </select>

            <div id="other-pack-container" style="display:none;">
                <label for="other_pack">Précisez votre pack :</label>
                <input type="text" name="other_pack">
            </div>

            <label for="message">Message (optionnel) :</label>
            <textarea name="message" id="message" rows="4"></textarea>

            <button type="submit">Envoyer la demande</button>
        </form>
    </div>

    <script>
        function toggleOtherPack(selectElement) {
            const otherPackContainer = document.getElementById('other-pack-container');
            const otherPackInput = otherPackContainer.querySelector('input');

            if (selectElement.value === 'Autre') {
                otherPackContainer.style.display = 'block';
                otherPackInput.required = true;
            } else {
                otherPackContainer.style.display = 'none';
                otherPackInput.required = false;
                otherPackInput.value = '';
            }
        }
    </script>
</body>
</html>

    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection
