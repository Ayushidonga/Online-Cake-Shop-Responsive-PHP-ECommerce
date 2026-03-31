<?php
include 'header.php';
require 'db.php';

$nameErr = $emailErr = $passErr = $addressErr = $mobileErr = $genderErr = "";

if (isset($_POST['register_user'])) {
    $full_name   = trim($_POST['full_name']);
    $email       = trim($_POST['email']);
    $pass        = trim($_POST['pwd']);
    $address     = trim($_POST['address']);
    $mobile_no   = trim($_POST['mobile_no']);
    $gender      = $_POST['gender'] ?? "";

    $valid = true;

    if (empty($full_name)) {
        $nameErr = "Please enter Full Name.";
        $valid = false;
    }

    if (empty($email)) {
        $emailErr = "Please enter Email.";
        $valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid Email format.";
        $valid = false;
    }

    if (empty($pass)) {
        $passErr = "Please enter Password.";
        $valid = false;
    } elseif (ctype_alpha($pass)) {
        $passErr = "Password should contain at least one number.";
        $valid = false;
    }

    if (empty($address)) {
        $addressErr = "Please enter Address.";
        $valid = false;
    }

    if (empty($mobile_no)) {
        $mobileErr = "Please enter Mobile No.";
        $valid = false;
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile_no)) {
        $mobileErr = "Mobile No should be 10 digits.";
        $valid = false;
    }

    if (empty($gender)) {
        $genderErr = "Please select Gender.";
        $valid = false;
    }

    if ($valid) {
        $reg_date = date('Y-m-d H:i:s'); 

        $q = "INSERT INTO guestinfo(`Fullname`, `Email`, `Password`, `Address`, `MobileNo`, `Gender`, `Register_Date`) 
              VALUES ('$full_name', '$email', '$pass', '$address', '$mobile_no', '$gender', '$reg_date')";

        if (mysqli_query($mysql, $q)) {
            echo "<script>
                alert('Registration successful! Please login...');
                window.location.href='Home.php?email=" . urlencode($email) . "&pwd=" . urlencode($pass) . "';
            </script>";
            exit;
        } else {
            echo "<div style='color:red;font-weight:bold'>Database Error: " . mysqli_error($mysql) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Registration</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="jquery-3.7.1.min.js"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #ece9e6, #ffffff);
      font-family: "Segoe UI", Arial, sans-serif;
    }
    .register-box {
      max-width: 1200px;
      margin: 60px auto;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.1);
      padding: 40px 50px;
      transition: transform 0.3s ease;
      width: 40%;
      max-width: none;
    }
    .register-box:hover { transform: translateY(-5px); }
    .register-box h2 {
      text-align: center;
      color: #333;
      margin-bottom: 25px;
      font-weight: bold;
      font-size: 28px;
    }
    .form-label { font-weight: bold; color: #444; }
    .form-control, textarea {
      border-radius: 10px !important;
      border: 1px solid #bbb;
      padding: 12px;
      font-size: 16px;
    }
    .form-control:focus {
      border-color: #6c63ff;
      box-shadow: 0 0 8px rgba(108, 99, 255, 0.4);
    }
    .error {
      color: red;
      font-size: 14px;
      font-weight: bold;
      margin-top: 5px;
    }
    .btn-custom { 
      width: 100%; 
      font-size: 18px; 
      border-radius: 12px; 
      padding: 12px;
      background: linear-gradient(45deg, #6c63ff, #3f3d56);
      color: #fff; 
      font-weight: bold; 
      border: none;
      transition: all 0.3s ease;
    } 
    .btn-custom:hover { 
      background: linear-gradient(45deg, #3f3d56, #6c63ff);
      box-shadow: 0px 6px 15px rgba(0,0,0,0.2);
    }
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('./cake image/gback.jpg') no-repeat center center/cover;
      filter: blur(2px);
      z-index: -1;
    }
  </style>
  <script>
$(document).ready(function(){
  $(".email").keyup(function() {
    var email = $(this).val(); 
    var message = "";

    if (email.indexOf('@') === -1 || email.indexOf('.') === -1) {
        message = "@ and . are compulsory.";
        $(this).css("border","2px solid red");
    } else {
        $(this).css("border","1px solid #ccc");
    }
    $("#emailMsg").text(message); 
  });
});
</script>
</head>
<body>
  <h3 style="color:gray;margin-top:40px;margin-left:15%;">Registration Here</h3>
  <hr style="width: 15%;height:2px;margin-left:15%;color:lightpink;">
  <div class="register-box">
    <h2>REGISTRATION</h2>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Full Name :</label>
        <input type="text" class="form-control" name="full_name" value="<?php echo $_POST['full_name'] ?? ''; ?>">
        <div class="error"><?php echo $nameErr; ?></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Email :</label>
        <input type="email" class="form-control email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>">
        <div class="error"><?php echo $emailErr; ?></div>
        <span id="emailMsg" class="error"></span>
      </div>
      <div class="mb-3">
        <label class="form-label">Password :</label>
        <input type="password" class="form-control" name="pwd">
        <div class="error"><?php echo $passErr; ?></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Address :</label>
        <textarea class="form-control" name="address"><?php echo $_POST['address'] ?? ''; ?></textarea>
        <div class="error"><?php echo $addressErr; ?></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Mobile No :</label>
        <input type="number" class="form-control" name="mobile_no" value="<?php echo $_POST['mobile_no'] ?? ''; ?>">
        <div class="error"><?php echo $mobileErr; ?></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Gender :</label><br>
        <input type="radio" name="gender" value="Male" <?php if(($_POST['gender'] ?? '')=="Male") echo "checked"; ?>> Male
        <input type="radio" name="gender" value="Female" <?php if(($_POST['gender'] ?? '')=="Female") echo "checked"; ?>> Female
        <div class="error"><?php echo $genderErr; ?></div>
      </div>
      <button type="submit" class="btn btn-primary w-100" name="register_user">REGISTER</button>
    </form>
  </div>
</body>
</html>
<?php include 'footer.php'; ?>
