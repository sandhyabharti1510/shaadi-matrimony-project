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

$user = $_SESSION['xx'];

// Get form data safely
$gender = $_POST['nm1'] ?? '';
$city   = $_POST['nm2'] ?? '';
$caste  = $_POST['nm3'] ?? '';

// Query users
$sql = mysqli_query($conn,"
SELECT * FROM register
WHERE gender='$gender'
AND city='$city'
AND caste LIKE '%$caste%'
AND email != '$user'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Result</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f7fa;
}

/* MAIN CARD */
.profile-card{
    border-radius:12px;
    overflow:hidden;
    transition:0.3s;
    border:none;
}

.profile-card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

/* IMAGE */
.profile-img{
    width:100%;
    height:220px;
    object-fit:cover;
}

/* BUTTONS */
.btn{
    border-radius:20px;
}
</style>
</head>

<body>

<div class="container mt-4">

<h4 class="text-center mb-4">🔍 Search Results</h4>

<a href="search1.php" class="btn btn-secondary mb-3">⬅ Back</a>

<div class="row">

<?php
if(mysqli_num_rows($sql) > 0){

    while($row = mysqli_fetch_assoc($sql)){
?>

<div class="col-md-12 mb-4">

<div class="card profile-card shadow-sm">

<div class="row g-0 align-items-center">

   <!-- LEFT SIDE IMAGE -->
<div class="col-md-4">

<?php
$photo = isset($row['uploadphoto']) ? $row['uploadphoto'] : "";

if($photo != "" && file_exists($photo)){
?>
    <img src="<?php echo $photo; ?>" 
         style="width:120px;height:120px;border-radius:10px;">
<?php
}else{
?>
    <img src="https://via.placeholder.com/120">
<?php
}
?>
</div>

<!-- RIGHT SIDE DETAILS -->
<div class="col-md-8 p-3">

    <h5><?php echo !empty($row['fullname']) ? $row['fullname'] : "User"; ?></h5>

    <p class="mb-1"><b>📍 City:</b> <?php echo $row['city']; ?></p>
    <p class="mb-1"><b>👤 Gender:</b> <?php echo $row['gender']; ?></p>
    <p class="mb-2"><b>🧬 Caste:</b> <?php echo $row['caste']; ?></p>

    <a href="send_interest.php?receiver=<?php echo $row['email']; ?>" 
       class="btn btn-danger btn-sm me-2">
       ❤️ Send Interest
    </a>

    <a href="chat2.php?user=<?php echo $row['email']; ?>" 
       class="btn btn-primary btn-sm">
       💬 Chat
    </a>

</div>    </div>

</div>

</div>

</div>

<?php
    }

}else{
    echo "<p class='text-center'>No matching users found</p>";
}
?>

</div>

</div>

</body>
</html>