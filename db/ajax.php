<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script src="jquery-4.1.0.min.js"></script>
    <?php 
    include 'create.php';
    ?>

    <div id="result"></div>
    
    <script>
        $(document).ready(function(){
            $('#submit').click(function(){
                let name = $('#name').val();
                let age = $('#age').val();
                let role = $('#role').val();

                $.ajax({
                    url: "create.php",
                    type: "POST",
                    data:{
                        name: name,
                        age: age,
                        role: role
                    },
                    success: function(response){
                        $('#result').html(response);
                    }
                });

            });
           

        });
    </script>
</body>
   
</html>