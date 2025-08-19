<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css" >
</head>
<body>
    
    <div class="text-center">
        <h1>Registration</h1>
    </div>
    <div class="row justify-content-center">
    <div class="col-md-6">
    <div class="container">
        <div class="border rounded p-4 shadow">
        <div>
        <form action="{{url('add')}}" method="post">
            @csrf
            <div class="d-flex mt-4">
            <label for="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control ms-2" placeholder="Enter Your Name">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Email</label>
            <input type="text" name="email" id="email" class="form-control ms-2" placeholder="Enter Your Email">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control ms-2" placeholder="Enter Your Password">
            </div>
        
            <div class="d-flex mt-4">
                <button class="btn btn-primary">Submit</button>
                <a href="{{url('log')}}" class="btn btn-warning ms-2">Login</a>
            </div>
        </form>
        </div>
        </div>
        </div>
    </div>
    </div>
</body>
</html>