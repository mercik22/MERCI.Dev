<?php
include '../db.php';
session_start();
if(!$_SESSION['user']){
    header("Location: ../index.php"); // CHANGED: ../login.php to ../index.php
    exit();
}

// Handle form submissions
if(isset($_POST['save'])){
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    
    mysqli_query($con, "INSERT INTO products (name, description) VALUES('$name', '$description')");
    header("Location: products.php");
    exit();
}

if(isset($_POST['update'])){
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    
    mysqli_query($con, "UPDATE products SET name='$name', description='$description' WHERE id=$id");
    header("Location: products.php");
    exit();
}

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($con, "DELETE FROM products WHERE id=$id");
    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Product Management</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Modern Color Palette */
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --accent-color: #e74c3c;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
        }
        
        /* Base Styles */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        
        /* Jumbotron Styling */
        .jumbotron {
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--primary-color) 100%);
            color: white;
            border-radius: 0;
            padding: 2.5rem 1rem;
            margin-bottom: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .jumbotron h1 {
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .jumbotron p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        /* Main Container */
        .container {
            margin-top: 30px;
            margin-bottom: 50px;
        }
        
        /* Form Panel */
        .bg-info {
            background-color: var(--primary-color) !important;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 25px !important;
        }
        
        /* Form Elements */
        .form-control {
            border-radius: 4px;
            border: 1px solid #ced4da;
            transition: all 0.3s ease;
            padding: 10px 15px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        label {
            font-weight: 500;
            color: white;
            margin-bottom: 5px;
        }
        
        /* Buttons */
        .btn {
            border-radius: 4px;
            padding: 10px 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-success {
            background-color: var(--secondary-color);
        }
        
        .btn-success:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .btn-warning {
            background-color: #f39c12;
        }
        
        .btn-warning:hover {
            background-color: #e67e22;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .btn-danger {
            background-color: var(--accent-color);
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .btn-secondary {
            background-color: #95a5a6;
        }
        
        .btn-secondary:hover {
            background-color: #7f8c8d;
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
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
            transform: translateX(2px);
        }
        
        .table td, .table th {
            vertical-align: middle;
            padding: 12px 15px;
            border-top: 1px solid #eee;
        }
        
        /* Action Buttons */
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.875rem;
            margin: 0 3px;
        }
        
        /* Section Headings */
        h3 {
            color: var(--dark-color);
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
            background: var(--primary-color);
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
            
            .jumbotron {
                padding: 1.5rem 1rem;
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
    <p>PRODUCT PAGE</p> 
</div>
  
<div class="container">
    <div class="row">
        <div class="col-md-4 bg-info p-3">
            <?php if(!isset($_GET['edit'])): ?>
            <form method="post">
                <h3 class="text-white">ADD PRODUCT</h3>
                <input type="text" class="form-control" name="name" placeholder="Enter product name" required><br>
                <label>Description</label>
                <textarea class="form-control" name="description" rows="3" required></textarea>
                <button class="btn btn-success col-md-12 mt-3" type="submit" name="save">Save</button>
            </form>
            <?php else: 
                $id = (int)$_GET['edit'];
                $edit_result = mysqli_query($con, "SELECT * FROM products WHERE id=$id");
                $edit_row = mysqli_fetch_assoc($edit_result);
            ?>
            <form method="post">
                <h3 class="text-white">EDIT PRODUCT</h3>
                <input type="hidden" name="id" value="<?= $edit_row['id'] ?>">
                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($edit_row['name']) ?>" required><br>
                <label>Description</label>
                <textarea class="form-control" name="description" rows="3" required><?= htmlspecialchars($edit_row['description']) ?></textarea>
                <button class="btn btn-warning col-md-12 mt-3" type="submit" name="update">Update</button>
                <a href="products.php" class="btn btn-secondary col-md-12 mt-2">Cancel</a>
            </form>
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <h3>List of Products</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="bg-info text-white">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($con, "SELECT * FROM products");
                        while($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="products.php?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="products.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </div>
                            </td>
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