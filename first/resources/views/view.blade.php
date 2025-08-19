<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
    <h1>List Of Users</h1>
    <table>
        <thead>
            <th>Id</th>
            <th>Name</th>
        </thead>
        <tbody>
        @foreach($res as $ress)
        <tr>
            <td>{{$ress->id}}</td>
            <td>{{$ress->name}}</td>
            <td><a href="{{url('del',[$ress->id])}}">Delete</a></td>
            <td><a href="{{url('edit',[$ress->id])}}">Edit</a></td>
        </tr>
        @endforeach
    </tbody>
    </table>
    
</body>
</html>


