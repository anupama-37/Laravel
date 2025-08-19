<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
    <h3 class="text-center">Users</h3>
    <div class="d-flex justify-content-center">
    <div class="col-7 border p-4 shadow" style="border-radius: 12px;">
    <table class="table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Place</th>
                <th>Phone</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($res as $ress)
            <tr>
                <td>{{$ress->id}}</td>
                <td>{{$ress->name}}</td>
                <td>{{$ress->age}}</td>
                <td>{{$ress->place}}</td>
                <td>{{$ress->phone}}</td>
                <td>{{$ress->email}}</td>
                <td><a href="{{url('edit',[$ress->id])}}" class="btn btn-success rounded-pill">Edit</a></td>
                <td><a href="{{url('delete',[$ress->id])}}" class="btn btn-danger rounded-pill">Delete</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    </div>
    </div>
</body>
</html>