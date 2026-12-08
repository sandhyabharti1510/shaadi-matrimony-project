<html>
<body>

<?php
$conn = mysqli_connect("localhost","root","","matrimonial");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

// Get form data
$t1 = $_POST["nm1"]; // sender
$t2 = $_POST["nm2"]; // receiver
$t3 = $_POST["nm3"]; // subject
$t4 = $_POST["nm4"]; // message
$t5 = $_POST["nm5"]; // date

// INSERT (WITHOUT id, WITHOUT status)
$query = "INSERT INTO messages (senderemail, receiveremail, subject, message, date) 
VALUES ('$t1','$t2','$t3','$t4','$t5')";

$recs = mysqli_query($conn, $query);

if($recs){
    echo "<h2>✅ Message Sent Successfully!</h2>";
} else {
    echo "<h2>❌ Error: " . mysqli_error($conn) . "</h2>";
}
?>

</body>
</html>