<?php

namespace App\Http\Controllers;

use App\Blog;
use App\BlogTag;
use App\Category;
use App\Tag;
use Carbon\Carbon;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use DB;
use File;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = DB::table('blogs as blog')
                ->leftJoin('categories as cat', 'cat.id', '=', 'blog.cat_id')
                ->where('blog.status', '!=', '2')
                ->select([
                    'blog.id', 'blog.blog_name', 'blog.blog_date', 'blog.featured_post', 'blog.trending_post', 'blog.comment_no', 'blog.status', 'cat.category_name'
                ]);
            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('blog.id desc');
            }

            //->get()->toArray();
            // dd($data);
            //                $data->orderBy('banners.id', 'desc');

            return DataTables::of($data)
                /*:- add new column -:*/

                ->addColumn('action', function ($data) {
                    $action_buttion = '<div class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.blog.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default text-primary"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.blog.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default text-danger" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })
                /*:- edit column -:*/
                ->editColumn('status', function ($data) {
                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                /*:- edit column -:*/
                ->editColumn('featured_post', function ($data) {
                    $status = $data->featured_post == '1' ? 'Yes' : 'No';
                    $status_color = $data->featured_post == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                /*:- edit column -:*/
                ->editColumn('trending_post', function ($data) {
                    $status = $data->trending_post == '1' ? 'Yes' : 'No';
                    $status_color = $data->trending_post == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })

                /*:- edit column -:*/
                ->editColumn('category_name', function ($data) {
                    return $data->category_name ? $data->category_name : '-';
                })
                ->editColumn('blog_date', function ($data) {

                    if (!is_null($data->blog_date)) {
                        $newDateTime = date('m/d/Y h:i A', strtotime($data->blog_date));
                        $data->blog_date =  $newDateTime;
                    }

                    return ' <p class="text-nowrap">' . $data->blog_date . '</p>';
                })
                ->rawColumns(['action', 'status', 'category_name', 'featured_post', 'trending_post'])

                /*:- add new html column -:*/
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'Active' , IF(status = '0', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })
                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.blog.list');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $category = Category::select('id', 'category_name')->get()->pluck('category_name', 'id')->toArray();
        $tags = Tag::select('id', 'tag_name')->get()->pluck('tag_name', 'id')->toArray();
        return view('admin.blog.blog', compact('category', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        # validation
        $this->customValidation($request);
        $tags = $request->input('tags') ? $request->input('tags') : [];
        $data = $request->except('_token', 'tags', 'file');
        $data['blog_desc'] = htmlentities($data['blog_desc']);
        $data['blog_date'] = Carbon::now();
        // blog_img
        $banner_img = null;
        if ($request->hasFile('file')) {
            $files = $request->file('file');
            $banner_img = uploadMultiImages($files, 'blog', null, ['thumbnail' => [100, null], 'preview' => [200, null]]);
        }

        $data['blog_img'] = $banner_img;

        $blog_id =  Blog::create($data);

        if ($request->has('tags')) {
            $tag_id = $request->input('tags');
            if (count($tag_id) > 0) {
                $groupID = array_filter($tag_id);
                foreach ($groupID as $key => $value) {
                    BlogTag::create([
                        'blog_id' => $blog_id->id,
                        'tag_id' => $value,
                    ]);
                }
            }
        }
        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.blog.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Glog  $blog
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {

        $id = decodeC($id);
        $delete_data = Blog::findOrFail($id);

        #delete existing file
        if ((!empty($delete_data->blog_img) || !is_null($delete_data->blog_img)) && $delete_data->blog_img !== '') {
            deleteImage('blog', $delete_data->blog_img);
            $delete_data->blog_img = null;
        }

        $delete_data->update();

        $request->session()->flash('notify', [
            'title' => 'File deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.blog.edit', encodeC($id));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Blog $blog
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {

        $id = decodeC($id);
        $data = Blog::findOrFail($id);
        if (!is_null($data)) {
            $data->blog_desc = html_entity_decode($data->blog_desc);
        }



        $blog_id = BlogTag::where('blog_id', $id)->get();
        if (count($blog_id)) {
            $data->tags = $blog_id->pluck('tag_id')->toarray();
        }


        $category = Category::select('id', 'category_name')->get()->pluck('category_name', 'id')->toArray();
        $tags = Tag::select('id', 'tag_name')->get()->pluck('tag_name', 'id')->toArray();
        return view('admin.blog.blog', compact('data', 'category', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Blog $blog
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $id = decodeC($id);

        #validation
        $this->customValidation($request, $id);
        $form_inputs = $request->except('_token', '_method', 'tags', 'file');
        $form_inputs['blog_desc'] = htmlentities($form_inputs['blog_desc']);
        $update_data = Blog::find($id);
        if ($request->hasFile('file')) {
            $files = $request->file('file');
            // foreach($files as $key=>$image){
            $img_name = uploadMultiImages($files, 'blog', $update_data->blog_img, ['thumbnail' => [100, null], 'preview' => [200, null]]);

            $update_data->blog_img = $img_name;

            //}
        }

        $update_data->update($form_inputs);

        //delete old and insert new
        BlogTag::where('blog_id', $id)->delete();
        if ($request->has('tags')) {
            $tag_id = $request->input('tags');
            if (count($tag_id) > 0) {
                $tagID = array_filter($tag_id);
                foreach ($tagID as $key => $value) {
                    BlogTag::create([
                        'blog_id' => $id,
                        'tag_id' => $value,
                    ]);
                }
            }
        }
        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.blog.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Blog $blog
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $delete_data = Blog::findOrFail(decodeC($id));

        #delete existing file
        if ((!empty($delete_data->blog_img) || !is_null($delete_data->blog_img)) && $delete_data->blog_img !== '') {
            $imgPath = public_path() . '/uploads/blog/';
            $originalPath = $imgPath . '/original/';
            if (File::exists($originalPath . $delete_data->blog_img)) {
                unlink($originalPath . $delete_data->blog_img);
            }
        }

        BlogTag::where('blog_id', $delete_data->id)->delete();

        $delete_data->delete();

        $request->session()->flash('notify', [
            'title' => 'Data deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);

        return response()->json([
            'status' => 1,
            'title' => 'Data deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);
    }


    public function customValidation($request, $id = null)
    {

        $rules = [
            'cat_id' => 'required',
            'blog_name' => 'required',
            'status' => 'required',
            'file' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100'
        ];
        $message = [
            'cat_id.required' => 'A category name is required',
            'blog_name.required' => 'A blog name is required',
            'status.required' => 'A status is required',
            // 'status.required' => 'A group master status is required',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
