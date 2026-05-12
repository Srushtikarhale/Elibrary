<?php
include "database.php";

if(isset($_POST['upload'])) {

    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];

    
    $img_name = $_FILES['cover_image']['name'];
    $img_tmp = $_FILES['cover_image']['tmp_name'];
    $img_path = "images/" . $img_name;

    move_uploaded_file($img_tmp, $img_path);

    
    $pdf_name = $_FILES['pdf_file']['name'];
    $pdf_tmp = $_FILES['pdf_file']['tmp_name'];
    $pdf_path = "pdfs/" . $pdf_name;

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
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Book - BookMaster</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(to right, #fdfbfb, #ebedee);
}


.navbar {
  background: linear-gradient(90deg, #ff9a9e, #fad0c4);
}

.navbar-brand, .nav-link {
  color: #fff !important;
  font-weight: 600;
}

.upload-box {
  background: #fff;
  padding: 30px;
  border-radius: 15px;
  margin-top: 40px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}


.btn-custom {
  background: #ff6f91;
  color: #fff;
  border-radius: 20px;
}

.btn-custom:hover {
  background: #ff3d6d;
}


.footer {
  margin-top: 50px;
  background: linear-gradient(90deg, #a18cd1, #fbc2eb);
  text-align: center;
  color: #fff;
  padding: 20px;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand">📚 BookMaster</a>

    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="categories1.php">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="about1.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="signup1.php">Sign Up</a></li>
        <li class="nav-item"><a class="nav-link" href="feedback.php">contact us</a></li>

        <li class="nav-item"><a class="nav-link" href="login1.php">Login</a></li>

      
        
 <li class="nav-item"><a class="nav-link" href="fetchdata.php">userdata</a></li>
        
      <li class="nav-item"><button class="btn btn-light ms-3" onclick="readAlert() ">Logout</button></li>
    </ul>
      <form class="d-flex ms-3">
        <input class="form-control me-2" type="search" placeholder="Search books...">
        <button class="btn btn-light">Search</button>
      </form>

  </div>
</nav>


<div class="container">
  <div class="upload-box">

    <h3 class="text-center">Upload Book 📤</h3>
     <form action="" method="POST" enctype="multipart/form-data">
  <input type="text" name="book_name" class="form-control mb-2" placeholder="Book Name" required>

<input type="text" name="author_name" class="form-control mb-2" placeholder="Author Name" required>
         
  <label>Cover Image</label>
<input type="file" name="cover_image" class="form-control mb-2" accept="image/*" required>

<label>PDF File</label>
<input type="file" name="pdf_file" class="form-control mb-2" accept="application/pdf" required>

    <button class="btn btn-custom w-100 mt-4" name="upload">Upload Book</button>
</form>
  </div>
</div>



<script>
function uploadBook() {
  let name = document.getElementById("bookName").value;
  let author = document.getElementById("authorName").value;
  let img = document.getElementById("coverImg").files[0];
  let pdf = document.getElementById("pdfFile").files[0];

  if (!name || !author || !img || !pdf) {
    alert("Please fill all fields");
    return;
  }

  if (pdf.type !== "application/pdf") {
    alert("Only PDF allowed!");
    return;
  }

  let reader = new FileReader();

  reader.onload = function(e) {

    let book = {
      name: name,
      author: author,
      img: URL.createObjectURL(img),
      pdf: e.target.result
    };

    let books = JSON.parse(localStorage.getItem("books")) || [];
    books.push(book);
    localStorage.setItem("books", JSON.stringify(books));

    alert("Book Uploaded Successfully!");
    window.location.href = "read.php";
  };

  reader.readAsDataURL(pdf);
}
</script>
 <script>
function readAlert() {
  alert("ARE YOU SURE TO LOGOUT!!!");
}
    </script>

</body>
</html>




<?php
include('database.php');

?>



<!DOCTYPE html>
<html>
<head>
<title>Books List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<h2 class="text-center mb-4">📚 Uploaded Books</h2>

<table class="table table-bordered text-center">
<thead class="table-dark">
<tr>
  <th>ID</th>
  <th>Book Name</th>
  <th>Author</th>
  <th>Image</th>
  <th>PDF</th>
  <th>Action</th>
</tr>
</thead>

<tbody>

<?php
$sql = "SELECT * FROM books ORDER BY id DESC";
  $result = mysqli_query($con,$sql);
    
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['book_name']."</td>
            <td>".$row['author_name']."</td>
            <td><img src='".$row['cover_image']."' width='80'></td>
            <td><a href='".$row['pdf_file']."' target='_blank'>View PDF</a></td>
            <td>
                <a href='edit.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
                <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm'
                   onclick='return confirm(\"Are you sure?\")'>Delete</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No books found</td></tr>";
}
?>

</tbody>
</table>

</div>

</body>

    <div class="footer">
  <p>© 2026 BookMaster | All Rights Reserved</p>
</div>

</html>