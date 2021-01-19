@extends('frontend.layout.blank')

@section('page_title')
Contact Us
@endsection


@section('inline_css_cdn')

@endsection

@push('inline_css')

@endpush

@section('titlebar')
<div id="titlebar" class="gradient">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <h2>Contact</h2>

                <!-- Breadcrumbs -->
                <nav id="breadcrumbs" class="dark">
                    <ul>
                        <li><a href="{{url('/')}}">Home</a></li>
                        {{-- <li><a href="#">Pages</a></li> --}}
                        <li>Contact</li>
                    </ul>
                </nav>

            </div>
        </div>
    </div>
</div>

@endsection


@section('content')
<!-- Container -->
<div class="container">
    <div class="row">

        <div class="col-xl-12">
            <div class="contact-location-info margin-bottom-50">
                <div class="contact-address">
                    <ul>
                        <li class="contact-address-headline">Our Office</li>
                        <li>425 Berry Street, CA 93584</li>
                        <li>Phone (123) 123-456</li>
                        <li><a href="#">mail@example.com</a></li>
                        <li>
                            <div class="freelancer-socials">
                                <ul>
                                    <li><a href="#" title="Dribbble" data-tippy-placement="top"><i
                                                class="icon-brand-dribbble"></i></a></li>
                                    <li><a href="#" title="Twitter" data-tippy-placement="top"><i
                                                class="icon-brand-twitter"></i></a></li>
                                    <li><a href="#" title="Behance" data-tippy-placement="top"><i
                                                class="icon-brand-behance"></i></a></li>
                                    <li><a href="#" title="GitHub" data-tippy-placement="top"><i
                                                class="icon-brand-github"></i></a></li>

                                </ul>
                            </div>
                        </li>
                    </ul>

                </div>
                <div id="single-job-map-container">
                    <div id="singleListingMap" data-latitude="37.777842" data-longitude="-122.391805"
                        data-map-icon="im im-icon-Hamburger"></div>
                    <a href="#" id="streetView">Street View</a>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-8 offset-xl-2 offset-lg-2">

            <section id="contact" class="margin-bottom-60">
                <h3 class="headline margin-top-15 margin-bottom-35">Any questions? Feel free to contact us!</h3>
                @if (Session::has('contact_us'))

                <p>{{Session::get('contact_us')}}</p>
                @endif
                <form method="post" action="{{route('contactPost')}}" name="contactform" id="contactform"
                    autocomplete="on">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-with-icon-left">
                                <input class="with-border" name="name" type="text" id="name" placeholder="Your Name"
                                    required="required" />
                                <i class="icon-material-outline-account-circle"></i>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-with-icon-left">
                                <input class="with-border" name="email" type="email" id="email"
                                    placeholder="Email Address"
                                    pattern="^[A-Za-z0-9](([_\.\-]?[a-zA-Z0-9]+)*)@([A-Za-z0-9]+)(([\.\-]?[a-zA-Z0-9]+)*)\.([A-Za-z]{2,})$"
                                    required="required" />
                                <i class="icon-material-outline-email"></i>
                            </div>
                        </div>
                    </div>

                    <div class="input-with-icon-left">
                        <input class="with-border" name="subject" type="text" id="subject" placeholder="Subject"
                            required="required" />
                        <i class="icon-material-outline-assignment"></i>
                    </div>

                    <div>
                        <textarea class="with-border" name="comments" cols="40" rows="5" id="comments"
                            placeholder="Message" spellcheck="true" required="required"></textarea>
                    </div>

                    <input type="submit" class="submit button margin-top-15" id="submit" value="Submit Message" />

                </form>
            </section>

        </div>

    </div>
</div>
<!-- Container / End -->
@endsection


@section('inline_js_cdn')
<!-- Google API -->
<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBkfU9RDUf7vvoCsZV1lzRTWVmMlis3qK0&libraries=places&callback=initAutocomplete">
</script>

<!-- Google API & Maps -->
<!-- Geting an API Key: https://developers.google.com/maps/documentation/javascript/get-api-key -->
<script src="https://maps.googleapis.com/maps/api/js?key=&libraries=places"></script>
<script src="{{url('frontend_assets')}}/js/infobox.min.js"></script>
<script src="{{url('frontend_assets')}}/js/markerclusterer.js"></script>
<script src="{{url('frontend_assets')}}/js/maps.js"></script>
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

@endpush
