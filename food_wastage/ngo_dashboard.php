<?php
session_start();
include("db_connect.php");

// Check if NGO is logged in
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'ngo') {
    header("Location: login_ngo.php");
    exit;
}

$ngo_id = $_SESSION['user'];
$success = "";
$error = "";

// Handle claiming a food post
if (isset($_GET['claim_id'])) {
    $food_id = intval($_GET['claim_id']);

    // Check if food is available
    $check_sql = "SELECT * FROM food_posts WHERE id='$food_id' AND status='available'";
    $check_result = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_result) > 0){
        // Update status to claimed
        $update_sql = "UPDATE food_posts SET status='claimed' WHERE id='$food_id'";
        if(mysqli_query($conn, $update_sql)){
            // Insert into claims table
            $insert_sql = "INSERT INTO claims (food_id, ngo_id) VALUES ('$food_id', '$ngo_id')";
            mysqli_query($conn, $insert_sql);
            $success = "✅ Food claimed successfully!";
        } else {
            $error = "❌ Failed to claim food.";
        }
    } else {
        $error = "❌ Food is already claimed or does not exist.";
    }
}

// Fetch available food posts
$posts_sql = "SELECT food_posts.*, users.name AS donor_name FROM food_posts 
              JOIN users ON food_posts.donor_id = users.id 
              WHERE food_posts.status='available' ORDER BY food_posts.created_at DESC";
$posts_result = mysqli_query($conn, $posts_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NGO Dashboard | FWMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🍲 FWMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="logout.php">🚪 Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="text-center text-primary mb-4">Welcome, <?php echo $_SESSION['name']; ?>! 🤝</h2>

  <!-- Success/Error Messages -->
  <?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <!-- Available Food Posts -->
  <h4 class="mb-3">🥗 Available Food Donations</h4>
  <div class="row">
    <?php if(mysqli_num_rows($posts_result) > 0): ?>
      <?php while($post = mysqli_fetch_assoc($posts_result)): ?>
        <div class="col-md-4 mb-4">
          <div class="card shadow">
            <img src="<?php echo $post['food_image']; ?>" class="card-img-top" alt="Food Image">
            <div class="card-body">
              <h5 class="card-title"><?php echo $post['food_title']; ?></h5>
              <p class="card-text"><?php echo substr($post['food_description'],0,100); ?>...</p>
              <p class="text-muted"><b>Location:</b> <?php echo $post['location']; ?></p>
              <p class="text-muted"><b>Donor:</b> <?php echo $post['donor_name']; ?></p>
              <a href="ngo_dashboard.php?claim_id=<?php echo $post['id']; ?>" 
                 class="btn btn-primary w-100">✅ Claim Food</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-center">No food donations available at the moment.</p>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
