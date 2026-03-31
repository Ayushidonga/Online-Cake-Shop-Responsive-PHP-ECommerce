<?php
include 'header.php';
require 'db.php';

if (isset($_POST['assign'])) {
    $order_id     = $_POST['order_id'];   
    $delivery_boy = $_POST['delivery_boy'];

    $check = mysqli_query($mysql, "SELECT * FROM assign_delivery WHERE `Order Id`='$order_id'");
    if (mysqli_num_rows($check) > 0) {
    
        $q = "UPDATE assign_delivery 
              SET `Assigned Delivery Boy`='$delivery_boy', `Current Status`='Assigned', `date`=CURDATE()
              WHERE `Order Id`='$order_id'";
    } else {
        $order = mysqli_fetch_assoc(mysqli_query($mysql, "SELECT * FROM order_items WHERE `Order Id`='$order_id'"));
        $q = "INSERT INTO assign_delivery 
                (`Order Id`,`Customer Name`,`Cake Name`,`Quantity`,`Price (Total amount)`,
                 `Delivery Address`,`Current Status`,`Assigned Delivery Boy`,`date`)
              VALUES 
                ('{$order['Order Id']}','{$order['Customer Name']}','{$order['Cake Name']}',
                 '{$order['Quantity']}','{$order['Price']}','{$order['Address']}',
                 'Assigned','$delivery_boy',CURDATE())";
    }
    mysqli_query($mysql, $q) or die("Query Failed: " . mysqli_error($mysql));

    echo "<script>alert('Delivery Assigned Successfully!'); window.location.href='assignDelivery.php';</script>";
}

$q = "SELECT o.`Order Id`, o.`Customer Name`, o.`Cake Name`, o.`Category`, o.`Quantity`, 
             o.`Price`, o.`Address`, o.`date` as order_date,
             a.`Assigned Delivery Boy`, a.`Current Status`, a.`date` as assign_date
      FROM order_items o
      LEFT JOIN assign_delivery a ON o.`Order Id` = a.`Order Id`
      ORDER BY o.`Order Id` DESC";
$res = mysqli_query($mysql, $q);
$nor = mysqli_num_rows($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Assign Delivery</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="./jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    a { text-decoration: none !important; font-family: Cambria, serif; }
    a:hover { background-color: maroon; }
    .table-container {
        width: 100%;
        overflow-x: auto;  
    }
    .table {
        min-width: 1500px; 
    }
    .table thead th {
        background: palevioletred;
        color: white;
        text-transform: uppercase;
        font-size: 15px;
    }
    .table tbody tr:hover { background-color: #fce4ec; }
  </style>
</head>
<body>
<div class="container-fluid mt-5">
  <div class="row">
    <div class="col-3 bg-dark" style="border:1px solid black;height: 90vh;">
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
        <a href="logout.php" class="btn btn-danger w-100" style="font-size: 20px;">Logout</a><br>
    </div>

    <div class="col-9">
      <h2 style="color: maroon;font-family:'Franklin Gothic Medium', Arial, sans-serif">
        Online Cake Shop
      </h2>
      <hr style="height: 3px;"><br><br>

      <div class="container-fluid mt-4">
          <h3 class="text-primary mb-4" style="font-family:'Times New Roman', Times, serif;">Assign Delivery</h3>
          <hr style="height: 3px;width:21%;"><br>

          <?php
          if ($nor > 0) {
            echo "<div class='table-container'>";
            echo "<table class='table table-bordered table-hover text-center align-middle shadow'>";
            echo "<thead>
                    <tr>
                      <th>Order ID</th>
                      <th>Customer Name</th>
                      <th>Cake Name</th>
                      <th>Category</th>
                      <th>Quantity</th>
                      <th>Price (₹)</th>
                      <th>Delivery Address</th>
                      <th>Order Date</th>
                      <th>Assigned Delivery Boy/Girl</th>
                      <th>Status</th>
                      <th>Assign Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>";
            
            while ($r = mysqli_fetch_assoc($res)) {
              echo "<tr>
                      <td>{$r['Order Id']}</td>
                      <td>{$r['Customer Name']}</td>
                      <td>{$r['Cake Name']}</td>
                      <td>{$r['Category']}</td>
                      <td>{$r['Quantity']}</td>
                      <td>₹{$r['Price']}</td>
                      <td>{$r['Address']}</td>
                      <td>{$r['order_date']}</td>
                      <td>".($r['Assigned Delivery Boy'] ?: 'Not Assigned')."</td>
                      <td>".($r['Current Status'] ?: 'Pending')."</td>
                      <td>".($r['assign_date'] ?: '-')."</td>
                      <td>
                        <form method='post' class='d-flex'>
                          <input type='hidden' name='order_id' value='{$r['Order Id']}'>
                          <select name='delivery_boy' class='form-select form-select-sm me-2' required>
                            <option value=''>Select</option>
                            <option value='Jethalal'>Jethalal</option>
                            <option value='Babita'>Babita</option>
                            <option value='Madhvi'>Madhvi</option>
                            <option value='Tarak'>Tarak</option>
                            <option value='Daya'>Daya</option>
                            <option value='Popatlal'>Popatlal</option>
                            <option value='Bhide'>Bhide</option>
                            <option value='Ayer'>Ayer</option>
                          </select>
                          <button type='submit' name='assign' class='btn btn-sm btn-primary'>Assign</button>
                        </form>
                      </td>
                    </tr>";
            }
            echo "</tbody></table>";
            echo "</div>";
          } else {
            echo "<p class='text-danger'>No orders found!</p>";
          }
          ?>
      </div>
    </div>
  </div>
</div><br>
<?php include 'footer.php'; ?>
</body>
</html>
