<?php
include "database.php";


if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $rating = $_POST['rating'];
    $message = $_POST['message'];

    
    $sql = "INSERT INTO feedback (name, email, phone, rating, message)
            VALUES (?, ?, ?, ?, ?)";

    
    $stmt = $con->prepare($sql);

    
    $stmt->bind_param(
        "sssis",
        $name,
        $email,
        $phone,
        $rating,
        $message
    );

    
    if($stmt->execute())
    {
        echo "<script>alert('Data Inserted Successfully');</script>";
    }
    else
    {
        echo "Insert Failed";
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - E-Library</title>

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
}

.nav-link:hover {
  background: rgba(255,255,255,0.4);
  border-radius: 10px;
  padding: 5px 10px;
}

.page-title {
  text-align: center;
  margin-top: 30px;
  font-size: 2.5rem;
  font-weight: bold;
}

.card-box {
  background: #fff;
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  transition: 0.3s;
}

.card-box:hover {
  transform: translateY(-5px);
}

.form-control {
  border-radius: 10px;
}

.rating label {
  font-size: 25px;
  color: #ccc;
  cursor: pointer;
}

.rating input {
  display: none;
}

.rating input:checked ~ label,
.rating label:hover,
.rating label:hover ~ label {
  color: gold;
}


.btn-custom {
  background: #ff6f91;
  color: #fff;
  border-radius: 25px;
  font-weight: bold;
}

.btn-custom:hover {
  background: #ff3d6d;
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


<div class="page-title">📩 Contact Us</div>


<div class="container mt-4">
  <div class="row g-4">

    
    <div class="col-md-5">
      <div class="card-box">
        <h4>📍 Get in Touch</h4>
        <hr>

        <p><strong>Address:</strong> Kinwat, Maharashtra, India</p>
        <p><strong>Phone:</strong> +91 98765 43210</p>
        <p><strong>Email:</strong> support@elibrary.com</p>
        <p><strong>Hours:</strong> Mon - Sat (9 AM - 6 PM)</p>

      </div>
    </div>

    
    <div class="col-md-7">
      <div class="card-box">

        <h4>💬 Send Feedback</h4>
        <hr>
<form method="POST">
        <input type="text" id="name" class="form-control mb-2" name="name" placeholder="Your Name">
        <input type="email" id="email" class="form-control mb-2" name="email" placeholder="Your Email">
        <input type="text" id="phone"  name="phone" class="form-control mb-2" placeholder="Phone Number">

        
        <div class="my-3">
          <label>Rate Us:</label><br>
          <div class="rating">
            <input type="radio" name="rating" id="star5"><label for="star5">★</label>
            <input type="radio" name="rating" id="star4"><label for="star4">★</label>
            <input type="radio" name="rating" id="star3"><label for="star3">★</label>
            <input type="radio" name="rating" id="star2"><label for="star2">★</label>
            <input type="radio" name="rating" id="star1"><label for="star1">★</label>
          </div>
        </div>

        <textarea id="message" name="message" class="form-control mb-2" rows="4" placeholder="Your Message"></textarea>

        <button class="btn btn-custom w-100" name="submit"onclick="submitFeedback()">Submit</button>

      
    </div>
      </div>
  </div>
</div>
    
    </form>
    </body>
<div class="footer">
  <p>© 2026 E-Library | Designed with ❤️</p>
</div>


<script>
function submitFeedback() {
  let name = document.getElementById("name").value;
  let email = document.getElementById("email").value;
  let phone = document.getElementById("phone").value;
  let message = document.getElementById("message").value;

  if (!name || !email || !phone || !message) {
    alert("Please fill all fields!");
    return;
  }

  alert("Thank you " + name + "! We received your feedback 💖");
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</html>