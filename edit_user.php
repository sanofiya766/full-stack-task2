<?php
include("db.php");

$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update = "UPDATE users SET
               name='$name',
               email='$email',
               phone='$phone',
               address='$address'
               WHERE id=$id";

    if(mysqli_query($conn, $update))
    {
        header("Location: manage_users.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">

    Name:<br>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

    Email:<br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

    Phone:<br>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br><br>

    Address:<br>
    <textarea name="address" required><?php echo $row['address']; ?></textarea><br><br>

    <input type="submit" name="update" value="Update">

</form>

</body>
</html>