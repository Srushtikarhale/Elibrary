<html>
<head>
    
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale-1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.bootstrap5.css">
    <title> DataTable</title>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7waiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  
    </head>

<body>
    <div class="container mt-3">
        <div class="card">
            <div class="card-header bg-primary">
            Signup
            </div>
            <div class="card-body">
    <div class="table">
        <div class="table-responsive">
    <table  id="example" class="table table-bordered table-striped table-hover">
    <thead>
        <tr>
             <th >Sr.No</th>
            <th>full_name</th>
        <th>DOB</th>
        <th>gender</th>
        <th>email</th>
        <th>mobile_number</th>
        <th>password</th>
        
        <th>Address</th>
    <th>update</th>
    <th>Delete</th>
    <th>Action</th>
            
        </tr>
        
        </thead>
        
        
        
        <tbody>
            
                
         <?php
            
      
include('database.php');


$sql = "SELECT * FROM users "; 
$result = mysqli_query($con, $sql);

    $sr=1;
    
    while($row = mysqli_fetch_assoc($result)) {
    
        ?>
       <tr>
            <td><?php echo $sr++; ?></td>
           <td><?php echo $row['full_name'] ?></td>
        
          <td><?php echo $row['dob'] ?></td>
           <td><?php echo $row['gender'] ?></td>
           <td><?php echo $row['email'] ?></td>
           <td><?php echo $row['mobile_number'] ?></td>
           <td><?php echo $row['password'] ?></td>
        
    <td><?php echo $row['address'] ?></td>
           
           <td>
           <a href="form.php?id=<?php echo $row['id']?>" class="btn btn-primary">update</a></td>
           
          <td> <a href="process.php?id=<?php echo $row['id']?>" class="btn btn-danger" onclick="showmsg()" >Delete</a>
          
           </td>      


      <td> <a href="process.php?idapprove=<?php echo $row['id']?>" class="btn btn-success" onclick="msg()" >Approve</a><br><br>
          
                <a href="process.php?idreject=<?php echo $row['id']?>" class="btn btn-danger" onclick="new()" >Reject</a>
          
           
           </td>

    </tr>
            <?php } ?>
        
        <script> function showmsg(){
           alert("ARE YOU SURE TO DELETE DATA");
    }
        function msg() {
            alert("ARE YOU SURE TO APPROVE DATA");
        }  
    function new(){
        alert("ARE YOU SURE TO REJECT DATA");
    }
           </script>
        </tbody>
    
    </table>
            </div>
    </div>
    </div>
            </div>
        </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>
           <script src="https://cdn.datatables.net/2.3.7/js/dataTables.bootstrap5.js"></script>
    <script>
    $(document).ready(function(){
        $('#example').DataTable();
    });
    
    </script>
    </body>


</html>