<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - E-Library</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>


body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(to right, #fdfbfb, #ebedee);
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
}

.nav-link:hover {
  background: rgba(255,255,255,0.4);
  border-radius: 10px;
  padding: 5px 10px;
}


.login-box {
  max-width: 400px;
  margin: 80px auto;
  background: #fff;
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  text-align: center;
}


.form-control {
  border-radius: 10px;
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
    <a class="navbar-brand">📚 E-Library</a>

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


<div class="login-box">

  <h3 class="mb-4">Login 🔐</h3>
<form action="logindb.php" method="POST">
  <input type="text" id="username" class="form-control mb-3"  name="username" placeholder="Username">
  <input type="password" id="password" class="form-control mb-3"      name="password" placeholder="Password">

  <button class="btn btn-custom w-100" name="login">Login</button>
</form>
</div>


<div class="footer">
  <p>© 2026 E-Library | Designed with ❤️</p>
</div>


<script>
function login() {
  let user = document.getElementById("username").value;
  let pass = document.getElementById("password").value;

  if (!user || !pass) {
    alert("Please fill all fields!");
    return;
  }

  alert("Login successful (demo mode)");
 window.location.href = "read.php";
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>