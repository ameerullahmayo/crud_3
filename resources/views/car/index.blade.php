@extends('layout')
@section('title','App')
@section('content')

<h1>Index Page</h1>
<a href="{{ route('car.create')}}">+Add Create</a>

<table border="2px">
	<tr>
		<thead>
			<tr style="background-color: aqua;">
				<td>Id</td>
				<td>Name</td>
				<td>Email</td>
				<td>Age</td>
				<td>View</td>
				<td>Update</td>
				<td>Delete</td>
			</tr>
		</thead>
		<tbody>
			@foreach($cars as $c)
			<tr>
				<td>
					{{$c->id}}
				</td>
				<td>
					{{$c->name}}
				</td>
				<td>
					{{$c->email}}
				</td>
				<td>
					{{$c->age}}
				</td>
				<td>
					<a href="{{ route('car.show',$c)}}">View</a>
				</td>
				<td>
					<a href="{{ route('car.edit',$c)}}">Update</a>
				</td>
				<td>
					<form action="{{ route('car.destroy',$c)}}" method="POST" onsubmit="return confirm('Delete ???')">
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