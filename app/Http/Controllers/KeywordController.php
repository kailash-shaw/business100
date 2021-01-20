<?php

namespace App\Http\Controllers;

use App\Keyword;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use DB;

class KeywordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = DB::table('keywords')
                ->select(['id', 'keyword_name']);
            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('case when keyword_name is null then 1 else 0 end, keyword_name asc');
            }

            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $action_buttion = '<div class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.keyword.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default text-primary"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.keyword.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default text-danger" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })

                ->rawColumns(['action'])

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.keyword.list');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.keyword.keyword');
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
        $data = $request->except('_token');
        //$data['description'] = htmlentities($data['description']);
        Keyword::create($data);
        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.keyword.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Keyword $keyword
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Keyword $keyword
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $id = decodeC($id);

        $data = Keyword::findOrFail($id);


        return view('admin.keyword.keyword', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Keyword $keyword
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $id = decodeC($id);

        #validation
        $this->customValidation($request, $id);
        $form_inputs = $request->except('_token', '_method');

        //  $form_inputs['description'] = htmlentities($form_inputs['description']);
        $update_data = Keyword::where('id', $id)->update($form_inputs);

        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.keyword.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Keyword $keyword
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {

        //dd($request->all(), $id);

        $id = decodeC($id);

        $delete_data = Keyword::findOrFail($id);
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
            'keyword_name' => 'required'
        ];
        $message = [
            'keyword_name.required' => 'A keyword name is required'
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
