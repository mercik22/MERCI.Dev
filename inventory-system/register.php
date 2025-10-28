<?php
include './db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Sign Up</title>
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
      --success-color: #2ecc71;
      --light-color: #f8f9fa;
      --dark-color: #343a40;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      background-image: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
    }
    
    .container {
      max-width: 1200px;
    }
    
    .signup-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: all 0.3s ease;
      border: none;
    }
    
    .signup-card:hover {
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
      transform: translateY(-5px);
    }
    
    .signup-header {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 20px;
      text-align: center;
    }
    
    .signup-header h3 {
      margin: 0;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    
    .signup-body {
      padding: 30px;
    }
    
    .form-control {
      border-radius: 5px;
      padding: 12px 15px;
      border: 1px solid #e0e0e0;
      transition: all 0.3s;
    }
    
    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    .btn-signup {
      background-color: var(--success-color);
      border: none;
      border-radius: 5px;
      padding: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s;
    }
    
    .btn-signup:hover {
      background-color: #27ae60;
      transform: translateY(-2px);
    }
    
    .login-link {
      color: var(--primary-color);
      text-decoration: none;
      display: inline-block;
      margin-top: 15px;
      transition: all 0.3s;
    }
    
    .login-link:hover {
      color: var(--secondary-color);
      text-decoration: underline;
      transform: translateX(3px);
    }
    
    .input-group {
      position: relative;
      margin-bottom: 20px;
    }
    
    .input-icon {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: #95a5a6;
    }
    
    .form-control.with-icon {
      padding-left: 40px;
    }
    
    @media (max-width: 768px) {
      .signup-card {
        margin: 20px;
      }
      
      .col-md-3 {
        display: none;
      }
      
      .col-md-6 {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="signup-card">
                <div class="signup-header">
                    <h3>CREATE YOUR ACCOUNT</h3>
                </div>
                <div class="signup-body">
                    <form action="register.php" method="post">
                        <div class="input-group">
                            <input type="text" name="firstname" class="form-control" placeholder="First Name" required>
                        </div>
                        <div class="input-group">
                            <input type="text" name="lastname" class="form-control" placeholder="Last Name" required>
                        </div>
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" placeholder="Password" required minlength="6">
                        </div>
                        
                        <button class="btn btn-signup btn-block mt-4" type="submit" name='save'>
                            SIGN UP
                        </button>
                        
                        <div class="text-center mt-3">
                            <a href="index.php" class="login-link"> <!-- CHANGED: login.php to index.php -->
                                Already have an account? Login here
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php
if(isset($_POST['save'])){
    // Sanitize user inputs
    $firstname = mysqli_real_escape_string($con, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($con, $_POST['lastname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $ok = mysqli_query($con, "INSERT INTO users VALUES(null, '$firstname', '$lastname', '$email', '$hashed_password')");
    
    if($ok){
        echo "<script>
                alert('Registration successful! You can now login.');
                window.location.href = 'index.php'; // CHANGED: login.php to index.php
              </script>";
    } else {
        echo "<script>alert('Error: ".mysqli_error($con)."')</script>";
    }
}

?>