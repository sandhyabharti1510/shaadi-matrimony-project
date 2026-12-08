<?php
$conn = mysqli_connect("localhost","root","","matrimonial");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>