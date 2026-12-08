$_SESSION["xx"] = $email;

<?php
session_start();
$conn = mysqli_connect("localhost","root","","matrimonial");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$t1 = $_SESSION["xx"]; // logged in user email
?>

<!DOCTYPE html>
<html>
<head>
<title>Interests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
<h4 class="text-center">Interests Received</h4>

<table class="table table-bordered text-center mt-3">
<thead>
<tr>
<th>Sender</th>
<th>Subject</th>
<th>Message</th>
<th>Date</th>
<th>Status / Action</th>
</tr>
</thead>

<tbody>

<?php
$sql = mysqli_query($conn,"SELECT * FROM messages WHERE receiveremail='$t1'");

if(mysqli_num_rows($sql) > 0){
while($di = mysqli_fetch_assoc($sql)){
?>

<tr>
<td><?php echo $di['senderemail']; ?></td>
<td><?php echo $di['subject']; ?></td>
<td><?php echo $di['message']; ?></td>
<td><?php echo $di['date']; ?></td>


<td>

<?php if($di['status'] == 'Pending'){ ?>

    <!-- Show buttons -->
    <a href="updatestatus.php?id=<?php echo $di['id']; ?>&status=Accepted" 
       class="btn btn-success btn-sm">Accept</a>

    <a href="updatestatus.php?id=<?php echo $di['id']; ?>&status=Rejected" 
       class="btn btn-danger btn-sm">Reject</a>

<?php } elseif($di['status'] == 'Accepted'){ ?>

    <!-- Show accepted + chat -->
    <span class="badge bg-success">Accepted</span>

    <br><br>

<a href="chat.php?user=<?php echo $di['senderemail']; ?>" 
class="btn btn-success btn-sm">
💬 Chat
</a>

<?php } else { ?>

    <!-- Rejected -->
    <span class="badge bg-danger">Rejected</span>

<?php } ?>

</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='5'>No Interests Found</td></tr>";
}
?>

</tbody>
</table>

</div>
</body>
</html>