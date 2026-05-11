<?php
include('db.php');
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM vault_entries WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Error deleting: " . mysqli_error($conn);
    }
}
?>