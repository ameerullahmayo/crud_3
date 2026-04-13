@extends('layout')
@section('title','App')
@section('content')
<h1>Create Page</h1>
<form action="{{ route('post.store')}}" method="POST">
	@csrf
	<div>
		<label>Name:</label>
		<input type="text" name="name" value="{{ old('name')}}">
	</div>
	<button type="submit">Save</button>
</form>
@endsection