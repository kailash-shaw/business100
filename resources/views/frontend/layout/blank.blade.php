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
        <div class="intro-banner"
            data-background-image="https://www.blackbirds.com/images/contents/sito/consulenza.png">
            <div class="container">

                <!-- Intro Headline -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="banner-headline">
                            <h3>
                                <strong>Hire experts or be hired for any job, any time.</strong>
                                <br>
                                <span>Thousands of small businesses use <strong class="color">Business101.ca</strong> to
                                    turn their ideas into reality.</span>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="intro-banner-search-form margin-top-95">

                            <!-- Search Field -->
                            <div class="intro-search-field with-autocomplete">
                                <label for="autocomplete-input" class="field-title ripple-effect">Where?</label>

                                <div class="input-with-icon">
                                    <input id="autocomplete-input" type="text" placeholder="Online Job">
                                    <i class="icon-material-outline-location-on"></i>
                                </div>
                            </div>

                            <!-- Search Field -->
                            <div class="intro-search-field">
                                <label for="intro-keywords" class="field-title ripple-effect">What job you want?</label>
                                <input id="intro-keywords" type="text" placeholder="Job Title, Keywords or Company">
                            </div>

                            <!-- Button -->
                            <div class="intro-search-button">
                                <button class="button ripple-effect"
                                    onclick="window.location.href='jobs-list-layout-full-page-map.html'">Find
                                    Jobs</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="row">
                    <div class="col-md-12">
                        <ul class="intro-stats margin-top-45 hide-under-992px">
                            <li>
                                <strong class="counter">1,586</strong>
                                <span>Jobs Posted</span>
                            </li>
                            <li>
                                <strong class="counter">3,543</strong>
                                <span>Tasks Posted</span>
                            </li>
                            <li>
                                <strong class="counter">1,232</strong>
                                <span>Freelancers</span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>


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
