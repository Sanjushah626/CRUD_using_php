<!DOCTYPE html>
<html>
<head>
    <title>Fetch Employee</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

<h2>Employee Records</h2>

<button id="display">Display Employees</button>

<div id="result"></div>

<script>

$(document).ready(function(){

    $("#display").click(function(){

        $.ajax({

            url: "read.php",

            type: "POST",

            success: function(response){

                $("#result").html(response);

            }

        });

    });

});

</script>

</body>
</html>