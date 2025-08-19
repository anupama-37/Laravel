<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <thead>
            <tr>
               <th>Id</th>
                <th>Name</th>
                <th>Attendance</th>
            </tr>
        </thead>
        <tbody>
             @foreach($res as $ress)
            <tr>
                 <td>{{ $ress->studid }}</td>
                <td>{{ $ress->name }}</td>
                <td>{{ $ress->attendance }}</td>
                <td><a href="{{url('del',[$ress->studid])}}">Delete</a></td>
                <td><a href="{{url('edit',[$ress->studid])}}">Edit</a></td>

            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>