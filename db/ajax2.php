<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script src="jquery-4.1.0.min.js"></script>

    <input type="text" id="name">
    <br>
    <button id="submit">click here</button>
    
    <div id="result"></div>

    <script>
        $(document).ready(function(){
        $('#submit').click(function(){
        let name = $('#name').val();
    $.ajax({
    url: 'check.php',
    type: 'POST',
    data: {
        name: name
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