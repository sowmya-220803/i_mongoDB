<?php
include '../config/db.php';
session_start();

$users = $collection->find();
?>

<h2>User List</h2>

<table border="1">
<tr>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php foreach($users as $user){ ?>
<tr>
<td><?php echo $user['name']; ?></td>
<td><?php echo $user['email']; ?></td>
<td>
<a href="edit.php?id=<?php echo $user['_id']; ?>">Edit</a>
<a href="delete.php?id=<?php echo $user['_id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php">Back</a>