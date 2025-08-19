<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="js3/jquery-3.6.1.min.js"></script>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
            </tr>
        </thead>
        <tbody id="tb">

        </tbody>
    </table>
</body>
</html>

<script>
    $(document).ready(function(){
        $.ajax({
            type:'get',
            url:'http://localhost/LARAVEL/larap/public/api/dat',
            success:function(data){
                $.each(data,function(key,value){
                    var data="<tr><td>"+value['id']+"</td><td>"+value['name']+"</td><td>"+value['age']+"</td><td><input type='submit' data-id='"+value['id']+"' value='delete' class='del'></td><td><a href='edit.php?id="+value['id']+"'>Edit</a></td></tr>";
                    $('#tb').append(data);

                    $('.del').click(function(){
                        var id=$(this).data('id');
                        console.log(id)
                        if(confirm("are you sure")){
                            $.ajax({
                                type:'delete',
                                url:'http://localhost/LARAVEL/larap/public/api/delete/'+id,
                            })
                        }
                    })
                })
            }
        })
    })
</script>