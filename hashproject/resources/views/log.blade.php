<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css" >
</head>
<body>
 <div class="container">
    <div class="text-center">
        <h1>Login</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-4">
    <form action="{{url('login')}}" method="post">
        @csrf
        <div class="d-flex mt-4">
        <label for="form-label">Email</label>
        <input type="text" name="email" id="email" class="form-control ms-2" placeholder="Enter Your Email">
        </div>

        <div class="d-flex mt-4">
        <label for="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control ms-2" placeholder="Enter Your Password">
        </div>

        <div class="d-flex mt-4">
            <button class="btn btn-warning">Login</button>
        </div>
    </form>
    </div>
    </div>

 </div>   
</body>
</html>