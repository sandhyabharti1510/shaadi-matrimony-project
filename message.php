<?php
session_start();
$yy = $_SESSION["xx"];
?>

<!DOCTYPE html>
<html>
<head>
<title>Send Message</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: #f5f7fa;
}

.card{
    border-radius: 15px;
}

.btn-custom{
    width: 100%;
    font-weight: bold;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow-lg p-4">

<h3 class="text-center text-primary mb-4">💌 Send Message</h3>

<form method="post" action="message1.php">

<!-- Sender -->
<div class="mb-3"> 
<label class="form-label fw-bold">Sender Email</label> 
<input type="text" name="nm1" class="form-control" 
value="<?php echo $yy; ?>" readonly>
</div>

<!-- Receiver -->
<div class="mb-3"> 
<label class="form-label fw-bold">Receiver Email</label> 
<input type="text" name="nm2" class="form-control" placeholder="Enter receiver email" required>
</div> 

<!-- Subject -->
<div class="mb-3"> 
<label class="form-label fw-bold">Subject</label> 
<input type="text" name="nm3" class="form-control" placeholder="Enter subject">
</div>

<!-- Message -->
<div class="mb-3"> 
<label class="form-label fw-bold">Message</label> 
<textarea name="nm4" class="form-control" rows="3" placeholder="Write your message..." required></textarea>
</div>

<!-- Date -->
<div class="mb-3"> 
<label class="form-label fw-bold">Date</label> 
<input type="text" name="nm5" class="form-control" 
value="<?php echo date('d M Y'); ?>" readonly>
</div>

<!-- Status -->
<div class="mb-3"> 
<label class="form-label fw-bold">Status</label> 
<select name="status" class="form-select">
    <option value="Pending">Pending</option>
    <option value="Accepted">Accepted</option>
    <option value="Rejected">Rejected</option>
</select>
</div>

<!-- Button -->
<button type="submit" class="btn btn-success btn-custom">
    Send Message 🚀
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>