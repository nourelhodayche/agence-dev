@extends('frontend.layouts.app')
@section('title', 'Blog Grid')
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
                        <h2 class="page-title">Blog 2</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <ul class="page-list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Blog 2</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- blog area start -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 mx-auto">

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="thumb">
                        <img src="assets/img/blog/10.png" alt="img" />
                    </div>
                    <div class="details">
                        <h2 class="title">
                            <a href="{{ route('blogDetails') }}">
Google Ads ou Meta Ads : que choisir pour votre business ?
                            </a>
                        </h2>
                        <br>
                        <h3>Introduction</h3>
                        <p>
Google Ads et Meta Ads (anciennement Facebook Ads) sont deux géants de la publicité en ligne. Mais lequel convient le mieux à votre entreprise ? Le choix dépend de vos objectifs, de votre audience et de votre budget.                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
                    <div >
                        <h3 >1. Google Ads : la puissance de l’intention

</h3>
                        <p>
<li>Public ciblé : utilisateurs qui cherchent activement un produit ou service.</li>

<li>Format : annonces textuelles dans les résultats de recherche, display, YouTube Ads.
Format : annonces textuelles dans les résultats de recherche, display, YouTube Ads.
</li>

<li>Avantage : forte conversion grâce à l’intention d’achat.</li>

<li>Idéal pour : les services d’urgence, les produits très demandés, les campagnes locales.</li>                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div>
                        <h3 >
                            <a >2. Meta Ads : l’art de la découverte

</a>
                        </h3>
                        <p>
<li>Public ciblé : utilisateurs en mode navigation ou détente sur Facebook, Instagram.</li>
<li>Format : images, carrousels, vidéos, stories.</li>
<li>Avantage : grande créativité visuelle et ciblage comportemental précis.</li>
<li>Idéal pour : marques visuelles, lifestyle, événementiel, e-commerce.</li>                        </p>
                    </div>
                </div>

                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3 >
                            <a >3. Comparaison rapide</a>
                        </h3>
                        <p>
<div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
    <div>
        <h3>Tableau comparatif : Google Ads vs Meta Ads</h3>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse: collapse; border: 1px solid #ddd; text-align: left;">
                <thead style="background-color:#f5f5f5;">
                    <tr>
                        <th style="padding: 12px; border: 1px solid #ddd;">Critère</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Google Ads</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Meta Ads</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 12px; border: 1px solid #ddd;">Intention d’achat</td>
                        <td style="padding: 12px; border: 1px solid #ddd;">Forte</td>
                        <td style="padding: 12px; border: 1px solid #ddd;">Moyenne</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px; border: 1px solid #ddd;">Ciblage précis</td>
                        <td style="padding: 12px; border: 1px solid #ddd;">Par mots-clés</td>
                        <td style="padding: 12px; border: 1px solid #ddd;">Par comportement</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px; border: 1px solid #ddd;">Formats visuels</td>
                        <td style="padding: 12px; border: 1px solid #ddd;">Limité</td>
                        <td style="padding: 12px; border: 1px solid #ddd;">Très varié</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px; border: 1px solid #ddd;">ROI rapide</td>
                        <td style="padding: 12px; border: 1px solid #ddd;">Oui</td>
                        <td style="padding: 12px; border: 1px solid #ddd;">Parfois plus long</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
                        </p>
                    </div>
                </div>





                <div class="single-blog-inner wow animated fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.6s">
                    <div >
                        <h3 >
                            <a>Conclusion</a>
                        </h3>
                        <p>
Si vous vendez un produit ou un service recherché activement, Google Ads est probablement votre meilleur allié. Si votre stratégie repose sur la notoriété et l'engagement, Meta Ads est à privilégier. L’idéal ? Tester les deux pour identifier ce qui convertit le mieux.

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
