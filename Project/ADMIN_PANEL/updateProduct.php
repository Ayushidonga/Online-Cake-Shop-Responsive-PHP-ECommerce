<?php
require 'db.php';
include 'header.php';

if (isset($_POST['update'])) {
    $cid = $_POST['cid'];
    $cname = $_POST['cname'];
    $cat = $_POST['cat'];
    $price = $_POST['pr'];
    $desc = $_POST['des'];

    $q = "UPDATE cakeinfo 
          SET `Cake Name`='$cname', `Category`='$cat', `Price`='$price', `Description`='$desc' 
          WHERE `Cake Id`='$cid'";

    if (mysqli_query($mysql, $q)) {
        header("Location: viewProduct.php");
        exit;
    } else {
        die("Error updating record: " . mysqli_error($mysql));
    }
}

if (isset($_GET['cid'])) {
    $cid = $_GET['cid'];
    $q = "SELECT * FROM cakeinfo WHERE `Cake Id`='$cid'";
    $res = mysqli_query($mysql, $q) or die("Query failed: " . mysqli_error($mysql));
    $r = mysqli_fetch_assoc($res);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Product</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="./jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
     $(document).ready(function(){
        $("h3").hide();
        $("h3").delay(500);
        $("h3").slideDown(1500);
     });
  </script>
  <style>
    a { text-decoration: none !important; }
    a:hover { background-color: maroon; }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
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
        <h2 style="color: maroon;font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif">
          Online Cake Shop
        </h2>
        <hr style="height: 3px;"><br><br>

        <div class="container mt-4">
          <h3 class="text-primary" style="font-family:'Times New Roman', Times, serif;">Update Here</h3>
          <hr style="height: 3px;width:16%;"><br>

          <div class="card p-4 mx-auto" style="max-width: 600px;">
              <h4 class="text-center text-white" style="background-color: maroon;padding:5px;">Update Product Detail</h4>
              <form action="" method="post">
                  
                  <div class="mb-3">
                      <label class="form-label">Cake Id</label>
                      <input type="text" class="form-control" name="cid" value="<?php echo $r['Cake Id']; ?>" readonly>
                  </div>

                  <div class="mb-3">
                      <label class="form-label">Cake Name</label>
                      <input type="text" class="form-control" name="cname" value="<?php echo $r['Cake Name']; ?>">
                  </div>

                  <div class="mb-3">
                      <label class="form-label">Category</label>
                      <select class="form-select" name="cat">
                          <option value="Birthday" <?php if ($r['Category']=="Birthday") echo "selected"; ?>>Birthday</option>
                          <option value="Wedding" <?php if ($r['Category']=="Wedding") echo "selected"; ?>>Wedding</option>
                          <option value="Anniversary" <?php if ($r['Category']=="Anniversary") echo "selected"; ?>>Anniversary</option>
                          <option value="Others..." <?php if ($r['Category']=="Others...") echo "selected"; ?>>Others</option>
                      </select>
                  </div>

                  <div class="mb-3">
                      <label class="form-label">Price (₹)</label>
                      <input type="number" class="form-control" name="pr" value="<?php echo $r['Price']; ?>">
                  </div>

                  <div class="mb-3">
                      <label class="form-label">Description</label>
                      <textarea class="form-control" name="des" rows="3"><?php echo $r['Description']; ?></textarea>
                  </div>

                  <div class="text-center">
                     <button type="submit" name="update" class="btn btn-success">Update</button>
                  </div>

              </form>
          </div>
        </div>
      </div>
    </div>
  </div><br>

  <?php include 'footer.php'; ?>
</body>
</html>
