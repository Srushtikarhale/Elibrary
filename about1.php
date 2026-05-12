<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - E-Library</title>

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


.hero {
  text-align: center;
  padding: 70px 20px;
  background: linear-gradient(135deg, #a18cd1, #fbc2eb);
  color: white;
  border-radius: 0 0 40px 40px;
}

.hero h1 {
  font-size: 3rem;
  font-weight: bold;
}

.glass {
  background: #fff;
  border-radius: 15px;
  padding: 30px;
  margin-top: 30px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  transition: 0.3s;
}

.glass:hover {
  transform: translateY(-5px);
}


.feature-box {
  text-align: center;
  padding: 25px;
  border-radius: 15px;
  background: #fff;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
  transition: 0.3s;
}

.feature-box:hover {
  transform: translateY(-8px);
}


.team-card {
  text-align: center;
  padding: 20px;
  border-radius: 15px;
  background: #fff;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
  transition: 0.3s;
}

.team-card:hover {
  transform: scale(1.05);
}

.team-img {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  margin-bottom: 10px;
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


<div class="hero">
  <h1>About E-Library 📚</h1>
  <p>Your Digital Gateway to Knowledge & Learning</p>
</div>


<div class="container">
  <div class="glass">
    <h2>Who We Are</h2>
    <p>
      E-Library is a modern digital platform providing access to thousands of books, PDFs, and learning materials.
      We aim to make knowledge available anytime and anywhere for students and readers.
    </p>
  </div>

  <div class="glass">
    <h2>Our Mission</h2>
    <p>
      To make education and reading accessible to everyone using digital technology and innovation.
    </p>
  </div>
</div>


<div class="container mt-5">
  <h2 class="text-center mb-4">Key Features</h2>

  <div class="row g-4">

    <div class="col-md-4">
      <div class="feature-box">
        📖 <h5>Huge Book Collection</h5>
        <p>Thousands of books available across categories.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="feature-box">
        🔍 <h5>Smart Search</h5>
        <p>Find books instantly with search system.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="feature-box">
        📱 <h5>Any Device Access</h5>
        <p>Read anytime on mobile, tablet, or desktop.</p>
      </div>
    </div>

  </div>
</div>

<div class="container mt-5">
  <h2 class="text-center mb-4">Our Team</h2>

  <div class="row justify-content-center g-4">

    <div class="col-md-3">
      <div class="team-card">
    
        <h6>Developer</h6>
        <p>Full Stack</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="team-card">
        
        <h6>Designer</h6>
        <p>UI/UX</p>
      </div>
    </div>

  </div>
</div>


<div class="footer">
  <p>© 2026 E-Library | Designed with ❤️</p>
</div>

</body>
</html>