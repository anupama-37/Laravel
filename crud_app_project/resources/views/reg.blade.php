<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>

<body>
    <h3 class="text-center">Registration</h3>
    <div class="container d-flex justify-content-center">
        <div class="col-6">
            <div class="border shadow p-4" style="border-radius: 15px;">
                <form action="{{url('add')}}" method="post">
                    @csrf
                    <label for="form-label">Name</label>
                    <input type="text" name="name" id="name" placeholder="Enter Your Name" class="form-control">
                    <br>
                    <label for="form-label">Age</label>
                    <input type="number" name="age" id="age" placeholder="Enter Your Age" class="form-control">
                    <br>
                    <label for="form-label">Place</label>
                    <input type="text" name="place" id="place" placeholder="Enter Your Place" class="form-control">
                    <br>
                    <label for="form-label">Phone</label>
                    <input type="number" name="phone" id="phone" placeholder="Enter Your Phone" class="form-control">
                    <br>
                    <label for="form-label">Email</label>
                    <input type="email" name="email" id="email" placeholder="Enter Your Email" class="form-control">
                    <br>
                    <label for="form-label">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter Your Password" class="form-control">
                    <br>
                    <div class="text-center">
                    <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>