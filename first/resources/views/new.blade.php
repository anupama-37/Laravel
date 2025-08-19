<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{url('addd')}}" method="post" enctype="multipart/form-data">
        @csrf
        Name: <input type="text" name="name" id="name">
        <br><br>
        Image: <input type="file" name="img" id="img" >
        <br><br>
        <input type="submit" value="submit">
    </form>
    <a href="{{url('/views')}}">View</a>
</body>
</html>