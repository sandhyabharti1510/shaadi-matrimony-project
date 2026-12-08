<?php
session_start();

$conn = mysqli_connect("localhost","root","","matrimonial");
if(!$conn){
    die("Database connection failed");
}

// Check login
if(!isset($_SESSION['xx'])){
    header("Location: login.html");
    exit();
}

$sender = $_SESSION['xx'];

// Receiver from URL
if(!isset($_GET['receiver'])){
    die("No receiver selected");
}

$receiver = $_GET['receiver'];

// Prevent sending to self
if($sender == $receiver){
    die("You cannot send interest to yourself");
}

// Check if already sent
$check = mysqli_query($conn,"
SELECT * FROM messages 
WHERE senderemail='$sender' 
AND receiveremail='$receiver'
");

if(mysqli_num_rows($check) > 0){
    echo "<script>
        alert('Interest already sent!');
        window.location='search.php';
    </script>";
    exit();
}

// Insert interest message
$date = date("Y-m-d H:i:s");

$query = mysqli_query($conn,"
INSERT INTO messages 
(senderemail, receiveremail, subject, message, date, status)
VALUES 
('$sender','$receiver','Interest','I am interested in your profile','$date','Pending')
");

if($query){
    echo "<script>
        alert('Interest sent successfully!');
        window.location='search.php';
    </script>";
}else{
    echo "Error: ".mysqli_error($conn);
}
?>