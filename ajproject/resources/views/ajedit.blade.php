<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('bootstrap-5.0.2-dist/css/bootstrap.min.css')}}">
    <script src="{{asset('js3/jquery-3.6.1.min.js')}}"></script>
</head>
<body>
    <div class="p-5">
    <div>
        <h1>Edit</h1>
    </div>

    
    <div class="col-md-6">
        <form action="" method="post">
            @csrf

            <div class="d-flex mt-4">
            <label for="form-label">Name</label>
            <input type="text" name="name" id="name" value="{{$res->name}}" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Age</label>
            <input type="number" name="age" id="age" value="{{$res->age}}" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
            <label for="form-label">Place</label>
            <input type="text" name="place" id="place" value="{{$res->place}}" class="form-control ms-2">
            </div>

            <div class="d-flex mt-4">
                <button type="button" class="btn btn-primary" id="sub">Submit</button>
            </div>

        </form>
    </div>
    </div>
</body>
</html>


<script>
    $(document).ready(function(){
        let userId="{{$res->id}}"

        $('#sub').click(function(){
            var n=$('#name').val();
            var a=$('#age').val();
            var p=$('#place').val();

            $.ajax({
                type:'POST',
                url:'{{url("ins")}}/'+userId,
                data: {
                    name: n,
                    age: a,
                    place: p,
                    _token: '{{csrf_token()}}'
                },
                success: function(data){
                    alert("Edit Successfull")
                    window.location.href="{{url('ajview')}}"
                },
                error: function(data) {
                alert("Failed")
            }
            })
        })
    })
</script>