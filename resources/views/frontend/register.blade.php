@extends('frontend.layout.blank')


@section('page_title')
Register
@endsection


@section('inline_css_cdn')

@endsection



@push('inline_css')

@endpush

@section('introBanner')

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
                {{-- <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                </ul> --}}

                <div class="notification error closeable">
                    <p> Please enter correct login information.</p>
                    <a class="close" href="#"></a>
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
                                checked value="seeker" />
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
                        <i class="icon-material-outline-account-circle"></i>
                        <input type="text" class="input-text with-border" name="first_name" id="first_name-register"
                            placeholder="First Nname" required value="{{old('first_name')}}" />

                        @error('first_name')
                        <div class="error_message">{{ $message }}</div>
                        @enderror

                    </div>
                    <div class="input-with-icon-left">
                        <i class="icon-material-outline-account-circle"></i>
                        <input type="text" class="input-text with-border" name="last_name" id="last_name-register"
                            placeholder="Last Name" value="{{old('last_name')}}" />
                        @error('last_name')
                        <div class="error_message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="input-with-icon-left">
                        <i class="icon-material-baseline-mail-outline"></i>
                        <input type="text" class="input-text with-border" name="email" id="emailaddress-register"
                            placeholder="Email Address" required value="{{old('email')}}" />

                        @error('email')
                        <div class="error_message">{{ $message }}</div>
                        @enderror

                    </div>
                    <div class="input-with-icon-left" title="Should be at least 8 characters long"
                        data-tippy-placement="bottom">
                        <i class="icon-material-outline-lock"></i>
                        <input type="password" class="input-text with-border" name="password" id="password-register"
                            placeholder="Password" required />

                        @error('password')
                        <div class="error_message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="input-with-icon-left">
                        <i class="icon-material-outline-lock"></i>
                        <input type="password" class="input-text with-border" name="cpassword"
                            id="password-repeat-register" placeholder="Repeat Password" required />

                        @error('cpassword')
                        <div class="error_message">{{ $message }}</div>
                        @enderror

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




@if (Session::has('roleAssign'))
<!-- Apply for a job popup
================================================== -->
<a href="#small-dialog" id="small_dialog" class="popup-with-zoom-anim">
</a>

<div id="small-dialog" class="zoom-anim-dialog mfp-hide dialog-with-tabs">

    <!--Tabs -->
    <div class="sign-in-form">

        <ul class="popup-tabs-nav">
            <li><a href="#tab">User Role</a></li>
        </ul>

        <div class="popup-tabs-container">

            <!-- Tab -->
            <div class="popup-tab-content" id="tab">

                <!-- Welcome Text -->
                <div class="welcome-text">
                    <h3>Choose Your Role</h3>
                </div>

                <!-- Form -->

                <form action="{{ route('socialRoleAssign') }}" method="post" id="apply-now-form"
                    enctype='multipart/form-data'>
                    @csrf
                    <div class="col-xl-4 col-md-4">

                        <div class="radio">
                            <input id="radio-1" name="user_type" type="radio" value="seeker" checked>
                            <label for="radio-1"><span class="radio-label"></span> Freelancer</label>
                        </div>



                        <div class="radio">
                            <input id="radio-2" name="user_type" type="radio" value="employeer">
                            <label for="radio-2"><span class="radio-label"></span> Employer</label>
                        </div>
                    </div>
                    @error('user_type')
                    <div class="error_message">{{ $message }}</div>
                    @enderror
                    <!-- Button -->
                    <button class="button margin-top-35 full-width button-sliding-icon ripple-effect" type="submit"
                        form="apply-now-form">Submit <i class="icon-material-outline-arrow-right-alt"></i></button>
                </form>



            </div>

        </div>
    </div>
</div>
<!-- Apply for a job popup / End -->

@endif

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


@if (Session::has('roleAssign'))
<script>
    $("document").ready(function () {
        $("#small_dialog").click();
    });

</script>
@endif



@endpush
