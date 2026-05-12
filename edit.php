<?php
include('database.php');

$id = $_GET['id'];
$result = $con->query("SELECT * FROM books WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<h2>Edit Book</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="name" class="form-control mt-3"
value="<?php echo $row['book_name']; ?>" required>

<input type="text" name="author" class="form-control mt-3"
value="<?php echo $row['author_name']; ?>" required>

<p class="mt-3">Current Image:</p>
<img src="uploads/images/<?php echo $row['cover_image']; ?>" width="100">

<input type="file" name="image" class="form-control mt-2">

<p class="mt-3">Current PDF:</p>
<a href="uploads/pdfs/<?php echo $row['pdf_file']; ?>" target="_blank">View PDF</a>

<input type="file" name="pdf" class="form-control mt-2">

<button class="btn btn-success mt-4">Update Book</button>

</form>

</div>

</body>
</html>