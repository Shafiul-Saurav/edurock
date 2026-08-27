<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Home | Edurock - Education LMS Template</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/frontend') }}/img/favicon.ico">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    @include('frontend.layouts.include.style')
    @stack('frontend_style')

    <script>
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem("theme-color") === "dark" || (!("theme-color" in localStorage) && window.matchMedia(
                "(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("is_dark");
        }
        if (localStorage.getItem("theme-color") === "light") {
            document.documentElement.classList.remove("is_dark");
        }
    </script>

</head>


<body class="body__wrapper">
    <!-- pre loader area start -->
    @include('frontend.layouts.include.preloader')
    <!-- pre loader area end -->

    <!-- Dark/Light area start -->
    @include('frontend.layouts.include.dark_light')
    <!-- Dark/Light area end -->

    <main class="main_wrapper overflow-hidden">

        <!-- topbar__section__stert -->
        @include('frontend.layouts.include.topbar')
        <!-- topbar__section__end -->

        <!-- headar section start -->
        @include('frontend.layouts.include.header')
        <!-- header section end -->

        <!-- Mobile Menu Start Here -->
        @include('frontend.layouts.include.mobile_menu')
        <!-- Mobile Menu end Here -->

        @yield('frontend_content')

        <!-- footer__section__start -->
        @include('frontend.layouts.include.footer')
        <!-- footer__section__end -->

    </main>
    <!-- JS here -->
    @include('frontend.layouts.include.script')
    @stack('frontend_script')
</body>

</html>
