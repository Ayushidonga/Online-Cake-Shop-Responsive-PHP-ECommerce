<?php ob_start(); include 'header.php'; require 'db.php'; ?>
<?php
session_start();

if (isset($_GET['cake'])) {
    $cake_name = $_GET['cake'];
    header("Location: register.php?cake=" . urlencode($cake_name));
    exit();
}

$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    $q = "SELECT * FROM cakeinfo WHERE LOWER(`Cake Name`) LIKE LOWER('%$search%')";
} else {
    $q = ($category == 'all')
        ? "SELECT * FROM cakeinfo"
        : "SELECT * FROM cakeinfo WHERE LOWER(`Category`) = LOWER('$category')";
}

$res = mysqli_query($mysql, $q) or die("Query Failed: " . mysqli_error($mysql));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cake Items</title>
<link rel="stylesheet" href="bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
body {background: linear-gradient(135deg, #1a1a1a, #3a3a3a);color: #fff;font-family: 'Poppins', sans-serif;}
h2 {font-weight: 700;text-shadow: 2px 2px 10px rgba(255,255,255,0.4);color: white;}
.row {display: flex;flex-wrap: wrap;justify-content: center;}
.card {background: #fff;color: #000;border: none;border-radius: 20px;overflow: hidden;width: 100%;height: 500px;margin-bottom: 30px;box-shadow: 0 4px 15px rgba(0,0,0,0.4);transition: all 0.3s ease-in-out;display: flex;flex-direction: column;}
.card img {width: 100%;height: 250px;object-fit: cover;transition: transform 0.5s ease;}
.card img:hover {transform: scale(1.07);}
.card-body {flex-grow: 1;padding: 18px;text-align: center;display: flex;flex-direction: column;justify-content: space-between;}
.card-body h5 {font-size: 20px;color: #d81b60;font-weight: 600;margin-bottom: 10px;font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;}
.card-body p {margin: 0;font-size: 17px;}
.btn-cart {background: linear-gradient(90deg, #ff4081, #ec407a);color: white;font-weight: bold;border-radius: 50px;padding: 10px 25px;border: none;box-shadow: 0 0 10px rgba(255,64,129,0.5);transition: all 0.3s ease-in-out;}
.btn-cart:hover {background: linear-gradient(90deg, #f50057, #c51162);transform: scale(1.05);box-shadow: 0 0 15px rgba(255,64,129,0.7);}
.search-box {text-align: center;margin: 30px 0;}
.search-box input {width: 300px;padding: 10px;border-radius: 30px;border: none;outline: none;text-align: center;}
.search-box button {background: linear-gradient(90deg, #ff4081, #ec407a);border: none;color: white;padding: 10px 25px;border-radius: 30px;font-weight: 600;margin-left: 10px;cursor: pointer;}
.search-box button:hover {background: linear-gradient(90deg, #f50057, #c51162);}
    </style>
</head>
<body>

<div class="search-box">
  <form method="GET" action="">
    <input type="text" name="search" placeholder="Search Cake by Name..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
  </form>
</div>

<div class="container mt-4">
  <h2 class="text-center mb-5">
    🍰 <?php echo ucfirst($category) == 'All' ? 'All Delicious Cakes' : ucfirst($category) . ' Cakes'; ?> 🍰
  </h2>

  <div class="row justify-content-center">
    <?php
    if (mysqli_num_rows($res) > 0) {
        while ($r = mysqli_fetch_assoc($res)) {
            echo "
            <div class='col-lg-3 col-md-4 col-sm-6 d-flex align-items-stretch'>
              <div class='card shadow'>
                <img src='../ADMIN_PANEL/cake image/{$r['Image']}' alt='{$r['Cake Name']}'>
                <div class='card-body'>
                  <h5>{$r['Cake Name']}</h5>
                  <p><b>Category :</b> {$r['Category']}</p>
                  <p><b>Price :</b> ₹{$r['Price']}</p>
                  <a href='?cake={$r['Cake Name']}' class='btn btn-cart mt-3'>Add to Cart</a>
                </div>
              </div>
            </div>";
        }
    } else {
        echo "<h4 class='text-danger text-center'>No Cakes Found!</h4>";
    }
    ?>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
