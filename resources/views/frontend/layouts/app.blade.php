<!DOCTYPE html>
<html lang="fr">

<head>
    <!-- Stylesheet, Meta Tag, Title -->
    @include('frontend.includes.partials.head')
    @yield('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />

</head>

<body class="{{ $bodyClass ?? '' }}">
    <!-- header area -->
@if(!isset($hideHeader) || !$hideHeader)
    @include('frontend.includes.headers.headerTwo')
@endif    <!-- header area end -->

    <!-- Flash Messages -->
    @include('frontend.includes.partials.flash-messages')

    <!-- Start Content Area-->
    @yield('content')
    <!-- End Content Area -->

    <!-- footer area -->
{{-- @include('frontend.includes.footers.footerOne') --}}
    <!-- footer area end -->


    <!-- Start Script Area -->
    @include('frontend.includes.partials.scripts')



    <!-- End Script Area -->

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 @stack('scripts')
</body>

</html>
