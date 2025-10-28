<?php
include './db.php';
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-container {
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      background: linear-gradient(135deg, #17a2b8, #5bc0de);
    }
    .login-header {
      background-color: rgba(255, 255, 255, 0.1);
      padding: 20px;
      text-align: center;
    }
    .login-header h3 {
      margin: 0;
      color: white;
      font-weight: 600;
    }
    .login-form {
      padding: 30px;
      background-color: white;
    }
    .form-control {
      border-radius: 20px;
      padding: 12px 20px;
      border: 1px solid #ddd;
      transition: all 0.3s;
    }
    .form-control:focus {
      border-color: #5bc0de;
      box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
    }
    .btn-login {
      border-radius: 20px;
      padding: 10px;
      font-weight: 600;
      letter-spacing: 1px;
      background-color: #28a745;
      border: none;
      transition: all 0.3s;
    }
    .btn-login:hover {
      background-color: #218838;
      transform: translateY(-2px);
    }
    .signup-link {
      display: block;
      text-align: center;
      margin-top: 15px;
      color: #6c757d;
      transition: all 0.3s;
    }
    .signup-link:hover {
      color: #17a2b8;
      text-decoration: none;
    }
    .input-icon {
      position: relative;
    }
    .input-icon i {
      position: absolute;
      left: 15px;
      top: 12px;
      color: #6c757d;
    }
    .input-icon input {
      padding-left: 40px;
    }
  </style>
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6 mt-5">
            <div class="login-container">
                <div class="login-header">
                    <h3>Welcome Back!</h3>
                </div>
                <div class="login-form">
                    <form action="index.php" method="post"> <!-- CHANGED: login.php to index.php -->
                        <div class="form-group input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                        </div>
                        <div class="form-group input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button class="btn btn-login btn-block mt-4" type="submit" name="login">LOGIN</button>
                        <a class="signup-link" href="register.php">Don't have an account? Sign up</a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</body>
</html>
<?php
if(isset($_POST['login'])){

    $email=$_POST['email'];
    $password=$_POST['password'];

    $result=mysqli_query($con,"select * from users where email='$email' 
    and password='$password'");

$count=mysqli_num_rows($result);
 
if($count==1){
  $_SESSION['user']=$email;
  echo "<script>window.location.href='./Dashboard/index.php'</script>";
}else{
  echo "<script>alert('Incorrect credentials')</script>";
}
  }

?>