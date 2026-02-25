<?php
session_start();
include '../config/db.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(empty($email) || empty($password)){
        echo "Enter all fields";
    }
    else{
        $user = $collection->findOne([
            'email' => $email,
            'password' => $password
        ]);

        if($user){
            $_SESSION['user_id'] = (string)$user['_id'];
            $_SESSION['name'] = $user['name'];
            header("Location: dashboard.php");
        } else {
            echo "Invalid Email or Password";
        }
    }
}
?>

<h2>Login</h2>
<form method="post">
Email: <input name="email"><br>
Password: <input type="password" name="password"><br>
<button name="login">Login</button>
</form>