<?php

namespace App\Http\Controllers;

use App\Models\money;
use Illuminate\Http\Request;

class MoneyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('money.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('money.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(money $money)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(money $money)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, money $money)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(money $money)
    {
        //
    }
}
