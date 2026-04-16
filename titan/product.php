<?php
session_start();
$conn = new mysqli("localhost","root","","titan");

// CHECK LOGIN
if(!isset($_SESSION['user'])){
  header("Location: index.php");
  exit();
}

// CREATE PRODUCTS
$conn->query("CREATE TABLE IF NOT EXISTS products (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
price INT
)");

// INSERT PRODUCTS
$conn->query("INSERT INTO products(name,price)
SELECT * FROM (SELECT 'Watch',1000) AS temp
WHERE NOT EXISTS (SELECT name FROM products WHERE name='Watch')");

$conn->query("INSERT INTO products(name,price)
SELECT * FROM (SELECT 'Bag',500) AS temp
WHERE NOT EXISTS (SELECT name FROM products WHERE name='Bag')");

$conn->query("INSERT INTO products(name,price)
SELECT * FROM (SELECT 'Shoes',1500) AS temp
WHERE NOT EXISTS (SELECT name FROM products WHERE name='Shoes')");

// ADD TO CART
if(isset($_POST['add'])){
  $item = $_POST['product'];

  if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
  }

  $_SESSION['cart'][] = $item;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="cart.php">Go to Cart 🛒</a>

<h3>Products</h3>

<?php
$res=$conn->query("SELECT * FROM products");
while($row=$res->fetch_assoc()){
?>
<form method="POST">
  <?php echo $row['name']." - ₹".$row['price']; ?><br>
  <input type="hidden" name="product" value="<?php echo $row['name']; ?>">
  <button name="add">Add to Cart</button>
</form>
<hr>
<?php } ?>

</body>
</html>