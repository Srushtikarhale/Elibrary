<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$book = $_GET['book'] ?? '';
?>

<h2>Reading Book</h2>

<?php
if($book == "php") {
    echo "<h3>PHP Basics Book</h3>";
    echo "<p>This is PHP learning content...</p>";
}
elseif($book == "java") {
    echo "<h3>Java Book</h3>";
    echo "<p>This is Java content...</p>";
}
elseif($book == "python") {
    echo "<h3>Python Book</h3>";
    echo "<p>This is Python content...</p>";
}
else {
    echo "Book not found";
}
?>

<a href="dashboard.php">Back</a>