<!-- Make sure these are in the HEAD section -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<nav class="navbar navbar-expand-sm navbar-light shadow-sm" style="background-color: #5f9ea0;">
  <div class="container">
    <!-- Left side navigation links -->
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="index.php">HOME</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php">PRODUCT</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="stock.php">STOCK</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="report.php">REPORT</a>
      </li>
    </ul>
    
    <!-- Right side menu and user profile dropdowns -->
    <ul class="navbar-nav ml-auto">
      <!-- Menu Dropdown - Fixed data-toggle attribute -->
      <li class="nav-item dropdown mr-2">
        <a class="nav-link dropdown-toggle" href="#" id="menuDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-bars mr-1"></i> MENU
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="menuDropdown">
          <a class="dropdown-item" href="dashboard.php">
            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
          </a>
          <a class="dropdown-item" href="orders.php">
            <i class="fas fa-shopping-cart mr-2"></i> Orders
          </a>
          <a class="dropdown-item" href="customers.php">
            <i class="fas fa-users mr-2"></i> Customers
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="../index.php" id="menuLoginLink"> <!-- CHANGED: login.php to index.php -->
            <i class="fas fa-sign-in-alt mr-2"></i> Login
          </a>
          <a class="dropdown-item text-danger" href="../logout.php" id="menuLogoutLink">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="help.php">
            <i class="fas fa-question-circle mr-2"></i> Help Center
          </a>
        </div>
      </li>
      
      <!-- User Profile Dropdown - Fixed data-toggle attribute -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle user-profile" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-user-circle mr-1"></i> sibomerci200@gmail.com
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="profile.php">
            <i class="fas fa-user mr-2"></i> My Profile
          </a>
          <a class="dropdown-item" href="settings.php">
            <i class="fas fa-cog mr-2"></i> Settings
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item text-danger" href="../logout.php">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
          </a>
        </div>
      </li>
    </ul>
  </div>
</nav>

<!-- JavaScript at the BOTTOM of the body -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
// Simple user state management
$(document).ready(function() {
  const isLoggedIn = true; // Change based on actual auth
  
  if (isLoggedIn) {
    $('#menuLoginLink').hide();
  } else {
    $('#menuLogoutLink').hide();
    $('.user-profile').hide();
  }
  
  // Initialize dropdowns explicitly (optional but can help)
  $('.dropdown-toggle').dropdown();
});
</script>