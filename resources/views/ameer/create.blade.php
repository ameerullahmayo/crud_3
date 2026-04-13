@extends('layout')
@section('title','App')
@section('content')

<h1>Create Page</h1>
<form action="{{ route('ameer.store')}}" method="POST" enctype="multipart/form-data">
	@csrf

	<div>
		<label>Name:</label>
		<input type="text" name="name" value="{{ old('name')}}">
	</div>
	<div>
		<label>Email:</label>
		<input type="email" name="email" value="{{ old('email')}}">
	</div>
	<div>
		<label>Age:</label>
		<input type="number" name="age" value="{{ old('age')}}">
	</div>
	<button type="submit">Save</button>
</form>
@endsection