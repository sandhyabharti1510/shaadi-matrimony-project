 





<?php
session_start();
?>
<html>
<head>
    <title>My First Bootstrap Page</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark 
bg-danger"> 
<div class="container"> 
<!-- Toggle Button --> 
<button class="navbar-toggler" type="button" 
data-bs-toggle="collapse" data-bs
target="#menu"> 
<span class="navbar-toggler-icon"></span> 
</button> 
<!-- Collapsible Menu --> 
<div class="collapse navbar-collapse"
id="menu"> 
<ul class="navbar-nav ms-auto"> 
<li class="nav-item"><a class="nav-link" 
href="home.html">Home</a></li> 
<li class="nav-item"><a class="nav-link" 
href="about.html">About us</a></li>
<li class="nav-item"><a class="nav-link" 
href="contact.html">Contact us</a></li>
<li class="nav-item"><a class="nav-link" 
href="registeruser.html">User</a></li>
<li class="nav-item"><a class="nav-link" 
href="login.html">Login</a></li>  
<li class="nav-item"><a class="nav-link" 
href="admin.html">Admin</a></li>  
<li class="nav-item"><a class="nav-link" 
href="comlogin.html">Company login</a></li>  
</ul> 
</div> 
</div> 
</nav>
<?php
$yy = $_SESSION["xx"];
echo "<h2>WELCOME $yy</h2>";
?>
<div class="container mt-4"> 
<form action="search.php" method="post">
<div class="mb-3"> 
<label>Gender</label>
<select name="nm1" class="form-select">
<option>Male</option>
<option>Female</option>
</select>
</div> 
<div class="mb-3"> 
<label>City</label>
<select name="nm2" class="form-select">
<option>Ranchi</option>
<option>Jamshedpur</option>
<option>Bokaro</option>
<option>Hazaribag</option>
<option>Ramgarh</option>
<option>Lucknow</option>

</select>
</div> 
<div class="mb-3"> 
<label>Caste</label> 
<input type="text" name="nm3" class="form-control"> 
</div>
<button class="btn btn-primary">Search</button> 
</form>  
</div>
</body>
</html>



