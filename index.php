<?php 
  session_start(); 

  if (!isset($_SESSION['username'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
  }
  if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['username']);
    header("location: login.php");
  }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Home</title>
  <link rel="stylesheet" type="text/css" href="style.css">

  <style>
      .product-container {
          display: flex;
          gap: 20px;
          padding: 20px;
          flex-wrap: wrap;
          justify-content: center;
      }
      .product-card {
          border: 1px solid #ddd;
          padding: 15px;
          width: 250px;
          border-radius: 10px;
          text-align: center;
          background: white;
      }
      .product-card img {
          width: 100%;
          height: 250px;
          object-fit: cover;
          border-radius: 10px;
      }
      .product-price {
          font-size: 18px;
          font-weight: bold;
          margin-top: 10px;
      }  /*  Buttons */
        .btn {
            display: block;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
            text-decoration: none;
            color: white;
            transition: 0.3s;
        }
        .cart-btn {
            background: #007bff;
        }
        .cart-btn:hover {
            background: #0056b3;
            transform: scale(1.05);
        }
        .buy-btn {
            background: #28a745;
        }
        .buy-btn:hover {
            background: #1e7e34;
            transform: scale(1.05);
        }
	  
  </style>


</head>
<body>

<div class="header">
  <h2>Home Page</h2>
  Welcome to BuyEase.com! Your one-stop shop for all your needs.
</div>

<div class="content">
    <?php if (isset($_SESSION['success'])) : ?>
      <div class="error success">
        <h3>
          <?php 
            echo $_SESSION['success']; 
            unset($_SESSION['success']);
          ?>
        </h3>
      </div>
    <?php endif ?>

    <?php if (isset($_SESSION['username'])) : ?>
      <p>Welcome <strong><?php echo $_SESSION['username']; ?></strong></p>
      <p><a href="index.php?logout='1'" style="color: red;">logout</a></p>
    <?php endif ?>
</div>


<!-- PRODUCT SECTION -->
<?php
  // database connection 
  $conn = mysqli_connect("localhost", "root", "", "buyease");

  $query = "SELECT * FROM products";
  $result = mysqli_query($conn, $query);
?>

<h2 style="text-align:center;">Products</h2>

<div class="product-container">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="product-card">
        <img src="<?php echo $row['imgLink']; ?>" alt="Product Image">
        <h3><?php echo $row['name']; ?></h3>
        <p class="product-price">BDT <?php echo $row['price']; ?></p>
        <p><?php echo $row['review']; ?></p>
         <!-- Add to Cart + Buy Now Buttons -->
        <a href="#" class="btn cart-btn">Add to Cart</a>
        <a href="#" class="btn buy-btn">Buy Now</a>
    </div>
<?php } ?>
</div>
<!--  PRODUCT SECTION ENDS HERE -->
<a href="add_product.php" class="btn cart-btn prdct_btn">Add New Product</a>


</body>
</html>
