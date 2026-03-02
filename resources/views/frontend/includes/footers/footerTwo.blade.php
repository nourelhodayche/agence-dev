<!-- footer area start -->
<footer class="footer-area footer-area-2 bg-gray mt-0 pd-top-120">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="widget widget_about wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="thumb">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="img">
                    </div>
                    <div class="details">
                        <p>Agence digitale créative <BR>
spécialisée dans le web,<BR>
le design et la stratégie.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 ps-xl-5">
                <div class="widget widget_nav_menu wow animated fadeInUp" data-wow-duration="0.8s"
                    data-wow-delay="0.3s">
                    <h4 class="widget-title">Agence</h4>
                    <ul>
                        <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right"></i>À Propos</a></li>
                        <li><a href="{{ route('blog') }}"><i class="fas fa-chevron-right"></i> Blogs</a></li>
                        <li><a href="{{ route('project') }}"><i class="fas fa-chevron-right"></i> Projets</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 ps-xl-5">
                <div class="widget widget_nav_menu wow animated fadeInUp" data-wow-duration="0.8s"
                    data-wow-delay="0.3s">
                    <h4 class="widget-title"><img class="me-1" src="{{ asset('assets/img/home-8/59.png') }}"
                            alt="img"> Nos Services</h4>
                    <ul>
                        <li><a href="{{ route('service') }}"><img class="me-1"
                                    src="{{ asset('assets/img/home-8/60.png') }}" alt="img"> Création de site web</a>
                        </li>
                        <li><a href="{{ route('serviceOne') }}"><img class="me-1"
                                    src="{{ asset('assets/img/home-8/60.png') }}" alt="img"> Google Ads</a>
                        </li>
                        <li><a href="{{ route('serviceTwo') }}"><img class="me-1"
                                    src="{{ asset('assets/img/home-8/60.png') }}" alt="img">Meta Ads
                            </a>
                        </li>
                        <li><a href="{{ route('serviceThree') }}"><img class="me-1"
                                    src="{{ asset('assets/img/home-8/60.png') }}" alt="img"> Community Management
                            </a>
                        </li>
                        <li><a href="{{ route('serviceFour') }}"><img class="me-1"
                                    src="{{ asset('assets/img/home-8/60.png') }}" alt="img"> Rebranding & Identité Visuelle
                            </a>
                        </li>
                        <li><a href="{{ route('serviceDetails') }}"><img class="me-1"
                                    src="{{ asset('assets/img/home-8/60.png') }}" alt="img">  Maintenance & Support Technique
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="widget widget-recent-post wow animated fadeInUp" data-wow-duration="0.8s"
                    data-wow-delay="0.9s">
                    <h4 class="widget-title">Contactez-Nous</h4>
                    <div class="widget widget_contact">
                        <ul class="details">
                            <li><i class="fa fa-map-marker-alt"></i>Marrakech, Gueliz Ave. Abd ElKarim ElKhattabi</li>
                            <li class="mt-3"><i class="fa fa-phone-alt"></i> +212 7 10 47 39 38</li>
                            <li class="mt-2"><i class="fas fa-envelope"></i> n.yche@devcreativ.com</li>
                        </ul>
                        <ul class="social-media mt-4">
                            <li>
                                <a href="#">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6 align-self-center">
                    <p>© DevCreativ 2025 | Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-lg-end">
                    <a href="{{ route('contact') }}">Contactez-Nous</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer area end -->
