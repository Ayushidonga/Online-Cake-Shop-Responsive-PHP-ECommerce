<?php 
include 'header.php';
require 'db.php';

$q1 = "SELECT COUNT(*) FROM order_items";
$res1 = mysqli_query($mysql, $q1);
$r1 = mysqli_fetch_array($res1);

$q2 = "SELECT COUNT(*) FROM userinfo";
$res2 = mysqli_query($mysql, $q2);
$r2 = mysqli_fetch_array($res2);

$q3 = "SELECT SUM(amount) FROM payments";
$res3 = mysqli_query($mysql, $q3);
$r3 = mysqli_fetch_array($res3);

$q4 = "SELECT AVG(rating) FROM feedback";
$res4 = mysqli_query($mysql, $q4);
$r4 = mysqli_fetch_array($res4);

$q5 = "SELECT COUNT(*) FROM assign_delivery";
$res5 = mysqli_query($mysql, $q5);
$r5 = mysqli_fetch_array($res5);



?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Reports</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    a { text-decoration: none !important; font-family: Cambria, serif; }
    a:hover { background-color: maroon; }
    .card { border-radius: 10px; }
  </style>
</head>
<body>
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
        <h2 style="color: maroon;font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif">
          Online Cake Shop
        </h2>
        <hr style="height: 3px;"><br><br>

        <div class="container mt-4">
            <h3 class="text-primary mb-4" style="font-family:'Times New Roman', Times, serif;">Admin Reports</h3>
            <hr style="height: 3px;width:17%;"><br>

            <div class="row text-center mb-4">
              <div class="col-md-3">
                <div class="card shadow p-3" >
                  <h5>Total Orders</h5>
                  <h3 class="text-success"><?php echo $r1[0]; ?></h3>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card shadow p-3" >
                  <h5>Total Users</h5>
                  <h3 class="text-info"><?php echo $r2[0]; ?></h3>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card shadow p-3">
                  <h5>Total Sales</h5>
                  <h3 class="text-warning">₹<?php echo $r3[0]; ?></h3>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card shadow p-3" >
                  <h5>Avg Rating</h5>
                  <h3 class="text-danger"><?php echo $r4[0]; ?>/5</h3>
                </div>
              </div>
            </div>

            <div class="row text-center mb-4 mt-5" style="margin-left: 400px;">
              <div class="col-md-6">
                <div class="card shadow p-3"  style="background-color: pink; padding: 20px; border-radius: 10px;">
                  <h5>Total Deliveries</h5>
                  <h3 class="text-primary"><?php echo $r5[0]; ?></h3>
                </div>
              </div>
            </div>
        </div>
    </div>
  </div>
</div>
</body>
</html>
<?php include 'footer.php'; ?>
