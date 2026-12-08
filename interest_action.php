<?php
session_start();

// Ensure user is logged in
if(!isset($_SESSION["xx"])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION["xx"]; // Logged-in user's email

// DB Connection
$conn = mysqli_connect("localhost","root","","matrimonial");
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}

// Validate input
if(isset($_GET['id']) && isset($_GET['action'])){
    $id = intval($_GET['id']); // Message ID
    $action = $_GET['action'];

    // Only accept valid actions
    if($action === "accept"){
        $status = "Accepted";
    } elseif($action === "reject"){
        $status = "Rejected";
    } else {
        die("Invalid action");
    }

    // Update message status (only for messages received by this user)
    $query = "UPDATE messages SET status='$status' WHERE id=$id AND receiveremail='$user'";
    if(mysqli_query($conn, $query)){
        // Redirect back to dashboard
        header("Location: loginpage.php");
        exit();
    } else {
        die("Update failed: " . mysqli_error($conn));
    }

} else {
    die("Invalid request");
}
?>