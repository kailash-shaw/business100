@extends('frontend.layout.blank')


@section('page_title')
Blog List
@endsection


@section('inline_css_cdn')

@endsection



@push('inline_css')

@endpush


@section('titlebar')
<!-- Titlebar
================================================== -->
<div id="titlebar" class="white margin-bottom-30">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Blog</h2>
                <span>Featured Posts</span>

                <!-- Breadcrumbs -->
                <nav id="breadcrumbs" class="dark">
                    <ul>
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li>Blog</li>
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

<!-- Recent Blog Posts -->
<div class="section white padding-top-0 padding-bottom-60 full-width-carousel-fix">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="blog-carousel">



                    @forelse ($featuredPost as $item)
                    <a href="{{url('blog-detail',$item['id'])}}" class="blog-compact-item-container">
                        <div class="blog-compact-item">
                            <img src="{{is_null($item['blog_img']) ? url('frontend_assets/images/blog-04a.jpg') : url('uploads/blog/original', $item['blog_img'])}}"
                                alt="">
                            @if (!is_null($item['get_category']['category_name']))
                            <span class="blog-item-tag">{{$item['get_category']['category_name']}}</span>
                            @endif
                            <div class="blog-compact-item-content">
                                <ul class="blog-post-tags">
                                    <li>{{$item['blog_date']}}</li>
                                </ul>
                                <h3>{{$item['blog_name']}}</h3>
                                <p>{!! html_entity_decode($item['blog_desc']) !!}</p>
                            </div>
                        </div>
                    </a>
                    @empty
                    No Slide
                    @endforelse



                </div>

            </div>
        </div>
    </div>
</div>
<!-- Recent Blog Posts / End -->


<!-- Section -->
<div class="section gray">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8">

                <!-- Section Headline -->
                <div class="section-headline margin-top-60 margin-bottom-35">
                    <h4>Recent Posts</h4>
                </div>

                @forelse ($blogPagination as $item)
                <!-- Blog Post -->
                <a href="{{url('blog-detail',$item['id'])}}" class="blog-post">
                    <!-- Blog Post Thumbnail -->
                    <div class="blog-post-thumbnail">
                        <div class="blog-post-thumbnail-inner">
                            @if (!is_null($item['get_category']['category_name']))
                            <span class="blog-item-tag">{{$item['get_category']['category_name']}}</span>
                            @endif

                            {{-- <span class="blog-item-tag">Tips</span> --}}
                            <img src="{{is_null($item['blog_img']) ? url('frontend_assets/images/blog-01a.jpg') : url('uploads/blog/original', $item['blog_img'])}}"
                                alt="">
                        </div>
                    </div>
                    <!-- Blog Post Content -->
                    <div class="blog-post-content">
                        <span class="blog-post-date">{{$item['blog_date']}}</span>
                        <h3>{{$item['blog_name']}}</h3>
                        <p>{!! html_entity_decode($item['blog_desc']) !!}</p>
                    </div>
                    <!-- Icon -->
                    <div class="entry-icon"></div>
                </a>
                @empty

                @endforelse

                <!-- Pagination -->
                <div class="clearfix"></div>
                <div class="row">
                    <div class="col-md-12">
                        <!-- Pagination -->
                        <div class="pagination-container margin-top-10 margin-bottom-20">
                            <nav class="pagination">
                                <ul>
                                    {{ $blogPagination->links() }}

                                    {{-- <li><a href="#" class="current-page ripple-effect">1</a></li>
                                    <li><a href="#" class="ripple-effect">2</a></li>
                                    <li><a href="#" class="ripple-effect">3</a></li>
                                    <li class="pagination-arrow"><a href="#" class="ripple-effect"><i
                                                class="icon-material-outline-keyboard-arrow-right"></i></a></li> --}}
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <!-- Pagination / End -->

            </div>


            <div class="col-xl-4 col-lg-4 content-left-offset">
                <div class="sidebar-container margin-top-65">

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

                            <!-- Post #1 -->
                            <li>
                                <a href="pages-blog-post.html" class="widget-content active">
                                    <img src="images/blog-02a.jpg" alt="">
                                    <div class="widget-text">
                                        <h5>How to "Woo" a Recruiter and Land Your Dream Job</h5>
                                        <span>29 June 2018</span>
                                    </div>
                                </a>
                            </li>

                            <!-- Post #2 -->
                            <li>
                                <a href="pages-blog-post.html" class="widget-content">
                                    <img src="images/blog-07a.jpg" alt="">
                                    <div class="widget-text">
                                        <h5>What It Really Takes to Make $100k Before You Turn 30</h5>
                                        <span>3 June 2018</span>
                                    </div>
                                </a>
                            </li>
                            <!-- Post #3 -->
                            <li>
                                <a href="pages-blog-post.html" class="widget-content">
                                    <img src="images/blog-04a.jpg" alt="">
                                    <div class="widget-text">
                                        <h5>5 Myths That Prevent Job Seekers from Overcoming Failure</h5>
                                        <span>5 June 2018</span>
                                    </div>
                                </a>
                            </li>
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
    <div class="padding-top-40"></div>
    <!-- Spacer -->

</div>
<!-- Section / End -->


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
