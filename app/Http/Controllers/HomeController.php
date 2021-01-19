<?php

namespace App\Http\Controllers;

use App\Blog;
use App\Category;
use App\Contact;
use App\ContractType;
use App\EmploymentType;
use App\Job;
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
        $trendingdPost = Blog::with(['getCategory', 'getTags'])->where('trending_post', 1)->orderBy('blog_date', 'desc')->limit(3)->get()->toArray();
        $blogPagination = Blog::with(['getCategory', 'getTags'])->orderBy('blog_date', 'desc')->paginate(4);

        return view('frontend.blog_list', compact('tagList', 'featuredPost', 'trendingdPost', 'blogPagination'));
    }

    public function blogDetail(Request $request, $id)
    {
        $tagList = Tag::get()->toArray();
        $blogDetail = Blog::with(['getCategory', 'getTags'])->findOrFail($id);
        $trendingdPost = Blog::with(['getCategory', 'getTags'])->where('trending_post', 1)->orderBy('blog_date', 'desc')->limit(3)->get()->toArray();
        return view('frontend.blog_detail', compact('tagList', 'trendingdPost', 'blogDetail'));
    }
    public function jobList(Request $request)
    {
        $tagList = Tag::get()->toArray();
        $employmentType = EmploymentType::get()->toArray();
        $contractType = ContractType::get()->toArray();
        $categoryList = Category::get()->toArray();

        $jobPagination = Job::with(['employmentType', 'contractType'])->orderBy('id', 'desc')->paginate(8);

        return view('frontend.job_list', compact('tagList', 'employmentType', 'contractType', 'jobPagination', 'categoryList'));
    }

    public function jobDetail(Request $request, $id)
    {
        $jobDetail = Job::with(['employmentType', 'contractType'])->findOrFail($id);
        return view('frontend.job_detail', compact('jobDetail'));
    }

    public function contactUs(Request $request)
    {
        return view('frontend.contact_us');
    }
    public function contactPost(Request $request)
    {
        $form_inputs = $request->except('_token', '_method');
        Contact::create($form_inputs);
        $request->session()->flash('contact_us', 'Thank you for given your feedback. We will contact you soon.');
        return back();
    }
}
