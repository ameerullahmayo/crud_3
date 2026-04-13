@extends('layout')
@section('title','App')
@section('content')

<h1>View Page</h1>

	<div>
		<label>Name:</label>
		{{$ameer->name}}
	</div>
	<div>
		<label>Email:</label>
		{{$ameer->email}}
	</div>
	<div>
		<label>Age:</label>
		{{$ameer->age}}
	</div>


@endsection