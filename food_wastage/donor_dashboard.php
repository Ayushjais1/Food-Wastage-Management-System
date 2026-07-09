<?php
session_start();
include("db_connect.php");

// Check if donor is logged in
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'donor') {
    header("Location: login_donor.php");
    exit;
}

$donor_id = $_SESSION['user'];
$success = "";
$error = "";

// Handle food post form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['food_title']);
    $description = mysqli_real_escape_string($conn, $_POST['food_description']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    // Handle image upload
    if (isset($_FILES['food_image']) && $_FILES['food_image']['error'] == 0) {
        $filename = time() . '_' . $_FILES['food_image']['name'];
        $target = "uploads/" . $filename;

        if (move_uploaded_file($_FILES['food_image']['tmp_name'], $target)) {
            // Insert into DB
            $sql = "INSERT INTO food_posts (donor_id, food_title, food_description, food_image, location) 
                    VALUES ('$donor_id', '$title', '$description', '$target', '$location')";
            if (mysqli_query($conn, $sql)) {
                $success = "✅ Food posted successfully!";
            } else {
                $error = "❌ Database error: " . mysqli_error($conn);
            }
        } else {
            $error = "❌ Failed to upload image.";
        }
    } else {
        $error = "❌ Please select an image.";
    }
}

// Fetch donor's food posts
$posts_sql = "SELECT * FROM food_posts WHERE donor_id='$donor_id' ORDER BY created_at DESC";
$posts_result = mysqli_query($conn, $posts_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donor Dashboard | FWMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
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
        <li class="nav-item">
          <a class="nav-link" href="logout.php">🚪 Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="text-center text-success mb-4">Welcome, <?php echo $_SESSION['name']; ?>! 👤</h2>

  <!-- Success/Error Messages -->
  <?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <!-- Add Food Form -->
  <div class="card shadow mb-5 p-4">
    <h4 class="mb-3">➕ Add Food</h4>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Food Title</label>
        <input type="text" name="food_title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="food_description" class="form-control" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Upload Image</label>
        <input type="file" name="food_image" class="form-control" accept="image/*" required>
      </div>
      <button type="submit" class="btn btn-success">Post Food</button>
    </form>
  </div>

  <!-- Donor's Food Posts -->
  <h4 class="mb-3">📋 My Food Posts</h4>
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
              <p class="text-info"><b>Status:</b> <?php echo ucfirst($post['status']); ?></p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-center">You haven't posted any food yet.</p>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
