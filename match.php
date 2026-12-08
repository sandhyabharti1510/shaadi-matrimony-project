<?php
session_start();
$conn=mysqli_connect("localhost","root","","matrimonial");
$user=$_SESSION['xx'] ?? header("Location: loginpage.php");

$matches=mysqli_query($conn,"
SELECT r.* FROM interests i
JOIN register r
ON (i.sender_email=r.email AND i.receiver_email='$user') OR (i.receiver_email=r.email AND i.sender_email='$user')
WHERE i.response='Accepted'
");
?>

<!DOCTYPE html>
<html>
<head><title>Matches</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>.profile-img{height:200px;object-fit:cover;}</style>
</head>
<body>
<div class="container mt-4">
<h4>❤️ My Matches</h4>
<div class="row">
<?php while($row=mysqli_fetch_assoc($matches)){
$age=(new DateTime($row['dateofbirth']))->diff(new DateTime())->y;
?>
<div class="col-md-4 mb-3">
<div class="card p-3">
<img src="uploads/<?php echo $row['uploadphoto']; ?>" class="profile-img mb-2">
<h5><?php echo $row['fullname']; ?></h5>
<p><?php echo $age; ?> yrs | <?php echo $row['city']; ?></p>
<a href="chat.php?user=<?php echo $row['email']; ?>" class="btn btn-primary btn-sm">💬 Chat</a>
</div>
</div>
<?php } ?>
</div>
</div>
</body>
</html>