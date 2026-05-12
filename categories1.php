<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Categories - E-Library</title>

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
}

.navbar-brand, .nav-link {
  color: #fff !important;
  font-weight: 600;
}

.nav-link:hover {
  background: rgba(255,255,255,0.5);
  border-radius: 10px;
}


.filter-box {
  background: #fff;
  padding: 20px;
  border-radius: 15px;
  margin-top: 30px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
.book-card {
  background: #fff;
  border-radius: 15px;
  padding: 15px;
  margin-top: 20px;
  transition: 0.3s;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.book-card:hover {
  transform: translateY(-5px);
}

.book-card img {
  height: 200px;
  width: 100%;
  object-fit: cover;
  border-radius: 10px;
  transition: 0.3s;
}

.book-card:hover img {
  transform: scale(1.05);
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
  padding: 20px;
  text-align: center;
  color: #fff;
}

</style>
</head>

<body>


<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">📚 E-Library</a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="library.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="categories1.php">Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="contact1.php">Contact</a></li>
 <li class="nav-item"><a class="nav-link" onclick="alert('please login first!!!');" >Upload</a>
          </li>  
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


<div class="container filter-box text-center">
  <h3>Select Category</h3>
  <select class="form-select mt-3 w-50 mx-auto">
    <option>All</option>
    <option>Motivational</option>
    <option>Horror</option>
    <option>Comedy</option>
    <option>Technology</option>
  </select>
</div>


<div class="container mt-4">
  <div class="row">

    
    <div class="col-md-3">
      <div class="book-card text-center">
        <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f">
        <h6 class="mt-2">📘 The Power of Positive Thinking</h6>
        <p><strong>Author:</strong> Norman Vincent Peale</p>
        <button class="btn btn-custom w-100" onclick="showLoginAlert()">Read</button>
          
      </div>
    </div>

    
    <div class="col-md-3">
      <div class="book-card text-center">
        <img src="https://images.unsplash.com/photo-1524985069026-dd778a71c7b4">
        <h6 class="mt-2">👻 The Haunted House</h6>
        <p><strong>Author:</strong> Charles Dickens</p>
        <button class="btn btn-custom w-100" onclick="showLoginAlert()">Read</button>
      </div>
    </div>

    
    <div class="col-md-3">
      <div class="book-card text-center">
        <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba">
        <h6 class="mt-2">😂 Funny Stories Collection</h6>
        <p><strong>Author:</strong> Mark Twain</p>
        <button class="btn btn-custom w-100" onclick="showLoginAlert()">Read</button>
      </div>
    </div>


    <div class="col-md-3">
      <div class="book-card text-center">
        <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794">
        <h6 class="mt-2">💻 Learn Web Development</h6>
        <p><strong>Author:</strong> John Duckett</p>
        <button class="btn btn-custom w-100" onclick="showLoginAlert()">Read</button>
      </div>
    </div>

  </div>
</div>

<div class="footer">
  <p>© 2026 E-Library | All Rights Reserved</p>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function showLoginAlert() {
  Swal.fire({
    title: "Login Required 📚",
    text: "Please login first to read this book!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Go to Login",
    cancelButtonText: "Cancel"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "login1.php";
    }
  });
}
</script>
   
</body>
</html>