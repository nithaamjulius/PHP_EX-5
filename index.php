<?php
include "db.php";

if (isset($_REQUEST["submit"])) {

    $name = $_REQUEST["name"];
    $email = $_REQUEST["email"];
    $message = $_REQUEST["message"];

    echo "<h3>Submitted Data</h3>";
    echo "Name: $name <br>";
    echo "Email: $email <br>";
    echo "Message: $message <br><br>";

    $sql = "INSERT INTO users(name,email,message)
            VALUES('$name','$email','$message')";

    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Form</title>
</head>
<body>

<h2>User Form</h2>

<form method="post">

    Name:
    <input type="text" name="name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Message:
    <textarea name="message"></textarea><br><br>

    <input type="submit" name="submit" value="Submit">

</form>

<hr>

<h3>Server Information</h3>

Host Name:
<?php echo $_SERVER['SERVER_NAME']; ?>

<br>

PHP Version:
<?php echo phpversion(); ?>

<br>

Request Method:
<?php echo $_SERVER['REQUEST_METHOD']; ?>

<br><br>

<a href="display.php">View All Records</a>

</body>
</html>