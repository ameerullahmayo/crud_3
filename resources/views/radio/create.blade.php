@extends('layout')
@section('title','+Radio Add')
@section('content')
<h1>Create Page</h1>
<form action="{{ route('radio.store')}}" method="POST">
	@csrf
	<div>
		<label>Gender:</label>
		<input type="radio" name="gender" >
	</div>
</form>

@endsection