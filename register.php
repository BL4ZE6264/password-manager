<?php
include('db.php');

if (isset($_POST['register_btn'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Insert into your database table
    $query = "INSERT INTO user (name, email, password_hash) VALUES ('$username', '$email', '$password')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Account Created Successfully!'); window.location='login.html';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>