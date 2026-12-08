<?php
session_start();
$conn = mysqli_connect("localhost","root","","matrimonial");

$t1 = $_SESSION["xx"];

$result = mysqli_query($conn,"SELECT * FROM register");

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>All Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<!-- 🔴 TOP NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
<div class="container-fluid">

<a class="navbar-brand fw-bold">❤️ Shaadi Matrimony </a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="adminpanel.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contact.html">Contact</a>
</li>

<li class="nav-item">
<a class="nav-link" href="service.html">Service</a>
</li>

<li class="nav-item">
<a class="nav-link btn btn-dark text-white ms-2 px-3" href="adminlogin.html">Logout</a>
</li>

</div>
</div>
</nav>

<body class="bg-light">

<div class="container mt-4">

<h2 class="text-center mb-3">All Users Full Details</h2>

<div class="table-responsive">

<table class="table table-bordered table-striped text-center align-middle">

<tr class="table-light">
<th>ID</th>
<th>Photo</th>
<th>Full Name</th>
<th>Email</th>
<th>Contact</th>
<th>Gender</th>
<th>DOB</th>
<th>Address</th>
<th>State</th>
<th>City</th>
<th>Father</th>
<th>Mother</th>
<th>Income</th>
<th>Caste</th>
<th>Qualification</th>
<th>Occupation</th>
<th>Complexion</th>
<th>Height</th>
<th>Weight</th>
<th>Marital</th>
<th>Languages</th>
<th>Blood</th>
<th>Drinking</th>
<th>Smoking</th>
<th>Diet</th>
<th>Hobbies</th>
<th>Action</th>
</tr>

<?php while($di = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $di['id']; ?></td>

<td>
<?php if(!empty($di['uploadphoto'])) { ?>

<img src="<?php echo $di['uploadphoto']; ?>" 
style="width:70px; height:70px; border-radius:50%; object-fit:cover;">

<?php } else { echo "No Image"; } ?>
</td>

<td><?php echo $di['fullname']; ?></td>
<td><?php echo $di['email']; ?></td>
<td><?php echo $di['contactno']; ?></td>
<td><?php echo $di['gender']; ?></td>
<td><?php echo $di['dateofbirth']; ?></td>
<td><?php echo $di['address']; ?></td>
<td><?php echo $di['state']; ?></td>
<td><?php echo $di['city']; ?></td>
<td><?php echo $di['fathersname']; ?></td>
<td><?php echo $di['mothersname']; ?></td>
<td><?php echo $di['income']; ?></td>
<td><?php echo $di['caste']; ?></td>
<td><?php echo $di['qualification']; ?></td>
<td><?php echo $di['occupation']; ?></td>
<td><?php echo $di['complexion']; ?></td>
<td><?php echo $di['height']; ?></td>
<td><?php echo $di['weight']; ?></td>
<td><?php echo $di['maritalstatus']; ?></td>
<td><?php echo $di['languagesknown']; ?></td>
<td><?php echo $di['bloodgroup']; ?></td>
<td><?php echo $di['drinking']; ?></td>
<td><?php echo $di['smoking']; ?></td>
<td><?php echo $di['diet']; ?></td>
<td><?php echo $di['hobbies']; ?></td>

<td>
<a href="view_user.php?id=<?php echo $di['id']; ?>" class="btn btn-info btn-sm">View</a>
<a href="delete_user.php?id=<?php echo $di['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this user?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>