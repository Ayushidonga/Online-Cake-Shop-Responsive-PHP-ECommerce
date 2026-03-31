<?php require 'header.php'; ?>
<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <script src="jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="bootstrap.min.css">
<script>
    $(document).ready(function(){
        $("h1,#add").hide().delay(500).fadeIn(1200);
        $("h2").hover(
            function(){ $(this).fadeOut(800); },
            function(){ $(this).fadeIn(800); }
        );
    });
  </script>
  <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #fffdfd;
    }
    .video-section {
      position: relative;
      width: 100%;
      max-height: 600px;
      overflow: hidden;
      border-radius: 15px;
    }
    .video-section video {
      width: 100%;
      height: auto;
      display: block;
    }
    .text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color:orange;
      font-size: 60px;
      font-weight: bold;
      font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;
      text-shadow: 2px 2px 10px blue;
      z-index: 2;
      text-transform: uppercase;
    }
    .sec {
      background: url('./cake image/cake.jpg') no-repeat center center/cover;
      height: 700px;
      display: flex;
      align-items: center;
      color: white;
      padding-left: 100px;
      position: relative;
    }
    .sec::after {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5); 
    }
    .btn-login {
      background: #ff9933;
      color: #fff;
      font-size: 18px;
      padding: 10px 25px;
      border-radius: 6px;
      margin: 8px;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }
    .btn-login:hover {
      background: #cc6600;
      color: #fff;
    }
  </style>
</head>
<body>
<div class="jumbotron text-center shadow" style="border-radius:20px; background:linear-gradient(135deg,#ff99cc,#ff66b2); color:white; padding:3rem;">
  <h1 class="display-4" style="font-weight: bold;">🎂 Welcome to Guest Cake Shop</h1>
  <p class="lead">Delicious cakes for every occasion – Explore without login!</p>
  <a href="Viewproduct.php" class="btn btn-light btn-lg mt-3" style="border-radius:30px; padding:10px 25px;">Browse Cakes</a>
</div>
<div class="container-fluid">
  <div class="video-section">
    <video autoplay muted loop>
      <source src="./cake image/cake video.mp4" type="video/mp4">
    </video>
    <div class="text">Welcome For Dream Cakes</div>
  </div>
</div>

<section class="sec">
  <div style="position: relative;z-index: 1;">
    <h2 style="font-family:Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;">Welcome in</h2>
    <h1 style=" font-size: 60px;font-weight: bold;color: #ff9933;text-transform: uppercase;">ONLINE CAKE SHOP</h1>
    <h2 style=" font-size: 24px;font-weight: 500;margin-bottom: 25px;font-family:Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;">Register for Continue Shopping...</h2>
    <a href="register.php" class="btn-login">Registration</a>
  </div>
</section>


<?php


require 'footer.php' ?>


