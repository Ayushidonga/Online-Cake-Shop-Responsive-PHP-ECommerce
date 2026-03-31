<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <style>
    label {
      font-size: 16px;
      font-weight: 500;
      color: #34495e;
    }
    .form-control {
      border-radius: 8px;
      border: 1px solid #aaa;
    }
    #btn {
      background: linear-gradient(45deg, #3498db, #2ecc71);
      color: white;
      font-weight: bold;
      border-radius: 25px;
      padding: 10px 20px;
      margin-top: 25px;
      width: 60%;
    }
    #btn:hover {
      box-shadow: 0 0 12px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body style="background-image: url('cake image/lback.jpg'); background-size: cover; background-repeat: no-repeat; background-attachment: fixed;">
  <form method="post">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 col-md-8 col-sm-10 offset-lg-3 offset-md-2 offset-sm-1">
          <div style=" background: rgba(255, 255, 255, 0.9);border-radius: 15px;box-shadow: 0 8px 20px rgba(0,0,0,0.3);padding: 40px;margin-top: 120px;">
            <center><h3 style="color: #2c3e50;font-weight: bold;">ADMIN LOGIN</h3></center>
            <hr>
            <div>
              <label>Email Id</label>
              <input type="email" placeholder="Enter your email address" class="form-control" name="email" required>
            </div>
            <div>
              <label style="margin-top:20px;">Password</label>
              <input type="password" placeholder="Enter your password" class="form-control" name="pwd" required>
              <center>
                <input type="submit" value="LOG IN" name="login" id="btn" class="btn btn-primary">
              </center>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</body>
</html>

<?php
session_start();  
require 'db.php';

if(isset($_POST['login'])){
    $em = $_POST['email'];   
    $pwd = $_POST['pwd'];

    $q = "SELECT * FROM adminlogin WHERE email='$em' AND password='$pwd'";
    $res = mysqli_query($mysql, $q) or die(mysqli_error($mysql));

    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);

        $_SESSION['admin_id']    = $row['id'];    
        $_SESSION['admin_email'] = $row['email'];
        $_SESSION['is_admin_logged_in'] = true;

        header("Location: Admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>
