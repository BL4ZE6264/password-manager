<?php
include('db.php');
session_start();

if (isset($_POST['login_btn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE name='$username' AND password_hash='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
    } else {
        echo "<script>alert('Wrong credentials'); window.location='login.html';</script>";
    }
}
?>