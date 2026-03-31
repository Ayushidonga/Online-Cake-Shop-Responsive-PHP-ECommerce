<?php include 'header.php'; require 'db.php'; ?>

<?php
$q = "SELECT * FROM contact";
$res = mysqli_query($mysql, $q) or die("Query Failed: " . mysqli_error($mysql));
$nor = mysqli_num_rows($res);

$qg = "SELECT * FROM guestcontact";
$resg = mysqli_query($mysql, $qg) or die("Query Failed: " . mysqli_error($mysql));
$norG = mysqli_num_rows($resg);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Contacts</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="./jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    a { text-decoration: none !important; font-family: Cambria, serif; }
    a:hover { background-color: maroon; }
    .table thead th { background: palevioletred; color: white; text-transform: uppercase; font-size: 15px; }
    .table tbody tr:hover { background-color: #fce4ec; }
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
            <h3 class="text-primary mb-4" style="font-family:'Times New Roman', Times, serif;">Customer Contacts</h3>
            <hr style="height: 3px;width:21%;"><br>

            <?php
            if ($nor > 0) {
                echo "<table class='table table-bordered table-hover text-center align-middle shadow'>";
                echo "<thead>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone</th>
                            <th>Other Contact</th>
                            <th>Email</th>
                            <th>Message</th>
                        </tr>
                      </thead><tbody>";
                while ($r = mysqli_fetch_array($res)) {
                    echo "<tr>
                            <td>$r[0]</td>
                            <td>$r[1]</td>
                            <td>$r[2]</td>
                            <td>$r[3]</td>
                            <td>$r[4]</td>
                            <td>$r[5]</td>
                          </tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p class='text-danger'>No customer contact records found.</p>";
            }
            ?>

            <h3 class="text-primary mt-5 mb-4" style="font-family:'Times New Roman', Times, serif;">Guest Contacts</h3>
            <hr style="height: 3px;width:21%;"><br>

            <?php
            if ($norG > 0) {
                echo "<table class='table table-bordered table-hover text-center align-middle shadow'>";
                echo "<thead>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone</th>
                            <th>Other Contact</th>
                            <th>Email</th>
                            <th>Message</th>
                        </tr>
                      </thead><tbody>";
                while ($rg = mysqli_fetch_array($resg)) {
                    echo "<tr>
                            <td>$rg[0]</td>
                            <td>$rg[1]</td>
                            <td>$rg[2]</td>
                            <td>$rg[3]</td>
                            <td>$rg[4]</td>
                            <td>$rg[5]</td>
                          </tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p class='text-danger'>No guest contact records found.</p>";
            }
            ?>
        </div>
    </div>
</div>
</body>
</html>

<?php include 'footer.php'; ?>
