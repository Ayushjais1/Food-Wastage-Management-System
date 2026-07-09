<?php
session_start();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🍲 FWMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user'])): ?>
            <?php if($_SESSION['role'] == 'donor'): ?>
                <li class="nav-item">
                  <a class="nav-link" href="donor_dashboard.php">🏠 Dashboard</a>
                </li>
            <?php elseif($_SESSION['role'] == 'ngo'): ?>
                <li class="nav-item">
                  <a class="nav-link" href="ngo_dashboard.php">🏠 Dashboard</a>
                </li>
            <?php endif; ?>
            <li class="nav-item">
              <a class="nav-link" href="logout.php">🚪 Logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="login_donor.php">👤 Donor Login</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login_ngo.php">🤝 NGO Login</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="register_donor.php">📝 Donor Sign Up</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="register_ngo.php">📝 NGO Sign Up</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
