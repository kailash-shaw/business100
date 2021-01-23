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
    @include('seekerAdmin.layout.header_css_js')

    @yield('inline_css_cdn')
    @stack('inline_css')


</head>

<body class="gray">

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Header Container
================================================== -->
        <header id="header-container" class="fullwidth">

            <!-- Header -->
            <div id="header">
                <div class="container">

                    <!-- Left Side Content -->
                    @include('seekerAdmin.layout.header_left_side')
                    <!-- Left Side Content / End -->


                    <!-- Right Side Content / End -->
                    @include('seekerAdmin.layout.header_right_side')
                    <!-- Right Side Content / End -->

                </div>
            </div>
            <!-- Header / End -->

        </header>
        <div class="clearfix"></div>
        <!-- Header Container / End -->


        <!-- Dashboard Container -->
        <div class="dashboard-container">

            <!-- Dashboard Sidebar
	================================================== -->
            @include('seekerAdmin.layout.dashboard_sidebar')
            <!-- Dashboard Sidebar / End -->


            <!-- Dashboard Content
	================================================== -->
            <div class="dashboard-content-container" data-simplebar>
                <div class="dashboard-content-inner">

                    <!-- Dashboard Headline -->
                    <div class="dashboard-headline">
                        @yield('dashboardHeading')


                        <!-- Breadcrumbs -->
                        @yield('breadCrumbs')

                    </div>




                    <!-- Row -->
                    @yield('dashboardContent')
                    <!-- Row / End -->

                    <!-- Footer -->
                    <div class="dashboard-footer-spacer"></div>
                    @include('seekerAdmin.layout.footer')
                    <!-- Footer / End -->

                </div>
            </div>
            <!-- Dashboard Content / End -->

        </div>
        <!-- Dashboard Container / End -->

    </div>
    <!-- Wrapper / End -->


    <!-- Scripts
================================================== -->
    @include('seekerAdmin.layout.footer_css_js')


    @yield('inline_js_cdn')

    <!-- Snackbar // documentation: https://www.polonel.com/snackbar/ -->
    @stack('inline_js')


</body>

</html>
