 
<?php 
require_once('./config.php');
 // Connects to your Database 
 //session_start();
// $check = mysql_query("SELECT * FROM user WHERE user_status='Active' and product_type='ERP' and userid like '".mysql_real_escape_string($_POST['loginname'])."' limit 0,1")or die(mysql_error());
$red_url='';
if(!empty($_POST['red_url'])){
    $red_url = $_POST['red_url'];
} 

$xyz = $red_url;

$checkInv = mysql_query("SELECT * FROM user WHERE userid like '".mysql_real_escape_string($_POST['loginname'])."' limit 0,1")or die(mysql_error());
$check2Inv = mysql_num_rows($checkInv);
if ($check2Inv == 0) {
    echo "<script language=javascript>alert('invalid username/password!!!')</script>";
    echo "<script language=javascript>window.location = '$red_url'</script>";
    die();
}

$check = mysql_query("SELECT * FROM user WHERE user_status='Active' and userid like '".mysql_real_escape_string($_POST['loginname'])."' limit 0,1")or die(mysql_error());
//Gives error if user dosen't exist
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
    echo "<script language=javascript>alert('Your Licence is Expired. Please contact your Adminstrator!!!')</script>";
    // echo "<script language=javascript>window.location.href = '$url'</script>"; 
    echo "<script language=javascript>window.location = '$red_url'</script>";
    //write('invalid user login attempt by'. $_POST['id'].'');
}

 while($info = mysql_fetch_array( $check )) 	

 {
//gives error if the password is wrong
 	if ($_POST['password'] != $info['password']) {
 echo "<script language=javascript>alert('incorrect username/password')</script>";
 echo "<script language=javascript>window.location = '$red_url'</script>";
//echo "<script language=javascript>window.location = 'index.php'</script>";
 	}
  else 
 { 
 $check11 = mysql_query("SELECT * FROM user WHERE user_status='Active' and userid like '".mysql_real_escape_string($_POST['loginname'])."' and password='".$_POST['password']."' and acc_exp>=now() limit 0,1")or die(mysql_error());
$chec2k2 = mysql_num_rows($check11);
if($chec2k2>0)
{
  // if login is ok then we add a cookie 
 	 $hour = time() + 36000; 
            $pass = Md5($_POST['password']); 
            //$level = $info['level'];
            $xb = $_POST['loginname'];
                $qrytransv="select * from user where user_status='Active' and userid='".$_POST['loginname']."' and password='".$_POST['password']."'";
                  $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                  $rowre = mysql_fetch_assoc($rstransv);

                      $company_id = "select company_id from company_info where company_name='".$rowre['company']."'";
                      $rs_id = mysql_query($company_id, $db) or die (mysql_error($db));
                  $rowid = mysql_fetch_assoc($rs_id);
            // $rowre['last_login_time']."kks";
                  $se_id = $rowre['session_id'];

             $last_login_time = strtotime($rowre['last_login_time']);
            //$cr_time = strtotime(date('Y-m-d H:i:s'));
            //$log_Se = $cr_time - $last_login_time; 

            $company = $rowre['company'];
            $user_sno = $rowre['sno'];
            $company_id = $rowid['company_id'];
            setcookie('user_id', $xb, $hour); 
            setcookie('id_lock', $pass, $hour); 
            setcookie('company', $company, $hour); 
            setcookie('company_id', $company_id, $hour); 
            $user_session = session_id();
            $_SESSION['user_sno']=$user_sno;
            $_SESSION['user']=$xb;
            $_SESSION['user_name']=$rowre['name'];
            $_SESSION['ac_type']=$rowre['ac_type'];
            $_SESSION['product_type']=$rowre['product_type'];
            $_SESSION['level']=$rowre['level'];
            $_SESSION['r_type']=$rowre['r_type'];
            $_SESSION['tin_no']=$rowre['tin_no'];
            $_SESSION['user_id']=$xb;
            $_SESSION['id_lock']=$pass;
            $_SESSION['company']=$company;
            $_SESSION['company_id']=$company_id;
            $_SESSION['user_session']=$user_session;
             if(!empty($_POST['red_url'])){
                $_SESSION['red_url'] = $_POST['red_url'];
            }
            if($last_login_time <= 1400)
            {
            //    echo "done";
                if($se_id != $user_session )
                {
            //        echo $se_id;

                     echo '  <script>';
                echo 'window.location = "new_login.php";';
                    echo ' </script>';
                }
                else{
            //        echo "error done";
            // For Popup Message Condition
            $sqlPpup = "SELECT userstatus FROM user WHERE userid = '".$_POST['loginname']."'";
            $usrStatus = mysql_query($sqlPpup, $db) or die (mysql_error($db));
            $rowStat = mysql_fetch_assoc($usrStatus);
            $userstatus = $rowStat['userstatus'];
            if($userstatus == '1'){
                $msg = "seems you are already logged IN. Are you sure want to logout from there and login from here";
            } else {
                $msg = "Login Success";
            }
            // For Popup Message Condition #END
                $confirm = "new_login.php";
                $cncl = $red_url;
//                $cncl = "index.php";
            //    echo "Error";
                echo '  <script>

            function myFunction() {

                var x;
                if (confirm("'.$msg.'") == true) { 
                     window.location = "'.$confirm.'";         

                } else {
                   window.location = "'.$cncl.'"; 

                }

            }
            </script>';
                echo ' <body onload="myFunction()">  </body>';
                }
            //echo "done";

            }
            else{

                // For Popup Message Condition
            $sqlPpup = "SELECT userstatus FROM user WHERE userid = '".$_POST['loginname']."'";
            $usrStatus = mysql_query($sqlPpup, $db) or die (mysql_error($db));
            $rowStat = mysql_fetch_assoc($usrStatus);
            $userstatus = $rowStat['userstatus'];
            if($userstatus == '1'){
                $msg = "seems you are already logged IN. Are you sure want to logout from there and login from here";
            } else {
                $msg = "Login Success";
            }
            // For Popup Message Condition #END
                
                $confirm = "new_login.php";
//                $cncl = "index.php";
                $cncl = $red_url;
            //    echo "Error";
                echo '  <script>

            function myFunction() {

                var x;
                if (confirm("'.$msg.'") == true) { 
                     window.location = "'.$confirm.'";         

                } else {
                   window.location = "'.$cncl.'"; 

                }

            }
            </script>';
                echo ' <body onload="myFunction()">  </body>';
            //   echo "<script language=javascript>alert('Already Another Device Login this ID');window.location = 'logout.php'</script>";    
            }  
}
else{
     print'<script>alert ("This Account is Expired Please Contact Your Admin");</script>'; 
     echo "<script language=javascript>window.location = '$xyz'</script>";    
}
      
      
 
 
//$company = $rowre['company'];
//$user_sno = $rowre['sno'];
//$company_id = $rowid['company_id'];
//setcookie('user_id', $xb, $hour); 
//setcookie('id_lock', $pass, $hour); 
//setcookie('company', $company, $hour); 
//setcookie('company_id', $company_id, $hour); 
//$user_session = session_id();
//$_SESSION['user_sno']=$user_sno;
//$_SESSION['user']=$xb;
//$_SESSION['user_id']=$xb;
//$_SESSION['id_lock']=$pass;
//$_SESSION['company']=$company;
//$_SESSION['company_id']=$company_id;
//$_SESSION['user_session']=$user_session;
////echo $maxlifetime = ini_get("session.gc_maxlifetime");
////echo "<br>";
//$abb = "";
//
//$query11="update user set session_id='".$user_session."' ,last_login_time='".date('Y-m-d H:i:s')."' where sno='".$user_sno."' and company_id='".$_SESSION['company_id']."' and company='".$_SESSION['company']."'";
//mysql_query($query11, $db) or die (mysql_error($db));
//$rstrans = $conn->query($query1);
 
        //echo "authenticating records please wait redirecting you to account page";
		/*
		if($rowre['e_date']<date("Y-m-d"))
		{
			echo "<script language=javascript>alert('Your Account is Expired, Please Contact Administrator');window.location = 'index.php'</script>";
		}
		else{
		*/
//		if($rowre['level']=='admin' || $rowre['level']=='admin_right')
//		{
//visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
////echo "<script language=javascript>window.location = 'admin/index.php'</script>";        
//        }
//		elseif($rowre['level']=='user')
//		{
//visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
//echo "<script language=javascript>window.location = 'user/index.php'</script>";        
//        }
//    	elseif($rowre['level']=='distributor')
//		{
//visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
//echo "<script language=javascript>window.location = 'distributor/index.php'</script>";        
//        }
//		elseif($rowre['level']=='partner')
//		{
//visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
//echo "<script language=javascript>window.location = 'partners/index.php'</script>";  
//        }
//		elseif($rowre['level']=='superadmin')
//		{
//visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
//echo "<script language=javascript>window.location = 'superadmin/index.php'</script>";        
//        }
		//}
    
    
 }
 }
// echo session_id();
 ?>