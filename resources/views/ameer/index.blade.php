@extends('layout')
@section('title','App Ameer')
@section('content')

<h1>Index Page</h1>
<a href="{{ route('ameer.create')}}">Create</a>
<table border="2px">
	
	<tr>
		<thead>
			<tr style="background-color: aqua;">
				<td>id</td>
				<td>Name:</td>
				<td>Email</td>
				<td>Age</td>
				<td>View</td>
				<td>Update</td>
				<td>Delete</td>
			</tr>
		</thead>
	</tr>
		<tbody>
			@foreach($ameers as $a)
			<tr>
				<td>{{$a->id}}</td>
				<td>{{$a->name}}</td>
				<td>{{$a->email}}</td>
				<td>{{$a->age}}</td>
			
			
				<td>
					<a href="{{ route('ameer.show',$a)}}">View</a>
				</td>
			
			
				<td>
					<a href="{{ route('ameer.edit',$a)}}">Update</a>
				</td>
			
		
				<td>
					<form action="{{ route('ameer.destroy',$a)}}" method="POST" onsubmit="return confirm('Delete ????')">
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