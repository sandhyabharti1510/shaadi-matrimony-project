<html>
<body>
<?php
$t1=$_POST['nm1'];
$t2=$_POST['nm2'];
$t3=$_POST['nm3'];
$t4=$_POST['nm4'];
$t5=$_POST['nm5'];
$t6=$_POST['nm6'];
$t7=$_POST['nm7'];
$t8=$_POST['nm8'];
$t9=$_POST['nm9'];
$t10="";
$t11="";
$t12="";
$t13="";
$t14="";
$t15="";
$t16="";
$t17="";
$t18="";
$t19="";
$t20="";
$t21="";
$t22="";
$t23="";
$t24="";
$t25="";
$t26="";


$conn=mysqli_connect("localhost","root","","matrimonial");
 
 mysqli_select_db($conn,"matrimonial");

   $recs= mysqli_query($conn,"insert into register values('$t1','$t2','$t3','$t4','$t5','$t6','$t7','$t8','$t9','$t10','$t11','$t12','$t13','$t14','$t15','$t16','$t17','$t18','$t19','$t20','$t21','$t22','$t23','$t24','$t25','$t26')");
 
 if($recs!=0)
	{
	  print "<h2>Data inserted</h2>";
	}
 else
	{
	  print "<h2> Sorry Try Again !..</h2>";
        
	}
?>
</body></html>