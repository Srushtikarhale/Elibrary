<?php
include('database.php');

$id = $_POST['id'];
$name = $_POST['name'];
$author = $_POST['author'];

// Get old data
$result = $conn->query("SELECT * FROM books WHERE id=$id");
$row = $result->fetch_assoc();

$image = $row['image'];
$pdf = $row['pdf'];

// Image update
if (!empty($_FILES['image']['name'])) {
    unlink("uploads/images/" . $image);
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/images/" . $image);
}

// PDF update
if (!empty($_FILES['pdf']['name'])) {
    unlink("uploads/pdfs/" . $pdf);
    $pdf = $_FILES['pdf']['name'];
    move_uploaded_file($_FILES['pdf']['tmp_name'], "uploads/pdfs/" . $pdf);
}

// Update query
$sql = "UPDATE books SET 
        name='$name', 
        author='$author', 
        image='$image', 
        pdf='$pdf' 
        WHERE id=$id";

$conn->query($sql);

header("Location: fetchtable.php");
?>