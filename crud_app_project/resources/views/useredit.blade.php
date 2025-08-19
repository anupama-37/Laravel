<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('bootstrap-5.0.2-dist/css/bootstrap.min.css')}}">
</head>
<body>
    <h3 class="text-center">Edit</h3>
    <div class="container d-flex justify-content-center">
        <div class="col-6">
            <div class="border shadow p-4" style="border-radius: 15px;">
                <form action="{{url('update',[$res->id])}}" method="post">
                    @csrf
                    <label for="form-label">Name</label>
                    <input type="text" name="name" id="name" value="{{$res->name}}" class="form-control">
                    <br>
                    <label for="form-label">Age</label>
                    <input type="number" name="age" id="age" value="{{$res->age}}" class="form-control">
                    <br>
                    <label for="form-label">Place</label>
                    <input type="text" name="place" id="place" value="{{$res->place}}" class="form-control">
                    <br>
                    <label for="form-label">Phone</label>
                    <input type="number" name="phone" id="phone" value="{{$res->phone}}" class="form-control">
                    <br>
                    <label for="form-label">Email</label>
                    <input type="email" name="email" id="email" value="{{$res->email}}" class="form-control">
                    <br>
                    <label for="form-label">Password</label>
                    <input type="password" name="password" id="password" value="{{$res->password}}" class="form-control">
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