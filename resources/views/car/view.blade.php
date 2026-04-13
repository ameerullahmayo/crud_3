@extends('layout')
@section('title','App')
@section('content')
<h1>View Page</h1>
<div>
	
	{{$car->id}}
</div>
<div>{{$car->name}}</div>
<div>{{$car->email}}</div>
<div>{{$car->age}}</div>
<a href="{{ route('car.index')}}">Back</a>
<button type="submit">Save</button>
@endsection