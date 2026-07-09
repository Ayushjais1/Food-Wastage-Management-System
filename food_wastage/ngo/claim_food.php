<?php
session_start();
include("db_connect.php");

// ✅ Step 1: Check if NGO is logged in
if(!isset($_SESSION['ngo_id'])){
    header("Location: login_ngo.php");
    exit();
}

// ✅ Step 2: Get the food ID from URL
if(isset($_GET['food_id'])){
    $food_id = intval($_GET['food_id']); // sanitize input
    $ngo_id = $_SESSION['ngo_id'];

    // ✅ Step 3: Update the food post status to 'claimed'
    $update_sql = "UPDATE food_posts SET status='claimed' WHERE id=$food_id AND status='available'";
    $update_result = mysqli_query($conn, $update_sql);

    if($update_result && mysqli_affected_rows($conn) > 0){
        // ✅ Step 4: Insert into claims table
        $insert_sql = "INSERT INTO claims (food_id, ngo_id) VALUES ($food_id, $ngo_id)";
        mysqli_query($conn, $insert_sql);

        // ✅ Step 5: Redirect back with success message
        $_SESSION['msg'] = "Food claimed successfully!";
        header("Location: ngo_dashboard.php");
        exit();
    } else {
        $_SESSION['msg'] = "Sorry, this food is already claimed or does not exist.";
        header("Location: ngo_dashboard.php");
        exit();
    }

} else {
    // No food_id provided
    $_SESSION['msg'] = "Invalid request!";
    header("Location: ngo_dashboard.php");
    exit();
}
?>
