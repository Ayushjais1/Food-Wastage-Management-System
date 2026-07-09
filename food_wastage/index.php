<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food Wastage Management System</title>
  
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- External CSS (create style.css later) -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="index.php">Food Wasage Management System 🍍</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <?php if(isset($_SESSION['user'])): ?>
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
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="bg-light text-dark py-5 text-center">
    <div class="container">
      <h1 class="display-4 fw-bold">🌍 Food Wastage Management System</h1>
      <p class="lead">Connecting Donors & NGOs to minimize food wastage and feed the needy.</p>
      <a href="login_donor.php" class="btn btn-primary btn-lg m-2">Donor Login</a>
      <a href="login_ngo.php" class="btn btn-success btn-lg m-2">NGO Login</a>
    </div>
  </header>

  <!-- Features Section -->
  <section class="container my-5">
    <div class="row text-center">
      <div class="col-md-4">
        <img src="uploads/food_donation.jpg" 
             class="img-fluid rounded shadow" alt="Food Donation">
        <h4 class="mt-3">Donate Food</h4>
        <p>Donors can share surplus food with NGOs to reduce wastage.</p>
      </div>
      <div class="col-md-4">
        <img src="uploads/helping_hand.jpg" 
             class="img-fluid rounded shadow" alt="Helping Hand">
        <h4 class="mt-3">Help the Needy</h4>
        <p>NGOs distribute food to those in need with just a click.</p>
      </div>
      <div class="col-md-4">
        <img src="uploads/community_service.jpg" 
             class="img-fluid rounded shadow" alt="Community Service">
        <h4 class="mt-3">Build Community</h4>
        <p>Join hands in creating a hunger-free society together.</p>
      </div>
    </div>
  </section>

  <!-- Dynamic Food Posts Section -->
  <section class="container my-5">
    <h2 class="text-center mb-4">🥗 Available Food Donations</h2>
    <div class="row">
      <?php
      // Database connection
      include("db_connect.php");

      $sql = "SELECT * FROM food_posts WHERE status='available' ORDER BY created_at DESC LIMIT 6";

      $result = mysqli_query($conn, $sql);

      if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
          echo '
          <div class="col-md-4 mb-4">
            <div class="card shadow">
              <img src="'.$row['food_image'].'" class="card-img-top" alt="Food Image">
              <div class="card-body">
                <h5 class="card-title">'.$row['food_title'].'</h5>
                <p class="card-text">'.substr($row['food_description'],0,100).'...</p>
                <p class="text-muted"><b>Location:</b> '.$row['location'].'</p>
              </div>
            </div>
          </div>';
        }
      } else {
        echo "<p class='text-center'>No food donations available right now.</p>";
      }
      ?>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-success text-white text-center py-3">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Food Wastage Management System | Designed By Prakhar Praveen and Shyam Mohan Vishwakarma</p>
  </footer>

  <!-- Bootstrap JS + Inline JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
</body>
</html>
