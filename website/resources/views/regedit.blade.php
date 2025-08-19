<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
</head>
<body>
    
    <div class="container">
        <div class="text-primary pt-3">
    <h1>Edit</h1>
    </div>
        <div class="col-md-6">
            
    <form action="{{url('regupdate',[$res->id])}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="d-flex mt-4">
        <label for="form-label">Name</label>
        <input type="text" name="name" id="name" class="form-control ms-2" placeholder="Name"  value="{{ $res->name }}">
        </div>
        
        

        <div class="d-flex mt-4">
        <label for="form-label">Age</label>
        <input type="number" name="age" id="age" class="form-control ms-2" placeholder="Age" value="{{ $res->age }}">
        </div>
        

        <div class="d-flex mt-4">
        <label for="form-label">Place</label>
        <input type="text" name="place" id="place" class="form-control ms-2" placeholder="Place" value="{{ $res->place }}">
        </div>
       
        <div class="d-flex mt-4">
        <label for="form-label">Image</label>
        <img src="{{ url('images/'.$res->image) }}" alt="" width="100">
        <input type="file" name="img" id="img" class="form-control ms-2">
        </div>
        

        <div class="d-flex mt-4 justify-content-center">
        <button class="btn btn-primary px-4">Submit</button>
        </div>
    </form>
    
    
    </div>
    </div>
</body>
</html>