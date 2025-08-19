<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <script src="{{asset('js3/jquery-3.6.1.min.js')}}"></script>
</head>
<body>
     <div class="text-dark text-center">
    <h1>List Of Users</h1>
     </div>

    <div class="row justify-content-center">
    <div class="col-md-6">
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Place</th>
            </tr>
        </thead>
        <tbody id="tb">
            
        </tbody>
    </table>
    </div>
    </div>
</body>
</html>

<script>
    $(document).ready(function(){
        $.ajax({
            type:'GET',
            url:'{{url("ajj")}}',
            success:function(data){
                console.log(data)

                $.each(data,function(key,value){
                var data1="<tr><td>"+value['id']+"</td><td>"+value['name']+"</td><td>"+value['age']+"</td><td>"+value['place']+"</td>  <td><a href='{{url('edt')}}/"+value['id']+"' ' class='btn btn-success'>Edit</a></td> <td><a href='{{url('del')}}/"+value['id']+"' ' class='btn btn-danger'>Delete</a></td></tr>";
                $("#tb").append(data1);
            })
            },
            error:function(data){
                alert("Failed")
            }
        })
    })
</script>