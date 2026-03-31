<?php
include 'header.php';
require 'db.php';

if (isset($_POST['add'])) {
    $cname = $_POST['cname'];
    $cat   = $_POST['cat'];
    $price = $_POST['pr'];
    $desc  = $_POST['des'];

    $img   = $_FILES['img']['name'];
    $tmp   = $_FILES['img']['tmp_name'];

    $q = "INSERT INTO cakeinfo(`Cake Name`,`Category`,`Price`,`Description`,`Image`)
          VALUES('$cname','$cat','$price','$desc','$img')";

    if (mysqli_query($mysql, $q)) {
        move_uploaded_file($tmp, "images/$img");
        header("Location: viewProduct.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($mysql);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product</title>
<link rel="stylesheet" href="bootstrap.min.css">
<script src="./jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
  a {
    text-decoration: none !important;
    font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
  }
  a:hover {
    background-color: maroon;
  }
  .form-container {
    background-color: #f8f9fa;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
    width: 70%;
    margin: auto;
  }
  label {
    color: black;
  }
  h3 {
    font-family: 'Times New Roman', Times, serif;
    color: darkblue;
    font-weight: bold;
  }
</style>
</head>

<body>
<script>
  $(document).ready(function(){
    $("h3").hide().delay(500).slideDown(1500);
  });
</script>

<div class="container-fluid mt-5">
  <div class="row">
    <div class="col-3 bg-dark" style="border:1px solid black; height:90vh;">
        <table>
          <tr>
            <td><img src="./images/adlogo.jpg" style="width: 95px;height: 95px;padding: 20px;border-radius: 50%;"></td>
            <td><p style="color: white;margin-top:10px;font-size:18px;">ADMIN DASHBOARD</p></td>
          </tr>
        </table>
        <hr style="height: 3px;color: white;">

        <div class="dropdown mb-3">
          <a class="dropdown-toggle w-100" href="#" data-bs-toggle="dropdown" style="font-size: 18px; color: white;">Manage Products</a>
          <ul class="dropdown-menu w-100" style="background-color: blue;font-weight: bold;">
            <li><a class="dropdown-item" href="addProduct.php" style="color: white;">Add Products</a></li>
            <li><a class="dropdown-item" href="viewProduct.php" style="color: white;">View Products</a></li>
            <li><a class="dropdown-item" href="updateProduct.php" style="color: white;">Update Products</a></li>
            <li><a class="dropdown-item" href="deleteProduct.php" style="color: white;">Delete Products</a></li>
          </ul>
        </div>

        <a href="manageOrders.php" style="font-size: 18px; color: white;">Manage Orders</a><br><br>
        <a href="assignDelivery.php" style="font-size: 18px; color: white;">Assign Delivery</a><br><br>
        <a href="paymentManage.php" style="font-size: 18px; color: white;">Payment Manage</a><br><br>
        <a href="viewUsers.php" style="font-size: 18px; color: white;">View Users</a><br><br>
        <a href="viewFeedback.php" style="font-size: 18px; color: white;">View Feedback</a><br><br>
        <a href="viewReports.php" style="font-size: 18px; color: white;">View Reports</a><br><br>
        <a href="viewContacts.php" style="font-size: 18px; color: white;">View Contacts</a><br><br>
        <a href="logout.php" class="btn btn-danger w-100" style="font-size: 20px; color: white;">Logout</a><br>
    </div>

    <div class="col-9">
      <h2 style="color: maroon; font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif">Online Cake Shop</h2>
      <hr style="height:3px;"><br><br>

      <div class="form-container">
        <h3 class="text-center mb-4">Add Cake Product</h3>
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label>Cake Name</label>
            <input type="text" class="form-control" name="cname" required>
          </div>
          <div class="mb-3">
            <label>Category</label>
            <select class="form-select" name="cat">
              <option>Birthday</option>
              <option>Wedding</option>
              <option>Anniversary</option>
              <option>Others</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Price (₹)</label>
            <input type="number" class="form-control" name="pr" required>
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea class="form-control" name="des" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label>Upload Image</label>
            <input type="file" class="form-control" name="img" required>
          </div>
          <div class="text-center">
            <button type="submit" name="add" class="btn btn-success px-5">Add Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div><br>

<?php include 'footer.php'; ?>
</body>
</html>
