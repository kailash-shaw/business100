@extends('seekerAdmin.layout.blank')


@section('page_title')
Bookmark Jobs
@endsection


@section('inline_css_cdn')

@endsection



@push('inline_css')

@endpush



@section('dashboardHeadline')
<h3>Bookmark Jobs</h3>
@endsection

@section('breadCrumbs')
<nav id="breadcrumbs" class="dark">
    <ul>
        <li><a href="{{ url('seeker') }}">Home</a></li>
        <li><a href="{{ url('seeker/dashboard') }}">Dashboard</a></li>
        <li>Bookmark Jobs</li>
    </ul>
</nav>
@endsection

@section('dashboardContent')
<div class="row">

    <!-- Dashboard Box -->
    <div class="col-xl-12">
        <div class="dashboard-box margin-top-0">

            <!-- Headline -->
            <div class="headline">
                <h3><i class="icon-material-outline-business-center"></i> Bookmark Jobs</h3>
            </div>
            @if (Session::has('bookmark'))
            <div class="notification success closeable">
                <p> {{Session::get('bookmark')}}</p>
                <a class="close" href="#"></a>
            </div>
            @endif

            <div class="content">
                <ul class="dashboard-box-list">

                    @forelse ($jobPagination as $job)


                    <li>
                        <!-- Job Listing -->
                        <div class="job-listing">

                            <!-- Job Listing Details -->
                            <div class="job-listing-details">

                                <!-- Logo -->
                                <a href="{{ url('job-detail',$job->id) }}" class="job-listing-company-logo">
                                    <img src="{{ is_null($job->logo)? url('frontend_assets/images/company-logo-05.png') : url('uploads/job/original', $job->logo)}}"
                                        alt="">
                                </a>

                                <!-- Details -->
                                <div class="job-listing-description">
                                    <h3 class="job-listing-title"><a href="{{ url('job-detail',$job->id) }}">
                                            {{$job->job_title}}</a></h3>

                                    <!-- Job Listing Footer -->
                                    <div class="job-listing-footer">
                                        <ul>
                                            <li><i class="icon-material-outline-business"></i> Coffee</li>
                                            <li><i class="icon-material-outline-location-on"></i> {{ $job->location }}
                                            </li>
                                            <li><i class="icon-material-outline-business-center"></i>

                                                <p>{{ $job->employment_type_name }}</p>

                                            </li>
                                            <li><i class="icon-material-outline-access-time"></i>
                                                {{  \Carbon\Carbon::createFromTimeStamp(strtotime($job->bookmarked_date))->diffForHumans() }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Buttons -->
                        <div class="buttons-to-right">
                            <a href="{{ url('bookmark-add-remove',$job->id) }}?t=remove"
                                class="button red ripple-effect ico" title="Remove" data-tippy-placement="left"><i
                                    class="icon-feather-trash-2"></i></a>
                        </div>
                    </li>
                    @empty
                    No bokmark Job
                    @endforelse

                </ul>
            </div>

            {{ $jobPagination->links('pagination.default') }}
        </div>
    </div>



</div>

@endsection

@section('inline_js_cdn')

@endsection

@push('inline_js')
<script>
    // function removeFile(params) {
    //     alert(params);

    // }

    function removeFile(id) {

        const file_delete_url = $(id).data('file_delete_url');
        // window.location.href = `${file_delete_url}`;
        $(location).attr('href', file_delete_url);
    };

</script>
@endpush
