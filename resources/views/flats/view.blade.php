@extends('welcome');
@section('content')
    <div class="wrapper">
		<div class="container">
            <div class="row">
                <div class="span9">
					<div class="content">
                        <table class="table">
								  <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Mobile</th>
                                        <th>Email</th> 
                                        <th>Hobbies</th>
                                        <th>Place</th>
                                        <th>Food</th>                                       
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
									
								  </thead>
								  <tbody>
									@foreach($flats as $flat)
                                    <tr>
                                        <td>{{ $flat->id }}</td>
                                        <td>{{ $flat->name }}</td>
                                        <td>{{ $flat->address }}</td>
                                        <td>{{ $flat->mobile }}</td>
                                        <td>{{ $flat->email }}</td>
                                        <td>{{ $flat->hobbies }}</td>
                                        <td>{{ $flat->place }}</td>
                                        <td>{{ $flat->food }}</td>
                                        <td><a href="/edit/{{ $flat->id }}">Edit</a></td>
                                        <td><a href="/delete/{{$flat->id}}" onclick="return confirm('are u sure u want to delete?')">Delete</a></td>
                                    </tr>
                                    @endforeach				
								  </tbody>
								</table>
					</div><!--/.content-->
				</div><!--/.span9-->
			</div>
		</div><!--/.container-->
	</div><!--/.wrapper-->

@endsection