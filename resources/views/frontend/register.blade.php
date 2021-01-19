@extends('frontend.layout.blank')


@section('page_title')
Register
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


@section('titlebar')
<!-- Titlebar
================================================== -->
<div id="titlebar" class="gradient">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <h2>Register</h2>

                <!-- Breadcrumbs -->
                <nav id="breadcrumbs" class="dark">
                    <ul>
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li>Register</li>
                    </ul>
                </nav>

            </div>
        </div>
    </div>
</div>

@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-xl-5 offset-xl-3">

            <div class="login-register-page">
                <!-- Welcome Text -->
                <div class="welcome-text">
                    <h3 style="font-size: 26px;">Let's create your account!</h3>
                    <span>Already have an account? <a href="{{route('login')}}">Log In!</a></span>
                </div>
                @if ($errors->any())
                <div class="alert alert-danger">
                    {{-- <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                    @endforeach
                    </ul> --}}
                    Please enter correct login information.
                </div>
                @endif

                @if (Session::has('alert-danger'))
                <div class="alert alert-danger">
                    {{Session::get('alert-danger')}}
                </div>
                @endif


                @if (Session::has('alert-success'))
                <div class="alert alert-success">
                    {{Session::get('alert-success')}}
                </div>
                @endif

                <form method="post" id="register-account-form">
                    @csrf
                    <!-- Account Type -->
                    <div class="account-type">
                        <div>
                            <input type="radio" name="user_type" id="freelancer-radio" class="account-type-radio"
                                checked value="freelancer" />
                            <label for="freelancer-radio" class="ripple-effect-dark"><i
                                    class="icon-material-outline-account-circle"></i> Freelancer</label>
                        </div>

                        <div>
                            <input type="radio" name="user_type" id="employer-radio" class="account-type-radio"
                                value="employer" />
                            <label for="employer-radio" class="ripple-effect-dark"><i
                                    class="icon-material-outline-business-center"></i> Employer</label>
                        </div>
                    </div>

                    <!-- Form -->

                    <div class="input-with-icon-left">
                        <i class="icon-material-baseline-mail-outline"></i>
                        <input type="text" class="input-text with-border" name="email" id="emailaddress-register"
                            placeholder="Email Address" required value="{{old('email')}}" />
                        @if($errors->has('email'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('email')}}
                        </small>
                        @endif
                    </div>

                    <div class="input-with-icon-left" title="Should be at least 8 characters long"
                        data-tippy-placement="bottom">
                        <i class="icon-material-outline-lock"></i>
                        <input type="password" class="input-text with-border" name="password" id="password-register"
                            placeholder="Password" required />
                        @if($errors->has('password'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('password')}}
                        </small>
                        @endif
                    </div>

                    <div class="input-with-icon-left">
                        <i class="icon-material-outline-lock"></i>
                        <input type="password" class="input-text with-border" name="cpassword"
                            id="password-repeat-register" placeholder="Repeat Password" required />
                        @if($errors->has('cpassword'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('cpassword')}}
                        </small>
                        @endif
                    </div>


                    <!-- Button -->
                    <button type="submit"
                        class="button full-width button-sliding-icon ripple-effect margin-top-10">Register
                        <i class="icon-material-outline-arrow-right-alt"></i>
                    </button>
                </form>
                <!-- Social Login -->
                <div class="social-login-separator"><span>or</span></div>
                <div class="social-login-buttons">
                    <input type="hidden" name="social_user_type" id="social_user_type" value="">
                    <button class="facebook-login ripple-effect"><i class="icon-brand-facebook-f"></i> Register
                        via Facebook</button>
                    <button class="google-login ripple-effect" onClick="redirect('{{url('login/google')}}')">
                        <i class="icon-brand-google-plus-g"></i>
                        Register via Google+
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>


<!-- Spacer -->
<div class="margin-top-70"></div>
<!-- Spacer / End-->
@endsection

@section('inline_js_cdn')
@endsection

@push('inline_js')
<!-- Snackbar // documentation: https://www.polonel.com/snackbar/ -->
<script>
    var user_type = $('input[name=user_type]:checked').val();
    $('input[name=social_user_type]').val(user_type);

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

    $('input[name=user_type]').change(function () {
        var user_type = $('input[name=user_type]:checked').val();
        $('input[name=social_user_type]').val(user_type);
    });

    function redirect(url) {
        var user_type = $('input[name=social_user_type]').val();
        var url = `${url}?user_type=${user_type}`;
        window.location.href = url;
    }

</script>

@endpush
