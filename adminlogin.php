<?php
session_start();

$conn = mysqli_connect("localhost","root","","matrimonial");

$email = $_POST['nm1'];
$password = $_POST['nm2'];

$result = mysqli_query($conn,"SELECT * FROM admin WHERE email='$email'");

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    // ✅ If using plain password
    if($password == $row['password']){
        
        $_SESSION['admin'] = $email;

        header("Location: adminpanel.php");
        exit();

    }
    else{
        echo "<script>alert('Wrong Password'); window.location='adminlogin.html';</script>";
    }

}else{
    echo "<script>alert('Admin not found'); window.location='adminlogin.html';</script>";
}
?>