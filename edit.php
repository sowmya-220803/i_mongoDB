<?php
include '../config/db.php';

$id = $_GET['id'];
$user = $collection->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if(isset($_POST['update'])){
    $collection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($id)],
        ['$set' => [
            'name' => $_POST['name'],
            'email' => $_POST['email']
        ]]
    );
    header("Location: users.php");
}
?>

<h2>Edit User</h2>
<form method="post">
Name: <input name="name" value="<?php echo $user['name']; ?>"><br>
Email: <input name="email" value="<?php echo $user['email']; ?>"><br>
<button name="update">Update</button>
</form>