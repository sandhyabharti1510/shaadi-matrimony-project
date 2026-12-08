<?php
$conn = mysqli_connect("localhost","root","","matrimonial");

$user = $_POST['user'];
$rating = $_POST['rating'];
$review = $_POST['review'];

$review = mysqli_real_escape_string($conn,$review);

mysqli_query($conn,"
INSERT INTO reviews (user_email, rating, review)
VALUES ('$user','$rating','$review')
");

echo "<script>
alert('Review submitted successfully');
window.location='review.php';
</script>";
?>