{{-- <div class="nav-right-part nav-right-part-mobile">
    <a class="nav-link" href="/login">Connexion</a>
    <a class="nav-link" href="/register">S'inscrire</a>
</div>  --}}

<div class="collapse navbar-collapse" id="itech_main_menu">
    <ul class="navbar-nav menu-open text-lg-center ps-lg-5">
        <li class="menu-item-has-children">
            <a href="#" style="font-size: 15px;">Home</a>
            <ul class="sub-menu">
                <li><a href="{{route('home')}}">Agence Web</a></li>
                <li><a href="{{route('about')}}">À Propos de Nous</a></li>
                {{-- <li><a href="{{route('indexTwo')}}">Payments Solution</a></li> --}}
                {{-- <li><a href="{{route('indexThree')}}">Artificial Intelligence</a></li>
                <li><a href="{{route('indexFour')}}">NFT Service</a></li>
                <li><a href="{{route('indexFive')}}">Personal Portfolio</a></li> --}}
            </ul>
        </li>

        <li class="menu-item-has-children">
            <a href="#" style="font-size: 15px;">Services</a>
            <ul class="sub-menu">
                <li><a href="{{route('service')}}">Création de site web</a></li>
                <li><a href="{{route('serviceOne')}}">Google Ads</a></li>
                <li><a href="{{route('serviceTwo')}}">Meta Ads</a></li>
                <li><a href="{{route('serviceThree')}}">Community Management</a></li>
                <li><a href="{{route('serviceFour')}}">Rebranding & Identité Visuelle</a></li>
                <li><a href="{{route('serviceDetails')}}">Maintenance & Support Technique</a></li>
            </ul>
        </li>

        <li class="menu-item-has-children">
            <a href="#" style="font-size: 15px;">Projets</a>
            <ul class="sub-menu">
                <li><a href="{{route('project')}}">Projet 1</a></li>
                <li><a href="{{route('projectOne')}}">Projet 2</a></li>
                <li><a href="{{route('projectTwo')}}">Projet 3</a></li>
                <li><a href="{{route('projectDetails')}}">Projet 4</a></li>
            </ul>
        </li>

        <li class="menu-item-has-children">
            <a href="#" style="font-size: 15px;">Blog</a>
            <ul class="sub-menu">
                <li><a href="{{route('blog')}}">Blog Liste</a></li>
                <li><a href="{{route('blogList')}}">Article 1</a></li>
                <li><a href="{{route('blogGrid')}}">Article 2</a></li>
                <li><a href="{{route('blogDetails')}}">Article 3</a></li>
            </ul>
        </li>

        <li><a href="{{route('contact')}}" style="font-size: 15px;">Contact Us</a></li>
    </ul>
</div>
