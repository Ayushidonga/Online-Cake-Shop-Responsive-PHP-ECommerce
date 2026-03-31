<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dream Cakes</title>
  <link rel="stylesheet" href="./bootstrap.min.css">
  <script src="./jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #fffdfd;
    }
    .nav-link {
        color: white !important;
        font-size: 18px;
        padding: 8px 18px;
        transition: 0.3s;
    }
    .nav-link:hover {
        background-color: lightskyblue;
        border-radius: 8px;
        box-shadow: 0 0 6px rgba(0,0,0,0.3);
    }
    header {
        background: rgba(0,0,0,0.85); 
        backdrop-filter: blur(6px);
        box-shadow: 0 2px 6px rgba(0,0,0,0.5);
        padding-bottom: 10px;
    }
    marquee {
        background: #111; 
        color: #fff; 
        font-weight: bold;
        padding: 5px 0;
    }
    h1.site-title {
        margin-left:150px;
        font-size: 42px;
        margin-top: 45px;
        font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        color: #fff;  
    }
    .logo-img {
        width: 150px;
        height: 150px;
        margin-left: 150px;
        padding: 20px;
        display: inline-block;
        border-radius: 50%;
    }
    .desc {
        color: lightblue;
        font-size: 16px;
        margin: 15px auto;
        max-width: 900px;
    }
    .dropdown-menu {
        background-color: black;
        font-weight: bold;
    }
    .dropdown-menu .dropdown-item {
        color: white;
    }
    .dropdown-menu .dropdown-item:hover {
        background-color: lightskyblue;
        color: black;
    }
  </style>
</head>
<body>
<header>
  <div class="container-fluid">
    <div class="row">
      <div class="col-2">
        <img src="./cake image/logo.jpg" class="logo-img" id="logo" alt="Logo">
      </div>
      <div class="col-10">
        <h1 class="site-title">Dream Cakes</h1>
      </div>
    </div>
  </div>

  <marquee scrollamount="10" style="background-color: maroon;">Welcome to The Online Cake Shop..!!</marquee>

  <div class="container">
    <p class="text-center desc">
      “Enjoying online cake shopping” means experiencing the delight of browsing through freshly baked cakes, 
      admiring their flavors, designs, and sweetness, and savoring the joy of choosing a perfect treat for yourself 
      or your loved ones.
    </p>
  </div>

  <div class="container-fluid" style="padding: 5px;background:palevioletred;">
    <ul class="nav justify-content-center">
      <li class="nav-item"><a class="nav-link" href="Home.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="About.php">About</a></li>
      <li class="nav-item"><a class="nav-link" href="Contactus.php">Contact</a></li>
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="cakeDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            View Product
          </a>
          <ul class="dropdown-menu" aria-labelledby="cakeDropdown" style="background-color: black;color:white;">
            <li><a class="dropdown-item" href="Viewproduct.php?category=all" style="background-color: maroon;color:white;font-weight:bold;">ALL THE CAKE ITEMS</a></li>
            <li><a class="dropdown-item" href="Viewproduct.php?category=wedding">Wedding</a></li>
            <li><a class="dropdown-item" href="Viewproduct.php?category=birthday">Birthday</a></li>
            <li><a class="dropdown-item" href="Viewproduct.php?category=anniversary">Anniversary</a></li>
            <li><a class="dropdown-item" href="Viewproduct.php?category=others">Others</a></li>
          </ul>
        </li>
      <li class="nav-item"><a class="nav-link" href="register.php">Registration</a></li>
      <li class="nav-item"><a class="nav-link" href="viewFeedback.php">View Feedback</a></li>
    </ul>
  </div>
</header>
</body>
</html>
