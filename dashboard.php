<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Welcome <?php echo $_SESSION['user_name']; ?></h2>

<a href="logout.php">Logout</a>

<h3>Available Books</h3>

<table border="1">
<tr>
<th>Book Name</th>
<th>Action</th>
</tr>

<tr>
<td>PHP Basics</td>
<td><a href="read_book.php?book=php">Read</a></td>
</tr>

<tr>
<td>Java Programming</td>
<td><a href="read_book.php?book=java">Read</a></td>
</tr>

<tr>
<td>Python Guide</td>
<td><a href="read_book.php?book=python">Read</a></td>
</tr>

</table>