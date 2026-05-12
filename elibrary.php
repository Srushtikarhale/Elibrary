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

/* NAVBAR */
.navbar {
  height: 80px;
  background: linear-gradient(90deg, #ff9a9e, #fad0c4);
}

.navbar-brand, .nav-link {
  color: #fff !important;
}

/* MARQUEE */
.marquee-container {
  background: linear-gradient(90deg, #ffecd2, #fcb69f);
  padding: 10px;
  font-weight: bold;
}

/* CAROUSEL */
.carousel-item {
  height: 75vh;
}
.carousel-item img {
  height: 100%;
  object-fit: cover;
  filter: brightness(70%);
}

/* SECTIONS */
.section {
  background: #fff;
  padding: 40px;
  border-radius: 20px;
  margin-top: 50px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

/* 🔥 ABOUT SECTION (NEW DESIGN) */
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

/* BOOK CARDS */
.book-card {
  border-radius: 15px;
  transition: 0.4s;
}
.book-card:hover {
  transform: translateY(-8px);
}

/* BUTTON */
.btn-custom {
  background: linear-gradient(45deg, #ff6f91, #ff3d6d);
  color: #fff;
  border-radius: 25px;
}
.btn-custom:hover {
  transform: scale(1.05);
}

/* FOOTER */
.footer {
  margin-top: 50px;
  background: linear-gradient(90deg, #a18cd1, #fbc2eb);
  padding: 20px;
  text-align: center;
  color: #fff;
}

/* DARK MODE */
.dark-mode {
  background: #121212;
  color: white;
}
.dark-mode .section {
  background: #2a2a2a;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">📚 E-Library</a>

    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">☰</button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>

      <button class="btn btn-dark ms-3" onclick="toggleDarkMode()">🌙</button>
    </div>
  </div>
</nav>

<!-- MARQUEE -->
<div class="marquee-container">
  <marquee>🎉 Free Books | 🔥 Discounts | 🚀 New Arrivals Weekly</marquee>
</div>

<!-- CAROUSEL -->
<div id="librarySlider" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794">
      <div class="carousel-caption">
        <h1>Welcome to E-Library</h1>
        <p>Read anytime, anywhere 📖</p>
      </div>
    </div>
  </div>
</div>

<!-- 🔥 ABOUT SECTION WITH IMAGE -->
<div class="container section about-section">
  <div class="row align-items-center">

    <!-- IMAGE -->
    <div class="col-md-6 mb-4">
      <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c" class="img-fluid about-img">
    </div>

    <!-- TEXT -->
    <div class="col-md-6 about-text">
      <h2>📚 What is E-Library?</h2>
      <p>
        E-Library is a digital platform where users can explore, read, and download books online anytime, anywhere.
        It offers categories like education, horror, comedy, and motivation.
      </p>

      <p>
        This platform helps students and readers access knowledge easily with a simple and modern interface.
      </p>

      <button class="btn btn-custom" onclick="readAlert()">Start Reading</button>
    </div>

  </div>
</div>

<!-- BOOKS -->
<div class="container section">
  <h2 class="text-center mb-4">Featured Books</h2>

  <div class="row">

    <div class="col-md-4">
      <div class="card book-card">
        <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f">
        <div class="card-body text-center">
          <h5>Motivational Book</h5>
          <button class="btn btn-custom" onclick="readAlert()">Read</button>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card book-card">
        <img src="https://images.unsplash.com/photo-1524985069026-dd778a71c7b4">
        <div class="card-body text-center">
          <h5>Horror Story</h5>
          <button class="btn btn-custom" onclick="readAlert()">Read</button>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card book-card">
        <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba">
        <div class="card-body text-center">
          <h5>Comedy Tales</h5>
          <button class="btn btn-custom" onclick="readAlert()">Read</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- FOOTER -->
<div class="footer">
  <p>© 2026 E-Library</p>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function readAlert() {
  alert("Please login/signup to read 📚");
}

function toggleDarkMode() {
  document.body.classList.toggle("dark-mode");
}
</script>

</body>
</html>