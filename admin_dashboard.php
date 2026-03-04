<?php
session_start();
$conn = new mysqli("localhost", "root", "", "coffee_shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM product ORDER BY Product_Id ASC");

$message = '';
if (isset($_SESSION['product_status'])) {
    $message = $_SESSION['message']; 
    unset($_SESSION['product_status']);
    unset($_SESSION['message']);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body {
      background-color: #fdfdfd;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 600px; 
      margin: 30px auto;
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2, h3 {
      color: #333;
    }
    form input, form textarea {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box; 
    }
    form input[type="submit"] {
      width: auto; 
      padding: 8px 15px; 
      background-color: #28a745;
      color: white;
      border: none;
      cursor: pointer;
      display: block; 
      margin-top: 10px; 
    }
    form input[type="submit"]:hover {
      background-color: #218838;
    }
    table {
      width: 100%; 
      border-collapse: collapse;
      margin-top: 16px;
    }
    table, th, td {
      border: 1px solid #ccc;
    }
    th, td {
      padding: 10px;
      text-align: center;
    }
    .logout-btn {
      float: right;
      margin-top: -40px;
    }
    .logout-btn a {
      background-color: #dc3545;
      color: white;
      padding: 8px 12px;
      text-decoration: none;
      border-radius: 6px;
    }
    .logout-btn a:hover {
      background-color: #c82333;
    }
    .delete-btn {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 5px 10px; 
        border-radius: 5px;
        cursor: pointer;
    }
    .delete-btn:hover {
        background-color: #c82333;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="logout-btn">
      <a href="logout.php">Logout</a>
    </div>
    <h2>Welcome, Admin</h2>

    <?php if (!empty($message)): ?>
      <script>
        alert("<?= htmlspecialchars($message) ?>");
      </script>
    <?php endif; ?>

    <h3>Add Product</h3>
    <form action="add_product.php" method="POST" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Product Name" required>
      <input type="number" name="amount" placeholder="Amount" required>
      <textarea name="description" placeholder="Product Description (not saved in DB)"></textarea>
      <input type="file" name="image" accept="image/*">
      <input type="submit" value="Add Product">
    </form>

    <h3>All Products</h3>
    <table>
      <tr><th>#</th><th>Name</th><th>Amount</th><th>Action</th></tr>
      <?php $row_number = 1; // Initialize a counter for display purposes ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row_number ?></td> <td><?= $row['Product Name'] ?></td>
          <td><?= $row['Amount'] ?></td>
          <td>
            <form action="delete_product.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
              <input type="hidden" name="product_id" value="<?= $row['Product_Id'] ?>"> <button type="submit" class="delete-btn">Delete</button>
            </form>
          </td>
        </tr>
      <?php $row_number++; // Increment the counter for the next row ?>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>