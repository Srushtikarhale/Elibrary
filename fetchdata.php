<?php


include "database.php";


if(!$con){

    die("Database Not Connected");

}



$sql = "SELECT * FROM users";


$result = mysqli_query($con,$sql);

if(mysqli_num_rows($result) > 0){

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Library</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale-1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.bootstrap5.css">
    <title> DataTable</title>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7waiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  
    </head>


<style>


body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(to right, #fdfbfb, #ebedee);
  color: #333;
}


.navbar {
  height: 80px;
  background: linear-gradient(90deg, #ff9a9e, #fad0c4);
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.navbar {
  height: 80px;
  background: linear-gradient(90deg, #ff9a9e, #fad0c4);
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.navbar-brand {
  color: #fff !important;
  font-weight: bold;
}

.nav-link {
  color: #fff !important;
  font-weight: 500;
}

.nav-link:hover {
  background: rgba(255,255,255,0.4);
  border-radius: 10px;
  padding: 5px 10px;
}



.footer {
  margin-top: 50px;
  background: linear-gradient(90deg, #a18cd1, #fbc2eb);
  padding: 25px;
  text-align: center;
  color: #fff;
}

</style>


<body>


<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">📚 E-Library</a>

    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">☰</button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="library.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="categories1.php">Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="contact1.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="about1.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="signup1.php">Sign Up</a></li>
        <li class="nav-item"><a class="nav-link" href="login1.php">Login</a></li>
      </ul>
        
         <form class="d-flex ms-3">
        <input class="form-control me-2" type="search" placeholder="Search books...">
        <button class="btn btn-light">Search</button>
      </form>

    </div>
  </div>
</nav>

    
    
    
    
    <div class="container mt-3">
        <div class="card">
            <div class="card-header bg-primary">
            users record
            </div>
            <div class="card-body">
    <div class="table">
        <div class="table-responsive">
    <table  id="example" class="table table-bordered table-striped table-hover">
    <thead>
     
    
    

<tr>

<th>ID</th>
<th>Full Name</th>
<th>DOB</th>
<th>Gender</th>
<th>Email</th>
<th>Mobile</th>
    <th>password</th>
<th>Address</th>

</tr>
        </thead>

<?php

while($row = mysqli_fetch_assoc($result)){

?><tbody>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['full_name']; ?>
</td>

<td>
<?php echo $row['dob']; ?>
</td>

<td>
<?php echo $row['gender']; ?>
</td>

<td>
<?php echo $row['email']; ?>
</td>

<td>
<?php echo $row['mobile']; ?>
</td>
<td>
<?php echo $row['password']; ?>
</td>

<td>
<?php echo $row['address']; ?>
</td>

</tr></tbody>

<?php
}
}
?>

</table>
            

    </div>
     </div>
    </div>
    </div>
            </div>
        
    
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>
           <script src="https://cdn.datatables.net/2.3.7/js/dataTables.bootstrap5.js"></script>
    <script>
    $(document).ready(function(){
        $('#example').DataTable();
    });
    
    </script>
       
</body>
    <div class="footer">
  <p>© 2026 E-Library | Designed with ❤️</p>
</div>

    
</html>