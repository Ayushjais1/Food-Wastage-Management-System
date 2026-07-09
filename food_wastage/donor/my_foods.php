<?php
session_start();
include("db_connect.php");

// Only donors can access
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'donor') {
    header("Location: login_donor.php");
    exit;
}

$donor_id = $_SESSION['user'];

// Handle delete request (optional)
if (isset($_GET['delete_id'])) {
    $food_id = intval($_GET['delete_id']);
    // Only delete if this donor owns the post
    $check_sql = "SELECT * FROM food_posts WHERE id='$food_id' AND donor_id='$donor_id'";
    $check_result = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_result) > 0){
        $delete_sql = "DELETE FROM food_posts WHERE id='$food_id'";
        mysqli_query($conn, $delete_sql);
        $_SESSION['success'] = "✅ Food post deleted!";
    }
    header("Location: my_foods.php");
    exit;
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
<title>My Foods | FWMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include_once "includes/header.php"; ?>

<div class="container my-5">
  <h2 class="text-center text-success mb-4">🍲 My Food Posts</h2>

  <!-- Success/Error Messages -->
  <?php
  if(isset($_SESSION['success'])){
      echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
      unset($_SESSION['success']);
  }
  if(isset($_SESSION['error'])){
      echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
      unset($_SESSION['error']);
  }
  ?>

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
              <a href="my_foods.php?delete_id=<?php echo $post['id']; ?>" 
                 class="btn btn-danger w-100 mt-2"
                 onclick="return confirm('Are you sure you want to delete this post?');">
                 🗑 Delete
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-center">You haven't posted any food yet.</p>
    <?php endif; ?>
  </div>
</div>

<?php include_once "includes/footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
