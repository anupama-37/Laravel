<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>

<body>
    <h3 class="text-center">Login</h3>
    <div class="container d-flex justify-content-center">
        <div class="col-4">
            <div class="border shadow p-4" style="border-radius: 15px;">
                <form action="{{url('addlog')}}" method="post">
                    @csrf
                    <label for="form-label">Email</label>
                    <input type="email" name="email" id="email" placeholder="Enter Your Email" class="form-control">
                    <label for="form-label">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter Your Password" class="form-control">
                    <br>
                    <div class="text-center">
                        <!-- <button class="btn btn-primary rounded-pill">Submit</button> -->
                         <a href="{{url('users')}}" class="btn btn-primary rounded-pill">Submit</a>
                        <a href="{{url('reg')}}">New User?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>