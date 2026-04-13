@extends('layout')
@section('title','App Radio')
@section('content')

<h1>Index Page</h1>
<a href="{{ route('radio.create')}}">+Radio Add</a>

<table>
	<tr>
		<thead>
			<tr>
				<td>Id</td>
				<td>Gender:</td>
				<td>View</td>
				<td>Update</td>
				<td>Delete</td>
			</tr>
		</thead>
		<tbody>
			@foreach($radios as $rd)
			<tr>
				<td>{{$rd->id}}</td>
				<td>{{$rd->gender}}</td>
				<td>
					<a href="{{ route('radio.show',$rd)}}">View</a>
				</td>
				<td>
					<a href="{{ route('radio.edit',$rd)}}">Update</a>
				</td>
				<td>
					<form action="{{ route('radio.destroy',$rd)}}" method="POST">
						@csrf
						@method('DELETE')
						<button type="submit">Delete</button>
					</form>
				</td>
			</tr>

			@endforeach
		</tbody>
	</tr>
</table>

@endsection