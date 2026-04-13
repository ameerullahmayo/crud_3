@extends('layout')
@section('title','App')
@section('content')
<h1>View Page</h1>
<div>
	{{$post->name}}
</div>
<a href="{{ route('post.index')}}">Back</a>
@endsection