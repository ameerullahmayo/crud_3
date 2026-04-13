<?php

namespace App\Http\Controllers;

use App\Models\Ameer;
use Illuminate\Http\Request;

class AmeerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ameers=Ameer::all();
        return view('ameer.index',compact('ameers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ameer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required',
            'email'=>'nullable',
            'age'=>'nullable',

        ]);
        
        Ameer::create($data);
        return redirect()-> route('ameer.index')->with('success','Ameer created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ameer $ameer)
    {
        return view('ameer.view',compact('ameer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ameer $ameer)
    {
       return view('ameer.update',compact('ameer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ameer $ameer)
    {
       $data = $request->validate([
            'name'=>'required',
            'email'=>'nullable',
            'age'=>'nullable',

        ]);
        
        $ameer->update($data);
        return redirect()->route('ameer.index')->with('success','ameer updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ameer $ameer)
    {
        $ameer->delete();
        return redirect()->route('ameer.index')->with('success','ameer delete successfully!');
    }
}
