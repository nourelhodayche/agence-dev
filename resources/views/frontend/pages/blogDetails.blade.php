@extends('frontend.layouts.app')
@section('title', 'Blog Details')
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
                        <h2 class="page-title">Blog 3</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Blog 3</li>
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
                        <img src="assets/img/blog/11.png" alt="img" />
                    </div>
                    <div class="details">
                        <h2 class="title">
                            <a href="{{ route('blogDetails') }}">
 Rebranding : quand et pourquoi repenser votre identité visuelle ?
                            </a>
                        </h2>
                        <br>
                        <h3>Introduction</h3>
                        <p>
Le monde change, et les marques doivent évoluer avec lui. Le rebranding, ou refonte de l’identité visuelle, peut être une stratégie puissante pour redynamiser une entreprise. Mais encore faut-il le faire au bon moment, pour les bonnes raisons.

                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div >
                        <h3 >1. Signes qu’il est temps de rebrander</h3>
                        <p>
<li>Votre logo semble daté ou ne reflète plus vos valeurs.</li>
<li>Vous ciblez une nouvelle audience ou un nouveau marché.</li>
<li>Vous avez fusionné ou changé de nom.</li>
<li>Vos concurrents vous surpassent visuellement.</li>
<li>Vous recevez peu d’engagement sur vos supports actuels.</li>               </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div>
                        <h3 >
                            <a >2. Objectifs d’un bon rebranding</a>
                        </h3>
                        <p>
                            <li>Moderniser l’image de l’entreprise.</li>
<li>Clarifier le positionnement et le message.</li>
<li>Créer une cohérence entre tous les supports de communication.</li>
<li>Renforcer l’engagement client.</li>
                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3 >
                            <a >3. Éléments concernés par le rebranding</a>
                        </h3>
                        <p>
<li>Logo</li>
<li>Couleurs et typographies</li>
<li>Ton de communication</li>
<li>Site web et supports imprimés</li>
<li>Présence sur les réseaux sociaux</li>                              </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3>
                            <a >4. Erreurs à éviter</a>
                        </h3>
                        <p>
<li>Changer sans raison stratégique.</li>
<li>Négliger l’avis de vos clients fidèles.</li>
<li>Modifier trop brutalement sans transition.</li>                         </p>
                    </div>
                </div>


                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3 >
                            <a>Conclusion</a>
                        </h3>
                        <p>
Le rebranding est une opportunité de renouveau. Lorsqu’il est bien pensé, il donne un second souffle à votre entreprise et renforce votre position sur le marché.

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
