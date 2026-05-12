  <?php include('database.php'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetch Feedback Data</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f4f4;
            font-family: Arial;
        }

        .container {
            margin-top: 50px;
        }

        .card {
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
        }

        table {
            background: white;
        }

        .navbar {
            height: 80px;
            background: linear-gradient(90deg, #ff9a9e, #fad0c4);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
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
            background: rgba(255, 255, 255, 0.4);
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
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">📚 E-Library</a>

            <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
                ☰
            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="library.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="categories1.php">Categories</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="contact1.php">Contact</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="about1.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="signup1.php">Sign Up</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="login1.php">Login</a>
                    </li>
                </ul>

                
                <form class="d-flex ms-3">
                    <input class="form-control me-2" type="search" placeholder="Search books...">
                    <button class="btn btn-light">Search</button>
                </form>

            </div>
        </div>
    </nav>

    
    <div class="container">

        <div class="card">

            <h2 class="text-center mb-4">📋 Feedback Records</h2>

            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Rating</th>
                        <th>Message</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $query = "SELECT * FROM feedback ORDER BY id DESC";
                    $result = mysqli_query($con, $query);

                    if ($result && mysqli_num_rows($result) > 0) {

                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>

                                <td><?php echo htmlspecialchars($row['name']); ?></td>

                                <td><?php echo htmlspecialchars($row['email']); ?></td>

                                <td><?php echo htmlspecialchars($row['phone']); ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['rating']); ?> ⭐
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['message']); ?>
                                </td>
                            </tr>

                    <?php
                        }
                    } else {
                        echo "
                        <tr>
                            <td colspan='6' class='text-center text-danger'>
                                No Feedback Records Found
                            </td>
                        </tr>";
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </div>

    
    <div class="footer">
        <p>© 2026 E-Library | Designed with ❤️</p>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php
mysqli_close($con);
?>