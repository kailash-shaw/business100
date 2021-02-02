<?php

namespace App\Http\Controllers;

use App\Cart;
use App\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = Auth::user()->id;

        $cartList = DB::table('jobs')
            ->join('carts', 'carts.job_id', '=', 'jobs.id')
            ->join('employment_types', 'employment_types.id', '=', 'jobs.employment_type_id')
            ->join('contract_types', 'contract_types.id', '=', 'jobs.contract_type_id')
            ->where('carts.user_id', $user_id)
            ->whereNull('carts.order_id')
            ->select('jobs.*', 'carts.id as cart_id', 'carts.created_at as applied_dated', 'employment_types.name as employment_type_name', 'contract_types.name as contract_type_name')->get();

        $cartSum = DB::table('jobs')
            ->join('carts', 'carts.job_id', '=', 'jobs.id')

            ->where('carts.user_id', $user_id)
            ->whereNull('carts.order_id')
            ->sum('carts.apply_price');
        $vat = 20;
        $vat_percentage_value = 0;
        $total = 0;

        if ($cartSum > 0) {
            $vat_percentage_value = ($cartSum * $vat) / 100;
            $total = $cartSum + $vat_percentage_value;
        }

        // dd($cartSum, $vat, $vat_percentage_value, $total);


        if (count($cartList) > 0) {
            return view('frontend.cart_list', compact('cartList', 'cartSum', 'vat', 'vat_percentage_value', 'total'));
        } else {
            return redirect()->route('jobList');
        }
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $job_id)
    {
        $user_id = Auth::user()->id;

        $job = Job::findOrFail($job_id);

        $bookmark = Cart::where([
            'user_id' => $user_id,
            'job_id' => $job_id
        ])->whereNull('order_id')->get();

        $type = $request->input('t');
        if (count($bookmark) == 0 && $type == 'add') {
            Cart::create([
                'user_id' => $user_id,
                'job_id' => $job_id,
                'apply_price' => $job->salary_range
            ]);
        } else if (count($bookmark) > 0 && $type == 'remove') {
            Cart::where([
                'user_id' => $user_id,
                'job_id' => $job_id,
            ])->delete();
        }

        if ($type == 'add') {
            $request->session()->flash('bookmark', 'You have added job successfully to your cart.');
        } else {
            $request->session()->flash('bookmark', 'You have removed job successfully from your cart.');
        }
        return back();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function destroy(Cart $cart)
    {
        //
    }
}
