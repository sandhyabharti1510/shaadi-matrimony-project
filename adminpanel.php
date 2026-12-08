

<?php
session_start();
$conn = mysqli_connect("localhost","root","","matrimonial");

if(!$conn){
    die("Database connection failed");
}

/* USERS COUNT */
$usersQuery = mysqli_query($conn,"SELECT COUNT(*) as total FROM register");
$users = mysqli_fetch_assoc($usersQuery)['total'];

/* MESSAGES COUNT */
$msgQuery = mysqli_query($conn,"SELECT COUNT(*) as total FROM messages");
$msgs = mysqli_fetch_assoc($msgQuery)['total'];

/* ACTIVE CHATS COUNT */
$chatQuery = mysqli_query($conn,"
SELECT COUNT(DISTINCT 
    LEAST(sender_email, receiver_email),
    GREATEST(sender_email, receiver_email)
) AS total_chats
FROM chat
");

$activeChats = mysqli_fetch_assoc($chatQuery)['total_chats'];
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* 🌈 GLASS BACKGROUND ONLY */
body{
    margin:0;
    background: grey;
    min-height:100vh;
}

/* NAVBAR */
.navbar{
    background:#dc3545;
}

/* NAV ICON LINKS */
.nav-btn{
    color:white;
    margin-left:15px;
    text-decoration:none;
    font-weight:bold;
}

.nav-btn i{
    margin-right:5px;
}

/* WELCOME BOX (NORMAL CARD) */
.welcome-card{
    background:white;
    border-radius:15px;
    text-align:center;
    padding:25px;
    margin-top:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.welcome-card img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #dc3545;
}

/* SIMPLE CARDS (NO GLASS) */
.stat-card{
    background:white;
    border-radius:12px;
    padding:20px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.stat-number{
    font-size:28px;
    font-weight:bold;
}

/* FOOTER */
footer{
    background:#dc3545;
    color:white;
    text-align:center;
    padding:10px;
    margin-top:40px;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
<div class="container">

<a class="navbar-brand fw-bold">❤️ Shaadi matrimony</a>

<div>

<a href="adminpanel.php" class="nav-btn">
🏠 Home
</a>

<a href="view_all_users.php" class="nav-btn">
👤All Users
</a>

<a href="logout.php" class="nav-btn">
 🚪Logout
</a>

</div>

</div>
</nav>

<div class="container">

<!-- WELCOME -->
<div class="welcome-card">
    <img src="satvik.jpg">

    <h3 class="mt-3">Welcome Admin</h3>
    <p class="text-muted">Manage users and control system easily</p>
</div>

<!-- CARDS -->
<div class="row g-3 mt-3">

<div class="col-md-3">
<div class="stat-card">
<h5>👤 Users</h5>
<div class="stat-number text-danger"><?php echo $users; ?></div>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h5>💬 Messages</h5>
<div class="stat-number text-primary"><?php echo $msgs; ?></div>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h5>❤️ Interests</h5>
<div class="stat-number text-success"><?php echo $msgs; ?></div>
</div>
</div>


<div class="col-md-3">
<div class="stat-card">
<h5>🔥 Active Chats</h5>
<div class="stat-number text-warning">
<?php echo $activeChats; ?>
</div>
</div>
</div>

</div>

<!-- FOOTER -->
<footer>
❤️ Shaadi Matrimony Admin Panel | © 2026
</footer>

</body>
</html>