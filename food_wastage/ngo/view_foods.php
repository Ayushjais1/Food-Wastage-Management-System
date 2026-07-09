<?php
session_start();
include("db_connect.php");
include("includes/header.php"); // optional, if you have a header

// Check if the user is logged in as an NGO
if (!isset($_SESSION['ngo_id'])) {
    // Redirect or show an error if not logged in as an NGO
    header("Location: login_ngo.php");
    exit();
}

?>

<div class="container my-5">
    <h2 class="text-center mb-4">🥗 Available Food Donations</h2>

    <?php
    // SQL: fetch available foods along with donor info
    $sql = "SELECT f.id, f.food_title, f.food_description, f.food_image, f.location, 
                    u.name AS donor_name, u.phone AS donor_phone
            FROM food_posts f
            JOIN users u ON f.donor_id = u.id
            WHERE f.status='available'
            ORDER BY f.created_at DESC";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo '<div class="row">';
        while ($row = mysqli_fetch_assoc($result)) {

            echo '
            <div class="col-md-4 mb-4">
                <div class="card shadow">
                    <img src="'.$row['food_image'].'" class="card-img-top" alt="Food Image">
                    <div class="card-body">
                        <h5 class="card-title">'.$row['food_title'].'</h5>
                        <p class="card-text">'.substr($row['food_description'], 0, 100).'...</p>
                        <p class="text-muted"><b>Location:</b> '.$row['location'].'</p>
                        <p class="text-muted"><b>Donor:</b> '.$row['donor_name'].'</p>
                        <p class="text-muted"><b>Phone:</b> '.$row['donor_phone'].'</p>';

            // Show claim button only for logged-in NGOs
            if (isset($_SESSION['ngo_id'])) {
                echo '<a href="claim_food.php?food_id='.$row['id'].'" class="btn btn-success mt-2">Claim Food</a>';
            }

            echo '</div></div></div>';
        }
        echo '</div>';
    } else {
        echo "<p class='text-center'>No food donations available right now.</p>";
    }
    ?>
</div>

<?php
include("includes/footer.php"); // optional
?>