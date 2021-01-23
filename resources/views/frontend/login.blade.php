@extends('frontend.layout.blank')


@section('page_title')
Login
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

                <h2>Log In</h2>

                <!-- Breadcrumbs -->
                <nav id="breadcrumbs" class="dark">
                    <ul>
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li>Log In</li>
                    </ul>
                </nav>

            </div>
        </div>
    </div>
</div>

@endsection

@section('content')
<!-- Page Content
================================================== -->
<div class="container">
    <div class="row">
        <div class="col-xl-5 offset-xl-3">


            <div class="login-register-page">
                <!-- Welcome Text -->
                <div class="welcome-text">
                    <h3>We're glad to see you again!</h3>
                    <span>Don't have an account? <a href="{{route('register')}}">Sign Up!</a></span>
                </div>

                @if ($errors->any())
                <div class="notification error closeable">
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                    <a class="close" href="#"></a>
                </div>

                <div class="notification error closeable">
                    <p> Please enter correct login information.</p>
                    <a class="close" href="#"></a>
                </div>

                @endif

                @if (Session::has('alert-danger'))
                <div class="notification error closeable">
                    <p> {{Session::get('alert-danger')}}</p>
                    <a class="close" href="#"></a>
                </div>
                @endif

                @if (Session::has('alert-success'))
                <div class="notification success closeable">
                    <p> {{Session::get('alert-success')}}</p>
                    <a class="close" href="#"></a>
                </div>
                @endif

                <!-- Form -->
                <form method="post" id="login-form">
                    @csrf
                    <div class="input-with-icon-left">
                        <i class="icon-material-baseline-mail-outline"></i>
                        <input type="text" class="input-text with-border" name="email" id="emailaddress"
                            placeholder="Email Address" required value="{{old('email')}}" />
                        @error('email')
                        <div class="error_message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="input-with-icon-left">
                        <i class="icon-material-outline-lock"></i>
                        <input type="password" class="input-text with-border" name="password" id="password"
                            placeholder="Password" required />
                        @error('password')
                        <div class="error_message">{{ $message }}</div>
                        @enderror
                    </div>
                    <a href="{{ url('forgot-password') }}" class="forgot-password">Forgot Password?</a>


                    <!-- Button -->
                    <button class="button full-width button-sliding-icon ripple-effect margin-top-10" type="submit">Log
                        In <i class="icon-material-outline-arrow-right-alt"></i></button>
                </form>
                <!-- Social Login -->
                <div class="social-login-separator"><span>or</span></div>
                <div class="social-login-buttons">
                    <button class="facebook-login ripple-effect"><i class="icon-brand-facebook-f"></i> Log In
                        via Facebook</button>
                    <button class="google-login ripple-effect" onClick="redirect('{{url('login/google')}}')"><i
                            class="icon-brand-google-plus-g"></i> Log In
                        via Google+</button>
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
@endpush
