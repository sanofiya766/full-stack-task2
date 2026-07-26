<?php
include("db.php");

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        table{
            border-collapse: collapse;
            width:80%;
            margin:auto;
        }
        th,td{
            border:1px solid black;
            padding:10px;
            text-align:center;
        }
        h2{
            text-align:center;
        }
        a{
            text-decoration:none;
            padding:5px 10px;
        }
    </style>
</head>
<body>

<h2>Manage Users</h2>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['address']; ?></td>

    <td>
        <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>

        <a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>

</tr>

<?php
}
?>

</table>

</body>
</html>