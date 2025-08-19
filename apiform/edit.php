<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="js3/jquery-3.6.1.min.js"></script>
</head>
<body>
    <form action="">
        Name: <input type="text" name="name" id="name">
        <br><br>
        Age: <input type="number" name="age" id="age">
        <br><br>
        <input type="submit" value="submit" id="sub">
    </form>
</body>
</html>

<script>
    $(document).ready(function(){
        var qp=new URLSearchParams(window.location.search);
        var id=qp.get('id');
        console.log(id);

        $.ajax({
            type:'get',
            url:'http://localhost/LARAVEL/larap/public/api/get/'+id,

            success:function(data){
                // $.each(data,function(key,value){
                    $('#name').val(data['name']);
                    $('#age').val(data['age']);
                // })
            },
            error:function(data){

            }
        })

        $('#sub').click(function(e){
            e.preventDefault();

            var n=$('#name').val();
            var a=$('#age').val();
         
            $.ajax({
                type:'post',
                url:'http://localhost/LARAVEL/larap/public/api/edit/'+id,
                data:{
                    name:n,
                    age:a,
                },
                success:function(data){
                    console.log(data)
                    alert("successfull");
                    window.location.href="view.php";
                },
                error:function(data){
                    alert(data);
                }
            })
        })
    })
</script>