<?php
session_start();

$conn = mysqli_connect("localhost","root","","matrimonial");

$user = $_SESSION['xx'];

// fetch all users except current
$sql = mysqli_query($conn,"SELECT email FROM register WHERE email!='$user'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Start Chat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
<h4>Start New Chat</h4>

<div class="list-group">

<?php
while($row = mysqli_fetch_assoc($sql)){
    echo '<a href="chat2.php?user='.$row['email'].'" class="list-group-item">';
    echo $row['email'];
    echo '</a>';
}
?>

</div>

</div>

</body>
</html>