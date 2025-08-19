<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <title>View</title>
</head>
<body>
    <div class="container">
        <h2 class="text-center text-primary mb-4">Registered Users</h2>
        <div class="row justify-content-center">
        <div class="col-md-8">
            
    <table class="table table-bordered text-center shadow">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Place</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody>
            @foreach($res as $ress)
            <tr>
                <td>{{$ress->id}}</td>
                <td>{{$ress->name}}</td>
                <td>{{$ress->age}}</td>
                <td>{{$ress->place}}</td>
                <td><img src="{{url('images/',$ress->image)}}" alt="" width="100"></td>
                <td><a href="{{ url('regedit',[$ress->id]) }}" class="btn btn-success">Edit</a></td>
                <td><a href="{{ url('del',[$ress->id])}}" class="btn btn-danger">Delete</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    </div>
    </div>
</body>
</html>