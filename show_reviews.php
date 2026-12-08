<?php
$conn = mysqli_connect("localhost","root","","matrimonial");

$sql = mysqli_query($conn,"SELECT * FROM reviews ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Reviews</title>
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

<div class="container mt-4">

<h3 class="text-center text-danger">⭐ User Reviews</h3>

<div class="row mt-4">

<?php while($row = mysqli_fetch_assoc($sql)){ ?>

<div class="col-md-4 mb-3">

<div class="card p-3 shadow-sm">

<h6><?php echo $row['user_email']; ?></h6>

<p>
<?php 
for($i=1;$i<=5;$i++){
    if($i <= $row['rating']){
        echo "⭐";
    }
}
?>
</p>

<p><?php echo $row['review']; ?></p>

<small class="text-muted">
<?php echo $row['created_at']; ?>
</small>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>