@extends('frontend.layout.blank')


@section('page_title')
Job List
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

                <h2>Checkout</h2>

                <!-- Breadcrumbs -->
                <nav id="breadcrumbs" class="dark">
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li>Checkout</li>
                    </ul>
                </nav>

            </div>
        </div>
    </div>

</div>


@endsection

@section('content')
<!-- Spacer -->
<div class="margin-top-90"></div>
<!-- Spacer / End-->
<!-- Container -->
<div class="container">
    <div class="row">
        <div class="col-xl-8 col-lg-8 content-right-offset">

            @if (Session::has('bookmark'))
            <div class="notification success closeable">
                <p> {{Session::get('bookmark')}}</p>
                <a class="close" href="#"></a>
            </div>
            @endif

            <div class="listings-container compact-list-layout margin-top-35">
                @if (Session::has('cart'))
                <div class="notification success closeable">
                    <p> {{Session::get('cart')}}</p>
                    <a class="close" href="#"></a>
                </div>
                @endif

                @forelse ($cartList as $item)
                <!-- Job Listing -->
                <a href="{{url('job-detail',$item->id)}}" class="job-listing" id="cart{{ $item->id }}">

                    <!-- Job Listing Details -->
                    <div class="job-listing-details">

                        <!-- Logo -->
                        <div class="job-listing-company-logo">
                            <img src="{{is_null($item->logo) ? url('frontend_assets/images/company-logo-05.png') : url('uploads/job/original', $item->logo)}}"
                                alt="">
                        </div>

                        <!-- Details -->
                        <div class="job-listing-description">
                            <h3 class="job-listing-title">{{$item->job_title}}</h3>

                            <!-- Job Listing Footer -->
                            <div class="job-listing-footer">
                                <ul>
                                    <li><i class="icon-material-outline-business"></i> Hexagon <div
                                            class="verified-badge" title="Verified Employer" data-tippy-placement="top">
                                        </div>
                                    </li>
                                    <li><i class="icon-material-outline-location-on"></i> San Francissco</li>
                                    <li class="featured"><mark class="color">Featured</mark></li>
                                </ul>
                                <div class="task-tags">
                                    <span>Matching: 75%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Bookmark -->

                        @if (addToCartStatus($item->id))

                        <span
                            onclick="return removeCart(event,'{{ url('add-to-cart',[$item->id]) }}','remove','{{ $item->id }}')"
                            class="button red ripple-effect ico" title="Remove from cart" data-tippy-placement="left"><i
                                class="icon-feather-trash-2"></i></span>


                        @endif


                    </div>
                </a>
                @empty
                No Job
                @endforelse

            </div>
            <!-- Spacer -->
            <div class="margin-top-90"></div>
            <!-- Spacer / End-->
            <!-- Hedline -->
            <h3 class="">Payment Method</h3>

            <!-- Payment Methods Accordion -->
            <div class="payment margin-top-30">

                <div class="payment-tab payment-tab-active">
                    <div class="payment-tab-trigger">
                        <input checked id="paypal" name="cardType" type="radio" value="paypal">
                        <label for="paypal">PayPal</label>
                        <img class="payment-logo paypal" src="https://i.imgur.com/ApBxkXU.png" alt="">
                    </div>

                    <div class="payment-tab-content">
                        <p>You will be redirected to PayPal to complete payment.</p>
                    </div>
                </div>


                <div class="payment-tab">
                    <div class="payment-tab-trigger">
                        <input type="radio" name="cardType" id="creditCart" value="creditCard">
                        <label for="creditCart">Credit / Debit Card</label>
                        <img class="payment-logo" src="https://i.imgur.com/IHEKLgm.png" alt="">
                    </div>

                    <div class="payment-tab-content">
                        <div class="row payment-form-row">

                            <div class="col-md-6">
                                <div class="card-label">
                                    <input id="nameOnCard" name="nameOnCard" required type="text"
                                        placeholder="Cardholder Name">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card-label">
                                    <input id="cardNumber" name="cardNumber" placeholder="Credit Card Number" required
                                        type="text">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card-label">
                                    <input id="expiryDate" placeholder="Expiry Month" required type="text">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card-label">
                                    <label for="expiryDate">Expiry Year</label>
                                    <input id="expirynDate" placeholder="Expiry Year" required type="text">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card-label">
                                    <input id="cvv" required type="text" placeholder="CVV">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            <!-- Payment Methods Accordion / End -->

            <a href="{{ url('payment-order') }}" class="button big ripple-effect margin-top-40 margin-bottom-65">Proceed
                Payment</a>
        </div>


        <!-- Summary -->
        <div class="col-xl-4 col-lg-4 margin-top-0 margin-bottom-60">

            <!-- Summary -->
            <div class="boxed-widget summary margin-top-0">
                <div class="boxed-widget-headline">
                    <h3>Summary</h3>
                </div>
                <div class="boxed-widget-inner">
                    <ul>
                        <li>Standard Plan <span id="cartSum">${{ $cartCal['cartSum'] }}</span></li>
                        <li>VAT (<b id="vat">{{ $cartCal['vat'] }}</b>%)
                            <span id="vat_percentage_value">${{ $cartCal['vat_percentage_value'] }}</span></li>
                        <li class="total-costs">Final Price <span id="total">${{ $cartCal['total'] }}</span></li>
                    </ul>
                </div>
            </div>
            <!-- Summary / End -->

            <!-- Checkbox -->
            <div class="checkbox margin-top-30">
                <input type="checkbox" id="two-step">
                <label for="two-step"><span class="checkbox-icon"></span> I agree to the <a href="#">Terms and
                        Conditions</a> and the <a href="#">Automatic Renewal Terms</a></label>
            </div>
        </div>

    </div>
</div>
<!-- Container / End -->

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


    function bookMark(url, type) {
        // return 0;
        var url = `${url}?t=${type}`;
        window.location.href = url;
    }

    function addToCart(e, url, type) {
        e = e || window.event;
        e.preventDefault();

        var url = `${url}?t=${type}`;
        window.location.href = url;
    }


    function removeCart(e, url, type, id) {
        e = e || window.event;
        e.preventDefault();

        var url = `${url}?t=${type}`;


        // alert(id)


        // const delete_url = $(id).data('href');
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes, delete it!',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No, cancel!',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgb(240 242 255 / 70%)`,
            confirmButtonColor: '#2a41e8',
            cancelButtonColor: '#17a2b8',
        }).then((result) => {
            if (result.value) {
                const csrf_token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    type: 'get',
                    url: url,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: (data) => {
                        console.log(data.cartCal);
                        if (data.status == 1) {
                            $('#cart' + id).hide();
                            if (data.cartCount > 0) {
                                $('#cart_count').text(data.cartCount);
                                $('#vat').text(data.cartCal.vat);
                                $('#cartSum').text(data.cartCal.cartSum);
                                $('#vat_percentage_value').text(data.cartCal.vat_percentage_value);
                                $('#total').text(data.cartCal.total);
                                $('#cart_count_div').css("display", "block");




                            } else {
                                $('#cart_count_div').css("display", "none");

                                Swal.fire({
                                    title: 'Your cart is empty.',
                                    showDenyButton: false,
                                    showCancelButton: false,
                                    confirmButtonText: `OK`,
                                    denyButtonText: `Don't save`,
                                    allowOutsideClick: false,
                                    backdrop: `rgb(240 242 255 / 70%)`,
                                }).then((result1) => {
                                    if (result1.value) {
                                        window.location.href = data.redirectUrl;
                                    }
                                })
                            }
                        }
                    }
                })

            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                // swalWithBootstrapButtons.fire(
                // 'Cancelled',
                // 'Your imaginary file is safe :)',
                // 'error'
                // )
            }
        })


    };

</script>
@endpush
