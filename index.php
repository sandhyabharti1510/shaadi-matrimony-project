<?php include 'db.php'; ?>

<?php
$where = [];

if (!empty($_GET['religion'])) {
  $religion = $_GET['religion'];
  $where[] = "religion='$religion'";
}

if (!empty($_GET['city'])) {
  $city = $_GET['city'];
  $where[] = "city='$city'";
}

$sql = "SELECT * FROM users";

if (count($where) > 0) {
  $sql .= " WHERE " . implode(" AND ", $where);
}

$result = mysqli_query($conn, $sql);

if (!$result) {
  die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Shaadi Matrimony</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
body{font-family:'Poppins', sans-serif;}

.carousel-item img{
  height:400px;
  width:100%;
  object-fit:cover;
  filter: brightness(65%);
}

.carousel-caption{
  background: rgba(0,0,0,0.4);
  padding:20px;
  border-radius:10px;
}

.logo-img{width:40px;margin-right:10px;}

.search-section{
  background:#f8f9fa;
  padding:40px 20px;
  border-radius:15px;
  box-shadow:0 5px 20px rgba(0,0,0,0.1);
  margin-top:-50px;
  position:relative;
  z-index:2;
}

.profile-card img{
  height:250px;
  object-fit:cover;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-danger navbar-dark shadow">
<div class="container">
<a class="navbar-brand d-flex align-items-center" href="#">
<img src="https://cdn-icons-png.flaticon.com/512/833/833472.png" class="logo-img">
<strong>💖 SHAADI MATRIMONY</strong>
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="#">Home</a></li>
<li class="nav-item"><a class="nav-link" href="#">About</a></li>
<li class="nav-item"><a class="nav-link" href="#">Login</a></li>
<li class="nav-item"><a class="nav-link" href="#">Register</a></li>
</ul>
</div>
</div>
</nav>

<!-- CAROUSEL -->
<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
<div class="carousel-inner">

<div class="carousel-item active">
<img src="https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=1600&q=80" class="d-block w-100">
<div class="carousel-caption">
<h1>WELCOME TO SHAADI MATRIMONY❤️</h1>
<p>India's most trusted matrimony website</p>
</div>
</div>

<div class="carousel-item">
<img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80" class="d-block w-100">
<div class="carousel-caption">
<h1>Trust & Security</h1>
<p>Safe and secure communication</p>
</div>
</div>

</div>

<button class="carousel-control-prev" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>
</div>

<!-- SEARCH -->
<div class="container">
<div class="search-section">
<h3 class="text-center mb-4">Find Your Perfect Match 💖</h3>

<form method="GET" class="row g-3">
<div class="col-md-4">
<select name="religion" class="form-control">
<option value="">Religion</option>
<option>Hindu</option>
<option>Muslim</option>
</select>
</div>

<div class="col-md-4">
<input type="text" name="city" class="form-control" placeholder="City">
</div>

<div class="col-md-4">
<button class="btn btn-danger w-100">Search</button>
</div>
</form>

</div>
</div>

<!-- PROFILES -->
<div class="container mt-5">
<h3 class="text-center mb-4">Featured Profiles</h3>

<div class="row">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="col-md-4 mb-4">
<div class="card profile-card shadow">
<img src="<?php echo $row['photo']; ?>" class="card-img-top">

<div class="card-body text-center">
<h5><?php echo $row['name']; ?>, <?php echo $row['age']; ?></h5>
<p><?php echo $row['city']; ?> • <?php echo $row['profession']; ?></p>

<a href="profile.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger">
View Profile
</a>

</div>
</div>
</div>

<?php } ?>

</div>
</div>

<!-- FOOTER TEXT -->
<div class="container text-center mt-5">
<h2 class="text-secondary">Your Journey to a Happy Marriage Starts Here 💍</h2>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>