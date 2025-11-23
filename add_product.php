<?php
session_start();


// Db cnnctn
$conn = mysqli_connect("localhost", "root", "", "buyease");

// Whn form is sbmttd
if (isset($_POST['add_product'])) {
    $name     = $_POST['name'];
    $imgLink  = $_POST['imgLink'];
    $price    = $_POST['price'];
    $review   = $_POST['review'];

    // Insrtng query
    $query = "INSERT INTO products (name, imgLink, price, review) 
              VALUES ('$name', '$imgLink', '$price', '$review')";

    if (mysqli_query($conn, $query)) {
        $success = "Product added successfully!";
    } else {
        $error = "Failed to add product!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
        }
        .form-box {
            width: 400px;
            margin: auto;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
            background: #f8f8f8;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: green;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: darkgreen;
        }
        .msg {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }
        .success { background: #c8f7c5; }
        .error { background: #f7c5c5; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Add New Product</h2>

<div class="form-box">

    <?php if(isset($success)) { echo "<div class='msg success'>$success</div>"; } ?>
    <?php if(isset($error)) { echo "<div class='msg error'>$error</div>"; } ?>

    <form action="" method="POST">

        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Image Link (URL)</label>
        <input type="text" name="imgLink" required>

        <label>Price (BDT)</label>
        <input type="number" name="price" required>

        <label>Review</label>
        <textarea name="review" rows="3" required></textarea>

        <button type="submit" name="add_product">Add Product</button>
    </form>
</div>

</body>
</html>
