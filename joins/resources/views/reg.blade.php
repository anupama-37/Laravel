<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Registration</h1>
    <form action="{{url('adds')}}" method="post">
        @csrf
        Name: <input type="text" name="name" id="name">
        <br><br>
        Attendance: <input type="text" name="att" id="att">
        <br><br>
        <input type="submit" value="Register">
    </form>
    <a href="{{url('/views')}}">View</a>
</body>
</html>