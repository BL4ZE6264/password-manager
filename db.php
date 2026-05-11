<?php
$conn = mysqli_connect("localhost", "root", "", "password_manager_db");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
?>