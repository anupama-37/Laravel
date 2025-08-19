<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">

</head>
<body>
    <form action="{{url('update',[$res->id])}}" method="post">
        @csrf
        Name: <input type="text" name="name" id="name" value="{{$res->name}}">
        <input type="submit" value="submit">
    </form>
</body>
</html>


