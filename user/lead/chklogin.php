<?php 
require_once('../config.php');
 // Connects to your Database 

 $check = mysql_query("SELECT * FROM user WHERE userid like '".$_SESSION['user_id']."' and (level='user') limit 0,1")or die(mysql_error());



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
 //echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
 	}
else
{
	$qry_exp = "select acc_exp from licence_info where company='".$_SESSION['company']."' limit 1";
	$rs_exp = mysql_query($qry_exp,$db);
	while($row_exp = mysql_fetch_array($rs_exp))
	{
		$exp_date = $row_exp['acc_exp'];
	}
	if($exp_date > date("Y-m-d"))
	{
	if($info['lead']=='yes')
	{
    $val=1;
	}
	else{
		echo "<script language=javascript>alert('Your Account is disabled, Please Contact Administrator');history.back();</script>";
		}
	}
	else {
		echo '<script>alert ("Sorry!! Plz buy license for this service.");history.back();</script>';
	}
}
 }                               

//code for selecting currency of user
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];

 function get_s_user($db){
              $qryuser="select name,reporting_level from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
            $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
            $rsuser = mysql_fetch_assoc($rsuser1);
      //	  echo $rsuser['name'].'<br>';

                $userid[] = $rsuser['name'];
//                $userid = "'".$rsuser['name']."'";
                $ne_level2 = $rsuser['reporting_level'];
                $ne_level2=$ne_level2-1;
      //	  $userid1 ='<option value="'.$rsuser['name'].'">'.$rsuser['name'].'( Label '.$ne_level2.')</option>';
                $userid1='';
                 $qryuser="select name,reporting_level from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
             $rsuser = mysql_query($qryuser) or die (mysql_error($db));
              $i=1;
            while($rowuser = mysql_fetch_array($rsuser))
                {
                 $userid[] = $rowuser['name'];
//      	  $userid .= ','."'".$rowuser['name']."'";
                if($i==1)
                {
                $manager2 .= "'".$rowuser['name']."'";
                }
                else{
                $manager2 .= ",'".$rowuser['name']."'";
                }
                 $ne_level1 = $rowuser['reporting_level'];
                 if($ne_level1=='0'){} else{$ne_level1 =$ne_level1-1;}
                $userid1 .='<option value="'.$rowuser['name'].'">'.$rowuser['name'].'( Label '.$ne_level1.')</option>';
                $i++;
                }
                              $rowuser_no = mysql_num_rows($rsuser);

              if(isset($manager2))
                {
                $qryuser1="select name,reporting_level from user where manager IN (".$manager2.") and company='".$_SESSION['company']."'";
      //      echo $qryuser1;
                $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
            while($rowuser1 = mysql_fetch_array($rsuser1))
                {
                 $userid[] = $rowuser1['name'];
//                $userid .= ','."'".$rowuser1['name']."'";
                $ne_level = $rowuser1['reporting_level'];
                if($ne_level=='0'){} else{ $ne_level=$ne_level-1;}
                $userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'( Label '.$ne_level.')</option>';
                }
                }
                return $userid;
         }
                                ?>


