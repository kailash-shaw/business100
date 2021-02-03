<script src="{{url('frontend_assets')}}/js/jquery-3.3.1.min.js"></script>
<script src="{{url('frontend_assets')}}/js/jquery-migrate-3.0.0.min.js"></script>
<script src="{{url('frontend_assets')}}/js/mmenu.min.js"></script>
<script src="{{url('frontend_assets')}}/js/tippy.all.min.js"></script>
<script src="{{url('frontend_assets')}}/js/simplebar.min.js"></script>
<script src="{{url('frontend_assets')}}/js/bootstrap-slider.min.js"></script>
<script src="{{url('frontend_assets')}}/js/bootstrap-select.min.js"></script>
<script src="{{url('frontend_assets')}}/js/snackbar.js"></script>
<script src="{{url('frontend_assets')}}/js/clipboard.min.js"></script>
<script src="{{url('frontend_assets')}}/js/counterup.min.js"></script>
<script src="{{url('frontend_assets')}}/js/magnific-popup.min.js"></script>
<script src="{{url('frontend_assets')}}/js/slick.min.js"></script>
<script src="{{url('frontend_assets')}}/js/custom.js"></script>
<!-- Chart.js // documentation: http://www.chartjs.org/docs/latest/ -->
<script src="{{url('frontend_assets')}}/js/chart.min.js"></script>


<script src="{{url('frontend_assets')}}/js//sweet-alert/sweetalert2@9.js"></script>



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

<script>
    Chart.defaults.global.defaultFontFamily = "Nunito";
    Chart.defaults.global.defaultFontColor = '#888';
    Chart.defaults.global.defaultFontSize = '14';

    var ctx = document.getElementById('chart').getContext('2d');

    var chart = new Chart(ctx, {
        type: 'line',

        // The data for our dataset
        data: {
            labels: ["January", "February", "March", "April", "May", "June"],
            // Information about the dataset
            datasets: [{
                label: "Views",
                backgroundColor: 'rgba(42,65,232,0.08)',
                borderColor: '#2a41e8',
                borderWidth: "3",
                data: [196, 132, 215, 362, 210, 252],
                pointRadius: 5,
                pointHoverRadius: 5,
                pointHitRadius: 10,
                pointBackgroundColor: "#fff",
                pointHoverBackgroundColor: "#fff",
                pointBorderWidth: "2",
            }]
        },

        // Configuration options
        options: {

            layout: {
                padding: 10,
            },

            legend: {
                display: false
            },
            title: {
                display: false
            },

            scales: {
                yAxes: [{
                    scaleLabel: {
                        display: false
                    },
                    gridLines: {
                        borderDash: [6, 10],
                        color: "#d8d8d8",
                        lineWidth: 1,
                    },
                }],
                xAxes: [{
                    scaleLabel: {
                        display: false
                    },
                    gridLines: {
                        display: false
                    },
                }],
            },

            tooltips: {
                backgroundColor: '#333',
                titleFontSize: 13,
                titleFontColor: '#fff',
                bodyFontColor: '#fff',
                bodyFontSize: 13,
                displayColors: false,
                xPadding: 10,
                yPadding: 10,
                intersect: false
            }
        },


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

        if ($('.submit-field')[0]) {
            setTimeout(function () {
                $(".pac-container").prependTo("#autocomplete-container");
            }, 300);
        }
    }

</script>

<!-- Google API -->
<script src="https://maps.googleapis.com/maps/api/js?key=&libraries=places&callback=initAutocomplete"></script>
