<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>List Of Users</h1>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody>
            @foreach($res as $ress)
            <tr>
                <td>{{$ress->id}}</td>
                <td>{{$ress->name}}</td>
                <td><img src="{{url('images/',$ress->image)}}" alt="" width="100"></td>
                <td><a href="{{url('editt',[$ress->id])}}">Edit</a></td>
                <td><a href="{{url('dele',[$ress->id])}}">Delete</a></td>
            </tr>
            @endforeach
        </tbody>    
    </table>
</body>
</html>