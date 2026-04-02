<?php
include 'Connect.php';
session_start();

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $_SESSION['email'] = $email;
        header("Location: Dashboard.html"); // Login success
    } else {
        echo "Invalid login!";
    }
}
?>