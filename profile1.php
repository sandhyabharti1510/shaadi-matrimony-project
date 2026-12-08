<?php
session_start();
?>
<html>
<body>
<?php
$yy=$_SESSION["xx"];
$t10=$_POST["nm10"];
$t11=$_POST["nm11"];
$t12=$_POST["nm12"];
$t13=$_POST["nm13"];
$t14=$_POST["nm14"];
$t15=$_POST["nm15"];
$t16=$_POST["nm16"];
$t17=$_POST["nm17"];
$t18=$_POST["nm18"];
$t19=$_POST["nm19"];
$t20=$_POST["nm20"];
$t21=$_POST["nm21"];
$t22=$_POST["nm22"];
$t23=$_POST["nm23"];
$t24=$_POST["nm24"];
$t25=$_POST["nm25"];
$t26=$_FILES["nm26"];


 move_uploaded_file($t26['tmp_name'],"foldernew/".$t26['name']);
 
$xx="foldernew/".$t26['name'];


$conn=mysqli_connect("localhost","root","","matrimonial");

 mysqli_select_db($conn,"matrimonial");

   $recs= mysqli_query($conn,"update register set fathersname='$t10',mothersname='$t11',income='$t12',caste='$t13',qualification='$t14',occupation='$t15',complexion='$t16',height='$t17',weight='$t18',maritalstatus='$t19',languagesknown='$t20',bloodgroup='$t21',drinking='$t22',smoking='$t23',diet='$t24',hobbies='$t25', uploadphoto='$xx' where email='$yy'");
 
 if($recs!=0)
	{
	  print "<h2> data updated !..</h2>";
	}
 else
	{
	  print "<h2> Sorry Try Again !..</h2>";	
	}
?>
</body>
</html>                                                               