<?php
include '../db.php';
session_start();
if(!$_SESSION['user']){
  echo "<script>window.location.href='../index.php'</script>"; // CHANGED: ../login.php to ../index.php
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Stock Management</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    /* Modern Color Scheme */
    :root {
      --primary: #3498db;
      --secondary: #2ecc71;
      --danger: #e74c3c;
      --dark: #2c3e50;
      --light: #ecf0f1;
    }
    
    /* Base Styles */
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    /* Header Styling */
    .jumbotron {
      background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
      color: white;
      border-radius: 0;
      padding: 2rem 1rem;
      margin-bottom: 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .jumbotron h1 {
      font-weight: 700;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }
    
    /* Form Panel */
    .bg-info {
      background-color: var(--primary) !important;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    /* Form Elements */
    .form-control {
      border-radius: 4px;
      border: 1px solid #ced4da;
      transition: all 0.3s;
      padding: 10px 15px;
    }
    
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    select.form-control {
      height: calc(2.25rem + 12px);
    }
    
    /* Buttons */
    .btn {
      border-radius: 4px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s;
      border: none;
      padding: 10px 20px;
    }
    
    .btn-success {
      background-color: var(--secondary);
    }
    
    .btn-success:hover {
      background-color: #27ae60;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    /* Table Styling */
    .table {
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    
    .table thead th {
      background-color: var(--primary);
      color: white;
      font-weight: 600;
      border: none;
    }
    
    .table tbody tr {
      transition: all 0.2s;
    }
    
    .table tbody tr:hover {
      background-color: rgba(52, 152, 219, 0.05);
    }
    
    /* Stock Type Indicators */
    .stock-in {
      color: var(--secondary);
      font-weight: 600;
    }
    
    .stock-out {
      color: var(--danger);
      font-weight: 600;
    }
    
    /* Section Headings */
    h3 {
      color: var(--dark);
      margin-bottom: 20px;
      font-weight: 600;
      position: relative;
      padding-bottom: 10px;
    }
    
    h3:after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 50px;
      height: 3px;
      background: var(--primary);
    }
    
    h3.text-white:after {
      background: white;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
      .container {
        margin-top: 15px;
      }
      
      .col-md-4, .col-md-8 {
        padding: 15px;
      }
      
      .table-responsive {
        overflow-x: auto;
      }
    }
  </style>
</head>
<body>

<div class="jumbotron text-center">
    <?php include 'menus.php' ?>
    <h1>INVENTORY MANAGEMENT SYSTEM</h1>
    <p>STOCK PAGE</p> 
</div>
  
<div class="container">
    <div class="row">
        <div class="col-md-4 bg-info p-3">
            <form action="stock.php" method="post">
                <h3 class="text-white">RECORD STOCK</h3>
                <select name="product_id" class="form-control" required>
                    <option value="" disabled selected>Select Product</option>
                    <?php
                    $products = mysqli_query($con, "SELECT * FROM products");
                    while($product = mysqli_fetch_assoc($products)):
                    ?>
                    <option value="<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></option>
                    <?php endwhile; ?>
                </select><br>
                <input type="number" name="quantity" class="form-control" placeholder="Quantity" required><br>
                <select name="type" class="form-control" required>
                    <option value="in">Stock In</option>
                    <option value="out">Stock Out</option>
                </select><br>
                <input type="date" name="date" class="form-control" required><br>
                <button class="btn btn-success col-md-12" type="submit" name="save">Save</button>
            </form>
        </div>
        <div class="col-md-8">
            <h3>Stock History</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="bg-info text-white">
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Type</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($con, "SELECT s.*, p.name as product_name 
                                                     FROM stock s 
                                                     JOIN products p ON s.product_id = p.id 
                                                     ORDER BY s.date DESC");
                        while($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><?= $row['quantity'] ?></td>
                            <td>
                                <span class="<?= $row['type'] == 'in' ? 'stock-in' : 'stock-out' ?>">
                                    <?= strtoupper($row['type']) ?>
                                </span>
                            </td>
                            <td><?= date('M j, Y', strtotime($row['date'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php
if(isset($_POST['save'])){
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $date = mysqli_real_escape_string($con, $_POST['date']);
    
    mysqli_query($con, "INSERT INTO stock (product_id, quantity, type, date) 
                       VALUES($product_id, $quantity, '$type', '$date')");
    
    echo "<script>window.location.href='stock.php'</script>";
}
?>