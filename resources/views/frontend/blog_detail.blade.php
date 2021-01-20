@extends('frontend.layout.blank')


@section('page_title')
Blog Detail
@endsection


@section('inline_css_cdn')

@endsection



@push('inline_css')

@endpush


@section('titlebar')
<!-- Titlebar
================================================== -->
<div id="titlebar" class="gradient">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Blog</h2>
                <span>Blog Post Page</span>

                <!-- Breadcrumbs -->
                <nav id="breadcrumbs" class="dark">
                    <ul>
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li><a href="{{url('blog-list')}}">Blog</a></li>
                        <li>Blog Post</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Post Content -->
<div class="container">
    <div class="row">

        <!-- Inner Content -->
        <div class="col-xl-8 col-lg-8">

            {{-- @dump($blogDetail) --}}
            <!-- Blog Post -->
            <div class="blog-post single-post">

                <!-- Blog Post Thumbnail -->
                <div class="blog-post-thumbnail">
                    <div class="blog-post-thumbnail-inner">
                        <span class="blog-item-tag">{{$blogDetail->getCategory->category_name}}</span>
                        <img src="{{is_null($blogDetail->blog_img) ? url('frontend_assets/images/blog-04.jpg') : url('uploads/blog/original', $blogDetail->blog_img)}}"
                            alt="">
                    </div>
                </div>

                <!-- Blog Post Content -->
                <div class="blog-post-content">
                    <h3 class="margin-bottom-10">{{$blogDetail->blog_name}}</h3>

                    <div class="blog-post-info-list margin-bottom-20">
                        <a href="#" class="blog-post-info">{{$blogDetail->blog_date}}</a>
                        <a href="#"
                            class="blog-post-info">{{is_null($blogDetail->comment_no)?0:$blogDetail->comment_no}}
                            Comments</a>
                    </div>
                    {!! html_entity_decode($blogDetail->blog_desc) !!}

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
            <!-- Blog Post Content / End -->

            <!-- Blog Nav -->
            <ul id="posts-nav" class="margin-top-0 margin-bottom-40">
                <li class="next-post">
                    <a href="{{count(($jobNext))>0?url('blog-detail',$jobNext[0]->id):'#'}}">
                        <span>Next Post</span>
                        <strong>{{count(($jobNext))>0?$jobNext[0]->blog_name:'-'}}</strong>
                    </a>
                </li>
                <li class="prev-post">
                    <a href="{{count(($jobPrev))>0?url('blog-detail',$jobPrev[0]->id):'#'}}">
                        <span>Previous Post</span>
                        <strong>{{count(($jobPrev))>0?$jobPrev[0]->blog_name:'-'}}</strong>
                    </a>
                </li>
            </ul>

            <!-- Related Posts -->
            <div class="row">

                <!-- Headline -->
                <div class="col-xl-12">
                    <h3 class="margin-top-40 margin-bottom-35">Related Posts</h3>
                </div>

                @forelse ($relatedPost as $item)

                <!-- Blog Post Item -->
                <div class="col-xl-6">
                    <a href="{{url('blog-detail', $item->id)}}" class="blog-compact-item-container">
                        <div class="blog-compact-item">
                            <img src="{{is_null($blogDetail->blog_img) ? url('frontend_assets/images/blog-02a.jpg') : url('uploads/blog/original', $blogDetail->blog_img)}}"
                                alt="">
                            <span class="blog-item-tag">{{ $item->category_name}}</span>
                            <div class="blog-compact-item-content">
                                <ul class="blog-post-tags">
                                    <li>{{ $item->blog_date}}</li>
                                </ul>
                                <h3>{{$item->blog_name}}</h3>
                                <p>{!! html_entity_decode($item->blog_desc) !!}</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Blog post Item / End -->

                @empty
                No related post found
                @endforelse
            </div>
            <!-- Related Posts / End -->


            <!-- Comments -->
            <div class="row">
                <div class="col-xl-12">
                    <section class="comments">
                        <h3 class="margin-top-45 margin-bottom-0">Comments <span
                                class="comments-amount">({{count($comments)}})</span></h3>
                        @if (Session::has('coment_msg'))
                        <h4 class="margin-top-35 margin-bottom-30">{{Session::get('coment_msg')}}</h4>
                        @endif
                        <ul>

                            @forelse ($comments as $item)
                            <li>
                                <div class="avatar"><img
                                        src="{{url('frontend_assets')}}/images/user-avatar-placeholder.png" alt="">
                                </div>
                                <div class="comment-content">
                                    <div class="arrow-comment"></div>
                                    <div class="comment-by">{{$item->user->first_name}}
                                        {{$item->user->last_name}}<span class="date">{{$item->comment_date}}</span>
                                        <a onclick="addComment(this);" data-comment_id="{{$item->id}}"
                                            data-blog_id="{{$item->blog_id}}" class="reply"><i class="fa fa-reply"></i>
                                            Reply</a>
                                    </div>
                                    <p>{{$item->comment_txt}}.</p>
                                </div>
                                @foreach ($item->childrenRecursive as $childComment)
                                @include('frontend.child_comments', ['child_comment' => $childComment])
                                @endforeach

                            </li>
                            @empty
                            No Comment
                            @endforelse

                        </ul>
                    </section>
                </div>
            </div>
            <!-- Comments / End -->


            <!-- Leava a Comment -->
            <div class="row" id="add_comment"
                style={{count($comments)>0 &&  $errors->count()==0?"display:none;":"display:block;"}}">
                <div class="col-xl-12">

                    <h3 class="margin-top-35 margin-bottom-30">Add Comment</h3>
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <!-- Form -->
                    <form method="post" id="add-comment" action="{{url('blog-comment-post',$blogDetail->id)}}">
                        @csrf
                        <input type="hidden" name="comment_id" id="comment_id" value="{{count($comments)>0?"":"0" }}">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="input-with-icon-left no-border">
                                    <i class="icon-material-outline-account-circle"></i>
                                    <input type="text" class="input-text" name="commentname" id="namecomment"
                                        placeholder="Name" required
                                        value="{{Auth::check()?Auth::user()->first_name:''}}" />
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="input-with-icon-left no-border">
                                    <i class="icon-material-baseline-mail-outline"></i>
                                    <input type="text" class="input-text" name="emailaddress" id="emailaddress"
                                        placeholder="Email Address" required
                                        value="{{Auth::check()?Auth::user()->email:''}}" />
                                </div>
                            </div>
                        </div>

                        <textarea name="comment_txt" cols="30" rows="5" placeholder="Comment"></textarea>
                    </form>

                    <!-- Button -->
                    <button class="button button-sliding-icon ripple-effect margin-bottom-40" type="submit"
                        form="add-comment">Add Comment <i class="icon-material-outline-arrow-right-alt"></i></button>

                </div>
            </div>
            <!-- Leava a Comment / End -->

        </div>
        <!-- Inner Content / End -->


        <div class="col-xl-4 col-lg-4 content-left-offset">
            <div class="sidebar-container">

                <!-- Location -->
                <div class="sidebar-widget margin-bottom-40">
                    <div class="input-with-icon">
                        <input id="autocomplete-input" type="text" placeholder="Search">
                        <i class="icon-material-outline-search"></i>
                    </div>
                </div>

                <!-- Widget -->
                <div class="sidebar-widget">

                    <h3>Trending Posts</h3>
                    <ul class="widget-tabs">
                        @forelse ($trendingdPost as $item)
                        <!-- Post #1 -->
                        <li>
                            <a href="{{url('blog-detail',$item['id'])}}" class="widget-content active">
                                <img src="{{is_null($item['blog_img']) ? url('frontend_assets/images/blog-02a.jpg') : url('uploads/blog/original', $item['blog_img'])}}"
                                    alt="">
                                <div class="widget-text">
                                    <h5>{{ $item['blog_name']}}</h5>
                                    <span>{{ $item['blog_date']}}</span>
                                </div>
                            </a>
                        </li>
                        @empty
                        -
                        @endforelse

                    </ul>

                </div>
                <!-- Widget / End-->


                <!-- Widget -->
                <div class="sidebar-widget">
                    <h3>Social Profiles</h3>
                    <div class="freelancer-socials margin-top-25">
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
                </div>

                <!-- Widget -->
                <div class="sidebar-widget">
                    <h3>Tags</h3>
                    <div class="task-tags">
                        @forelse ($tagList as $item)
                        <a href="{{url('/')}}"><span>{{$item['tag_name']}}</span></a>
                        @empty
                        #
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Spacer -->
<div class="margin-top-40"></div>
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


    function addComment(comment) {
        $('#add_comment').css("display", "block");
        var comment_id = $(comment).data('comment_id');
        $('#comment_id').val(comment_id);
    }

</script>
@endpush
