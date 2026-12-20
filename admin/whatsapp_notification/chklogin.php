
<?php 
require_once('../config.php');
 // Connects to your Database 

 $check = mysql_query("SELECT * FROM user WHERE userid like '".$_SESSION['user_id']."' and (level='admin' or level='admin_right') limit 0,1")or die(mysql_error());



 //Gives error if user dosen't exist

 $check2 = mysql_num_rows($check);

 if ($check2 == 0) {

 echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
//write('invalid user login attempt by'. $_POST['id'].'');
 				}
 else{
      $info = mysql_fetch_assoc( $check );

 //print_r($info);
//gives error if the password is wrong
if ($_SESSION['id_lock'] != md5($info['password'])) {
    //echo '1';
 echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
 	}
else
{
    $val=1;
}
 }                               
                                
                                ?>


