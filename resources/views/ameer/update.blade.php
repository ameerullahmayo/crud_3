@extends('layout')
@section('title','App ')
@section('content')
<h1>Update Page</h1>
<form action="{{ route('ameer.update',$ameer->id)}}" method="POST" enctype="multipart/form-data">
	@csrf
	@method('PUT')

	<div>
		<label>Name:</label>
		<input type="text" name="name" value="{{ old('name',$ameer->name)}}">
	</div>
	<div>
		<label>Email:</label>
		<input type="email" name="email" value="{{ old('email',$ameer->email)}}">
	</div>
	<div>
		<label>Age:</label>
		<input type="number" name="age" value="{{ old('age',$ameer->age)}}">
	</div>
	<a href="{{ route('ameer.index')}}">Back</a>
	<button type="submit">Save</button>
</form>
@endsection