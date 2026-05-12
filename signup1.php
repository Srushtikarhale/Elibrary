<?php
include "database.php";

if(isset($_POST['submit'])){

    $name = $_POST['fullName'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    
    $stmt = $con->prepare("INSERT INTO users
    (full_name,dob,gender,email,mobile,password,address)
    VALUES(?,?,?,?,?,?,?)");

    
    $stmt->bind_param(
        "sssssss",
        $name,
        $dob,
        $gender,
        $email,
        $mobile,
        $password,
        $address
    );
    

    
    if($stmt->execute()){

        echo "<script>
        alert('Signup Successful');
        window.location.href='login1.php';
        </script>";

    }else{

        echo "Error : " . $stmt->error;

    }

    $stmt->close();
}
?><html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>signUp - E-Library</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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

.navbar-brand {
  color: #fff !important;
  font-weight: bold;
}

.nav-link {
  color: #fff !important;
  font-weight: 500;
  margin-left: 10px;
}

.nav-link:hover {
  background: rgba(255,255,255,0.4);
  border-radius: 10px;
  padding: 5px 10px;
}
    .container{
  margin-top:50px;
}

.signup-box{
  max-width:500px;
  margin:auto;
  background:#fff;
  padding:30px;
  border-radius:15px;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
}


.btn-custom{
  background: linear-gradient(90deg, #667eea, #764ba2);
  color:white;
  font-size:18px;
  font-weight:bold;
  border:none;
  padding:12px;
  border-radius:10px;
  transition:0.3s;
}


.btn-custom:hover{
  background: linear-gradient(90deg, #764ba2, #667eea);
  transform:scale(1.03);
  color:white;
}


.footer {
  margin-top: 50px;
  background: linear-gradient(90deg, #a18cd1, #fbc2eb);
  padding: 25px;
  text-align: center;
  color: #fff;
}

</style>
</head>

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





<div class="container">

<div class="signup-box">

<h3 class="text-center mb-4">
Create Account ✨
</h3>

<form method="POST">



<input
type="text"
name="fullName"
id="fullName"
class="form-control mb-3"
placeholder="Full Name"
required>


<input
type="date"
name="dob"
id="dob"
class="form-control mb-3"
required>



<label>Gender</label>

<div class="mb-3">

<input type="radio" name="gender" value="female" required>
Female

<input type="radio" name="gender" value="male" class="ms-3">
Male

<input type="radio" name="gender" value="other" class="ms-3">
Other

    </div>

<input
type="email"
name="email"
id="email"
class="form-control mb-3"
placeholder="Email"
required>



<input
type="tel"
name="mobile"
id="mobile"
class="form-control mb-3"
maxlength="10"
placeholder="Mobile Number"
required>



<input
type="password"
name="password"
id="password"
class="form-control mb-3"
placeholder="Password"
required>



<textarea
name="address"
id="address"
class="form-control mb-3"
rows="3"
placeholder="Address"
required></textarea>



<button
type="submit"
name="submit"
class="btn btn-custom w-100">

Sign Up

</button>

</form>

</div>

</div>
    


<div class="footer">
© 2026 E-Library | Designed with ❤️
</div>

</body>
</html>