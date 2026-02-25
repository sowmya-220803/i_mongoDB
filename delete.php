<?php
include '../config/db.php';

$id = $_GET['id'];

$collection->deleteOne([
    '_id' => new MongoDB\BSON\ObjectId($id)
]);

header("Location: users.php");
?>