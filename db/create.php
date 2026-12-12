


<?php
include 'db.php';
include 'form.php';

if(isset($_POST['submit'])){
    $name= $_POST['name'];
    $role = $_POST['role'];
    $age = $_POST['age'];
 
    $sql = "insert into emp(emp_name,emp_role,emp_age) value ('$name','$role',$age)";

    $result = $conn->query($sql);

    if(!$result){
        echo "failed to insert data in datbase sorry";
    }else{
        echo "data stored in datbase sucessfully";
    }

}

?>