<?php
include "db.php";

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Users</title>
</head>

<body>

<h2>All Users</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Message</th>
    <th>Actions</th>
</tr>

<?php

while($row = $result->fetch_assoc()){

echo "<tr>";

echo "<td>".$row["id"]."</td>";
echo "<td>".$row["name"]."</td>";
echo "<td>".$row["email"]."</td>";
echo "<td>".$row["message"]."</td>";

echo "<td>

<a href='update.php?id=".$row["id"]."'>Edit</a>

|

<a href='delete.php?id=".$row["id"]."'>Delete</a>

</td>";

echo "</tr>";

}

?>

</table>

<br>

<a href="index.php">Back</a>

</body>
</html>