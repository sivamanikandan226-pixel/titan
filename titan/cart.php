<?php
session_start();

// CHECK LOGIN
if(!isset($_SESSION['user'])){
  header("Location: index.php");
  exit();
}

// REMOVE ITEM
if(isset($_GET['remove'])){
  $index = $_GET['remove'];
  unset($_SESSION['cart'][$index]);
}

// BUY ALL
$msg="";
if(isset($_POST['buy'])){
  $msg="Order Placed Successfully ✅";
  $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>
</head>
<body>

<h2><?php echo $_SESSION['user']; ?>'s Cart 🛒</h2>

<a href="products.php">← Back to Products</a>

<p><?php echo $msg; ?></p>

<?php
if(!empty($_SESSION['cart'])){
  foreach($_SESSION['cart'] as $i => $item){
    echo $item;
    echo " <a href='cart.php?remove=$i'>❌ Remove</a><br><br>";
  }
?>
<form method="POST">
  <button name="buy">Buy All</button>
</form>

<?php
}else{
  echo "Cart is empty";
}
?>

</body>
</html>