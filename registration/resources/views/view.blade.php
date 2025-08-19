<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container m-4 p-2">
    <h1>List Of Users</h1>
    <div class="col-md-6">
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Place</th>
                <th>Salary</th>
            </tr>
        </thead>
        <tbody>
            @foreach($res as $ress)
            <tr>
                <td>{{$ress->id}}</td>
                <td>{{$ress->name}}</td>
                <td>{{$ress->age}}</td>
                <td>{{$ress->gender}}</td>
                <td>{{$ress->place}}</td>
                <td>{{$ress->salary}}</td>
                <td>
                    <a href="{{ url('del', [$ress->id]) }}" class="btn btn-danger btn-sm">Delete</a>
                </td>
                
                <td>
                     <a href="{{ url('edit', [$ress->id]) }}" class="btn btn-success btn-sm">Edit</a>
                </td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    </div>
</body>
</html>