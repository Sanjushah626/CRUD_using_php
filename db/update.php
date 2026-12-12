<form method="POST">
    <label for="Id">ID</label>
     <input type="number" name = "id"><br>
     <?php include 'form.php' ?>
</form>
<?php
include 'db.php';


 if(isset($_POST['submit'])){
    $id = $_POST['id'];
 $name = $_POST['name'];
 $role = $_POST['role'];
 $age = $_POST['age'];

 $sql = "update emp set emp_name='$name', emp_role = '$role' ,emp_age=$age where emp_id = $id ";
  $result = $conn->query($sql);
  if(!$result){
    echo "failed to update data";
  }else{
    echo "data updated sucessfully";
  }
 }

?>