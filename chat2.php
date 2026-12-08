<?php
session_start();

$conn = mysqli_connect("localhost","root","","matrimonial");

if(!$conn){
    die("Database connection failed");
}

// Check login
if(!isset($_SESSION['xx'])){
    die("Please login first");
}

$sender = $_SESSION['xx'];

// Check receiver
if(!isset($_GET['user'])){
    die("No receiver selected");
}

$receiver = $_GET['user'];

// SEND MESSAGE
if(isset($_POST['message'])){
    $msg = trim($_POST['message']);

    if($msg != ""){
        $msg = mysqli_real_escape_string($conn, $msg);

        mysqli_query($conn,"
        INSERT INTO chat(sender_email, receiver_email, message)
        VALUES('$sender','$receiver','$msg')
        ");
    }

    // stay on same page AFTER insert
    echo "<script>window.location='chat2.php?user=$receiver';</script>";
    exit();
}
// FETCH CHAT
$sql = mysqli_query($conn,"
SELECT * FROM chat
WHERE (sender_email='$sender' AND receiver_email='$receiver')
OR (sender_email='$receiver' AND receiver_email='$sender')
ORDER BY id ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Chat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#ece5dd;
    font-family: Arial, sans-serif;
}

.chat-container{
    width:600px;
    max-width:95%;
    margin:20px auto;
    background:white;
    border-radius:10px;
    display:flex;
    flex-direction:column;
    height:80vh;
}

.chat-header{
    background:#dc3545;
    color:white;
    padding:15px;
    border-top-left-radius:10px;
    border-top-right-radius:10px;
}

.chat-box{
    flex:1;
    padding:10px;
    overflow-y:auto;
    background:#e5ddd5;
}

.message{
    padding:10px;
    margin:5px;
    border-radius:10px;
    max-width:70%;
}

.me{
    background:#dcf8c6;
    margin-left:auto;
}

.you{
    background:white;
    margin-right:auto;
}

.chat-input{
    display:flex;
    padding:10px;
    background:#f0f0f0;
}

.chat-input input{
    flex:1;
    border:none;
    padding:10px;
    border-radius:20px;
}

.chat-input button{
    margin-left:10px;
    border:none;
    background:#dc3545;
    color:white;
    padding:10px 20px;
    border-radius:20px;
} 
</style>
</head>

<body>

<div class="container">

<h4 class="text-center">Chat with <?php echo $receiver; ?></h4>

<div class="chat-box" id="chatBox">

<?php
if(mysqli_num_rows($sql) > 0){
    while($row = mysqli_fetch_assoc($sql)){

        $time = date("h:i A", strtotime($row['created_at']));

        if($row['sender_email'] == $sender){
?>
            <div class="message me">
                <?php echo $row['message']; ?>
                <div style="font-size:10px; color:gray; text-align:right;">
                    <?php echo $time; ?>
                </div>
            </div>
<?php
        } else {
?>
            <div class="message you">
                <?php echo $row['message']; ?>
                <div style="font-size:10px; color:gray;">
                    <?php echo $time; ?>
                </div>
            </div>
<?php
        }
    }
} else {
    echo "<div class='text-center text-muted'>No messages yet</div>";
}
?>

</div>

<!-- FORM MUST BE OUTSIDE PHP -->
<form method="POST" class="text-center mt-3">
    <input type="text" name="message" class="form-control d-inline-block" style="width:70%" placeholder="Type message..." required>
    <button class="btn btn-primary">Send</button>
</form>

<script>
// auto scroll bottom
var box = document.getElementById("chatBox");
box.scrollTop = box.scrollHeight;
</script>

</body>
</html>