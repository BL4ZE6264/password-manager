<?php
include('db.php');
session_start();

if (isset($_POST['add_btn'])) {
    $site = $_POST['site_name'];
    $url = $_POST['site_url'];
    $pass = $_POST['password'];

    // For now, we're saving in plain text to test. 
    // In the next step, we'll add encryption!
    $query = "INSERT INTO vault_entries (site_name, site_url, encrypted_password) 
              VALUES ('$site', '$url', '$pass')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>