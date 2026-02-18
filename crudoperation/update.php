<?php
include 'connect.php';
$id=$_GET['updateid'];
$sql= "select * from `form` where id=$id";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);

$name=$row["name"];
$email=$row["email"];
$password=$row["password"];
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="update `form` set name='$name',email='$email',password='$password' where id=$id";
    $result=mysqli_query($con,$sql);
    if($result){
        echo "Data updated successfully";
        // header('location:display.php');
    }else{
        die(mysqli_error($con));
    }
}
?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bootstrap Form</title>

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-12">

                
                    <h4 class="text-center mb-3">User Registration</h4>

                    <form method="post">
                        <div>
                            <label class="form-label">ID</label>
                            <input type="number" class="form-control" name="id" placeholder="Enter ID" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Name" autocomplete="off" value="<?php echo $name; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="Enter Email" autocomplete="off" value="<?php echo $email; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Enter Password" autocomplete="off" value="<?php echo $password; ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary " name="submit">
                            update
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>

</body>
</html>
