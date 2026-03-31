<?php
include 'header.php';

$category = $_GET['category'] ?? '';
$index = isset($_GET['index']) ? intval($_GET['index']) : 0;

$cakeNames = [
  "wedding" => [
    "Classic White", "Red Velvet Elegance", "Golden Rose", "Royal 3-Tier",
    "Chocolate Delight", "Peach Blossom", "Silver Pearl", "Floral Fantasy",
    "Dreamy Layers", "Blueberry Charm", "Diamond Cake", "Buttercream Bliss",
    "Vintage Lace", "Emerald Shine", "Golden Crown", "Fairytale Cake"
  ],
  "birthday" => [
    "Chocolate Truffle", "Black Forest", "Pineapple Cream", "Vanilla Delight",
    "Red Velvet", "Blueberry Crush", "Strawberry Fantasy", "Butterscotch",
    "Rainbow Cake", "Mango Magic", "Choco Chip", "Fruit Overload",
    "Ferrero Rocher", "KitKat Crunch", "Oreo Blast", "Caramel Choco"
  ],
  "anniversary" => [
    "Heart Shape Red Velvet", "Golden Love", "Black Forest Hearts", "Two Tier Romance",
    "Classic White Heart", "Butterscotch Bliss", "Chocolate Hazelnut", "Pink Rose Delight",
    "Fruit Fusion", "Vanilla Choco Mix", "Caramel Heart", "Blueberry Duo",
    "Red Rose Cake", "Chocolate Mousse", "Mango Rose", "Royal Couple Cake"
  ],
  "others" => [
    "Cupcakes Mix", "Jar Cake", "Brownie Box", "Muffin Delight",
    "Donut Special", "Cheesecake Slice", "Swiss Roll", "Pastry Pack",
    "Macaron Box", "Fruit Tart", "Chocolate Lava", "Caramel Custard",
    "Red Velvet Slice", "Coffee Brownie", "Ice Cream Cake", "Mini Cake"
  ]
];

$cakeDescriptions = [
  "wedding" => [
    "Elegant and classic white cake for weddings. Perfect for a timeless celebration with your loved ones.", 
    "Rich red velvet for special moments. Soft layers and creamy frosting for ultimate delight.", 
    "Golden rose decoration, perfect for grandeur. Luxurious and elegant wedding centerpiece.", 
    "Three-tier royal cake. Ideal for large weddings and majestic celebrations.",
    "Chocolate delight with creamy layers. A favorite for chocolate lovers.", 
    "Peach flavored wedding cake. Fresh fruity flavor for summer weddings.", 
    "Silver pearl elegant cake. Sophisticated design for classy weddings.", 
    "Floral fantasy design. Colorful and vibrant for cheerful events.", 
    "Dreamy layers for your big day. Soft, delicious, and visually stunning.", 
    "Blueberry charm layered cake. Sweet and fruity with delicate layers.", 
    "Diamond cake with sparkle effect. Adds glamour to your wedding table.", 
    "Buttercream bliss wedding cake. Rich, creamy, and beautifully decorated.", 
    "Vintage lace design for wedding. Classic and elegant touch.", 
    "Emerald shine special cake. Unique green theme for exotic weddings.", 
    "Golden crown cake for special couples. Royal and luxurious.", 
    "Fairytale themed wedding cake. Perfect for dreamy romantic celebrations."
  ],
  "birthday" => [
    "Chocolate truffle cake with rich flavor. Soft, fudgy, and indulgent.", 
    "Classic black forest birthday cake. Layers of chocolate, cream, and cherries.", 
    "Pineapple cream delight. Sweet, tangy, and creamy birthday treat.", 
    "Vanilla flavored delight cake. Soft vanilla cake with rich frosting.", 
    "Red velvet birthday special. Vibrant color with smooth cream cheese frosting.", 
    "Blueberry crush cake. Fruity, soft, and delightful for celebrations.", 
    "Strawberry fantasy flavor. Sweet, fresh, and perfect for birthdays.", 
    "Butterscotch creamy cake. Rich and flavorful for everyone.", 
    "Rainbow cake with colorful layers. Fun, vibrant, and festive.", 
    "Mango magic special cake. Tropical flavor for summer birthdays.", 
    "Choco chip birthday cake. Soft, chocolatey, and kid-friendly.", 
    "Fruit overload delight. Loaded with fresh fruits and cream.", 
    "Ferrero Rocher luxurious cake. Chocolate-hazelnut heaven.", 
    "KitKat crunch fun cake. Crunchy and chocolaty layers.", 
    "Oreo blast cake for Oreo lovers. Cookies and cream delight.", 
    "Caramel choco cake. Rich, sweet, and creamy indulgence."
  ],
  "anniversary" => [
    "Heart shaped red velvet. Perfect for romantic celebrations.", 
    "Golden love special cake. Elegant and unique for couples.", 
    "Black forest hearts. Chocolatey and creamy love cake.", 
    "Two tier romance cake. Double layers of love and sweetness.", 
    "Classic white heart cake. Elegant and timeless for anniversaries.", 
    "Butterscotch bliss special. Sweet and rich flavor.", 
    "Chocolate hazelnut delight. Rich, nutty, and romantic.", 
    "Pink rose flavored cake. Floral and sweet aroma.", 
    "Fruit fusion cake. Fresh fruit with layered cream.", 
    "Vanilla choco mix. Classic flavors with delightful textures.", 
    "Caramel heart cake. Sweet caramel layered goodness.", 
    "Blueberry duo special. Fruity and soft layers.", 
    "Red rose anniversary cake. Romantic and beautiful.", 
    "Chocolate mousse delight. Creamy and luscious.", 
    "Mango rose special. Tropical flavors with floral design.", 
    "Royal couple cake. Majestic and grand for anniversaries."
  ],
  "others" => [
    "Cupcakes mix pack. Assorted flavors for variety lovers.", 
    "Jar cake small portion. Perfect for quick dessert.", 
    "Brownie box for chocolate lovers. Fudgy and rich.", 
    "Muffin delight variety. Soft, moist, and delicious.", 
    "Donut special flavor. Sweet and perfect for snacks.", 
    "Cheesecake slice. Creamy and smooth texture.", 
    "Swiss roll delicious. Soft, rolled, and filled with cream.", 
    "Pastry pack assorted. Various flavors in one pack.", 
    "Macaron box colorful. Bite-sized and vibrant treats.", 
    "Fruit tart special. Fresh fruits on creamy custard.", 
    "Chocolate lava cake. Gooey, molten chocolate delight.", 
    "Caramel custard dessert. Smooth and sweet caramel taste.", 
    "Red velvet slice. Soft and chocolatey with cream cheese.", 
    "Coffee brownie flavor. Rich coffee taste with chocolate.", 
    "Ice cream cake dessert. Cold and creamy summer treat.", 
    "Mini cake assortment. Small cakes for sampling variety."
  ]
];

if (!array_key_exists($category, $cakeNames) || !isset($cakeNames[$category][$index])) {
    echo "<h4 style='text-align:center; color:red;'>Cake not found!</h4>";
    exit;
}

$cakeName = $cakeNames[$category][$index];
$cakeDescription = $cakeDescriptions[$category][$index];
$cakePrice = 400 + ($index + 1) * 50;
$cakeCategory = ucfirst($category);
$cakeImage = "cake image/{$category}".($index+1).".jpg";
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $cakeName; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
body {
  background-color: #ffffff;
  color: black;
  min-height: 100vh;
  text-align: center;
  margin: 0;
}
.cake-card {
  background-color: #000000;
  color: #ffffff;
  border-radius: 15px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  max-width: 550px;
  margin: 0 auto;
  padding: 25px;
  text-align: left;
}
.cake-card img {
  width: 100%;
  height: 350px;
  object-fit: cover;
  border-radius: 15px;
}
.cake-card h2 {
  margin: 15px 0;
}
.cake-card p {
  margin: 8px 0;
}
.cake-card p.about {
  font-weight: normal;
  display: block;
}

.btn-cart, .btn-order, .btn-back {
  background-color: green;
  color: #fff;
  font-weight: bold;
  padding: 10px 25px;
  border-radius: 5px;
  text-decoration: none;
  display: inline-block;
  margin: 10px 5px;
}
.btn-cart:hover, .btn-order:hover, .btn-back:hover {
  background-color: darkgreen;
}

body::before {
  content: "";
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: url('./cake image/sback.jpg') no-repeat center center/cover;
  filter: blur(5px);
  z-index: -1;
}
</style>
</head>
<body>
  <div class="cake-card mt-5">
    <img src="<?php echo $cakeImage; ?>" alt="<?php echo $cakeName; ?>">
    <h2 style="color: orange;"><?php echo $cakeName; ?></h2>
    <p><strong>Category:</strong> <?php echo $cakeCategory; ?></p>
    <p><strong>Price:</strong> ₹<?php echo $cakePrice; ?></p>
    <p class="about"><strong>About:</strong> <?php echo $cakeDescription; ?></p>
    <a href="Viewproduct.php" class="btn-back">Back to Cakes</a>
    <a href="register.php?cake_name=<?php echo urlencode($cakeName); ?>&category=<?php echo urlencode($cakeCategory); ?>&price=<?php echo $cakePrice; ?>" class="btn-order">Order Now!!</a>
  </div>
</body>
</html>

<?php include 'footer.php'; ?>
