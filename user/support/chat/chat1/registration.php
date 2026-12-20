<?php require_once __DIR__.'/../../../../db_config.php'; require_once __DIR__.'/../../../../mysql_compat.php'; /* PHP8 mysql_* compat */
$name=$_POST['namr'];
print("$name");
print("<br>");
$rollno=$_POST['rollno'];
print("$rollno");
print("<br>");
$password=$_POST['password'];
print("$password");
print("<br>");
$department=$_POST['department'];
print("$department");
print("<br>");
$email=$_POST['email'];
print("$emailid");
print("<br>");
$link=db_connect_mysqli_proc('hypatias_chat__root');
$n=mysqli_query($link,"insert into  loginwa values('$rollno','$name','$password','$department','$email','$mobileno','0')");
if($n==1)
print("Inserted");
else
print("Not inserted"); 
print("<script type='text/javascript'>alert('ho gya');window.location='index.php'</script>");

//header("location: login.html");

?>
