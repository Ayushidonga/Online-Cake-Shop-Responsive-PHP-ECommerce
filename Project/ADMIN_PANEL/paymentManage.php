<?php
include 'header.php';
require 'db.php';

$q = "SELECT * FROM `payments` ORDER BY `date` DESC";
$res = mysqli_query($mysql, $q) or die("Query Failed: " . mysqli_error($mysql));
$nor = mysqli_num_rows($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Payments</title>
  <link rel="stylesheet" href="bootstrap.min.css">

  <style>
    a {
      text-decoration: none !important;
      font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    }
    a:hover {
      background-color: maroon;
    }
    .table thead th {
      background: palevioletred;
      color: white;
      text-transform: uppercase;
      font-size: 15px;
    }
    .table tbody tr:hover {
      background-color: #fce4ec; 
    }
  </style>
</head>

<body>

<div class="container-fluid mt-5">
  <div class="row">

    <div class="col-3 bg-dark" style="border:1px solid black; height:90vh;">
      <table>
        <tr>
          <td>
            <img src="./images/adlogo.jpg" style="width: 95px;height: 95px;padding: 20px;border-radius: 50%;">
          </td>
          <td>
            <p style="color: white;margin-top:10px;font-size:18px;">ADMIN DASHBOARD</p>
          </td>
        </tr>
      </table>
      <hr style="height: 3px;color: white;">

      <div class="dropdown mb-3">
        <a class="dropdown-toggle w-100" href="#" data-bs-toggle="dropdown" style="font-size:18px;color:white;">Manage Products</a>
        <ul class="dropdown-menu w-100" style="background-color: blue;font-weight: bold;">
          <li><a class="dropdown-item" href="addProduct.php" style="color: white;">Add Products</a></li>
          <li><a class="dropdown-item" href="viewProduct.php" style="color: white;">View Products</a></li>
          <li><a class="dropdown-item" href="updateProduct.php" style="color: white;">Update Products</a></li>
          <li><a class="dropdown-item" href="deleteProduct.php" style="color: white;">Delete Products</a></li>
        </ul>
      </div>

      <a href="manageOrders.php" class="text-white" style="font-size: 18px;">Manage Orders</a><br><br>
      <a href="assignDelivery.php" class="text-white" style="font-size: 18px;">Assign Delivery</a><br><br>
      <a href="paymentManage.php" class="text-white" style="font-size: 18px;">Payment Manage</a><br><br>
      <a href="viewUsers.php" class="text-white" style="font-size: 18px;">View Users</a><br><br>
      <a href="viewFeedback.php" class="text-white" style="font-size: 18px;">View Feedback</a><br><br>
      <a href="viewReports.php" class="text-white" style="font-size: 18px;">View Reports</a><br><br>
      <a href="viewContacts.php" class="text-white" style="font-size: 18px;">View Contacts</a><br><br>
      <a href="logout.php" class="btn btn-danger w-100" style="font-size: 20px; color: white;">Logout</a>
    </div>

    <div class="col-9">
      <h2 style="color: maroon; font-family:'Franklin Gothic Medium';">Online Cake Shop</h2>
      <hr style="height:3px;"><br><br>

      <div class="container mt-4">
        <h3 class="text-primary mb-4" style="font-family:'Times New Roman';">All Payments</h3>
        <hr style="height:3px;width:18%;"><br>

        <?php
        if ($nor > 0) {
            echo "<table class='table table-bordered table-hover text-center align-middle shadow'>";
            echo "<thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Mobile No</th>
                        <th>Amount (₹)</th>
                        <th>Date</th>
                        <th>Payment Method</th>
                    </tr>
                  </thead>
                  <tbody>";

            while ($r = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td>{$r['customer_name']}</td>
                        <td>{$r['email']}</td>
                        <td>{$r['mobile_no']}</td>
                        <td>₹{$r['amount']}</td>
                        <td>{$r['date']}</td>
                        <td>{$r['payment_method']}</td>
                      </tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<h5 class='text-center text-danger'>No Payments Found...!!</h5>";
        }
        ?>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
