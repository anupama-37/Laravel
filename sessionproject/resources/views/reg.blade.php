<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
    <div class="text-dark text-center">
        <h1>Registration</h1>
    </div>

    <div class="container">
        <div class="row justify-content-center">
        <div class="col-md-6">
            
        <form action="{{url('add')}}" method="post">
            @csrf 

            <div class="d-flex mt-4">
            <label for="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control ms-2" placeholder="Enter Your Name">
            </div>
            @error('name')
            <div class="text-danger">{{$message}}</div>
            @enderror

            <div class="d-flex mt-4">
            <label for="">Gender</label>
            <input type="radio" name="gender" value="male" class="form-check-input ms-2">Male
            <input type="radio" name="gender" value="female" class="form-check-input ms-2">Female
            </div>
            @error('gender')
            <div class="text-danger">{{$message}}</div>
            @enderror

            <div class="d-flex mt-4">
            <label for="form-label">DOB</label>
            <input type="date" name="dob" id="dob" class="form-control ms-2" placeholder="Enter Your Date Of Birth">
            </div>
            @error('dob')
            <div class="text-danger">{{$message}}</div>
            @enderror

            <div class="d-flex mt-4">
            <label for="form-label">Attendance</label>
            <input type="text" name="attendance" id="attendance" class="form-control ms-2" placeholder="Enter Your Attendance">
            </div>
            @error('attendance')
            <div class="text-danger">{{$message}}</div>
            @enderror

            <div class="d-flex mt-4">
            <button class="btn btn-primary">Submit</button>
            </div>
        </form>
        <a href="{{url('view')}}">Click</a>
        </div>
    </div>
    </div>
</body>
</html>