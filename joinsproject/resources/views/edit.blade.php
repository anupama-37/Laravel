<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
</head>
<body>
     <div class="container mt-3 p-3">
        <div class="row justify-content-left">
    <div class="text-warning">
        <h1>Edit</h1>
    </div>
    <div class="col-md-6 border border-bordered rounded-3 shadow">
        <form action="{{url('update',[$res->id])}}" method="post">
            @csrf 
            <div class="d-flex mt-4">
            <label for="form-label">Name</label>
            <input type="text" name="name" id="name" value="{{$res->name}}" placeholder="Enter Your Name" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Age</label>
            <input type="number" name="age" id="age" value="{{$res->age}}" placeholder="Enter Your Age" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Place</label>
            <input type="text" name="place" id="place" value="{{$res->place}}" placeholder="Enter Your Place" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">English</label>
            <input type="text" name="english" id="english" value="{{$res2->english}}" placeholder="Enter Your Mark" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Maths</label>
            <input type="text" name="maths" id="maths" value="{{$res2->maths}}" placeholder="Enter Your Mark" class="form-control ms-2">
            </div>

            <div class="mt-4 d-flex justify-content-center mb-3">
                    <button class="btn btn-warning">Submit</button>
            </div>
        </form>
    </div>
    </div>
    </div>
</body>
</html>