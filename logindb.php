<?php
session_start();
include('database.php');

if (isset($_POST['login'])) {
    echo "hello";
    $username = $_POST['username'];
    $password = $_POST['password']; 

  
    $query = "SELECT * FROM users WHERE mobile = '$username' AND password = '$password' ";
    $result = mysqli_query($con,$query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_role'] = $row['role'];
         $_SESSION['mobile'] = $row['mobile'];
        
        
        if($row['role'] == "Admin") {
        header("Location: upload1.php");
        } else {
         header("Location: read.php");

        }
    }
else {
         echo "<script>alert('invalid username or password');</script>";    }
}
?>

