<!DOCTYPE html>
<!-- page created by Deepak Jangir on 18-july-2015 -->
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 //function for sending SMS
		 function sendsms($number,$msg)
		{
		$domain="smsby2.in";//set your domain here
		$username="mdlusm";//set your username here
		$password="1234";//set your password here
		$route="T";//set your route here
		$sender="USMERP";//set your sender id here
		$url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=$route";
		$aa=file_get_contents($url);
		}

		 
		$myqry ="select * from licence_info where partner_id='".$_SESSION['user_id']."'";
		$rs = mysql_query($myqry,$db);
		$company = '';
		while($row = mysql_fetch_array($rs))
		{
		$company .= '<option>'.$row['company'].'</option>';
		}
		
		if(isset($_POST['submit']))
		{
                    $new_cre = date('Y-m-d');
                    $new_exp = $_POST['expired_date'];
			$qry_prt = "select * from partners where partner_id='".$_COOKIE['user_id']."' limit 1";
			$rsqry_prt = mysql_query($qry_prt,$db) or die(mysql_error($db));
			while($row_prt=mysql_fetch_array($rsqry_prt))
			{
			$licence_no = $row_prt['licence_no'];
			$used_lic = $row_prt['used_lic'];
			
			$user_no = $row_prt['user_no'];
			$used_user = $row_prt['used_user'];
			}
			if($user_no >=$_POST['user_no'])
                        {
                            $upqry = "update partners set used_user=".$used_user."+".$_POST['user_no'].", user_no=".$user_no."-".$_POST['user_no']." where partner_id='".$_COOKIE['user_id']."'";
                            $rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));

                          $qry = "update user set user_no=user_no+'".$_POST['user_no']."' where company='".$_POST['company']."' and level='admin'";
                            $rsqry = mysql_query($qry,$db) or die(mysql_error($db));
                            if($rsqry){
                                    $qry = "select * from user where company='".$_POST['company']."' and level='admin'";
                                    $rsqry = mysql_query($qry,$db) or die(mysql_error($db));
                                    while($rowfor = mysql_fetch_array($rsqry)){
                                            //echo $rowfor['user_no'];
                                            echo '<script>alert("'.$rowfor['user_no'].'");</script>';
                                    }

                            }  
//                             
                        $select_id = "select * from lic_trans where partner_id='".$_COOKIE['user_id']."' and lic_cre >= lic_used order by sno limit 1";
			$rs_id = mysql_query($select_id,$db) or die(mysql_error($db));
			$user_used = $_POST['user_no'];
			while($row_id = mysql_fetch_array($rs_id))
			{				
				$left_users = $row_id['user_cre'] - $row_id['user_used']; 
				$trans_id = $row_id['sno'];
				while($user_used > 0){
					if($user_used > $left_users){
						$qry_trans   = "update lic_trans set user_used=user_used+$left_users where partner_id='".$_SESSION['user_id']."' and sno = '$trans_id' ";
						$rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
						$user_used   = $user_used - $left_users;
					}
					else{
						$qry_trans = "update lic_trans set user_used=user_used+$user_used where partner_id='".$_SESSION['user_id']."' and sno = '$trans_id' ";
						$rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
						$user_used = $user_used - $user_used;
					}
//                                        ---------------------------------New Code---------------------
//                                        $licexpired_date = $_POST['expired_date'];
//                                        function randomPassword() {
//                                            $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
//                                            $pass = array(); //remember to declare $pass as an array
//                                            $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
//                                            for ($i = 0; $i < 8; $i++) {
//                                                $n = rand(0, $alphaLength);
//                                                $pass[] = $alphabet[$n];
//                                            }
//                                            return implode($pass); //turn the array into a string
//                                        }
//                                        for($ii=0;$ii<$_POST['user_no'];$ii++)
//                                        {
//                                            $lic_key = date('ymd').'a'.randomPassword();
//                                            $qry_lic = "insert into user_license_info(lic_trans_id,partner_id,company,lic_key,expired_date,status,cre_date)"
//                                                    . " values ('".$trans_id."','".$_COOKIE['user_id']."',"
//                                                    . "'".$_POST['company']."',"
//                                                    . "'".$lic_key."',"
//                                                    . "'".$licexpired_date."','Unused','".date('Y-m-d H:i:s')."')";
//                                            $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db)); 
////                                            user_license_info
//                                        }
//                                        ---------------------------------New Code---------------------
					$qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,user_cre,date) values ('".$trans_id."','".$_COOKIE['user_id']."','".$_POST['company']."',".$_POST['duration'].",'".$new_cre."')";
					$rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
					break;
				}
				
			}
                        
//                        $qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,user_cre,date) values ('".$trans_id."','".$_COOKIE['user_id']."','".$_POST['company']."',".$_POST['user_no'].",'".$new_cre."')";
//                        $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
////                        break;  
                        //sending email alert to user for renewal, edited by Deepak Jangir on 20-Aug-2015
			$qry_acc="select email,mobile from user where company='".$_POST['company']."' and level='admin'";
			$rs_acc=mysql_query($qry_acc, $db) or die (mysql_error($db));
			$row_acc=mysql_fetch_array($rs_acc);
			
			$email = $row_acc['email'];
			$subject = 'USM ERP ALERT';
			$from_name = 'USM ERP';
			$from_mail = 'alert@usmerp.com';	
			$header = "From: ".$from_name." <".$from_mail.">\r\n";
			$acc_exp = date("d-m-Y", strtotime($new_exp));
			
$msg_mail = <<<MSG
Dear Sir /Madam,

      Unified SME Manager account for USM-$_POST[company] has been assigned $_POST[user_no] users (val-1yr) more successfully.
     
      Keep Managing -  Keep Optimizing - Keep Enjoying managed Business Growth


	  
 USM drives all critical business operations effortlessly to stay at the forefront of evolving technologies.  
  
  Thanks
  Wishing you Happy Business Day !!

  Team- USM ERP
MSG;

 //echo $subject." ".$from_name." ".$from_mail."<br>";
 //echo $msg_mail."<br>";
 //echo $email."<br>";
 //echo $row_acc['mobile']."<br>";

//mail($email,$subject,$msg_mail,$header);
			
			
			//sending SMS alert to user for renewal, edited by Deepak Jangir on 20-Aug-2015
			$message_acc="Hi, Wish you to confirm that USM ".$_POST['company']." has been assigned ".$_POST['user_no']." users successfully. Keep Managing -  Keep Optimizing - Keep Enjoying managed Business Growth. Team USMERP. Thanks";	
			sendsms('8882399578',$message_acc);  
//			sendsms('8826117404',$message_acc);  
			
			echo '<script>alert("Licence assigned successfully");</script>';
                        echo "<script language=javascript>window.location = 'view_users.php'</script>";
                        }
                        

//			if($user_no >= $_POST['duration'] && $user_no >=$_POST['user_no'])
//			{
//			
////			$qry_check = "select * from licence_info where company='".$_POST['company']."' and partner_id='".$_COOKIE['user_id']."'";
////			$rs_check = mysql_query($qry_check,$db);
////			while($row_chk = mysql_fetch_array($rs_check))
////			{
////                            $expire_date = $row_chk['acc_exp'];
////			}
//			
////			if($expire_date<=date("Y-m-d"))
////			{
////				$new_cre = date("Y-m-d");
////				$exp_yr = date("Y")+$_POST['duration'];
////				$exp_mth = date("m-d");
////				$new_exp = $exp_yr."-".$exp_mth;
////			}
////			else{
////				$new_cre = date("Y-m-d");
////				$exp_yr = $expire_date+$_POST['duration'];
////				//$exp_mth = date("m-d");
////				//$new_exp = $exp_yr."-".$exp_mth;
////				$new_exp = date("Y-m-d", strtotime(date("Y-m-d", strtotime($expire_date)) . " + $_POST[duration] year"));
////			}
//			
////			$upqry = "update partners set used_user=".$used_user."+".$_POST['user_no'].", user_no=".$user_no."-".$_POST['user_no']." where partner_id='".$_COOKIE['user_id']."'";
////			$rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));
////			
////			$qry = "update user set user_no=user_no+'".$_POST['user_no']."' where company='".$_POST['company']."' and level='admin'";
////			$rsqry = mysql_query($qry,$db) or die(mysql_error($db));
////			if($rsqry){
////				$qry = "select * from user where company='".$_POST['company']."' and level='admin'";
////				$rsqry = mysql_query($qry,$db) or die(mysql_error($db));
////				while($rowfor = mysql_fetch_array($rsqry)){
////					//echo $rowfor['user_no'];
////					echo '<script>alert("'.$rowfor['user_no'].'");</script>';
////				}
////			
////			} 
//			$select_id = "select * from lic_trans where partner_id='".$_COOKIE['user_id']."' and lic_cre >= lic_used order by sno limit 1";
//			$rs_id = mysql_query($select_id,$db) or die(mysql_error($db));
//			$user_used = $_POST['duration'];
//			while($row_id = mysql_fetch_array($rs_id))
//			{				
//				$left_users = $row_id['user_cre'] - $row_id['user_used']; 
//				$trans_id = $row_id['sno'];
//				while($user_used > 0){
//					if($user_used > $left_users){
//						$qry_trans   = "update lic_trans set user_used=user_used+$left_users where partner_id='".$_SESSION['user_id']."' and sno = '$trans_id' ";
//						$rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
//						$user_used   = $user_used - $left_users;
//					}
//					else{
//						$qry_trans = "update lic_trans set user_used=user_used+$user_used where partner_id='".$_SESSION['user_id']."' and sno = '$trans_id' ";
//						$rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
//						$user_used = $user_used - $user_used;
//					}
////                                        ---------------------------------New Code---------------------
//                                        $licexpired_date = $_POST['expired_date'];
//                                        function randomPassword() {
//                                            $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
//                                            $pass = array(); //remember to declare $pass as an array
//                                            $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
//                                            for ($i = 0; $i < 8; $i++) {
//                                                $n = rand(0, $alphaLength);
//                                                $pass[] = $alphabet[$n];
//                                            }
//                                            return implode($pass); //turn the array into a string
//                                        }
//                                        for($ii=0;$ii<$_POST['user_no'];$ii++)
//                                        {
//                                            $lic_key = date('ymd').'a'.randomPassword();
//                                            $qry_lic = "insert into user_license_info(lic_trans_id,partner_id,company,lic_key,expired_date,status,cre_date)"
//                                                    . " values ('".$trans_id."','".$_COOKIE['user_id']."',"
//                                                    . "'".$_POST['company']."',"
//                                                    . "'".$lic_key."',"
//                                                    . "'".$licexpired_date."','Unused','".$new_cre."')";
//                                            $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db)); 
////                                            user_license_info
//                                        }
////                                        ---------------------------------New Code---------------------
//					$qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,user_cre,date) values ('".$trans_id."','".$_COOKIE['user_id']."','".$_POST['company']."',".$_POST['duration'].",'".$new_cre."')";
//					$rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
//					break;
//				}
//				
//			}
//					
//			//sending email alert to user for renewal, edited by Deepak Jangir on 20-Aug-2015
//			$qry_acc="select email,mobile from user where company='".$_POST['company']."' and level='admin'";
//			$rs_acc=mysql_query($qry_acc, $db) or die (mysql_error($db));
//			$row_acc=mysql_fetch_array($rs_acc);
//			
//			$email = $row_acc['email'];
//			$subject = 'USM ERP ALERT';
//			$from_name = 'USM ERP';
//			$from_mail = 'alert@usmerp.com';	
//			$header = "From: ".$from_name." <".$from_mail.">\r\n";
//			$acc_exp = date("d-m-Y", strtotime($new_exp));
//			
//$msg_mail = <<<MSG
//Dear Sir /Madam,
//
//      Unified SME Manager account for USM-$_POST[company] has been assigned $_POST[user_no] users (val-1yr) more successfully.
//     
//      Keep Managing -  Keep Optimizing - Keep Enjoying managed Business Growth
//
//
//	  
// USM drives all critical business operations effortlessly to stay at the forefront of evolving technologies.  
//  
//  Thanks
//  Wishing you Happy Business Day !!
//
//  Team- USM ERP
//MSG;
//
// //echo $subject." ".$from_name." ".$from_mail."<br>";
// //echo $msg_mail."<br>";
// //echo $email."<br>";
// //echo $row_acc['mobile']."<br>";
//
////mail($email,$subject,$msg_mail,$header);
//			
//			
//			//sending SMS alert to user for renewal, edited by Deepak Jangir on 20-Aug-2015
//			$message_acc="Hi, Wish you to confirm that USM ".$_POST['company']." has been assigned ".$_POST['user_no']." users successfully. Keep Managing -  Keep Optimizing - Keep Enjoying managed Business Growth. Team USMERP. Thanks";	
//			sendsms('8882399578',$message_acc);  
//			
//			echo '<script>alert("Licence assigned successfully");</script>';
//			
//			
//			
//			}
			else {
				echo '<script>alert("Sorry, You do not have enough licence to assign.");</script>';
			}
			
			
		}
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	<style type="text/css">
		.anclh{
			    line-height: 2.50em;
		}
		.inlineForm{
			display:inline-block;
		}
		table td{
			padding:2px !important;
		}
		.btn-breadcrumb .btn:not(:last-child):before {
    content: " ";
    display: block;
    width: 0;
    height: 0;
    border-top: 17px solid transparent;
    border-bottom: 17px solid transparent;
    border-left: 10px solid rgb(255, 255, 255);
    position: absolute;
    top: 50%;
    margin-top: -17px;
    margin-left: 1px;
    left: 100%;
    z-index: 3;
}
:before, :after {
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
}
	</style>
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	<div class="container">
	<div class="container" style="padding-left:0px;border:0px;margin:0px;padding:0px;">

<div class="col-xs-10 col-sm-10 col-md-10" style="color:#DF7401; padding:0px;">
<a href="list_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>List Company</b></span></a>&nbsp;&nbsp
<a href="add_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>Add Company </b></span></a>
<a href="view_lic.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>Company License</b></span></a>
<a href="view_users.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none; padding:8px; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>User License </b></span></a>
<a href="in_trans.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>License In Trans</b></span></a>
<a href="out_trans.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>License Out Trans</b></span></a>
</div>

</div>
		 
		<div class="row centered-form" style="min-height:420px;">
		<div class="row centered-form" style="background-color:#e1e8f0; margin-top:0px; padding-top:20px;">
		<form method="post" action="view_users.php?p=1" >
		
		<div class="form-group col-xs-1">
		<label>Company </label>
		</div>
		<div class="form-group col-xs-2 col-sm-2 col-md-2">		
		<input type="hidden" name="p" value="1" />	
		<select name="company" class="form-control input-sm" required>
		<option value="">Select Company</option>
		<?php echo $company; ?>
		</select>
		</div>
		
		<div class="form-group col-xs-2" style="text-align:right;">
		<label>User Accounts No.</label>
		</div>
		<div class="form-group col-xs-2">
		<input type="number" name="user_no" placeholder="No. of users" class="form-control input-sm">
		</div>
		<!--
		<div class="form-group col-xs-1 col-sm-1 col-md-1">
		<label>Validate</label>
		</div>
		
		<div class="form-group col-xs-2 col-sm-2 col-md-2">
		<select name="duration" class="form-control input-sm" required>
		<option value="">Validate For</option>
		<option value="1">One Year</option>
		<option value="2">Two Years</option>
		<option value="3">Three Years</option>
		<option value="4">Four Years</option>
		<option value="5">Five Years</option>
		</select>
		</div>
		-->
                <div class="form-group col-xs-1 col-sm-1 col-md-1">
		<label>Expired Date</label>
		</div>
                <div class="form-group col-md-2"> 
                    <div class='date' id='datetimepicker9'  data-date-format="YYYY-MM-DD" >
                        <input type='text' class="form-control1" name="expired_date" value="<?php echo date('Y-m-d'); ?>" required=""/>
                        <!--<input type='text' class="form-control1" name="expired_date" value="<?php // $yr = date('Y'); $yr2 = $yr+1; echo $yr2 ; echo date('-m-d'); ?>" required=""/>-->
                    </div>
		</div>
		<div class="form-group col-xs-2 col-sm-2 col-md-2 col-offset-2">
		<input type="hidden" name="duration" value="1">
		<input type="submit" name="submit" value="Assign Users" class="btn btn-primary btn-block">
		</div>
		</div>
		</form>

		<div class="btn-group btn-breadcrumb" style="margin:5px 0px;">
            <a href="index.php?p=1" class="btn btn-primary"><i class="glyphicon glyphicon-home"></i></a>
            <a href="list_company.php?p=1" class="btn btn-info">Manage Company</a>
            <a class="btn btn-success">User License</a>
            <!-- <a  class="btn btn-warning">Rainbow</a> -->
        </div>
		<div>
		<?php
$qrytrans="select * from licence_info where partner_id='".$_COOKIE['user_id']."'";
$result1=  mysql_query($qrytrans);   

echo '<div class="col-md-12" style="overflow-x:scroll; padding-left:0px;">';       
$a = mysql_num_rows($result1);
$max= ceil($a/15);
if (isset($_GET['p']))
   { 
    if ($_GET['p']<1)
        { $p=1; }
        else{
    $p= $_REQUEST['p']; }}
else
   { $p=1; }

if ($p>=$max)
   { if ($p==1)
        { $q=$r=1; }
        
     else
        { $q= $p-1;
          $r= $p;
		}
   }
elseif ($p=="1") 
       { $q= $p;
         $r= $p;
       } 
else 
   { $q= $p-1;
     $r= $p;
   }

$s=($p-1)*15;
$t=($r*15);
//----------------------------------------
function total_lic($company_name)
{
  $check = mysql_query("SELECT * FROM user_license_info WHERE company='".$company_name."' and partner_id='".$_SESSION['user_id']."' ")or die(mysql_error());
  $check2 = mysql_num_rows($check); 
  return $check2;
}
function avl_lic($company_name)
{
    $check = mysql_query("SELECT * FROM user_license_info WHERE status='Unused' and company='".$company_name."' and expired_date>=now()  and partner_id='".$_SESSION['user_id']."' ")or die(mysql_error());
//  $check2 = mysql_num_rows($check); 
  return mysql_num_rows($check);  
}
function used_lic($company_name)
{
 $check = mysql_query("SELECT * FROM user_license_info WHERE status='Used' and company='".$company_name."' and expired_date>=now() and partner_id='".$_SESSION['user_id']."' ")or die(mysql_error());
  return mysql_num_rows($check);     
} 
function expired_lic($company_name)
{
 $check = mysql_query("SELECT * FROM user_license_info WHERE status='Unused' and company='".$company_name."' and expired_date<=now()  and partner_id='".$_SESSION['user_id']."' ")or die(mysql_error());
  return mysql_num_rows($check);     
} 
//----------------------------------------
$qrytrans="select * from licence_info where partner_id='".$_SESSION['user_id']."' order by id limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table cellspacing=0px cellpadding=4px width=100% align=center style='border:1px solid lightgrey; margin:0 0 15px; text-align:center;'>
			  <tr style='color:white; background-color:#007ca6; height:30px;'>
			    <th style='text-align:center'>Sno</th>
				<th style='text-align:left'>Company Name</th>
				<th style='text-align:left'>Expiry Date</th>
				<th style='text-align:left'>Licenses  Cre.</th>
				<th style='text-align:left'>Lic. Avl.</th>
				<th style='text-align:left'>Lic. Used </th>
				<th style='text-align:left'>Lic. Expired</th> 
				<th style='text-align:center' >User Created</th>
				<th style='text-align:center'>Action</th>
			  </tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
	$qry_user_no="select * from user where company='".$rowtrans['company']."' and level='admin' ";
	$rs_user_no=mysql_query($qry_user_no);
	$row_user_no=mysql_fetch_array($rs_user_no);
	$user_no=$row_user_no['user_no'];
	
    echo "<tr";
      if ($o==0)
    {
        echo' style="background-color:#cfeafc; "';
    
        $o=1;
    }
    else{
        $o=0;
    }
    $total_cus=0;
    $total_cus1 = $total_cus=0;
//    	-------------------- Total Licenses  Count----------------
    	 $qrytrans1 = "select sum(lic_cre) as tot_lic from partner_lic_trans where company='".$rowtrans['company']."' and lic_cre>0 order by id";
                  $result11 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
//                  print_r($result11);
                while ($rowtran1 = mysql_fetch_array($result11))
                {
                    $total_cus = $rowtran1['tot_lic'];
                }   
                $agg = "where company='".$rowtrans['company'];
                $qrytrans = "select * from user ".$agg."' and user_status='Inactive' and (level='user' or level='distributor' or level='admin_right')";
                $result1=  mysql_query($qrytrans);   
               $total_cus2=  mysql_num_rows($result1);   
                $agg = "where company='".$rowtrans['company'];
                $qrytrans = "select * from user ".$agg."' and user_status='Active' and (level='user' or level='distributor' or level='admin_right')";
                $result1=  mysql_query($qrytrans);   
               $total_cus1=  mysql_num_rows($result1);  
//    	------------------------------------
		//========== form buttons =====================
		if($user_no == ""){
			$user_no = 0;
		}
		//~~~~~~~~~~~~~~~~~ Created users ~~~~~~~
		$qry4CreUsrs="select * from user where (level='user' or level='admin_right') and company_id = '".$rowtrans['company_id']."' ";
		$res4CreUsrs= mysql_query($qry4CreUsrs); 
		$no4CreUsrs = mysql_num_rows($res4CreUsrs);
		//~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
		$viewCompanyUsers = $asignUsersLicense = "&nbsp;";
		if($no4CreUsrs > 0){
			$viewCompanyUsers  = "<a class='form-control btn btn-primary btn-xs anclh' href='view_allusers.php?p=1' >View Company Users</a>";
			$asignUsersLicense = "<input type='hidden' name='cmpnyid' value='".$rowtrans['company_id']."' /><button type='submit' class='form-control btn btn-success btn-xs' >View Users Details</button> ";
		}
		//=============================================
		$j = $i+(15*($_REQUEST['p']-1));
    echo"><form class='inlineForm' method='post' action='user_license.php?p=1'>
			<td style='text-align:center;'>".$j."</td><td style='text-align:left;'>".$rowtrans['company']."<input type='hidden' name='viewCmpny' value='".$rowtrans['company']."' /></td>
<td>".$rowtrans['acc_exp']."</td>			
<td>".total_lic($rowtrans['company'])."</td>			
<td>".avl_lic($rowtrans['company'])."</td>			
<td>".used_lic($rowtrans['company'])."</td>			
<td>".expired_lic($rowtrans['company'])."</td>			
<td  style='text-align:center;'><b><span class='badge'>".$no4CreUsrs."</span></b><input type='hidden' name='no4CreUsrs' value='".$no4CreUsrs."' /></td>
<td style='text-align:center;margin-right:5px;'>$asignUsersLicense</td>";
	echo "</form></tr>";
    $i++;
}
echo '</table></div>';

?>
<center> <?php
    $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
$pag='p='.$_REQUEST['p'];
$lop=$_REQUEST['p']-1;
$pop=$_REQUEST['p']+1;
$amla='p='.$lop;
$amlp='p='.$pop;
$frt ='p=1';
$lst='p='.$max;
echo "<a href='".str_replace($pag, $frt, $change)."'>First</a> | ";
//if ($_REQUEST['p']>1)
//{ 
 echo "<a href='".str_replace($pag, $amla, $change)."'>Previous</a> | "; 
//}
for($i=1; $i<=$max; $i++)
{ 
	 if($i>=($_REQUEST['p']-3) && $i<=($_REQUEST['p']+8) )
	  {
	$pag='p='.$_REQUEST['p'];
	  $aml='p='.$i;
	  echo " <a href='".str_replace($pag, $aml, $change)."'>";
	 
	  echo $i;
	  
	  echo "</a> |";
	}}

//if ($_REQUEST['p']<$max)
//{ 
 echo "<a href='".str_replace($pag, $amlp, $change)."'>Next</a> | <a href='".str_replace($pag, $lst, $change)."'>Last</a>"; 
//}
    ?></center>

		</div>
		</div>
    </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>

