<?php
session_start();
$conn = mysqli_connect("localhost","root","","matrimonial");

if(!isset($_SESSION["xx"])){
    header("Location: login.html");
    exit();
}

$user = $_SESSION["xx"];
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Review</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f7fa;
}

.card{
    border-radius:15px;
}
</style>
</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow p-4">

<h4 class="text-center text-danger">⭐ Give Your Review</h4>

<form action="review_insert.php" method="POST">

<!-- USER -->
<input type="hidden" name="user" value="<?php echo $user; ?>">

<!-- RATING -->
<div class="mb-3">
<label>Rating</label>
<select name="rating" class="form-select">
    <option value="5">⭐⭐⭐⭐⭐</option>
    <option value="4">⭐⭐⭐⭐</option>
    <option value="3">⭐⭐⭐</option>
    <option value="2">⭐⭐</option>
    <option value="1">⭐</option>
</select>
</div>

<!-- REVIEW -->
<div class="mb-3">
<label>Your Review</label>
<textarea name="review" class="form-control" rows="4" required></textarea>
</div>

<button class="btn btn-danger w-100">Submit Review</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>