<form method="POST">
    <label for="">Employee Id</label>
    <input type="number" name= "id">
    <input type="submit" name="submit">
</form>

<?php
include 'db.php';
if(isset($_POST['submit'])){
    $id = $_POST['id'];

    $sql = "delete from emp where emp_id = $id";

    $result = $conn->query($sql);
    if(!$result){
        echo "failed to delete data";
    }else{
        echo "data deleted sucessfully";
    }

}


?>