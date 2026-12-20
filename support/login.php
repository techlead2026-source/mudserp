<?php 
require_once('config.php');
 // Connects to your Database 
 //session_start();
 $check = mysql_query("SELECT * FROM customer WHERE email='".$_POST['loginname']."' limit 0,1")or die(mysql_error());

 //Gives error if user dosen't exist

 $check2 = mysql_num_rows($check);


 if ($check2 == 0) {

 echo "<script language=javascript>alert('invalid email/password!!!')</script>";


// echo "<script language=javascript>window.location = '".$_POST['red_url']."'</script>";
echo "<script language=javascript>window.location = 'https://mudserp.co.in//support/'</script>";
//write('invalid user login attempt by'. $_POST['id'].'');
 				}

 while($info = mysql_fetch_array( $check )) 	

 {
//gives error if the password is wrong
 	if ($_POST['password'] != $info['password']) {
 echo "<script language=javascript>alert('incorrect email/password')</script>";
echo "<script language=javascript>window.location = 'https://mudserp.co.in//support/'</script>";
 	}
  else 
 { 
 // if login is ok then we add a cookie 
 	 $hour = time() + 36000; 
$pass = Md5($_POST['password']); 
//$level = $info['level'];
$xb = $_POST['loginname'];
   $qrytransv="select * from customer where email='".$_POST['loginname']."' and password='".$_POST['password']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	  
$_SESSION['red_url'] = $_POST['red_url'];	  
$company = $rowre['company'];
$company_id = $rowre['company_id'];
 setcookie('user_id', $xb, $hour); 
 setcookie('id_lock', $pass, $hour); 
 setcookie('company', $company, $hour); 
 setcookie('company_id', $company_id, $hour); 
 $_SESSION['user']=$xb;
 $_SESSION['rollno']=$rowre['sno'];
 $_SESSION['name']=$rowre['name'];
  $_SESSION['user_id']=$xb;
   $_SESSION['id_lock']=$pass;
    $_SESSION['company']=$company;
    $_SESSION['company_id']=$company_id;
      $query11="update customer  set userstatus='1' where sno='".$rowre['sno']."' and company_id='".$_SESSION['company_id']."' and company_id='".$_SESSION['company_id']."'";
mysql_query($query11, $db) or die (mysql_error($db));  

 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Logged in', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  		
echo "<script language=javascript>window.location = 'customer/index.php'</script>";        
   
 }
 }

 ?>