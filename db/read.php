<table>
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Role</th>
        <th>age</th>
    </tr>
<?php
include 'db.php';

$sql = "select * from emp";

$result = $conn->query($sql);

while($row=$result->fetch_assoc()){
?>
<tr> 
    <td><?php echo $row['emp_id']?></td>
    <td><?php echo $row['emp_name'] ?></td> 
    <td><?php echo $row['emp_role']?> </td> 
    <td><?php echo $row['emp_age']?></td> 
</tr>
 

<?php } ?>
</table>