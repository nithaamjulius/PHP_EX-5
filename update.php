<?php
include "db.php";

$id = $_GET["id"];

if(isset($_POST["update"])){

$email = $_POST["email"];

$conn->query("UPDATE users SET email='$email' WHERE id=$id");

header("Location: display.php");

}

$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>

<form method="post">

New Email:

<input type="email"
name="email"
value="<?php echo $user['email']; ?>">

<input type="submit"
name="update"
value="Update">

</form>