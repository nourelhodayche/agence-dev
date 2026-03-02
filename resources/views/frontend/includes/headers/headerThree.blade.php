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
<!-- navbar start -->
<nav class="navbar navbar-area navbar-area-3 navbar-expand-lg">
    <div class="container nav-container">
        <div class="responsive-mobile-menu">
            <button class="menu toggle-btn d-block d-lg-none" data-target="#itech_main_menu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="icon-left"></span>
                <span class="icon-right"></span>
            </button>
        </div>
        <div class="logo">
            <a href="{{ route('indexThree') }}"><img src="{{ asset('assets/img/logo3.png') }}" alt="img"></a>
        </div>
        <!-- for navigation menu -->
        @include('frontend.includes.partials.navbar')
        <!-- for header right -->
        <div class="nav-right-part nav-right-part-desktop align-self-center">
            <a class="btn btn-base border-radius-5" href="{{ route('about') }}">Get a quote <i
                    class="fa fa-arrow-right"></i></a>
        </div>
    </div>
</nav>
<!-- navbar end -->
