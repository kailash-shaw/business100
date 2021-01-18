<?php

namespace App\Http\Controllers;

use App\Blog;
use App\Tag;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('frontend.home');
    }

    public function blogList(Request $request)
    {
        $tagList = Tag::get()->toArray();
        $featuredPost = Blog::with(['getCategory', 'getTags'])->where('featured_post', 1)->orderBy('blog_date', 'desc')->limit(6)->get()->toArray();
        $blogPagination = Blog::with(['getCategory', 'getTags'])->orderBy('blog_date', 'desc')->paginate(4);

        return view('frontend.blog_list', compact('tagList', 'featuredPost', 'blogPagination'));
    }

    public function blogDetail(Request $request, $id)
    {

        $tagList = Tag::get()->toArray();

        $blogDetail = Blog::with(['getCategory', 'getTags'])->findOrFail($id);
        return view('frontend.blog_detail', compact('tagList', 'blogDetail'));
    }
    public function jobList(Request $request)
    {
        $tagList = Tag::get()->toArray();
        $featuredPost = Blog::with(['getCategory', 'getTags'])->where('featured_post', 1)->orderBy('blog_date', 'desc')->limit(6)->get()->toArray();
        $blogPagination = Blog::with(['getCategory', 'getTags'])->orderBy('blog_date', 'desc')->paginate(4);

        return view('frontend.job_list', compact('tagList', 'featuredPost', 'blogPagination'));
    }

    public function jobDetail(Request $request, $id)
    {

        $tagList = Tag::get()->toArray();

        $blogDetail = Blog::with(['getCategory', 'getTags'])->findOrFail($id);
        return view('frontend.job_detail', compact('tagList', 'blogDetail'));
    }
}
