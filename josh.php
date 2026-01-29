<?php
include "connection.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Table Display</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #fafafa; }
    </style>
</head>
<body>

<h2 style="text-align:center;">User List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Contact</th>
        <th>Gender</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["Id"] . "</td>
                    <td>" . $row["Name"] . "</td>
                    <td>" . $row["Email"] . "</td>
                    <td>" . $row["Password"] . "</td>
                    <td>" . $row["Contact"] . "</td>
                    <td>" . $row["Gender"] . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>0 results found</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>