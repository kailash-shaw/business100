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

</div>


@endsection

@section('content')
<!-- Container -->
<div class="container">
    <div class="row">
        <div class="col-md-12">

            <div class="order-confirmation-page">
                <div class="breathing-icon"><i class="icon-feather-check"></i></div>
                <h2 class="margin-top-30">Thank you for your order!</h2>
                <p>Your payment has been processed successfully.</p>
                <a href="pages-invoice-template.html"
                    class="button ripple-effect-dark button-sliding-icon margin-top-30">View Invoice <i
                        class="icon-material-outline-arrow-right-alt"></i></a>
            </div>

        </div>
    </div>
</div>
<!-- Container / End -->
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

</script>
@endpush
