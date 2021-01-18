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

        $blogList = Blog::with(['getCategory', 'getTags'])->orderBy('blog_date', 'desc')->limit(6)->get()->toArray();
        $blogPagination = Blog::with(['getCategory', 'getTags'])->orderBy('blog_date', 'desc')->paginate(4);
        $tagList = Tag::get()->toArray();

        // dd($blogList, $tagList, $blogPagination);
        return view('frontend.blog_list', compact('tagList', 'blogList', 'blogPagination'));
    }
    public function blogDetail(Request $request, $id)
    {

        $tagList = Tag::get()->toArray();

        $blogDetail = Blog::with(['getCategory', 'getTags'])->findOrFail($id);
        return view('frontend.blog_detail', compact('tagList', 'blogDetail'));
    }
}
