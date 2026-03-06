<?php
include 'config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO userS (username,email,password) VALUES (:username,:email,:password)");
    $stmt->bindParam(':username',$username);
    $stmt->bindParam(':email',$email);
    $stmt->bindParam(':password',$password);

    if($stmt->execute()){
        header('Location: login.php');
        exit();
    } else {
        echo "Registration failed!";
    }
}
?>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required /><br/>
    <input type="email" name="email" placeholder="Email" required /><br/>
    <input type="password" name="password" placeholder="Password" required /><br/>
    <button type="submit">Register</button>
</form>