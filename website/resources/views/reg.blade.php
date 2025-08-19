<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
    <div class="text-center text-primary pt-3">
    <h1>REGISTRATION</h1>
    </div>

    <div class="container">
        <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-body shadow">
    <form action="{{url('add')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="d-flex mt-4">
        <label for="form-label">Name</label>
        <input type="text" name="name" id="name" class="form-control ms-2" placeholder="Name">
        </div>
        @error('name')
        <div class="text-danger">{{$message}}</div>
        @enderror
        

        <div class="d-flex mt-4">
        <label for="form-label">Age</label>
        <input type="number" name="age" id="age" class="form-control ms-2" placeholder="Age">
        </div>
        @error('age')
        <div class="text-danger">{{$message}}</div>
        @enderror

        <div class="d-flex mt-4">
        <label for="form-label">Place</label>
        <input type="text" name="place" id="place" class="form-control ms-2" placeholder="Place">
        </div>
         @error('place')
        <div class="text-danger">{{$message}}</div>
        @enderror

        <div class="d-flex mt-4">
        <label for="form-label">Image</label>
        <input type="file" name="img" id="img" class="form-control ms-2">
        </div>
        @error('img')
        <div class="text-danger">{{$message}}</div>
        @enderror

        <div class="d-flex mt-4 justify-content-center">
        <button class="btn btn-primary px-4">Submit</button>
        <a href="{{(url('/regview'))}}" class="text-success ms-3">Click</a>
        </div>
    </form>
    </div>
    </div>
    </div>
    </div>
</body>
</html>