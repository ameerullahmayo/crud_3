@extends('layout')
@section('title','App')
@section('content')
<h1>Index Page</h1>
<a href="{{ route('post.create')}}">+Add App</a>
<table border="2px">
	<tr>
		<thead>
			<tr style="background-color: yellow;">
				<td>Id</td>
				<td>Name</td>
				<td>View</td>
				<td>Update</td>
				<td>Delete</td>
			</tr>
		</thead>
		<tbody>
			@foreach ($post as $p)
			<tr>
				<td>
					{{$p->id}}
				</td>
				<td>
					{{$p->name}}
				</td>
				<td>
					<a href="{{ route('post.show',$p)}}">Show</a>
				</td>
				<td>
					<a href="{{ route('post.edit',$p)}}">Update</a>
				</td>
				<td>
					<form action="{{ route('post.destroy',$p)}}" method="POST" onsubmit="return confirm('Delete ???')">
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