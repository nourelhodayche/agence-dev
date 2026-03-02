<!-- search popup start-->
<div class="td-search-popup" id="td-search-popup">
    <form action="{{ route('home') }}" class="search-form">
        <div class="form-group">
            <input type="text" class="form-control" placeholder="Search.....">
        </div>
        <button type="submit" class="submit-btn"><i class="fa fa-search"></i></button>
    </form>
</div>
<!-- search popup end-->
<div class="body-overlay" id="body-overlay"></div>

<!-- navbar start -->
<nav class="navbar navbar-area navbar-expand-lg">
    <div class="container nav-container navbar-bg">
        <div class="responsive-mobile-menu">
            <button class="menu toggle-btn d-block d-lg-none" data-target="#itech_main_menu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="icon-left"></span>
                <span class="icon-right"></span>
            </button>
        </div>
        <div class="logo">
            <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.png') }}" alt="img"></a>
        </div>

        <!-- Navigation menu -->
        @include('frontend.includes.partials.navbar')

        <!-- Authentication buttons -->
        {{-- <div class="nav-right-part nav-right-part-desktop">
            @guest
                <a href="/login" class="btn btn-outline-primary me-2">Connexion</a>
                <a href="/register" class="btn btn-primary">S'inscrire</a>
            @else
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary">Déconnexion</button>
                </form>
            @endguest
        </div> --}}
    </div>
</nav>
<!-- navbar end -->
