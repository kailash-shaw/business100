<?php

namespace App\Http\Controllers;

use App\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class BookmarkController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = Auth::user()->id;

        $jobPagination = DB::table('jobs')
            ->join('bookmarks', 'bookmarks.job_id', '=', 'jobs.id')
            ->join('employment_types', 'employment_types.id', '=', 'jobs.employment_type_id')
            ->join('contract_types', 'contract_types.id', '=', 'jobs.contract_type_id')
            ->where('bookmarks.user_id', $user_id)
            ->select('jobs.*', 'bookmarks.id as bookmark_job_id', 'bookmarks.created_at as bookmarked_date', 'employment_types.name as employment_type_name', 'contract_types.name as contract_type_name')->paginate(10);

        return view('seekerAdmin.bookmarkJob', compact('jobPagination'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        dd('store', $request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Bookmark  $bookmark
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {

        $user_id = Auth::user()->id;
        $bookmark = Bookmark::where([
            'user_id' => $user_id,
            'job_id' => $id,
        ])->get();

        $type = $request->input('t');
        if (count($bookmark) == 0 && $type == 'add') {
            Bookmark::create([
                'user_id' => $user_id,
                'job_id' => $id,
            ]);
        } else if (count($bookmark) > 0 && $type == 'remove') {
            Bookmark::where([
                'user_id' => $user_id,
                'job_id' => $id,
            ])->delete();
        }

        $type_text = $type == 'add' ? 'added' : 'remove';
        $request->session()->flash('bookmark', 'You have successfully ' . $type_text . ' the bookmark.');
        return back();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Bookmark  $bookmark
     * @return \Illuminate\Http\Response
     */
    public function edit(Bookmark $bookmark)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Bookmark  $bookmark
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Bookmark $bookmark)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Bookmark  $bookmark
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $myjob = Bookmark::findOrFail($id);
        $myjob->delete();
        $request->session()->flash('bookmark_job_removed', 'You have successfully removed the bookmark job.');
        return back();
    }
}
