<?php
include 'header.php';
require 'db.php';

$sql = "SELECT * FROM cakeinfo";

if (isset($_GET['category_filter'])) {
    $category = trim($_GET['category_filter']);

    if ($category != "" && $category != "All") {
        $sql = "SELECT * FROM cakeinfo WHERE `Category`='$category'";
    }
}

$res = mysqli_query($mysql, $sql) or die("Query Failed: " . mysqli_error($mysql));
$nor = mysqli_num_rows($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Products</title>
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
  .table thead th {
    background: palevioletred;
    color: white;
    text-transform: uppercase;
    font-size: 15px;
  }
  .table tbody tr:hover {
    background-color: #fce4ec;
  }
  img {
    border-radius: 10px;
  }

  .filter-box {
      border: 2px solid maroon;
      border-radius: 8px;
      background: linear-gradient(90deg, #fff59d, #ff8f00); 
      padding: 12px;
      width: 100%;
  }

  select.form-control {
      border: 2px solid maroon;
      font-weight: bold;
  }
</style>
</head>

<body>
<script>
   $(document).ready(function(){
      $("h3").hide().delay(500).slideDown(1500);
   })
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
      <h2 style="color: maroon; font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif">
        Online Cake Shop
      </h2>
      <hr style="height:3px;"><br><br>

      <div class="container mt-4">

        <h3 class="text-primary mb-3" style="font-family:'Times New Roman', Times, serif;">
          All Cake Products
        </h3>
        <hr style="height:3px;width:20%;"><br>

        <form method="GET" class="row mb-4">
          
          <div class="col-9 filter-box">
            <select name="category_filter" class="form-control">
              <option value="All">All Categories</option>
              <option value="Birthday"   <?php if(isset($_GET['category_filter']) && $_GET['category_filter']=="Birthday") echo "selected"; ?>>Birthday</option>
              <option value="Wedding"    <?php if(isset($_GET['category_filter']) && $_GET['category_filter']=="Wedding") echo "selected"; ?>>Wedding</option>
              <option value="Anniversary"<?php if(isset($_GET['category_filter']) && $_GET['category_filter']=="Anniversary") echo "selected"; ?>>Anniversary</option>
              <option value="Others"     <?php if(isset($_GET['category_filter']) && $_GET['category_filter']=="Others") echo "selected"; ?>>Others</option>
            </select>
          </div>

          <div class="col-3">
            <button class="btn btn-primary w-100" style="height: 48px;">Filter</button>
          </div>

        </form>

        <?php
        if ($nor > 0) {
            echo "<table class='table table-bordered table-hover text-center align-middle shadow'>";
            echo "<thead>
                    <tr>
                        <th>Cake Name</th>
                        <th>Category</th>
                        <th>Price (₹)</th>
                        <th>Description</th>
                        <th>Cakes</th>
                        <th>Action</th>
                    </tr>
                  </thead><tbody>";
            while ($r = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td>{$r['Cake Name']}</td>
                        <td>{$r['Category']}</td>
                        <td>₹{$r['Price']}</td>
                        <td>{$r['Description']}</td>
                        <td><img src='images/{$r['Image']}' style='width:80px;height:80px;'></td>
                        <td>
                          <a href='updateProduct.php?cid={$r['Cake Id']}' class='btn btn-warning btn-sm'>Edit</a>
                          <a href='deleteProduct.php?cid={$r['Cake Id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                      </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<h5 class='text-center text-danger'>No Products Found...!!</h5>";
        }
        ?>

      </div>
    </div>
  </div>
</div><br>

<?php include 'footer.php'; ?>
</body>
</html>
