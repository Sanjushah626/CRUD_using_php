<?php

include "db.php";

$sql = "SELECT * FROM emp";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<tr>";

        echo "<td>" . $row['emp_id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['emp_name']) . "</td>";
        echo "<td>" . $row['emp_age'] . "</td>";

        echo "</tr>";

    }

} else {

    echo "<tr><td colspan='3'>No records found</td></tr>";

}

?>