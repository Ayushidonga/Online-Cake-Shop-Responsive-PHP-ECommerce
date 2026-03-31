<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="./jquery-3.7.1.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
        $(document).ready(function(){
            $("h1,#logo").hide();
            $("h1,#logo").delay(500);
            $("h1,#logo").slideDown(1500);
        })
  </script>
  <style>
    a {
      text-decoration: none !important;
      font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    }
    a:hover{
      background-color: maroon;
    } 
  .dashboard-card {
  background-color: lightblue !important;
  height: 120px; 
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  border-radius: 10px;
}
  </style>
</head>
<body>

  <header>
    <div class="container-fluid sticky-top" style="box-shadow: 0 0 5px lightgray;margin-bottom: 30px;background-color: pink;">
      <div class="row" style="margin-left: 300px;">
        <div class="col-2">
          <img src="./cake image/logo.jpg" style="width: 150px;height: 150px;margin-left: 150px;padding: 20px;display: inline-block;border-radius: 50%;" id="logo">
        </div>
        <div class="col-10">
          <h1 style="margin-left:150px;font-size: 42px;margin-top: 45px;font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;">Dream Cakes</h1>
        </div>
      </div>
    </div>
  </header>

  <div class="container-fluid mt-5">
    <div class="row">
      <div class="col-3 bg-dark" style="border:1px solid black;padding:10px;">
          <table>
            <tr>
              <td> <img src="./images/adlogo.jpg" style="width: 95px;height: 95px;padding: 20px;border-radius: 50%;"></td>
              <td><p style="color: white;margin-top:10px;font-size:18px;">ADMIN DASHBOARD</p></td>
            </tr>
          </table>
           <hr style="height: 3px;color: white;">
        
        <div class="dropdown mb-3">
          <a class="dropdown-toggle w-100" href="#" data-bs-toggle="dropdown" style="font-size: 18px; font-family: sans-serif; color: white;font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Manage Products</a>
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
        <a href="logout.php" class="btn btn-danger w-100" style="font-size: 20px; color: white;font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;">Logout</a><br>
      </div>
      
      <div class="col-9">
        <h2 style="color: maroon; font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif">
          Online Cake Shop
        </h2>
        <hr style="height: 3px;">

        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <marquee scrollamount="15" ><h4 style="color:cornflowerblue;font-family:fantasy;">Welcome To The Admin 🎂</h4></marquee>
            <p class="text-muted">
              This is your control panel. Here you can manage cakes, 
              view orders, handle payments, assign deliveries, 
              check reports...etc and interact with customers.  
            </p>
          </div>

          <div class="row text-center" style="margin-top: 40px;">
            <div class="col-md-3 mb-3">
              <div class="card shadow-sm dashboard-card">📦 MANAGE PRODUCTS</div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="card shadow-sm dashboard-card">💳 MANAGE ORDERS</div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="card shadow-sm dashboard-card">🚚 DELIVERY</div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="card shadow-sm dashboard-card">💰 PAYMENT</div>
            </div>
            <div class="col-md-3 mb-3" style="margin-top: 50px;">
              <div class="card shadow-sm dashboard-card">👥 USERS</div>
            </div>
            <div class="col-md-3 mb-3"  style="margin-top: 50px;">
              <div class="card shadow-sm dashboard-card">💬 FEEDBACK</div>
            </div>
            <div class="col-md-3 mb-3"  style="margin-top: 50px;">
              <div class="card shadow-sm dashboard-card">📊 REPORTS</div>
            </div>
            <div class="col-md-3 mb-3"  style="margin-top: 50px;">
              <div class="card shadow-sm dashboard-card">📞 CONTACTS</div>
            </div>
          </div>
        </div>
      </div>  
    </div>
  </div>
  <?php include 'footer.php'; ?>
</body>
</html>

