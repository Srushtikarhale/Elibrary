<!DOCTYPE html>
<html>
<head>
    <title>Display Data in HTML Table</title>
    <style>
        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 80%;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>

<?php
    include('database.php');




if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}


$sql = "SELECT * FROM users"; 
$result = mysqli_query($con, $sql);


if (mysqli_num_rows($result) > 0) {
    echo "<table>";

    echo "<tr><th>Column 1 Header</th><th>Column 2 Header</th><th>Column 3 Header</th></tr>"; 

    
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>"; 
        echo "<td>" . htmlspecialchars($row['dob']) . "</td>";
        echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
         echo "<td>" . htmlspecialchars($row['email']) . "</td>";
 echo "<td>" . htmlspecialchars($row['mobile_number']) . "</td>";
 echo "<td>" . htmlspecialchars($row['password']) . "</td>";
         echo "<td>" . htmlspecialchars($row['address']) . "</td>";


        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}


mysqli_close($con);
?>

</body>
</html>
