@extends('frontend.layout.blank')


@section('page_title')
Job Detail
@endsection


@section('inline_css_cdn')

@endsection



@push('inline_css')

@endpush


@section('titlebar')
<!-- Titlebar
================================================== -->
<div class="single-page-header" data-background-image="images/single-job.jpg">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="single-page-header-inner">
                    <div class="left-side">
                        <div class="header-image">
                            <a href="single-company-profile.html">
                                <img src="{{is_null($jobDetail->logo) ? url('frontend_assets/images/company-logo-03a.png') : url('uploads/job/original', $jobDetail->logo)}}"
                                    alt="">
                            </a>
                        </div>
                        <div class="header-details">
                            <h3>{{$jobDetail->job_title}}</h3>
                            <h5>About the Employer</h5>
                            {{-- <ul>
                                <li><a href="single-company-profile.html"><i class="icon-material-outline-business"></i>
                                        King</a></li>
                                <li>
                                    <div class="star-rating" data-rating="4.9"></div>
                                </li>
                                <li><img class="flag" src="images/flags/gb.svg" alt=""> United Kingdom</li>
                                <li>
                                    <div class="verified-badge-with-title">Verified</div>
                                </li>
                            </ul> --}}
                        </div>
                    </div>
                    <div class="right-side">
                        <div class="salary-box">
                            <div class="salary-type">Annual Salary</div>
                            <div class="salary-amount">${{$jobDetail->start_salary}}k - ${{$jobDetail->end_salary}}k
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Post Content -->
<div class="container">
    <div class="row">

        <!-- Content -->
        <div class="col-xl-8 col-lg-8 content-right-offset">
            @if (Session::has('job_apply'))
            <div class="notification success closeable">
                <p> {{Session::get('job_apply')}}</p>
                <a class="close" href="#"></a>
            </div>
            @endif

            <div class="single-page-section">

                @if (Session::has('job_applied_success'))
                <div class="notification success closeable">
                    <p> {{Session::get('job_applied_success')}}</p>
                    <a class="close" href="#"></a>
                </div>
                @endif
                @if (Session::has('job_applied_error'))
                <div class="notification error closeable">
                    <p> {{Session::get('job_applied_error')}}</p>
                    <a class="close" href="#"></a>
                </div>
                @endif

                <h3 class="margin-bottom-25">Job Description</h3>
                <p>{!! html_entity_decode($jobDetail->job_description) !!}</p>


            </div>

            <div class="single-page-section">
                <h3 class="margin-bottom-30">Location</h3>
                <div id="single-job-map-container">
                    <div id="singleListingMap" data-latitude="51.507717" data-longitude="-0.131095"
                        data-map-icon="im im-icon-Hamburger"></div>
                    <a href="#" id="streetView">{{$jobDetail->location}}</a>
                </div>
            </div>

            <div class="single-page-section">
                <h3 class="margin-bottom-25">Similar Jobs</h3>

                <!-- Listings Container -->
                <div class="listings-container grid-layout">

                    <!-- Job Listing -->
                    <a href="#" class="job-listing">

                        <!-- Job Listing Details -->
                        <div class="job-listing-details">
                            <!-- Logo -->
                            <div class="job-listing-company-logo">
                                <img src="images/company-logo-02.png" alt="">
                            </div>

                            <!-- Details -->
                            <div class="job-listing-description">
                                <h4 class="job-listing-company">Coffee</h4>
                                <h3 class="job-listing-title">Barista and Cashier</h3>
                            </div>
                        </div>

                        <!-- Job Listing Footer -->
                        <div class="job-listing-footer">
                            <ul>
                                <li><i class="icon-material-outline-location-on"></i> San Francisco</li>
                                <li><i class="icon-material-outline-business-center"></i> Full Time</li>
                                <li><i class="icon-material-outline-account-balance-wallet"></i> $35000-$38000</li>
                                <li><i class="icon-material-outline-access-time"></i> 2 days ago</li>
                            </ul>
                        </div>
                    </a>

                    <!-- Job Listing -->
                    <a href="#" class="job-listing">

                        <!-- Job Listing Details -->
                        <div class="job-listing-details">
                            <!-- Logo -->
                            <div class="job-listing-company-logo">
                                <img src="images/company-logo-03.png" alt="">
                            </div>

                            <!-- Details -->
                            <div class="job-listing-description">
                                <h4 class="job-listing-company">King <span class="verified-badge"
                                        title="Verified Employer" data-tippy-placement="top"></span></h4>
                                <h3 class="job-listing-title">Restaurant Manager</h3>
                            </div>
                        </div>

                        <!-- Job Listing Footer -->
                        <div class="job-listing-footer">
                            <ul>
                                <li><i class="icon-material-outline-location-on"></i> San Francisco</li>
                                <li><i class="icon-material-outline-business-center"></i> Full Time</li>
                                <li><i class="icon-material-outline-account-balance-wallet"></i> $35000-$38000</li>
                                <li><i class="icon-material-outline-access-time"></i> 2 days ago</li>
                            </ul>
                        </div>
                    </a>
                </div>
                <!-- Listings Container / End -->

            </div>
        </div>


        <!-- Sidebar -->
        <div class="col-xl-4 col-lg-4">
            <div class="sidebar-container">

                <a href="{{ Auth::check()?'#small-dialog' : url('login') }}" id="small_dialog"
                    class="apply-now-button {{ Auth::check()?'popup-with-zoom-anim':''}}">Apply Now
                    <i class="icon-material-outline-arrow-right-alt"></i>
                </a>


                <!-- Sidebar Widget -->
                <div class="sidebar-widget">
                    <div class="job-overview">
                        <div class="job-overview-headline">Job Summary</div>
                        <div class="job-overview-inner">
                            <ul>
                                <li>
                                    <i class="icon-material-outline-location-on"></i>
                                    <span>Location</span>
                                    <h5>{{$jobDetail->location}}</h5>
                                </li>
                                <li>
                                    <i class="icon-material-outline-business-center"></i>
                                    <span>Job Type</span>
                                    <h5>{{$jobDetail->location}}</h5>
                                </li>
                                <li>
                                    <i class="icon-material-outline-local-atm"></i>
                                    <span>Salary</span>
                                    <h5>${{$jobDetail->start_salary}}k - ${{$jobDetail->end_salary}}k</h5>
                                </li>
                                <li>
                                    <i class="icon-material-outline-access-time"></i>
                                    <span>Date Posted</span>
                                    <h5>{{$jobDetail->created_at}}</h5>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Widget -->
                <div class="sidebar-widget">
                    <h3>Bookmark or Share</h3>

                    <!-- Bookmark Button -->
                    <button class="bookmark-button margin-bottom-25">
                        <span class="bookmark-icon"></span>
                        <span class="bookmark-text">Bookmark</span>
                        <span class="bookmarked-text">Bookmarked</span>
                    </button>

                    <!-- Copy URL -->
                    <div class="copy-url">
                        <input id="copy-url" type="text" value="" class="with-border">
                        <button class="copy-url-button ripple-effect" data-clipboard-target="#copy-url"
                            title="Copy to Clipboard" data-tippy-placement="top"><i
                                class="icon-material-outline-file-copy"></i></button>
                    </div>

                    <!-- Share Buttons -->
                    <div class="share-buttons margin-top-25">
                        <div class="share-buttons-trigger"><i class="icon-feather-share-2"></i></div>
                        <div class="share-buttons-content">
                            <span>Interesting? <strong>Share It!</strong></span>
                            <ul class="share-buttons-icons">
                                <li><a href="#" data-button-color="#3b5998" title="Share on Facebook"
                                        data-tippy-placement="top"><i class="icon-brand-facebook-f"></i></a></li>
                                <li><a href="#" data-button-color="#1da1f2" title="Share on Twitter"
                                        data-tippy-placement="top"><i class="icon-brand-twitter"></i></a></li>
                                <li><a href="#" data-button-color="#dd4b39" title="Share on Google Plus"
                                        data-tippy-placement="top"><i class="icon-brand-google-plus-g"></i></a></li>
                                <li><a href="#" data-button-color="#0077b5" title="Share on LinkedIn"
                                        data-tippy-placement="top"><i class="icon-brand-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>


<!-- Spacer -->
<div class="margin-top-40"></div>
<!-- Spacer / End-->



<!-- Apply for a job popup
================================================== -->
<div id="small-dialog" class="zoom-anim-dialog mfp-hide dialog-with-tabs">

    <!--Tabs -->
    <div class="sign-in-form">

        <ul class="popup-tabs-nav">
            <li><a href="#tab">Apply Now</a></li>
        </ul>

        <div class="popup-tabs-container">

            <!-- Tab -->
            <div class="popup-tab-content" id="tab">

                <!-- Welcome Text -->
                <div class="welcome-text">
                    <h3>Attach File With CV</h3>
                </div>

                <!-- Form -->

                <form action="{{ route('applyJob',['id'=>$jobDetail->id]) }}" method="post" id="apply-now-form"
                    enctype='multipart/form-data'>
                    @csrf

                    <div class="input-with-icon-left">
                        <i class="icon-material-outline-account-circle"></i>
                        <input type="text" class="input-text with-border" name="first_name" id="first_name"
                            placeholder="First Name" required
                            value="{{ Auth::check()?Auth::user()->first_name:old('first_name') }}" />

                        @error('first_name')
                        <div class="error_message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="input-with-icon-left">
                        <i class="icon-material-outline-account-circle"></i>
                        <input type="text" class="input-text with-border" name="last_name" id="last_name"
                            placeholder="Last Name" required
                            value="{{ Auth::check()?Auth::user()->last_name:old('last_name') }}" />

                        @error('last_name')
                        <div class="error_message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="input-with-icon-left">
                        <i class="icon-material-baseline-mail-outline"></i>
                        <input type="text" class="input-text with-border" name="email" id="emailaddress"
                            placeholder="Email Address" required
                            value="{{ Auth::check()?Auth::user()->email:old('email') }}" />
                        @error('email')
                        <div class="error_message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="uploadButton">
                        <input class="uploadButton-input" type="file" accept="image/*, application/pdf" id="upload-cv" /
                            name="attachment">
                        <label class="uploadButton-button ripple-effect" for="upload-cv">Select File</label>
                        <span class="uploadButton-file-name">Upload your CV / resume relevant file. <br> Max. file size:
                            50 MB.</span>

                        @error('attachment')
                        <br>
                        <div class="error_message">{{ $message }}</div>
                        @enderror
                    </div>

                </form>

                <!-- Button -->
                <button class="button margin-top-35 full-width button-sliding-icon ripple-effect" type="submit"
                    form="apply-now-form">Apply Now <i class="icon-material-outline-arrow-right-alt"></i></button>

            </div>

        </div>
    </div>
</div>
<!-- Apply for a job popup / End -->

@endsection

@section('inline_js_cdn')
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


    function redirect(url) {
        var url = `${url}`;
        window.location.href = url;
    }

</script>

@if ($errors->any())
<script>
    $("document").ready(function () {
        $("#small_dialog").click();
    });

</script>

@endif
@endpush
