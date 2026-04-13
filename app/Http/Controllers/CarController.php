<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars=Car::all();
        return view('car.index',compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('car.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>'required',
            'email'=>'nullable',
            'age'=>'nullable'
        ]);
        Car::create($data);
        return redirect()->route('car.index')->with('success','created are successfuly!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        return view('car.view',compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('car.update',compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        $data=$request->validate([
            'name'=>'required',
            'email'=>'nullable',
            'age'=>'nullable'
        ]);
        $car->update($data);
        return redirect()->route('car.index')->with('success','updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('car.index')->with('success','destroyed successfuly!');
    }
}
