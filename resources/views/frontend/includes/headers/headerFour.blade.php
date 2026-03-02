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
<div class="navbar-top pe-3 bg-white d-lg-block d-none">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <ul>
                    <li><i class="fa fa-phone"></i> (629) 555-0129</li>
                    <li><i class="fa fa-envelope"></i> info@example.com</li>
                </ul>
            </div>
            <div class="col-lg-4 text-lg-end">
                <ul class="topbar-right">
                    <li><i class="fa fa-map-marker-alt"></i> 6391 Elgin St. Celina, 10299</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- navbar start -->
<nav class="navbar navbar-area navbar-area-2 navbar-expand-lg">
    <div class="container nav-container">
        <div class="responsive-mobile-menu">
            <button class="menu toggle-btn d-block d-lg-none" data-target="#itech_main_menu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="icon-left"></span>
                <span class="icon-right"></span>
            </button>
        </div>
        <div class="logo">
            <a href="{{ route('indexFour') }}"><img src="{{ asset('assets/img/home-8/logo.png') }}" alt="img"></a>
        </div>

        <!-- for navigation menu -->
        @include('frontend.includes.partials.navbar')
        <!-- for header right -->

        <div class="nav-right-part nav-right-part-desktop align-self-center">
            <a class="btn btn-base" href="{{ route('about') }}">Découvrez qui nous sommes<i class="fa fa-arrow-right"></i></a>
        </div>
    </div>
</nav>
<!-- navbar end -->
