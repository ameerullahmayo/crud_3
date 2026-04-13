@extends('layout')
@section('title','App')
@section('content')
<h1>Update Page</h1>
<form action="{{ route('post.update',$post->id)}}" method="POST">
	@csrf
	@method('PUT')
	<div>
		<label>Name:</label>
		<input type="text" name="name" value="{{ old('name',$post->name)}}">
	</div>
	<a href="{{ route('post.index')}}">Back</a>
	<button type="submit">Update</button>
</form>
@endsection