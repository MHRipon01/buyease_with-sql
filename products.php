<?php
$connection = mysqli_connect("localhost", "root", "", "buyease");

// Fetch products
$query = "SELECT * FROM products";
$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        .container {
            display: flex;
            gap: 20px;
            padding: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .product {
            border: 1px solid #ddd;
            padding: 15px;
            width: 250px;
            border-radius: 8px;
            text-align: center;
            background: #fff;
        }
        img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
        }
        .price {
            font-weight: bold;
            margin-top: 10px;
        }

        /* 🔥 Buttons */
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

<h2 style="text-align:center;">Product List</h2>

<div class="container">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="product">
        <img src="<?php echo $row['imgLink']; ?>" alt="<?php echo $row['name']; ?>">
        <h3><?php echo $row['name']; ?></h3>
        <p class="price">Price: BDT <?php echo $row['price']; ?></p>
        <p><?php echo $row['review']; ?></p>

        <!-- 🔥 Add to Cart + Buy Now Buttons -->
        <a href="#" class="btn cart-btn">Add to Cart</a>
        <a href="#" class="btn buy-btn">Buy Now</a>
    </div>
<?php } ?>
</div>

</body>
</html>
