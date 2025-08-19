<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
    <div class="ms-4 mt-4">
    <h1>Registration</h1>
    <form action="{{url('add')}}" method="post">
        @csrf
        <label for="">Name:</label>
        <input type="text" name="name" id="name">

        @error('name')
        <div>{{$message}}</div>
        @enderror

        <br><br>
        <label for="">Age:</label>
        <input type="number" name="age" id="age">
        <br><br>
        <label for="">Gender:</label>
        <input type="radio" name="male" id="male">Male
        <input type="radio" name="male" id="female">Female
        <br><br>
        <label for="">Email:</label>
        <input type="email" name="email" id="email">
        <br><br>
        <label for="">Password:</label>
        <input type="password" name="password" id="password">
        <br><br>
        <button class="btn btn-warning">Submit</button>
    </form>
    <a href="{{ url('/view') }}">List of Users</a>
    </div>

    
</body>
</html>