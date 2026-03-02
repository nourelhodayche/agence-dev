@extends('frontend.layouts.app')
@section('title', 'Service Details')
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
                        <h2 class="page-title">Rebranding & Identité Visuelle</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Rebranding & Identité Visuelle</li>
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
    <!-- <div class="service-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-12">
                    <div class="td-sidebar service-sidebar">
                        <div class="widget widget_catagory wow animated fadeInUp" data-wow-duration="0.8s">
                            <h5 class="widget-title">
                                <i class="fas fa-arrow-right"></i> All
                                Service lists
                            </h5>
                            <ul class="catagory-items">
                                <li>
                                    <a href="{{ route('serviceDetails') }}">
                                        Planning Department</a>
                                </li>
                                <li>
                                    <a href="{{ route('serviceDetails') }}">
                                        Software Department</a>
                                </li>
                                <li>
                                    <a href="{{ route('serviceDetails') }}">
                                        Hardware Department</a>
                                </li>
                                <li>
                                    <a href="{{ route('serviceDetails') }}">
                                        It Department</a>
                                </li>
                                <li>
                                    <a href="{{ route('serviceDetails') }}">
                                        Others Development</a>
                                </li>
                            </ul>
                        </div>
                        <div class="widget widget_author text-center wow animated fadeInUp" data-wow-duration="1s   ">
                            <div class="thumb">
                                <img src="assets/img/about/9.png" alt="img" />
                            </div>
                            <div class="details">
                                <a class="btn btn-base border-radius-5" href="#">Discover our company +</a>
                            </div>
                        </div>
                        <div class="widget widget_download">
                            <h5 class="widget-title">
                                <i class="fas fa-arrow-right"></i> Download
                            </h5>
                            <ul>
                                <li>
                                    <a href="#">
                                        Company Profile
                                        <i class="fa fa-angle-double-right"></i></a>
                                </li>
                                <li>
                                    <a href="#">
                                        Zip File Download
                                        <i class="fa fa-angle-double-right"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="blog-details-page-content">
                        <div class="single-blog-inner mb-0 wow animated fadeInUp" data-wow-duration="0.8s">
                            <div class="thumb">
                                <img src="assets/img/service/7.png" alt="img" />
                            </div>
                            <div class="details">
                                <h4>
                                    Making this the first true generator on
                                    the Internet
                                </h4>
                                <p>
                                    Cras varius. Donec vitae orci sed dolor
                                    rutrum auctor. Fusce egestas elit eget
                                    lorem. Suspendisse nisl elit, rhoncus
                                    eget elementum acondimentum eget, diam.
                                    Nam at tortor in tellus interdum
                                    sagitliquam lobortis. Donec orci lectus,
                                    aliquam ut, faucibus non, euismod id,
                                    nulla. Curabitur blandit mollis lacus.
                                    Nam adipiscing. Vestibulum eu odio.
                                    Vivamus laoreet.
                                </p>
                                <p>
                                    Lorem available market standard dummy
                                    text available market industry Lorem
                                    Ipsum simply dummy text of free
                                    available market.There are many
                                    variations of passages of Lorem Ipsum
                                    available, but the majority have
                                    suffered alteration in some form,
                                </p>
                                <h4>Get touch have any question ?</h4>
                                <p>
                                    It is a long established fact that a
                                    reader will be distr acted bioiiy the
                                    end gail readable content of a page when
                                    looking.
                                </p>
                                <div class="accordion accordion-inner accordion-icon-left mt-3 mb-4" id="accordionExample">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne" aria-expanded="true"
                                                aria-controls="collapseOne">
                                                What services do you offer?
                                            </button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse show"
                                            aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                Many desktop publishing
                                                packages and web page
                                                editors now use Lorem Ipsum
                                                as their default model text,
                                                search for 'lorem ipsum'
                                                will uncover
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                                aria-expanded="false" aria-controls="collapseTwo">
                                                How long does it take for
                                                you to complete a project?
                                            </button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse"
                                            aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                Many desktop publishing
                                                packages and web page
                                                editors now use Lorem Ipsum
                                                as their default model text,
                                                search for 'lorem ipsum'
                                                will uncover
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingThree">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                                aria-expanded="false" aria-controls="collapseThree">
                                                How much does it cost to
                                                work with your agency?
                                            </button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse"
                                            aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                Many desktop publishing
                                                packages and web page
                                                editors now use Lorem Ipsum
                                                as their default model text,
                                                search for 'lorem ipsum'
                                                will uncover
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h4>Our Best it company</h4>
                                <p>
                                    Thooiie point the of using the
                                    table.Your Startup industry is ours
                                    standard our service decesion loream
                                    saum solar sysem in the world.
                                </p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="single-list-inner style-check style-check mb-3">
                                            <li>
                                                <i class="far fa-check-circle"></i>
                                                Creating a Balanced and
                                                Nutritious
                                            </li>
                                            <li>
                                                <i class="far fa-check-circle"></i>
                                                iTechnology that helps grow
                                                companies
                                            </li>
                                            <li>
                                                <i class="far fa-check-circle"></i>
                                                Everything you need to
                                                succeed
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="single-list-inner style-check style-check mb-3">
                                            <li>
                                                <i class="far fa-check-circle"></i>
                                                Creating a Balanced and
                                                Nutritious
                                            </li>
                                            <li>
                                                <i class="far fa-check-circle"></i>
                                                iTechnology that helps grow
                                                companies
                                            </li>
                                            <li>
                                                <i class="far fa-check-circle"></i>
                                                Everything you need to
                                                succeed
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- service area end -->


 {{-- <!-- service area start -->
 <div class="service-area bg-relative pd-top-100">
        <img class="position-bottom-left top_image_bounce" src="{{ asset('assets/img/icon/4.png') }}" alt="img">
        <div class="container">
            <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
                <h6 class="sub-title">Designing for the future</h6>
                <h2 class="title"><span>Choose Your </span> Pack</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="thumb">
                        <h2 class="mb-3">$ 79 <sub>/mo</sub></h2>
</div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}"> Pack Basic</a></h5>
                            <p>* Création d’un logo simple
                            <br>
                            * Palette de couleurs +<br> typographie
                            <br>
                            * Kit de base pour réseaux sociaux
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
                        <h2 class="mb-3">$149 <sub>/mo</sub></h2>
                    </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}">Pack Premium</a></h5>
                            <p>* Logo professionnel avec déclinaisons
<br>
* Charte graphique complète (PDF)
<br>
* Templates pour Instagram et Facebook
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
                        <h2 class="mb-3">$249 <sub>/mo</sub></h2>
</div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}">Pack Pro</a></h5>
                            <p>* Branding complet + stratégie visuelle
<br>
* Création de visuels personnalisés pour site, pub et réseaux
<br>
* Identité cohérente multi-supports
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
    </div>
    <!-- service area end --> --}}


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
<form action="{{ route('serviceFour.store') }}" method="POST">
            @csrf
            <input type="hidden" name="service" value="Rebranding & Identité Visuelle">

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

            <label for="message">Message :</label>
            <textarea name="message" rows="4" placeholder="Expliquez vos besoins..."></textarea>

            <button type="submit">Envoyer la demande</button>
        </form>
    </div>

    <script>
        function toggleOtherPack(select) {
            var otherPackContainer = document.getElementById('other-pack-container');
            otherPackContainer.style.display = select.value === 'Autre' ? 'block' : 'none';
        }
    </script>
</body>
</html>

{{-- FOOTER AREA  --}}
    @include('frontend.includes.footers.footerTwo')

@endsection
