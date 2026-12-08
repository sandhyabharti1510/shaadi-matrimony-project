<?php
session_start();


// Check if user is logged in
if (!isset($_SESSION["xx"])) {
    header("Location: login.html"); // Redirect to login if not logged in
    exit();
}

$user = $_SESSION["xx"]; // Logged-in user email

// Database connection
$conn = mysqli_connect("localhost","root","","matrimonial");
if(!$conn){
    die("Database connection failed: ".mysqli_connect_error());
}

// ----------------------
// 1️⃣ Pending interests/messages count
$res = mysqli_query($conn,"
    SELECT COUNT(*) AS total 
    FROM messages
    WHERE receiveremail='$user' AND status='Pending'
");
$interest_count = 0;
if($res){
    $data = mysqli_fetch_assoc($res);
    $interest_count = $data['total'];
}

// ----------------------
// 2️⃣ Fetch all received messages
$messages = mysqli_query($conn,"
    SELECT * FROM messages
    WHERE receiveremail='$user'
    ORDER BY id DESC
");
if(!$messages){
    die("Query Error: ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>



        body { background: #f5f7fa; }
        .sidebar { height: 100vh; background: pink; color: white; padding: 20px; position: fixed; width: 250px; }
        .sidebar a { display:block; color:white; text-decoration:none; padding:12px; margin:8px 0; border-radius:8px; transition:0.3s; }
        .sidebar a:hover { background:#b02a37; }
        .topbar { margin-left:250px; background:white; padding:15px; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
        .content { margin-left:250px; padding:30px; }
    </style>

</head>
<body>
<!-- 🔴 TOP NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
<div class="container-fluid">

<a class="navbar-brand fw-bold">❤️ Shaadi Matrimony - User</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="adminpanel.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Contact</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Service</a>
</li>

<li class="nav-item">
<a class="nav-link btn btn-dark text-white ms-2 px-3" href="logout.php">Logout</a>
</li>

</ul>
</div>

</div>
</nav>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center mb-4">💖 Matrimony</h4>
    <a href="profile.php">👤 Profile</a>
    <a href="search1.php">🔍 Search Partner</a>
<a href="chat_list.php">💬 Start Chat</a>

    <a href="loginpage.php">
        💌 Interests
        <?php if($interest_count>0){ ?>
            <span class="badge bg-warning text-dark"><?php echo $interest_count; ?></span>
        <?php } ?>
    </a>

<a href="message.php"> 💌send interest</a>

    <a href="login.html">🚪 Logout</a>
</div>

<!-- TOPBAR -->
<div class="topbar">
    <h5>Welcome, <?php echo $user; ?> 👋</h5>
    <p>Select options from the left menu to continue.</p>
</div>

<!-- CONTENT -->
<div class="content">
    <h5>💌 Interests Received</h5>
    <div class="list-group mb-4">
        <?php
        if(mysqli_num_rows($messages) > 0){
            while($row = mysqli_fetch_assoc($messages)){
                echo '<div class="list-group-item d-flex justify-content-between align-items-center">';
                echo '<div>';
                echo '<strong>'.$row['senderemail'].'</strong><br>';
                echo '<small>'.date('d M Y, h:i A', strtotime($row['date'])).'</small>';
                echo '<br><em>'.$row['subject'].'</em>';
                echo '<br>'.$row['message'].'</div>';

                // ✅ Accept/Reject buttons for Pending status
                if($row['status'] == 'Pending'){
                    echo '<div>';
                    echo '<a href="updatestatus.php?id='.$row['id'].'&status=Accepted" class="btn btn-sm btn-success me-1">Accept</a>';
                    echo '<a href="updatestatus.php?id='.$row['id'].'&status=Rejected" class="btn btn-sm btn-danger">Reject</a>';
                    echo '</div>';
                } elseif($row['status'] == 'Accepted'){
                    echo '<a href="chat2.php?user='.$row['senderemail'].'" class="btn btn-sm btn-primary">Chat</a>';
                } else{
                    echo '<span class="badge bg-danger">Rejected</span>';
                }

                echo '</div>';
            }
        } else{
            echo '<div class="list-group-item">No interests received yet.</div>';
        }
        ?>
    </div>

    <!-- Quick cards -->
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow p-3 text-center">
                <h5>👤 Profile</h5>
                <p>Complete your profile</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow p-3 text-center">
                <h5>🔍 Search</h5>
                <p>Find your partner</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow p-3 text-center">
                <h5>❤️ Matches</h5>
                <p>View your matches</p>
            </div>
        </div>
    </div>

</div>
</body>
</html>