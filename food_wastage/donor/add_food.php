<?php
session_start();
include("db_connect.php");

// Only donors can post food
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'donor') {
    header("Location: login_donor.php");
    exit;
}

$donor_id = $_SESSION['user'];

// Check if form submitted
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
            $sql = "INSERT INTO food_posts (donor_id, food_title, food_description, food_image, location, status) 
                    VALUES ('$donor_id', '$title', '$description', '$target', '$location', 'available')";
            if (mysqli_query($conn, $sql)) {
                $_SESSION['success'] = "✅ Food posted successfully!";
            } else {
                $_SESSION['error'] = "❌ Database error: " . mysqli_error($conn);
            }
        } else {
            $_SESSION['error'] = "❌ Failed to upload image.";
        }
    } else {
        $_SESSION['error'] = "❌ Please select an image.";
    }

    header("Location: donor_dashboard.php");
    exit;
} else {
    header("Location: donor_dashboard.php");
    exit;
}
?>
