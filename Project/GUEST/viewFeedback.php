<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Feedback</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="./jquery-3.7.1.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <script>
     $(document).ready(function(){
        $("h3").hide();
        $("h3").delay(500);
        $("h3").slideDown(1500);

        $("#main").mouseenter(function(){
            $(this).slideUp(1000)
        })
        $("#main").mouseleave(function(){
            $(this).slideDown(1000)
        })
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
    .star {
      color: gold;
      font-size: 25px;  
    }
    .table {
        background-color: #ffffff; 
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
    body {
      margin: 0;
      padding: 0;
      position: relative;
      min-height: 100vh;
      font-family: Arial, sans-serif;
    }
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('./cake image/fback.jpg') no-repeat center center/cover;
      filter: blur(2px);
      z-index: -1;
    }
  </style>

  <div class="container mt-5">
      <?php    
          require 'db.php';
          $q = "SELECT * FROM feedback ORDER BY rating DESC";
          $res = mysqli_query($mysql, $q) or die("Query Failed: " . mysqli_error($mysql));
          $nor = mysqli_num_rows($res);
      ?>

      <div class="container mt-4">
          <div class="row align-items-center">
              <div class="col-md-6">
                  <h3 class="mb-4" style="font-family:'Times New Roman', Times, serif;color:dodgerblue;">
                      Customer Feedback
                  </h3>
                  <hr style="height: 3px;width:35%;"><br>
              </div>
              <div class="col-md-6 text-center">
                  <img src="./cake image/flogo.jpg" class="img-fluid" style="height: 200px; width: 100%; max-width: 250px;border-radius:10px;" id="main">
              </div>
          </div>

          <?php
          if ($nor > 0) {
              echo "<table class='table table-bordered table-hover text-center align-middle shadow mt-4'>";
              echo "<thead>
                      <tr>
                          <th>Rating</th>
                          <th>Review</th>
                      </tr>
                    </thead>
                    <tbody>";
              
              while ($r = mysqli_fetch_array($res)) {
                  echo "<tr>
                      <td>"; 
                      for ($i=1; $i<=5; $i++) {
                          if ($i <= $r[0]) {
                              echo "<span class='star'>&#9733;</span>";
                          } else {
                              echo "<span style='color:lightgray;font-size:25px;'>&#9733;</span>";
                          }
                      }
                  echo "</td>
                      <td>$r[1]</td>
                  </tr>";
              }
              echo "</tbody></table>";
          } else {
              echo "<p class='text-danger'>No feedback available.</p>";
          }
          ?>
      </div>
  </div><br>
    <?php include 'footer.php'; ?>
</body>
</html>
