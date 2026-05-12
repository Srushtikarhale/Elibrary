<?php
include "database.php";

if(isset($_POST['upload'])) {

    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];

    
    $img_name = $_FILES['cover_image']['name'];
    $img_tmp = $_FILES['cover_image']['tmp_name'];
    $img_path = "uploads/images/" . $img_name;

    move_uploaded_file($img_tmp, $img_path);

    
    $pdf_name = $_FILES['pdf_file']['name'];
    $pdf_tmp = $_FILES['pdf_file']['tmp_name'];
    $pdf_path = "uploads/pdfs/" . $pdf_name;

    move_uploaded_file($pdf_tmp, $pdf_path);

    
    $sql = "INSERT INTO books(book_name,author_name,cover_image,pdf_file)
            VALUES('$book_name','$author_name','$img_path','$pdf_path')";

    if(mysqli_query($con,$sql)){
        echo "<script>alert('Book Uploaded Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:#f5f5f5;
}
.card{
  max-width:500px;
  margin:auto;
  margin-top:50px;
  padding:20px;
  border-radius:15px;
}
</style>
</head>

<body>

<div class="container">

<div class="card">

<h3 class="text-center">Upload Book 📚</h3>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="book_name" class="form-control mb-2" placeholder="Book Name" required>

<input type="text" name="author_name" class="form-control mb-2" placeholder="Author Name" required>

<label>Cover Image</label>
<input type="file" name="cover_image" class="form-control mb-2" accept="image/*" required>

<label>PDF File</label>
<input type="file" name="pdf_file" class="form-control mb-2" accept="application/pdf" required>

<button type="submit" name="upload" class="btn btn-primary w-100">Upload Book</button>

</form>

</div>

</div>

</body>
</html>