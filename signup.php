<?php
include '../config/db.php';

if(isset($_POST['signup'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation
    if(empty($name) || empty($email) || empty($password)){
        echo "All fields are required";
    }
    elseif(strlen($password) < 6){
        echo "Password must be at least 6 characters";
    }
    else{
        // Duplicate check
        $existing = $collection->findOne(['email' => $email]);

        if($existing){
            echo "Email already exists";
        }
        else{
            $collection->insertOne([
                'name' => $name,
                'email' => $email,
                'password' => $password
            ]);
            echo "Signup successful";
        }
    }
}
?>

<h2>Signup</h2>
<form method="post">
Name: <input name="name"><br>
Email: <input name="email"><br>
Password: <input type="password" name="password"><br>
<button name="signup">Signup</button>
</form>