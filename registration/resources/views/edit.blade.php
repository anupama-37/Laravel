<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container m-4 p-2">
    <div class="col-md-6">
    <form action="{{url('update',[$res->id])}}" method="post">
        @csrf 
        <div class="d-flex mt-4">
        <label for="form-label">Name</label>
        <input type="text" name="name" id="name" value="{{$res->name}}" class="form-control ms-2">
        </div>

        <div class="d-flex mt-4">
        <label for="form-label">Age</label>
        <input type="number" name="age" id="age" value="{{$res->age}}" class="form-control ms-2">
        </div>
        
        <div class="d-flex mt-4">
        <label for="form-label">Gender</label>
        <input type="radio" name="gender" value="male" class="form-check-input ms-2"
        {{ $res->gender == 'male' ? 'checked' : '' }}>
    <label class="form-check-label">Male</label>
    
        <input type="radio" name="gender" value="female" class="form-check-input ms-2"
        {{ $res->gender == 'female' ? 'checked' : '' }}>
    <label class="form-check-label">Female</label>
        </div>

        <div class="d-flex mt-4">
        <label for="form-label">Place</label>
        <input type="text" name="place" value="{{$res->place}}" class="form-control ms-2">
        </div>

        <div class="d-flex mt-4">
        <label for="form-label">Salary</label>
        <input type="text" name="salary" value="{{$res->salary}}" class="form-control ms-2">
        </div>

        <div class="d-flex mt-4">
        <button type="submit" value="submit" class="btn btn-warning">Submit</button>
        </div>
    </form>
    </div>
    </div>
</body>
</html>