<?php
include '../db.php';
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Stock Reports</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <style>
    :root {
      --primary-color: #3498db;
      --secondary-color: #2980b9;
      --accent-color: #e74c3c;
      --light-color: #ecf0f1;
      --dark-color: #2c3e50;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f5f5;
      color: #333;
    }
    
    .jumbotron {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 2rem 1rem;
      margin-bottom: 2rem;
      border-radius: 0;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .jumbotron h1 {
      font-weight: 700;
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
    }
    
    .container {
      margin-bottom: 3rem;
    }
    
    h3 {
      color: var(--dark-color);
      margin-bottom: 1.5rem;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid var(--primary-color);
    }
    
    .table {
      border-radius: 5px;
      overflow: hidden;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      margin-bottom: 2rem;
    }
    
    .table th {
      background-color: var(--primary-color) !important;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .table td, .table th {
      vertical-align: middle;
      padding: 12px 15px;
    }
    
    .table tr:nth-child(even) {
      background-color: rgba(52, 152, 219, 0.05);
    }
    
    .table tr:hover {
      background-color: rgba(52, 152, 219, 0.1);
    }
    
    .bg-info {
      background-color: var(--primary-color) !important;
    }
    
    .stock-in {
      color: #27ae60;
      font-weight: bold;
    }
    
    .stock-out {
      color: var(--accent-color);
      font-weight: bold;
    }
    
    .stock-status {
      font-weight: bold;
    }
    
    .stock-positive {
      color: #27ae60;
    }
    
    .stock-warning {
      color: #f39c12;
    }
    
    .stock-danger {
      color: var(--accent-color);
    }
    
    .card {
      border: none;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
      transition: transform 0.3s ease;
    }
    
    .card:hover {
      transform: translateY(-5px);
    }
    
    .card-header {
      background-color: var(--primary-color);
      color: white;
      font-weight: 600;
      border-radius: 8px 8px 0 0 !important;
    }
    
    @media (max-width: 768px) {
      .jumbotron {
        padding: 1.5rem 1rem;
      }
      
      .jumbotron h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

<div class="jumbotron text-center">
    <?php include 'menus.php' ?>
  <h1>INVENTORY MANAGEMENT SYSTEM</h1>
  <p>REPORT PAGE</p> 
</div>
  
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Stock In Report</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="bg-info text-white">
                                <th>Product Name</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($con, "SELECT products.name, stock.quantity, stock.type
                                FROM products, stock WHERE products.id = stock.product_id AND type = 'in'");
                            while($row = mysqli_fetch_array($result)) {
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td class="stock-in">+<?php echo htmlspecialchars($row['quantity']); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Stock Out Report</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="bg-info text-white">
                                <th>Product Name</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($con, "SELECT products.name, stock.quantity, stock.type
                                FROM products, stock WHERE products.id = stock.product_id AND type = 'out'");
                            while($row = mysqli_fetch_array($result)) {
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td class="stock-out">-<?php echo htmlspecialchars($row['quantity']); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-12 mt-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Stock Status Overview</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="bg-info text-white">
                                <th>Product Name</th>
                                <th>Total Stock In</th>
                                <th>Total Stock Out</th>
                                <th>Current In Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($con, "SELECT 
                                products.name,
                                SUM(CASE WHEN stock.type = 'in' THEN stock.quantity ELSE 0 END) AS total_in,
                                SUM(CASE WHEN stock.type = 'out' THEN stock.quantity ELSE 0 END) AS total_out
                                FROM products
                                INNER JOIN stock ON products.id = stock.product_id
                                GROUP BY products.name");
                            while($row = mysqli_fetch_array($result)) {
                                $current_stock = $row['total_in'] - $row['total_out'];
                                $stock_class = 'stock-positive';
                                if ($current_stock < 10) {
                                    $stock_class = $current_stock <= 0 ? 'stock-danger' : 'stock-warning';
                                }
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td class="stock-in"><?php echo htmlspecialchars($row['total_in']); ?></td>
                                <td class="stock-out"><?php echo htmlspecialchars($row['total_out']); ?></td>
                                <td class="stock-status <?php echo $stock_class; ?>">
                                    <?php echo $current_stock; ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>