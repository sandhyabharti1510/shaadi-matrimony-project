<?php
session_start(); // must be at the very top

// 1️⃣ Check if logged in
if (!isset($_SESSION['xx'])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['xx']; // logged-in user

// 2️⃣ Database connection
$conn = mysqli_connect("localhost", "root", "","matrimonial");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// 3️⃣ Validate GET parameters
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']); // numeric id
    $status = $_GET['status'];

    // Allow only valid status
    if (!in_array($status, ['Accepted', 'Rejected'])) {
        die("Invalid status value");
    }

    // 4️⃣ Update ONLY if current user is the receiver
    $query = "UPDATE messages SET status='$status' WHERE id=$id AND receiveremail='$user'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: loginpage.php");
        exit();
    } else {
        die("Update failed: " . mysqli_error($conn));
    }

} else {
    die("Invalid request: missing parameters");
}
?>