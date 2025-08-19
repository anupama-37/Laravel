<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-3 p-3">
    <div class="row justify-content-center">

    <div class="text-center">
    <h1>Registration</h1>
    </div>
    <div class="col-md-6">
    <form action="{{url('add')}}" method="post">
        @csrf

        <div class="d-flex mt-4">
        <label for="form-label">Name:</label>
        <input type="text" name="name" id="name" class="form-control ms-2">
        </div>

        <div class="d-flex mt-4">
        <label for="form-label">Age:</label>
        <input type="number" name="age" id="age" class="form-control ms-2">
        </div>

        <div class="d-flex mt-4">
        <label for="">Gender</label>
        <input type="radio" name="gender" value="male" class="form-check-input ms-2">Male
        <input type="radio" name="gender" value="female" class="form-check-input ms-2">Female
        </div>

        <div class="d-flex mt-4">
        <label for="form-label">Place</label>
        <input type="text" name="place" id="place" class="form-control ms-2">
        </div>

        <div class="d-flex mt-4">
        <label for="form-label">Salary</label>
        <input type="text" name="salary" id="salary" class="form-control ms-2">
        </div>
         <br>
          <div class="mt-4 d-grid">
        <button class="btn btn-warning btn-block">Submit</button>
          </div>
    </form>
    <a href="{{ url('/view')}}">Click</a>
</div>
    </div>
    </div>
   
</body>
</html>