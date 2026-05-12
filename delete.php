<?php
include('database.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $result = $con->query("SELECT * FROM books WHERE id=$id");
    $row = $result->fetch_assoc();

    unlink("uploads/images/" . $row['image']);
    unlink("uploads/pdfs/" . $row['pdf']);

    $con->query("DELETE FROM books WHERE id=$id");

    header("Location: read.php");
}
?>