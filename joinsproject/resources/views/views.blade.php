<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="text-center text-warning mb-4">Registered Users</h2>
        <div class="row justify-content-center">
        <div class="col-md-8">
     <table class="table table-bordered shadow text-center">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Place</th>
                <th>English</th>
                <th>Maths</th>
            </tr>
        </thead>
        <tbody>
             @foreach($res as $ress)
            <tr>
                 <td>{{ $ress->studid }}</td>
                <td>{{ $ress->name }}</td>
                <td>{{ $ress->age }}</td>
                <td>{{ $ress->place }}</td>
                <td>{{ $ress->english }}</td>
                <td>{{ $ress->maths }}</td>

                <td><a href="{{url('edit',[$ress->studid])}}" class="btn btn-success">Edit</a></td>
                <td><a href="{{url('del',[$ress->studid])}}" class="btn btn-danger">Delete</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    </div>
    </div>
</body>
</html>