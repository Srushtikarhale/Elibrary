<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Library</title>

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
  font-size: 1.5rem;
  font-weight: bold;
}

.nav-link {
  color: #fff !important;
  font-weight: 500;
  margin-left: 10px;
  transition: 0.3s;
}

.nav-link:hover {
  color: #333 !important;
  background: rgba(255,255,255,0.6);
  padding: 5px 10px;
  border-radius: 10px;
}


form input {
  border-radius: 20px;
}

form button {
  border-radius: 20px;
}

    
.marquee-container {
  background: linear-gradient(90deg, #ffecd2, #fcb69f);
  padding: 10px;
  font-weight: bold;
  color: #333;
  font-size: 1rem;
  border-bottom: 2px solid #fff;
}

.marquee-container marquee {
  letter-spacing: 1px;
}

.carousel-item {
  height: 75vh;
}

.carousel-item img {
  height: 100%;
  object-fit: cover;
  filter: brightness(70%);
}

.carousel-caption h1 {
  font-size: 3rem;
  font-weight: bold;
  color: #ff6f91;
}
    
    
.about-section {
  background: linear-gradient(135deg, #ffe0ec, #e0f7fa);
}

.about-img {
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  transition: 0.4s;
}

.about-img:hover {  
  transform: scale(1.05);
}

.about-text h2 {
  color: #ff3d6d;
  font-weight: bold;
}

.about-text p {
  font-size: 1.1rem;
  line-height: 1.7;
}

.section {
  background: #ffffff;
  padding: 40px;
  border-radius: 20px;
  margin-top: 50px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.book-card {
  border-radius: 15px;
  overflow: hidden;
  transition: 0.4s;
  background: #fff;
}

.book-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.book-card img {
  height: 250px;
  object-fit: cover;
}

.btn-custom {
  background: #ff6f91;
  color: #fff;
  font-weight: bold;
  border-radius: 25px;
}

.btn-custom:hover {
  background: #ff3d6d;
}


.footer {
  margin-top: 50px;
  background: linear-gradient(90deg, #a18cd1, #fbc2eb);
  padding: 20px;
  text-align: center;
  color: #fff;
}

.footer p {
  transition: 0.3s;
}

.footer p:hover {
  letter-spacing: 2px;
  transform: scale(1.05);
}

.dark-mode {
  background: #121212;
  color: #fff;
}

.dark-mode .navbar {
  background: #222;
}

.dark-mode .footer {
  background: #333;
}

.dark-mode .section {
  background: #2a2a2a;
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

      
      <button class="btn btn-dark ms-3" onclick="toggleDarkMode()">🌙</button>

    </div>
  </div>
</nav>
    
    

<div class="marquee-container">
  <marquee behavior="scroll" direction="left">
    🎉 Special Offer: Get Free Access to Premium Books! 📚 | 
    🔥 50% Discount on Membership | 
    🚀 New Arrivals Added Weekly | 
    ❤️ Join Now & Start Reading!
  </marquee>
</div>


<div id="librarySlider" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794" class="d-block w-100">
      <div class="carousel-caption">
        <h1>Welcome to E-Library</h1>
        <p>Read books anytime, anywhere 📖</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f" class="d-block w-100">
      <div class="carousel-caption">
        <h1>Thousands of Books</h1>
        <p>Explore categories</p>
      </div>
    </div>

  </div>
</div>

<div class="container section about-section">
  <div class="row align-items-center">

    
    <div class="col-md-6 mb-4">
      <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c" class="img-fluid about-img">
    </div>

    
    
    
    <div class="col-md-6 about-text">
  <h2>📚 What is E-Library?</h2>
  <p style="font-size: 1.1rem; line-height: 1.8;">
    E-Library is a modern digital platform where users can explore, read, and download books online anytime, anywhere. 
    It offers a wide range of categories including motivational, horror, comedy, education, and more. 
    Our goal is to make reading simple, affordable, and accessible to everyone.
    <br><br>
    Whether you are a student, a casual reader, or a book lover, E-Library provides a seamless reading experience 
    with thousands of books at your fingertips.
  </p>

  <button class="btn btn-custom mt-3" onclick="readAlert()">Start Reading</button>
</div>
    </div>
    </div>
    
<div class="container section">
  <h2 class="text-center mb-4">Featured Books</h2>

  <div class="row">

    <div class="col-md-4">
      <div class="card book-card">
        <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f">
        <div class="card-body text-center">
          <h5>Motivational Book</h5>
          <p>⭐⭐⭐⭐☆</p>
          <button class="btn btn-custom w-100" onclick="readAlert()">Read More</button>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card book-card">
        <img src="https://images.unsplash.com/photo-1524985069026-dd778a71c7b4">
        <div class="card-body text-center">
          <h5>Horror Story</h5>
          <p>⭐⭐⭐⭐⭐</p>
          <button class="btn btn-custom w-100" onclick="readAlert()">Read More</button>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card book-card">
        <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba">
        <div class="card-body text-center">
          <h5>Comedy Tales</h5>
          <p>⭐⭐⭐☆☆</p>
          <button class="btn btn-custom w-100" onclick="readAlert()">Read More</button>
        </div>
      </div>
    </div>

  </div>
</div>


      
      
<div class="footer">
  <p>© 2026 E-Library | Designed with ❤️</p>
</div>


<script>
function readAlert() {
  alert("Please login/signup to read 📚");
}

function toggleDarkMode() {
  document.body.classList.toggle("dark-mode");
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>