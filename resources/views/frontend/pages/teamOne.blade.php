@extends('frontend.layouts.app')
@section('title', 'Team One')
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
                        <li><a href="mailto:n.yche@devcreativ.com"><i class="fas fa-envelope"></i>support@example.com</a>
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
                        <a href="https://x.com/" target="_blank" aria-label="share us on twitter" title="twitter">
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
                        <h2 class="page-title">Team One</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Team One</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- team area start -->
    <div class="team-area bg-relative pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s">
                        <div class="thumb">
                            <img src="assets/img/team/4.png" alt="img" />
                        </div>
                        <div class="details">
                            <div class="details-inner">
                                <h5>
                                    <a href="{{ route('teamDetails') }}">Devon Lane</a>
                                </h5>
                                <p>Merketing Department</p>
                                <ul class="team-social-inner mt-3 mb-1">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="assets/img/team/5.png" alt="img" />
                        </div>
                        <div class="details">
                            <div class="details-inner">
                                <h5>
                                    <a href="{{ route('teamDetails') }}">Falcon Lane</a>
                                </h5>
                                <p>Merketing Department</p>
                                <ul class="team-social-inner mt-3 mb-1">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="assets/img/team/6.png" alt="img" />
                        </div>
                        <div class="details">
                            <div class="details-inner">
                                <h5>
                                    <a href="{{ route('teamDetails') }}">Wilson Jac</a>
                                </h5>
                                <p>Merketing Department</p>
                                <ul class="team-social-inner mt-3 mb-1">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <img src="assets/img/team/4.png" alt="img" />
                        </div>
                        <div class="details">
                            <div class="details-inner">
                                <h5>
                                    <a href="{{ route('teamDetails') }}">Devon Lane</a>
                                </h5>
                                <p>Merketing Department</p>
                                <ul class="team-social-inner mt-3 mb-1">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.6s">
                        <div class="thumb">
                            <img src="assets/img/team/5.png" alt="img" />
                        </div>
                        <div class="details">
                            <div class="details-inner">
                                <h5>
                                    <a href="{{ route('teamDetails') }}">Falcon Lane</a>
                                </h5>
                                <p>Merketing Department</p>
                                <ul class="team-social-inner mt-3 mb-1">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-team-inner style-2 text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.9s">
                        <div class="thumb">
                            <img src="assets/img/team/6.png" alt="img" />
                        </div>
                        <div class="details">
                            <div class="details-inner">
                                <h5>
                                    <a href="{{ route('teamDetails') }}">Wilson Jac</a>
                                </h5>
                                <p>Merketing Department</p>
                                <ul class="team-social-inner mt-3 mb-1">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- team area end -->

    <!-- footer area -->
    @include('frontend.includes.footers.footerTwo')
    <!-- footer area end -->
@endsection
