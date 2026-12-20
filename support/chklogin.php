<?php 
require('config.php');

// Connects to your Database 

 $check = $conn->query("SELECT * FROM customer WHERE email like '".$_SESSION['user_id']."' limit 0,1");


 //Gives error if user dosen't exist

 $check2 = $check->num_rows;

 if ($check2 == 0) {

 echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = 'index.php'</script>";
//write('invalid user login attempt by'. $_POST['id'].'');
 				}
 else{
      $info = $check->fetch_assoc();

 //print_r($info);
//gives error if the password is wrong
if ($_SESSION['id_lock'] != md5($info['password'])) {
    //echo '1';
 echo "<script language=javascript>alert('incorrect username/password')</script>";
echo "<script language=javascript>window.location = 'index.php'</script>";
 	}
else
{
	$qry_exp = "select support_exp from licence_info where company='".$_SESSION['company']."' limit 1";
	$rs_exp = $conn->query($qry_exp);
	while($row_exp = $rs_exp->fetch_assoc())
	{
	 $exp_date = $row_exp['support_exp'];
	}
	if($exp_date > date("Y-m-d"))
	{
	$qry_user="select support from user where company='".$_SESSION['company']."' and level='admin' limit 1";
	$rs_user = $conn->query($qry_user);
	$row_user = $rs_user->fetch_assoc();
	if($row_user['support']=='yes')
	{
    $val=1;
	}
	else{
		echo "<script language=javascript>alert('Your Account is disabled, Please Contact Administrator1');history.back();</script>";
		}
	}
	else {
		echo '<script>alert ("Your Account is disabled, Please Contact Administrator2");history.back();</script>';
	}
}
 }                                
                                
?>


