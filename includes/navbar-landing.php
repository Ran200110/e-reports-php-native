<?php
$nama = $_SESSION['username'] ?? 'Guest';
$role = $_SESSION['role'] ?? 'guest';

$dashboardLink = ($role === 'admin') ? 'admin/dashboard.php' : 'users/dashboard.php';

?>
<header class="mb-5">
  <div class="header-top">
    <div class="container d-flex justify-content-between align-items-center">
      
      <!-- Logo + Text -->
      <div class="avatar avatar-md2 d-flex align-items-center gap-2">
        <a href="index.php">
          <img src="./assets/img/pp.png" alt="Logo" class="logo-img" style="width: 50px">
        </a>
        <h4 class="logo-text mb-0">E-Reports</h4>
      </div>

      <!-- User Dropdown -->
      <div class="header-top-right d-flex align-items-center">
        <div class="dropdown me-3">
          <a href="#" id="topbarUserDropdown" class="user-dropdown d-flex align-items-center dropend dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="avatar avatar-md2">
              <img src="./assets/mazer/compiled/jpg/1.jpg" alt="Avatar">
            </div>
            <div class="text ms-2">
              <h6 class="user-dropdown-name mb-0"><?php echo $nama; ?></h6>
              <p class="user-dropdown-status text-sm text-muted mb-0"><?php echo $role; ?></p>
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="topbarUserDropdown">
            <?php if ($role === 'guest') : ?>
              <li><a class="dropdown-item" href="login.php">Login</a></li>
              <hr class="dropdown-divider">
              <li><a class="dropdown-item" href="register.php">Register</a></li>
            <?php else : ?>
              <li><a class="dropdown-item" href="<?php echo $dashboardLink; ?>">My Dashboard</a></li>
              <hr class="dropdown-divider">
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            <?php endif; ?>
          </ul>
        </div>

        <!-- Burger button -->
        <a href="#" class="burger-btn d-block d-xl-none">
          <i class="bi bi-justify fs-3"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- Navbar -->
  <nav class="main-navbar">
    <div class="container">
      <ul>
        <li class="menu-item"><a href="index.php" class="menu-link"><span><i class="bi bi-house-fill"></i> Home</span></a></li>
        <li class="menu-item"><a href="about.php" class="menu-link"><span><i class="bi bi-info-circle-fill"></i> About</span></a></li>
        <li class="menu-item"><a href="service.php" class="menu-link"><span><i class="bi bi-gear-fill"></i> Services</span></a></li>
      </ul>
    </div>
  </nav>
</header>
