<?php
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Dream Cakes</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="jquery-3.7.1.min.js"></script>
  <script>
    $(document).ready(function(){
        $("h2").hide();
        $("h2").delay(1000).slideDown(1000);
    });
  </script>

  <style>
    body {
      background-color: #fffdfd;
      font-family: Arial, sans-serif;
    }
    .head {
      background: url('./cake image/aback.jpg') no-repeat center center/cover;
      height: 370px;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
    }
    .head h2 {
      font-size: 3rem;
      font-weight: bold;
    }
    .about-section {
      padding: 60px 0;
    }
    .about-title {
      font-size: 30px;
      font-weight: bold;
      color:cadetblue;
      margin-bottom: 20px;
      font-family:'Times New Roman', Times, serif;
    }
    .about-text {
      font-size: 1.1rem;
      line-height: 1.8;
      text-align: justify;
      margin-bottom: 20px;
      color: #333;
    }
    .highlight {
      color: darkred;
      font-weight: 600;
    }
    .about-img {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .team-card {
      border: none;
      text-align: center;
      padding: 20px;
      transition: 0.3s;
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .team-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.2);
    }
    .team-card img {
      width: 90%;
      height: 375px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 15px;
    }
    .team-card h5 {
      font-size: 20px;
      color: maroon;
      margin-bottom: 8px;
      font-weight: bold;
    }
    .team-card p {
      font-size: 16px;
      color: #555;
    }
    .col-6:hover{
      box-shadow: 0 0 4px 6px gray;
    }
    .cake-gallery img {
      border-radius:12px;
      box-shadow:0 4px 10px rgba(0,0,0,0.3);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .cake-gallery img:hover {
      transform: scale(1.08);
      box-shadow:0 8px 20px rgba(0,0,0,0.5);
    }
  </style>
</head>
<body>
    
<div class="head">
  <h2>About Dream Cakes</h2>
</div>

<div class="container about-section">
  <div class="row align-items-center">
    <div class="col-md-6">
      <h2 class="about-title">Our Story</h2>
      <p class="about-text">
        <span class="highlight">Dream Cakes</span> began with a simple dream – to create cakes that not only look beautiful but 
        taste heavenly. What started as a small home bakery has now grown into a trusted name in the cake industry.  
        Over the years, we’ve crafted thousands of cakes for birthdays, weddings, corporate events, and personal celebrations.  
      </p>
      <p class="about-text">
        Our journey has been fueled by passion and the trust of our wonderful customers. We take pride in blending traditional 
        recipes with modern creativity, ensuring every bite is memorable. At Dream Cakes, we don’t just bake cakes – we bake 
        <strong>smiles and unforgettable moments</strong>.
      </p>
    </div>
    <div class="col-md-6 text-center">
      <img src="./cake image/story.jpg" alt="Our Story" class="img-fluid about-img">
    </div>
  </div>
</div>

<div class="container about-section">
  <div class="row align-items-center mb-5">
    <div class="col-md-6 order-md-2">
      <h2 class="about-title">Our Mission</h2>
      <p class="about-text">
        Our mission is to bring people closer through the sweetness of cakes. We are committed to delivering 
        <span class="highlight">freshness, quality, and creativity</span> in every order.  
        From eggless to sugar-free cakes, we ensure everyone gets to enjoy our delights.  
        Our team works tirelessly to make sure every celebration becomes sweeter and more special.
      </p>
    </div>
    <div class="col-md-6 order-md-1 text-center">
      <img src="./cake image/mission.jpg" alt="Our Mission" class="img-fluid about-img">
    </div>
  </div>

  <div class="row align-items-center">
    <div class="col-md-6">
      <h2 class="about-title">Our Vision</h2>
      <p class="about-text">
        Our vision is to become the most loved cake shop, not only in our city but beyond.  
        We aim to innovate with flavors, designs, and delivery experiences that leave lasting impressions.  
        With <span class="highlight">Dream Cakes</span>, we want to be a part of every happy memory and joyful gathering.
      </p>
    </div>
    <div class="col-md-6 text-center">
      <img src="./cake image/vision.jpg" alt="Our Vision" class="img-fluid about-img">
    </div>
  </div>
</div>
<hr style="height: 2px;width: 100%;">

<div class="container about-section">
  <h2 class="about-title text-center">Why Choose Us?</h2>
  <div class="row">
    <div class="col-md-6">
      <ul class="about-text">
        <li>✔ Freshly baked cakes made daily</li>
        <li>✔ 100% quality ingredients, no compromise</li>
        <li>✔ Wide variety: classic, designer, theme-based, and customized cakes</li>
      </ul>
    </div>
    <div class="col-md-6">
      <ul class="about-text">
        <li>✔ Special options: Eggless, Vegan, and Sugar-Free cakes</li>
        <li>✔ On-time delivery and excellent packaging</li>
        <li>✔ Affordable prices with premium quality</li>
      </ul>
    </div>
  </div>
</div>
<div class="container  cake-gallery">
  <table class="table table-borderless text-center mb-5">
    <tr>
      <td><img src="./cake image/cake1.jpg" alt="Cake 1" width="250" height="200"></td>
      <td><img src="./cake image/cake2.jpg" alt="Cake 2" width="250" height="200"></td>
      <td><img src="./cake image/cake3.jpg" alt="Cake 3" width="250" height="200"></td>
      <td><img src="./cake image/cake4.jpg" alt="Cake 4" width="250" height="200"></td>
    </tr>
    <tr>
      <td><img src="./cake image/cake5.jpg" alt="Cake 5" width="250" height="200"></td>
      <td><img src="./cake image/cake6.jpg" alt="Cake 6" width="250" height="200"></td>
      <td><img src="./cake image/cake7.jpg" alt="Cake 7" width="250" height="200"></td>
      <td><img src="./cake image/cake8.jpg" alt="Cake 8" width="250" height="200"></td>
    </tr>
  </table>
  <h2 class="about-title text-center" style="background-color: maroon;color:white;">Meet Our Team</h2>
  <div class="row">
    <div class="col-md-4">
      <div class="team-card">
        <img src="./cake image/ayushi.jpg" alt="Founder">
        <h5>Ayushi Donga</h5>
        <p><b>Founder & Master Baker</b></p>
        <p>Ayushi started Dream Cakes with a passion for baking. He specializes in creating unique recipes and ensures every cake tastes heavenly.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="team-card">
        <img src="./cake image/disha.jpg" alt="Cake Designer">
        <h5>Disha Gondaliya</h5>
        <p><b>Head Cake Designer</b></p>
        <p>Disha brings creativity to life with stunning cake designs. From weddings to theme parties, she makes every cake look magical.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="team-card">
        <img src="./cake image/hasti.jpg" alt="Manager">
        <h5>Hasti Kachhadiya</h5>
        <p><b>Operations Manager</b></p>
        <p>Hasti manages daily operations, timely deliveries, and customer support, ensuring that your experience with Dream Cakes is smooth and joyful.</p>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid bg-dark mt-5" style="padding: 20px;border-radius: 15px;width: 90%;">
  <div class="row" style="margin-left: 23%;"> 
    <div class="col-6" style="border: 1px solid white;width: 30%;margin-right: 150px;border-radius: 20px;padding: 10px;">
      <h7 class="text-white" style="font-size: 24px;">OUR LOCATION</h7>
      <hr style="height: 5px;color: orange;width: 68%;">
      <ul style="color: white;" class="lead">
        <li style="font-size: 18px;">Surat</li>
        <li style="font-size: 18px;">Ahmedabad</li>
        <li style="font-size: 18px;">Vadodara</li>
        <li style="font-size: 18px;">Amreli</li>
        <li style="font-size: 18px;">Rajkot</li>
      </ul><br>
    </div> 
    <div class="col-6" style="border: 1px solid white;width: 30%;margin-right: 150px;border-radius: 20px;padding: 10px;">
      <h7 class="text-white" style="font-size: 24px;">OPENING TIME</h7>
      <hr style="height: 5px;color: orange;width: 68%;">
      <p class="lead" style="color: white;font-size: 18px;">24 : hours</p>
      <p class="lead" style="color: white;font-size: 18px;"><b>Holiday</b> : Not Holiday</p>
    </div> 
  </div>
  <div class="mt-5" style="margin-left: 40%;">
    <p style="color: orange;font-size: 20px;">ANY QUESTION REGARDING...</p>
    <p style="color: white;font-size: 18px;" class="lead"><b>Contact No</b> : +91 7359710714 | +91 7383466047 | +91 9924896898
      <i><b> -> OR</b></i>  
      <span style="margin-left:25px;">
        <a href="ContactProfile.php" style="font-size: 18px;margin-right: 33px;font-family: sans-serif;color:blue;background-color: white;padding: 5px;border-radius:5px;">Contact</a>
      </span>
    </p> 
  </div>
</div>
<script src="bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
  include 'footer.php';
?>
