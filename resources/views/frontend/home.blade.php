@extends('frontend.layout.blank')

@section('page_title')
Home
@endsection


@section('inline_css_cdn')

@endsection

@push('inline_css')

@endpush

@section('introBanner')
<div class="intro-banner" data-background-image="https://www.blackbirds.com/images/contents/sito/consulenza.png">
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
@endsection


@section('content')
<!-- Category Boxes -->
<div class="section margin-top-65">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">

                <div class="section-headline centered margin-bottom-15">
                    <div class="category-box-icon">
                        <i class="icon-line-awesome-suitcase"></i>
                    </div>
                    <h3><strong class="primary">Most Common</strong> Job Titles</h3>
                    <small>Common job roles hiring now</small>
                </div>

                <!-- Category Boxes Container -->
                <div class="categories-container">

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">
                        <div class="category-box-icon">
                            <i class="icon-line-awesome-file-code-o"></i>
                        </div>
                        <div class="category-box-counter">612</div>
                        <div class="category-box-content">
                            <h3>Web & Software Dev</h3>
                            <p>Software Engineer, Web / Mobile Developer & More</p>
                        </div>
                    </a>

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-list-layout-full-page-map.html" class="category-box">
                        <div class="category-box-icon">
                            <i class="icon-line-awesome-cloud-upload"></i>
                        </div>
                        <div class="category-box-counter">113</div>
                        <div class="category-box-content">
                            <h3>Data Science & Analitycs</h3>
                            <p>Data Specialist / Scientist, Data Analyst & More</p>
                        </div>
                    </a>

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-list-layout-full-page-map.html" class="category-box">
                        <div class="category-box-icon">
                            <i class="icon-line-awesome-suitcase"></i>
                        </div>
                        <div class="category-box-counter">186</div>
                        <div class="category-box-content">
                            <h3>Accounting & Consulting</h3>
                            <p>Auditor, Accountant, Fnancial Analyst & More</p>
                        </div>
                    </a>

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-list-layout-1.html" class="category-box">
                        <div class="category-box-icon">
                            <i class="icon-line-awesome-pencil"></i>
                        </div>
                        <div class="category-box-counter">298</div>
                        <div class="category-box-content">
                            <h3>Writing & Translations</h3>
                            <p>Copywriter, Creative Writer, Translator & More</p>
                        </div>
                    </a>

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-list-layout-2.html" class="category-box">
                        <div class="category-box-icon">
                            <i class="icon-line-awesome-pie-chart"></i>
                        </div>
                        <div class="category-box-counter">549</div>
                        <div class="category-box-content">
                            <h3>Sales & Marketing</h3>
                            <p>Brand Manager, Marketing Coordinator & More</p>
                        </div>
                    </a>

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-list-layout-1.html" class="category-box">
                        <div class="category-box-icon">
                            <i class="icon-line-awesome-image"></i>
                        </div>
                        <div class="category-box-counter">873</div>
                        <div class="category-box-content">
                            <h3>Graphics & Design</h3>
                            <p>Creative Director, Web Designer & More</p>
                        </div>
                    </a>

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-list-layout-2.html" class="category-box">
                        <div class="category-box-icon">
                            <i class="icon-line-awesome-bullhorn"></i>
                        </div>
                        <div class="category-box-counter">125</div>
                        <div class="category-box-content">
                            <h3>Digital Marketing</h3>
                            <p>Darketing Analyst, Social Profile Admin & More</p>
                        </div>
                    </a>

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">
                        <div class="category-box-icon">
                            <i class="icon-line-awesome-graduation-cap"></i>
                        </div>
                        <div class="category-box-counter">445</div>
                        <div class="category-box-content">
                            <h3>Education & Training</h3>
                            <p>Advisor, Coach, Education Coordinator & More</p>
                        </div>
                    </a>

                </div>

            </div>
        </div>
    </div>
</div>
<!-- Category Boxes / End -->

<div class="section gray margin-top-45 padding-top-65 padding-bottom-75">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">

                <div class="section-headline centered margin-bottom-15">
                    <div class="category-box-icon">
                        <i class="icon-line-awesome-suitcase"></i>
                    </div>
                    <h3>Navigated by <strong class="primary">Department</strong></h3>
                    <small>Common job roles by department</small>
                </div>

                <div class="categories-container">

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Web & Software Dev</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Construction</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Web & Software Dev</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Construction</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section margin-top-65 padding-bottom-75">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">

                <div class="section-headline centered margin-bottom-15">
                    <div class="category-box-icon">
                        <i class="icon-material-baseline-star-border"></i>
                    </div>
                    <h3><strong class="primary">All Common</strong> Job Titles</h3>
                    <small>All jobs roles hiring now</small>
                </div>

                <div class="categories-container">

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Web & Software Dev</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Construction</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Web & Software Dev</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Construction</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section gray margin-top-45 padding-top-65 padding-bottom-75">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">

                <div class="section-headline centered margin-bottom-15">
                    <div class="category-box-icon">
                        <i class="icon-material-outline-add-location"></i>
                    </div>
                    <h3>Top Job <strong class="primary">Market</strong></h3>
                    <small>Populer Cities</small>
                </div>

                <div class="categories-container">

                    <!-- Category Box -->
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Web & Software Dev</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Construction</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Web & Software Dev</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Construction</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                    <a href="{{url('frontend_assets')}}/jobs-grid-layout-full-page.html" class="category-box">

                        <div class="category-box-content">
                            <h3>Accounting</h3>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Icon Boxes -->
<div class="section padding-top-65 padding-bottom-65">
    <div class="container">
        <div class="row">

            <div class="col-xl-12">
                <!-- Section Headline -->
                <div class="section-headline centered margin-top-0 margin-bottom-5">
                    <h3>How It Works?</h3>
                </div>
            </div>

            <div class="col-xl-4 col-md-4">
                <!-- Icon Box -->
                <div class="icon-box with-line">
                    <!-- Icon -->
                    <div class="icon-box-circle">
                        <div class="icon-box-circle-inner">
                            <i class="icon-line-awesome-lock"></i>
                            <div class="icon-box-check"><i class="icon-material-outline-check"></i></div>
                        </div>
                    </div>
                    <h3>Create an Account</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                        suffered.</p>
                </div>
            </div>

            <div class="col-xl-4 col-md-4">
                <!-- Icon Box -->
                <div class="icon-box with-line">
                    <!-- Icon -->
                    <div class="icon-box-circle">
                        <div class="icon-box-circle-inner">
                            <i class="icon-line-awesome-legal"></i>
                            <div class="icon-box-check"><i class="icon-material-outline-check"></i></div>
                        </div>
                    </div>
                    <h3>Setup Job Match</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                        suffered.</p>
                </div>
            </div>

            <div class="col-xl-4 col-md-4">
                <!-- Icon Box -->
                <div class="icon-box">
                    <!-- Icon -->
                    <div class="icon-box-circle">
                        <div class="icon-box-circle-inner">
                            <i class=" icon-line-awesome-trophy"></i>
                            <div class="icon-box-check"><i class="icon-material-outline-check"></i></div>
                        </div>
                    </div>
                    <h3>Get Hired</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                        suffered.</p>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Icon Boxes / End -->

<!-- Counters -->
<div class="section gray padding-top-70 padding-bottom-75">
    <div class="container">
        <div class="row">

            <div class="col-xl-12">
                <div class="counters-container">

                    <!-- Counter -->
                    <div class="single-counter">
                        <i class="icon-line-awesome-suitcase"></i>
                        <div class="counter-inner">
                            <h3><span class="counter">1,586</span></h3>
                            <span class="counter-title">Jobs Posted</span>
                        </div>
                    </div>

                    <!-- Counter -->
                    <div class="single-counter">
                        <i class="icon-line-awesome-legal"></i>
                        <div class="counter-inner">
                            <h3><span class="counter">3,543</span></h3>
                            <span class="counter-title">Tasks Posted</span>
                        </div>
                    </div>

                    <!-- Counter -->
                    <div class="single-counter">
                        <i class="icon-line-awesome-user"></i>
                        <div class="counter-inner">
                            <h3><span class="counter">2,413</span></h3>
                            <span class="counter-title">Active Members</span>
                        </div>
                    </div>

                    <!-- Counter -->
                    <div class="single-counter">
                        <i class="icon-line-awesome-trophy"></i>
                        <div class="counter-inner">
                            <h3><span class="counter">99</span>%</h3>
                            <span class="counter-title">Satisfaction Rate</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Counters / End -->

@endsection


@section('inline_js_cdn')
<!-- Google API -->
<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBkfU9RDUf7vvoCsZV1lzRTWVmMlis3qK0&libraries=places&callback=initAutocomplete">
</script>
@endsection



@push('inline_js')
<script>
    // Snackbar for user status switcher
    $('#snackbar-user-status label').click(function () {
        Snackbar.show({
            text: 'Your status has been changed!',
            pos: 'bottom-center',
            showAction: false,
            actionText: "Dismiss",
            duration: 3000,
            textColor: '#fff',
            backgroundColor: '#383838'
        });
    });

</script>
<!-- Google Autocomplete -->
<script>
    function initAutocomplete() {
        var options = {
            types: ['(cities)'],
            // componentRestrictions: {country: "us"}
        };

        var input = document.getElementById('autocomplete-input');
        var autocomplete = new google.maps.places.Autocomplete(input, options);
    }

    // Autocomplete adjustment for homepage
    if ($('.intro-banner-search-form')[0]) {
        setTimeout(function () {
            $(".pac-container").prependTo(".intro-search-field.with-autocomplete");
        }, 300);
    }

</script>

@endpush
