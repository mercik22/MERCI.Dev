<?php

session_start(); // Start the session
if(!$_SESSION['user']){
  echo "<script>window.location.href='../index.php'</script>"; // CHANGED: ../login.php to ../index.php
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>home</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="jumbotron text-center">
    <?php
include 'menus.php'
    ?>
  <h1>INVENTORY MANAGEMENT SYSTEM</h1>
  <p>manage inventory in better way ! </p> 
  <p> Welcome <?php echo  $_SESSION['user'];  ?></p>
</div>
  
<div class="container">
    <div class="row">
  <div class="col-md-12">
  <img src="./baner.jpg" alt="" style="width:100%">
 
  </div>
    </div>
   
</div>

</body>
</html>