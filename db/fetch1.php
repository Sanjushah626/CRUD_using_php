<?php
include 'db.php';
$id = $_POST['id'];

$sql = "select * from emp where emp_id = $id";

$result = $conn->query($sql);

if($result->num_rows>0){
   $row= $result->fetch_assoc();
    echo "Result is stored <br>";
    echo $row['emp_name']."<br>";
    echo $row['emp_age']." <br>";
    echo $row['emp_role'] ."<br>";
      }else{
       echo "Failed to find the result";
}






?>