<!doctype html>
<html lang="en">

<head>

    <!-- Basic Page Needs
================================================== -->
    <title>
        @yield('page_title') - {{env('APP_NAME')}}
    </title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- CSS
================================================== -->
    @include('frontend.layout.header_css_js')

    @yield('inline_css_cdn')
    @stack('inline_css')

</head>

<body>

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Header Container
================================================== -->
        <header id="header-container" class="fullwidth">

            <!-- Header -->
            <div id="header">
                <div class="container">

                    <!-- Left Side Content -->
                    @include('frontend.layout.header_left_side')
                    <!-- Left Side Content / End -->


                    <!-- Right Side Content / End -->
                    @include('frontend.layout.header_right_side')
                    <!-- Right Side Content / End -->

                </div>
            </div>
            <!-- Header / End -->

        </header>
        <div class="clearfix"></div>
        <!-- Header Container / End -->



        <!-- Intro Banner
================================================== -->
        <!-- add class "disable-gradient" to enable consistent background overlay -->

        @yield('introBanner')
        @yield('titlebar')



        <!-- Content
================================================== -->
        @yield('content')

        <!-- Footer
================================================== -->
        @include('frontend.layout.footer')
        <!-- Footer / End -->

    </div>
    <!-- Wrapper / End -->


    <!-- Scripts
================================================== -->
    @include('frontend.layout.footer_css_js')


    <!-- Snackbar // documentation: https://www.polonel.com/snackbar/ -->

    @yield('inline_js_cdn')

    @stack('inline_js')

</body>

</html>
