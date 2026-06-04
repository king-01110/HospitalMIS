<?php

namespace App\Http\Controllers;

use App\Models\example;
use App\Http\Requests\StoreexampleRequest;
use App\Http\Requests\UpdateexampleRequest;

class ExampleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('form');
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
     * @param  \App\Http\Requests\StoreexampleRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreexampleRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\example  $example
     * @return \Illuminate\Http\Response
     */
    public function show(example $example)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\example  $example
     * @return \Illuminate\Http\Response
     */
    public function edit(example $example)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateexampleRequest  $request
     * @param  \App\Models\example  $example
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateexampleRequest $request, example $example)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\example  $example
     * @return \Illuminate\Http\Response
     */
    public function destroy(example $example)
    {
        //
    }
}
