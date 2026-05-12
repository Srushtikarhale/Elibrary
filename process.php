<?php
include'database.php';
if(isset($_GET['id'])){
    $s_id=$_GET['id'];
    $del_sql="Delete from users where id='$s_id'";
    $data=mysqli_query($con,$del_sql);
    
    if($data) {
                echo"<script>alert('record deleted successfully')</script>";

        
    } else {
     echo"<script>alert('record NOT delete')</script>";

    }
    
    header("Location:fetchtable.php");
    
    
}
if(isset($_GET['idapprove'])){
    $s_idapprove=$_GET['idapprove'];
$update_sql="update users set status='approved' where id='$s_idapprove'";
      $data=mysqli_query($con,$update_sql);
    
    if($data) {
                echo"<script>alert('record approved successfully');
                   window.location.href='signup.php';
                </script>";

        
    } else {
     echo"<script>alert('record NOT approved');
           window.location.href='signup.php';</script>";

    }
    
   
    
}
if(isset($_GET['idreject'])){
    $s_idreject=$_GET['idreject'];
    $update_sql="update users set status=' reject' where id='$s_idreject'";
    $data=mysqli_query($con,$update_sql);
    
    if($data) {
                echo"<script>alert('record rejected successfully')</script>";

        
    } else {
     echo"<script>alert('record NOT rejected')</script>";

    }
    
    header("Location:fetchtable.php");
    
    
}
 
 
    
if(isset($_POST['submit'])){
   
    $full_name =$_POST['uname'];
    $dob=$_POST['dob'];
    $gender =$_POST['gender'];
    $email =$_POST['email'];
    $mobile_number=$_POST['mobile_number'];
    $password=$_POST['password'];

    $address=$_POST['address'];
    echo $mobile_number = $_POST['mobile_number'];
   
    $role = "user";

    
    $check_query = "SELECT * FROM users WHERE mobile_number = '$mobile_number'";
    $result = mysqli_query($con, $check_query);

    if (mysqli_num_rows($result) > 0) {
        
       echo "<script>alert('This mobile number is already registered.');
       window.location.href='signup.php';
       </script>";
        
  
        
    } else {
        
   $sql="INSERT INTO `users`(`full_name`, `dob`, `gender`, `email`, `mobile_number`, `password`,`address`,`role`,`status`) 
VALUES ('$full_name','$dob','$gender','$email','$mobile_number','$password','$address','user','Pending')";
    if(mysqli_query($con,$sql)){
        
        echo"<script>alert('new record inserted')</script>";
    }
    else
    {
        echo"error:".mysqli_error($con);
    }
    }
    mysqli_close($con);
    
        
}

if(isset($_POST['update'])){  
   
$s_id=$_POST['id'];
 $full_name =$_POST['uname'];
    $dob=$_POST['dob'];
    $gender =$_POST['gender'];
    $email =$_POST['email'];
    $mobile_number=$_POST['mobile_number'];
    $password=$_POST['password'];

      $address=$_POST['address'];
  $update_sql="update users set full_name=' $full_name',dob=' $dob',gender=' $gender',email=' $email',mobile_number='$mobile_number',password='$password', address='$address' where id='$s_id'";
    $data=mysqli_query($con,$update_sql);
    if($data){
        echo "<script>alert('data updated successfully');</script>";
    }
    
        header("Location:fetchtable.php");

}



?>




