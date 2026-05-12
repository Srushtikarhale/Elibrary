<?php
include "database.php";

$result = mysqli_query($con,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Users List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">Registered Users</h2>

<table class="table table-bordered table-striped">

<tr>
  <th>ID</th>
  <th>Name</th>
  <th>DOB</th>
  <th>Gender</th>
  <th>Email</th>
  <th>Mobile</th>
  <th>Address</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['full_name']; ?></td>
  <td><?php echo $row['dob']; ?></td>
  <td><?php echo $row['gender']; ?></td>
  <td><?php echo $row['email']; ?></td>
  <td><?php echo $row['mobile']; ?></td>
  <td><?php echo $row['address']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>