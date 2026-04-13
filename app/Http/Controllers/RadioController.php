<?php

namespace App\Http\Controllers;

use App\Models\Radio;
use Illuminate\Http\Request;

class RadioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $radios=Radio::all();
        return view('radio.index',compact('radios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genders=['male','female','other'];
        return view('radio.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate([
             'gender' => 'required|in:male,female,other',
        ]);
        Radio::create($data);
        return redirect()->route('radio.index')->with('success','created  successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Radio $radio)
    {
        return view('radio.view',compact('radio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Radio $radio)
    {
        $genders=['male','female','other'];
        return view('radio.update',compact('radio','genders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Radio $radio)
    {
        $data=$request->validate([
             'gender' => 'required|in:male,female,other',
        ]);
        $radio->update($data);
        return redirect()->route('radio.index')->with('success','updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Radio $radio)
    {
        $radio->delete();
        return redirect()->route('radio.index')->with('success','destroyed successfuly!');
    }
}
