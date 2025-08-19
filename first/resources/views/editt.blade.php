<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{url('updates',[$res->id])}}" method="post" enctype="multipart/form-data">
        @csrf
        Name: <input type="text" name="name" id="name" value="{{$res->name}}">
        <br><br>
        
        Image:
        <img src="{{ url('images/'.$res->image) }}" alt="" width="100">
        <input type="file" name="image" id="img">
        <br><br>

        <input type="submit" value="submit">
    </form>
</body>
</html>