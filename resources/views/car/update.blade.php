@extends('layout')
@section('title','App')
@section('content')
<h1>
	Update Page

</h1>

<form action="{{ route('car.update',$car->id)}}" method="POST" enctype="multipart/form-data">
	@csrf
	@method('PUT')
	<div>
		<label>Name:</label>
		<input type="text" name="name" value="{{ old('name',$car->name)}}">
	</div>
	<div>
		<label>Email:</label>
		<input type="email" name="email" value="{{ old('email',$car->email)}}">
	</div>
	<div>
		<label>Age:</label>
		<input type="number" name="age" value="{{ old('age',$car->age)}}">
	</div>
	<a href="{{ route('car.index')}}">Back</a>
	<button type="submit">Update</button>
</form>
@endsection