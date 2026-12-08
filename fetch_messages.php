<?php
session_start();
$conn = mysqli_connect("localhost","root","","matrimonial");

$sender = $_SESSION['xx'];
$receiver = $_GET['user'];

$query = "
SELECT * FROM chat
WHERE (sender_email='$sender' AND receiver_email='$receiver')
   OR (sender_email='$receiver' AND receiver_email='$sender')
ORDER BY created_at ASC
";

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
    if($row['sender_email'] == $sender){
        echo "<div class='message me'>{$row['message']}</div>";
    } else {
        echo "<div class='message you'>{$row['message']}</div>";
    }
}
?>