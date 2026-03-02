<!-- footer area start -->
<footer class="footer-area bg-cover mt-0 pd-top-120"
    style="background-image: url('{{ asset('assets/img/bg/14.png') }}');">
    <div class="footer-subscribe">
        <div class="container">
            <div class="footer-subscribe-inner box-shadow style-2 bg-white p-0 bg-cover wow animated fadeInUp"
                data-wow-duration="0.8s">
                <div class="media bg-base">
                    <div class="media-left me-3 align-self-xl-center">
                        <img src="{{ asset('assets/img/icon/40.svg') }}" alt="img">
                    </div>
                    <div class="media-body">
                        <h6 class="text-white">+(08)-387-214-032</h6>
                        <p class="mb-0 text-white">Call 24HR / 7Days</p>
                    </div>
                </div>
                <div class="row align-self-center">
                    <div class="col-lg-4">
                        <div class="border-1">
                            <input type="text" placeholder="Your Name">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="border-1">
                            <input type="text" placeholder="Your Email">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <a class="btn w-100 btn-black border-radius-0" href="#">Submit now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="widget widget-recent-post wow animated fadeInUp" data-wow-duration="0.8s">
                    <h4 class="widget-title">Contact us</h4>
                    <div class="widget widget_contact">
                        <ul class="details text-white">
                            <li><i class="fa fa-map-marker-alt"></i>4517 Washington Ave. Manchester, Kentucky 39495
                            </li>
                            <li class="mt-3"><i class="fa fa-phone-alt"></i> (+888) 123 456 765</li>
                            <li class="mt-2"><i class="fas fa-envelope"></i>n.yche@devcreativ.com</li>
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
            <div class="col-lg-3 col-md-6 ps-xl-5">
                <div class="widget widget_nav_menu wow animated fadeInUp" data-wow-duration="0.8s"
                    data-wow-delay="0.3s">
                    <h4 class="widget-title">Company</h4>
                    <ul>
                        <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right"></i> About</a></li>
                        <li><a href="{{ route('blog') }}"><i class="fas fa-chevron-right"></i> News Feed</a></li>
                        <li><a href="{{ route('project') }}"><i class="fas fa-chevron-right"></i> Project</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 ps-xl-5">
                <div class="widget widget_nav_menu wow animated fadeInUp" data-wow-duration="0.8s"
                    data-wow-delay="0.3s">
                    <h4 class="widget-title"><img class="me-1" src="{{ asset('assets/img/home-8/59.png') }}"
                            alt="img"> Our Service</h4>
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
                    <h4 class="widget-title">Recent Blog</h4>
                    <ul>
                        <li>
                            <div class="media">
                                <div class="media-body align-self-center">
                                    <div class="post-info mb-2"><i class="far fa-calendar-alt"></i><span>january 11,
                                            2023</span></div>
                                    <h6 class="title mb-0"><a href="{{ route('blogDetails') }}">Social Media For
                                            Promote
                                            Business.</a></h6>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="media">
                                <div class="media-body align-self-center">
                                    <div class="post-info mb-2"><i class="far fa-calendar-alt"></i><span>january 11,
                                            2023</span></div>
                                    <h6 class="title mb-0">
                                        <a href="{{ route('blogDetails') }}">Marketing For Base marketing watch</a>
                                    </h6>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6 align-self-center">
                    <p>© Yoursitename 2025 | All Rights Reserved</p>
                </div>
                <div class="col-md-6 text-lg-end">
                    <a href="{{ route('contact') }}">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer area end -->
