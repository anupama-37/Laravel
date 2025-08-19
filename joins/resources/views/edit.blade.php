<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{url('update',[$res->id])}}" method="post">
        @csrf
        Name: <input type="text" name="name" id="name" value="{{$res->name}}">
        <br><br>
        Attendance: <input type="text" name="att" id="att" value="{{$res2->attendance}}">
        <br><br>
        <input type="submit" value="submit">
    </form>
</body>
</html>