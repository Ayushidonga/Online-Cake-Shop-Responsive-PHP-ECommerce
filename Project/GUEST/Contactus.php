<?php
include 'header.php';
require 'db.php';

$fnameErr = $lnameErr = $phoneErr = $otherErr = $emailErr = $msgErr = "";

if (isset($_POST['save_contact'])) {
    $first_name     = trim($_POST['first_name']);
    $last_name      = trim($_POST['last_name']);
    $phone          = trim($_POST['phone']);
    $other_contact  = trim($_POST['other_contact']);
    $email          = trim($_POST['email']);
    $message        = trim($_POST['message']);

    $valid = true;

    if (empty($first_name)) {
        $fnameErr = "Please enter First Name.";
        $valid = false;
    }

    if (empty($last_name)) {
        $lnameErr = "Please enter Last Name.";
        $valid = false;
    }

    if (empty($phone)) {
        $phoneErr = "Please enter Phone Number.";
        $valid = false;
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $phoneErr = "Phone should be 10 digits.";
        $valid = false;
    }

    if (!empty($other_contact) && !preg_match("/^[0-9]{10}$/", $other_contact)) {
        $otherErr = "Other Contact should be 10 digits.";
        $valid = false;
    }

    if (empty($email)) {
        $emailErr = "Please enter Email.";
        $valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid Email format.";
        $valid = false;
    }

    if (empty($message)) {
        $msgErr = "Please enter Message.";
        $valid = false;
    }

    if ($valid) {
        $q = "INSERT INTO guestcontact(`first_name`, `last_name`, `phone`, `other_contact`, `email`, `message`) 
              VALUES ('$first_name', '$last_name', '$phone', '$other_contact', '$email', '$message')";

        if (mysqli_query($mysql, $q)) {
            echo "<script>alert('Contact submitted successfully!'); window.location.href='Contactus.php';</script>";
            exit;
        } else {
            echo "Error: " . mysqli_error($mysql);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Dream Cakes</title>
  <script src="jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="bootstrap.min.css">

  <script>
    $(document).ready(function(){
        $("h3,hr").hide();
        $("h3,hr").delay(1000).slideDown(1000);

        $("#conh").mouseenter(function(){ $(this).fadeOut(1000); })
                  .mouseleave(function(){ $(this).fadeIn(1000); });

        $(".email").keyup(function() {
          var email = $(this).val(); 
          var message = "";

          if (email.indexOf('@') === -1 || email.indexOf('.') === -1) {
              message = "@ and . are compulsory.";
              $(this).css("border","2px solid red");
          } else {
              $(this).css("border","1px solid black");
          }
          $("#emailMsg").text(message); 
        });
    });
  </script>

  <style>
    body {
     background: url('./cake image/cback.jpg') no-repeat center center/cover;
    }
    #div1 {
      max-width: 700px;
      margin-left: 180px;
      padding: 25px;
      border: 3px solid #ddd;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
      display: inline-block;
      float: left;
    }
    #btn {
      height: 50px;
      font-size: 16px;
      font-weight: bold;
      border-radius: 8px;
      transition: 0.3s;
    }
    #btn:hover {
      background: maroon;
      transform: scale(1.05);
    }
    #div2 {
      display: inline-block;
      margin-left: 100px;
      margin-top: 45px;
    }
    #icon {
      width: 35px;
      height: 35px;
      border: 1px solid black;
      border-radius: 50px;
      margin-right: 15px;
      margin-top:7px;
      box-shadow: 0 0 6px 6px white;
    }
    #app {
      width: 40px;
      height: 40px;
      border: 1px solid black;
      border-radius: 50px;
      margin-right: 15px;
      box-shadow: 0 0 8px 8px white;
    }
    .form-title { text-align: center; margin-bottom: 20px; color: maroon; font-family:'Times New Roman', Times, serif; }
    .error { color:red; font-weight:bold; font-size:14px; }
  </style>
</head>
<body>
  <div class="container-fluid mt-5"">
    <h1 id="con" style="font-size: 35px;text-align: center;color:darkviolet;font-family: initial;">Have Some Question ?</h1>
    <u><p id="que" style=" font-size:18px;text-align: center;">For any query about Dream Cakes you can reach us below.</p></u>
    <br><br>
    <h3 style="color:purple;margin-top:30px;margin-left:12%;">Contact Us</h3>
    <hr style="width: 10%;height:2px;margin-left:12%;color:purple;">

    <div id="div1">
       <h2 class="form-title">Contact</h2>
    <hr style="width:100%;height:2px;">
      <form method="POST" class="p-3">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control shadow-sm" placeholder="Enter First Name" value="<?php echo $_POST['first_name'] ?? ''; ?>">
            <div class="error"><?php echo $fnameErr; ?></div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control shadow-sm" placeholder="Enter Last Name" value="<?php echo $_POST['last_name'] ?? ''; ?>">
            <div class="error"><?php echo $lnameErr; ?></div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Phone</label>
            <input type="number" name="phone" class="form-control shadow-sm" placeholder="Enter Phone Number" value="<?php echo $_POST['phone'] ?? ''; ?>">
            <div class="error"><?php echo $phoneErr; ?></div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Other Contact</label>
            <input type="number" name="other_contact" class="form-control shadow-sm" placeholder="Enter Alternate Contact" value="<?php echo $_POST['other_contact'] ?? ''; ?>">
            <div class="error"><?php echo $otherErr; ?></div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control shadow-sm email" placeholder="Enter Email Address" value="<?php echo $_POST['email'] ?? ''; ?>">
          <div class="error"><?php echo $emailErr; ?></div>
          <span id="emailMsg" class="error"></span>
        </div>

        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea name="message" class="form-control shadow-sm" rows="4" placeholder="Type your message here..."><?php echo $_POST['message'] ?? ''; ?></textarea>
          <div class="error"><?php echo $msgErr; ?></div>
        </div>

        <button type="submit" id="btn" name="save_contact" class="btn btn-dark w-100 shadow-sm">SEND MESSAGE</button>
      </form>
    </div>

    <div id="div2">
      <h4 id="conh" style="font-size: 30px;">Request a Call Back</h4>
      <u><p style="font-size: 15px;">The Information On This Form is As Follows.</p></u><br>
      <table>
        <tr>
          <td><img src="./cake image/user.jpg" alt="user" id="icon"></td>
          <td style="font-size: 17px;">Ayushi Donga | Disha Gondaliya | Hasti Kachhadiya</td>
        </tr>
        <tr>
          <td><img src="./cake image/phone.jpg" alt="phone" id="icon"></td>
          <td style="font-size: 17px;">+91 7359710714 | +91 7383466047 | +91 9924896898</td>
        </tr>
        <tr>
          <td><img src="./cake image/email.jpg" alt="email" id="icon"></td>
          <td style="color: blue;font-size: 17px;"><u>dreamcakes@gmail.com</u></td>
        </tr>
        <tr>
          <td><img src="./cake image/loc.jpg" alt="location" id="icon"></td>
          <td style="font-size: 17px;">Dream Cakes HQ<br>Surat, Gujarat - <b>395009</b></td>
        </tr>
      </table><br>
      <hr align="left" color="white" style="width:300px;height:1px;"><br>
      <table>
        <tr>
          <td><img src="./cake image/watsapp.jpg" title="Whatsapp" id="app"></td>
          <td><img src="./cake image/face.jpg"  title="Facebook" id="app"></td>
          <td><img src="./cake image/twitter.jpg"  title="Twitter" id="app"></td>
          <td><img src="./cake image/linkdin.jpg"  title="LinkedIn" id="app"></td>
          <td><img src="./cake image/insta.jpg" title="Instagram" id="app"></td>
        </tr>
      </table>
    </div>
  </div>
</body>
</html>

<?php include 'footer.php'; ?>
