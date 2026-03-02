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
                        <li class="d-none d-xl-flex">Consult With It Advisor? <a href="{{ route('home') }}">Click
                                Now</a>
                        </li>
                        <li><a href="n.yche@devcreativ.com"><i class="fas fa-envelope"></i>support@example.com</a>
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
                        <a href="https://www.facebook.com/" target="_blank" aria-label="share us on facebook"
                            title="facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://vimeo.com/" target="_blank" aria-label="share us on vimeo" title="vimeo">
                            <i class="fab fa-vimeo-v"></i>
                        </a>
                        <a href="https://x.com/" target="_blank" aria-label="Partagez-nous sur X" title="X (twitter)">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/" target="_blank" aria-label="share us on linkedin"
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
                        <h2 class="page-title">Service Details</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Service Details</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- service area start -->
    <div class="service-area pd-top-120 pd-bottom-90">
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
    </div>
    <!-- service area end -->
 <!-- service area start -->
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
                            <img src="{{ asset('assets/img/service-icon/2.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}"> Pack Basic</a></h5>
                            <p>* Site vitrine simple (4–5 pages)
                            <br>
                            * Design responsive
                            <br>
                            * Installation du CMS (WordPress, Laravel, etc.)
                            <br>
                            *Formulaire de contact
                            <br>
                            * Livraison en 7 jours
                            </p>
                            <a href="{{ route('serviceDetails') }}">
                                Get Services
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
                            <img src="{{ asset('assets/img/service-icon/2.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}">Pack Pro</a></h5>
                            <p>*Tout le Basic
<br>
*Site e-commerce ou blog
<br>
*Optimisation SEO basique
<br>
*Formation courte (1h) pour gérer le site
<br>
*Sécurité renforcée (SSL, anti-spam)
<br>
</p>
                            <a href="{{ route('serviceDetails') }}">
                                Get Services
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
                            <img src="{{ asset('assets/img/service-icon/2.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h5><a href="{{ route('serviceDetails') }}">Pack Premium</a></h5>
                            <p>*Tout le Pro
<br>
*Design sur mesure
<br>
*Optimisation SEO avancée
<br>
*Intégration multilingue
<br>
*Support technique 30 jours après livraison
</p>
                            <a href="{{ route('serviceDetails') }}">
                                Get Services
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
    <!-- service area end -->
    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection
