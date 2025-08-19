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
    <div class="text-warning text-center">
        <h1>Registration</h1>
    </div>
    <div class="col-md-6 border border-bordered rounded-3 shadow">
        <form action="{{url('add')}}" method="post">
            @csrf 
            <div class="d-flex mt-4">
            <label for="form-label">Name</label>
            <input type="text" name="name" id="name" placeholder="Enter Your Name" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Age</label>
            <input type="number" name="age" id="age" placeholder="Enter Your Age" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Place</label>
            <input type="text" name="place" id="place" placeholder="Enter Your Place" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">English</label>
            <input type="text" name="english" id="english" placeholder="Enter Your Mark" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Maths</label>
            <input type="text" name="maths" id="maths" placeholder="Enter Your Mark" class="form-control ms-2">
            </div>

            <div class="mt-4 d-flex justify-content-center mb-3">
                    <button class="btn btn-warning">Submit</button>
            </div>
        </form>
        <a href="{{url('/views')}}">Click</a>
    </div>
    </div>
    </div>
</body>
</html>