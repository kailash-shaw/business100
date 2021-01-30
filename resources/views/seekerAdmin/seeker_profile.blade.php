@extends('seekerAdmin.layout.blank')


@section('page_title')
Profile Update
@endsection


@section('inline_css_cdn')

@endsection



@push('inline_css')

@endpush



@section('dashboardHeadline')
<h3>Profile</h3>
@endsection

@section('breadCrumbs')
<nav id="breadcrumbs" class="dark">
    <ul>
        <li><a href="{{ url('seeker') }}">Home</a></li>
        <li><a href="{{ url('seeker/dashboard') }}">Dashboard</a></li>
        <li>Profile</li>
    </ul>
</nav>
@endsection

@section('dashboardContent')
<div class="row">

    <form action="{{ route('seeker.profileSetting') }}" method="post" enctype='multipart/form-data'>
        @csrf
        <!-- Dashboard Box -->
        <div class="col-xl-12">
            <div class="dashboard-box margin-top-0">

                @if (Session::has('alert-success'))
                <div class="notification success closeable">
                    <p> {{Session::get('alert-success')}}</p>
                    <a class="close" href="#"></a>
                </div>
                @endif
                <!-- Headline -->
                <div class="headline">
                    <h3><i class="icon-material-outline-account-circle"></i> My Account</h3>
                </div>

                <div class="content with-padding padding-bottom-0">

                    <div class="row">

                        <div class="col-auto">
                            <div class="avatar-wrapper" data-tippy-placement="bottom" title="Change Avatar">
                                <img class="profile-pic"
                                    src="{{(is_null($userData->profile_pic)||empty($userData->profile_pic))?url('frontend_assets/images/user-avatar-placeholder.png'):url('uploads/profile/original',$userData->profile_pic)}}"
                                    alt="" />
                                <div class="upload-button"></div>
                                <input class="file-upload" type="file" accept="image/*" name="file" />
                            </div>
                            @error('file')
                            {{ $message }}
                            @enderror
                        </div>

                        <div class="col">
                            <div class="row">

                                <div class="col-xl-6">
                                    <div class="submit-field">
                                        <h5>First Name</h5>
                                        <input type="text" class="with-border" name="first_name"
                                            value="{{ old('first_name',$userData->first_name) }}">
                                    </div>
                                    @error('first_name')
                                    {{ $message }}
                                    @enderror
                                </div>

                                <div class="col-xl-6">
                                    <div class="submit-field">
                                        <h5>Last Name</h5>
                                        <input type="text" class="with-border" name="last_name"
                                            value="{{ old('last_name',$userData->last_name) }}">
                                    </div>
                                    @error('last_name')
                                    {{ $message }}
                                    @enderror
                                </div>

                                <div class="col-xl-6">
                                    <div class="submit-field">
                                        <h5>Email</h5>
                                        <input type="text" class="with-border" name="email"
                                            value="{{ old('email',$userData->email) }}">
                                    </div>
                                    @error('email')
                                    {{ $message }}
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Dashboard Box -->
        <div class="col-xl-12">
            <div class="dashboard-box">

                <!-- Headline -->
                <div class="headline">
                    <h3><i class="icon-material-outline-face"></i> My Details</h3>
                </div>

                <div class="content">
                    <ul class="fields-ul">
                        <li>
                            <div class="row">
                                <div class="col-xl-4">
                                    <div class="submit-field">
                                        <div class="bidding-widget">
                                            <!-- Headline -->
                                            <span class="bidding-detail">Set your <strong>minimal hourly
                                                    rate</strong></span>

                                            <!-- Slider -->
                                            <div class="bidding-value margin-bottom-10">$<span id="biddingVal"></span>
                                            </div>
                                            <input name="minimal_hourly_rate" class="bidding-slider" type="text"
                                                value="{{ $userData->minimal_hourly_rate }}" data-slider-handle="custom"
                                                data-slider-currency="$" data-slider-min="5" data-slider-max="150"
                                                data-slider-value="{{ $userData->minimal_hourly_rate }}"
                                                data-slider-step="1" data-slider-tooltip="hide" />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-4">
                                    <div class="submit-field">
                                        <h5>Skills <i class="help-icon" data-tippy-placement="right"
                                                title="Add up to 10 skills"></i></h5>

                                        <!-- Skills List -->
                                        <div class="keywords-container">
                                            <div class="keyword-input-container">
                                                <input type="text" class="keyword-input with-border"
                                                    placeholder="e.g. Angular, Laravel" />
                                                <button class="keyword-input-button ripple-effect"><i
                                                        class="icon-material-outline-add"></i></button>
                                            </div>
                                            <div class="keywords-list">
                                                <span class="keyword"><span class="keyword-remove"></span><span
                                                        class="keyword-text">Angular</span></span>
                                                <span class="keyword"><span class="keyword-remove"></span><span
                                                        class="keyword-text">Vue JS</span></span>
                                                <span class="keyword"><span class="keyword-remove"></span><span
                                                        class="keyword-text">iOS</span></span>
                                                <span class="keyword"><span class="keyword-remove"></span><span
                                                        class="keyword-text">Android</span></span>
                                                <span class="keyword"><span class="keyword-remove"></span><span
                                                        class="keyword-text">Laravel</span></span>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-4">
                                    <div class="submit-field">
                                        <h5>Attachments</h5>

                                        <!-- Attachments -->
                                        <div class="attachments-container margin-top-0 margin-bottom-0">

                                            @forelse ($userData->userAttachment as $item)
                                            <div class="attachment-box ripple-effect">
                                                <span>{{ $item->file_original_name }}</span>
                                                <i>{{ $item->file_extension }}</i>

                                                <a href="{{url('seeker/delete-attachment',$item->id )}}"
                                                    class="remove-attachment" data-tippy-placement="top"
                                                    title="Remove"></a>
                                            </div>
                                            @empty
                                            No attachment found.
                                            @endforelse
                                        </div>
                                        <div class="clearfix"></div>

                                        <!-- Upload Button -->
                                        <div class="uploadButton margin-top-0">
                                            <input class="uploadButton-input" type="file" name="attachment"
                                                accept="image/*, application/pdf" id="upload" multiple
                                                onchange="this.form.submit()" />
                                            <label class="uploadButton-button ripple-effect" for="upload">Upload
                                                Files</label>
                                            <span class="uploadButton-file-name">Maximum file size: 10
                                                MB</span>
                                        </div>
                                        @error('attachment')
                                        {{ $message }}
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="submit-field">
                                        <h5>Tagline</h5>
                                        <input name="tagline" type="text" class="with-border" maxlength="191"
                                            value="{{ $userData->tagline }}">
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="submit-field">
                                        <h5>Nationality</h5>
                                        <select name="country_id" class="selectpicker with-border" data-size="7"
                                            title="Select Job Type" data-live-search="true">
                                            @foreach ($country as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id==$userData->country_id?'selected':'' }}>{{ $item->name }}s
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xl-12">
                                    <div class="submit-field">
                                        <h5>Introduce Yourself</h5>
                                        <textarea name="hear_about_us" cols="30" rows="5"
                                            class="with-border">{{ $userData->hear_about_us }}</textarea>
                                    </div>
                                </div>

                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Button -->

        <div class="col-xl-12">
            <button type="submit" class="button button-sliding-icon ripple-effect margin-top-30">Save Changes
                <i class="icon-material-outline-arrow-right-alt"></i>
            </button>
            {{-- <a href="#" class="button ripple-effect big margin-top-30">Save Changes</a> --}}
        </div>
    </form>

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
