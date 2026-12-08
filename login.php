<?php
session_start();

$conn = mysqli_connect("localhost","root","","matrimonial");

if(!$conn){
    die("Connection Failed");
}

// ✅ match with nm1 and nm2
if(isset($_POST['nm1']) && isset($_POST['nm2'])){

    $email = $_POST['nm1'];
    $password = $_POST['nm2'];

    $sql = mysqli_query($conn,"SELECT * FROM register WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($sql)>0){
        $_SESSION["xx"] = $email;
        header("Location: loginpage.php");
        exit();
    } else {
        echo "Login Failed";
    }

} else {
    echo "Please login properly";
}
?>