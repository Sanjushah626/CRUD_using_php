<?php
include 'db.php';

$name = $_POST['name'];

$sql = "select * from emp where emp_name = '$name'";

$result= $conn->query($sql);

if($result->num_rows>0){
    echo "Name avaiable in database";
}else{
    echo "Name not availabel in databse";
}

?>