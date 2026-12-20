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
			$qry_prt = "select * from partners where partner_id='".$_COOKIE['user_id']."' limit 1";
			$rsqry_prt = mysql_query($qry_prt,$db) or die(mysql_error($db));
			while($row_prt=mysql_fetch_array($rsqry_prt))
			{
			$licence_no = $row_prt['licence_no'];
			$used_lic = $row_prt['used_lic'];
			
			$user_no = $row_prt['user_no'];
			$used_user = $row_prt['used_user'];
			}
			
			if($licence_no >= $_POST['duration'])
			{	
				$qry_check = "select acc_cre,acc_exp  from licence_info where company='".$_POST['company']."' and partner_id='".$_SESSION['user_id']."'";
				$rs_check = mysql_query($qry_check,$db);
				while($row_chk = mysql_fetch_array($rs_check))
				{
					$expire_date = $row_chk['acc_exp'];
				}
			
				if($expire_date<=date("Y-m-d"))
				{
					$expiredate = $new_cre = date("Y-m-d");
//					$exp_yr = date("m")+$_POST['duration'];
//					$exp_mth = date("m-d");
////					$exp_yr = date("Y")+$_POST['duration'];
////					$exp_mth = date("m-d");
//					$new_exp = $exp_yr."-".$exp_mth;
                                        $new_exp = date("Y-m-d", strtotime(date("Y-m-d", strtotime($expiredate)) . " + $_POST[duration] months"));
				}
				else{
					$new_cre = date("Y-m-d");
					$exp_yr = $expire_date+$_POST['duration'];
					//$exp_mth = date("m-d");
					//$new_exp = $exp_yr."-".$exp_mth;
//					$new_exp = date("Y-m-d", strtotime(date("Y-m-d", strtotime($expire_date)) . " + $_POST[duration] year"));
					$new_exp = date("Y-m-d", strtotime(date("Y-m-d", strtotime($expire_date)) . " + $_POST[duration] months"));
				}
				
				$upqry = "update partners set used_lic=".$used_lic."+".$_POST['duration'].", licence_no=".$licence_no."-".$_POST['duration']." where partner_id='".$_COOKIE['user_id']."'";
				$rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));
				
				$qry = "update user set account='yes',lead='yes',support='yes',hr='yes' where company='".$_POST['company']."' and level='admin'";
				$rsqry = mysql_query($qry,$db) or die(mysql_error($db));
				
				$select_id = "select sno from lic_trans where partner_id='".$_COOKIE['user_id']."' and lic_cre > lic_used order by sno limit 1";
				$rs_id = mysql_query($select_id,$db) or die(mysql_error($db));
				while($row_id = mysql_fetch_array($rs_id))
				{
					$trans_id = $row_id['sno'];
				}
			
				$lic_used = $_POST['duration'];
				$qry_trans = "update lic_trans set lic_used=lic_used+$lic_used  where partner_id='".$_COOKIE['user_id']."' and lic_cre > lic_used order by sno limit 1";
				$rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
//			-----------------------------------
//			$licexpired_date = $_POST['expired_date'];
//                                function randomPassword() {
//                                    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
//                                    $pass = array(); //remember to declare $pass as an array
//                                    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
//                                    for ($i = 0; $i < 8; $i++) {
//                                        $n = rand(0, $alphaLength);
//                                        $pass[] = $alphabet[$n];
//                                    }
//                                    return implode($pass); //turn the array into a string
//                                }
//                                for($ii=0;$ii<$_POST['duration'];$ii++)
//                                {
//                                    $lic_key = date('ymd').'a'.randomPassword();
//                                    $qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,lic_key,expired_date,lic_cre,date)"
//                                            . " values ('".$trans_id."','".$_COOKIE['user_id']."',"
//                                            . "'".$_POST['company']."',"
//                                            . "'".$lic_key."',"
//                                            . "'".$licexpired_date."','1','".$new_cre."')";
//                                    $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));  
//                                }
//			-----------------------------------
			
				$qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,lic_cre,date) values ('".$trans_id."','".$_COOKIE['user_id']."','".$_POST['company']."',".$_POST['duration'].",'".$new_cre."')";
				$rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
				
                                $qry = "update licence_info set acc_cre='".$new_cre."', acc_exp='".$new_exp."',lead_cre='".$new_cre."', lead_exp='".$new_exp."',support_cre='".$new_cre."', support_exp='".$new_exp."',hr_cre='".$new_cre."', hr_exp='".$new_exp."',task_cre='".$new_cre."', task_exp='".$new_exp."' where company='".$_POST['company']."'  and partner_id='".$_COOKIE['user_id']."'";
                  
//				$qry = "update licence_info set acc_cre='".$new_cre."', acc_exp='".$new_exp."' where company='".$_POST['company']."' and partner_id='".$_COOKIE['user_id']."'";
				$rsqry = mysql_query($qry,$db) or die(mysql_error($db));
				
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

      Goodpick BORG account has been renewed successfully & Expiry date is $acc_exp.
     
      Keep Managing -  Keep Optimizing - Keep Enjoying managed Business Growth


 BORG drives all critical business operations effortlessly to stay at the forefront of evolving technologies.  
  
  Thanks
  Wishing you Happy Business Day !!

  Team- Goodpick BORG
MSG;

 //echo $subject." ".$from_name." ".$from_mail."<br>";
 //echo $msg_mail."<br>";
 //echo $email."<br>";
 //echo $row_acc['mobile']."<br>";

//mail($email,$subject,$msg_mail,$header);
			
			
			//sending SMS alert to user for renewal, edited by Deepak Jangir on 20-Aug-2015
			$message_acc="Hi, Wish you to confirm that your BORG a/c has been renewed successfully. Keep Managing -  Keep Optimizing - Keep Enjoying managed Business Growth. Team Goodpick BORG. Thanks";	
			//sendsms($row_acc['mobile'],$message_acc);  
			
			echo '<script>alert("Licence assigned successfully");</script>';
			
			
			
			}
			else {
				echo '<script>alert("Sorry, You do not have enough licence to assign.");</script>';
			}
			
			
		}
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	
	

        <div class="container">
		
		
		
		<div class="container" style="padding-left:0px;border:0px;margin:0px;padding:0px;">
<?php include_once('menu3.php'); ?>
<!--<div class="col-xs-10 col-sm-10 col-md-10" style="color:#DF7401; padding:0px;">
<a href="list_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>List Company</b></span></a>&nbsp;&nbsp
<a href="add_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>Add Company </b></span></a>
<a href="view_lic.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none; padding:8px; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>Company License </b></span></a>

<a href="view_users.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>User License</b></span></a>
<a href="in_trans.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>License In Trans</b></span></a>
<a href="out_trans.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>License Out Trans</b></span></a>
</div>-->

</div>
		 
		<div class="row centered-form" style="min-height:420px;">
		<div class="row centered-form" style="background-color:#e1e8f0; margin-top:0px; padding-top:20px;">
		<form method="post" action="view_lic.php" >
		
		<div class="form-group col-xs-2">
		<label>Company Account</label>
		</div>
		<div class="form-group col-xs-2 col-sm-2 col-md-2">		
		<input type="hidden" name="p" value="1" />	
		<select name="company" class="form-control input-sm" required>
		<option value="">Select Company</option>
		<?php echo $company; ?>
		</select>
		</div>
		
		<div class="form-group col-xs-1 col-sm-1 col-md-1">
		<label>Validate</label>
		</div>
		<div class="form-group col-xs-1 col-sm-1 col-md-1">
                    <input type="number" name="duration" class="form-control input-sm"  value="" required />
<!--		<select name="duration" class="form-control input-sm" required>
		<option value="">Validate For</option>
		<option value="1">One Year</option>
		<option value="2">Two Years</option>
		<option value="3">Three Years</option>
		<option value="4">Four Years</option>
		<option value="5">Five Years</option>
		</select>-->
		</div>
		<div class="form-group col-xs-1 col-sm-1 col-md-1">
		<label>Months</label>
		</div>
		<div class="form-group col-xs-2 col-sm-2 col-md-2">
		<input type="submit" name="submit" value="Assign License" class="btn btn-primary btn-block">
		</div>
		</div>
		</form>
		<div class="btn-group btn-breadcrumb" style="margin:5px 0px;">
            <a href="index.php" class="btn btn-primary"><i class="glyphicon glyphicon-home"></i></a>
            <a href="list_company.php" class="btn btn-info">Manage Company</a>
            <a class="btn btn-success">Company License</a>
            <!-- <a  class="btn btn-warning">Rainbow</a> -->
        </div>
		<div>
		<?php
$qrytrans="select * from licence_info where partner_id='".$_SESSION['user_id']."'";
$result1=  mysql_query($qrytrans);   

echo '<center><div class="col-md-12" style="overflow-x:scroll; padding-left:0px; ">';       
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
$qrytrans="select * from licence_info where partner_id='".$_COOKIE['user_id']."' order by id limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table cellspacing=0px cellpadding=4px width=100% align=center style='border:1px solid lightgrey; margin:0 0 15px; text-align:center;'>
	  <tr style='color:white; background-color:#007ca6; height:30px;'>
	  <th style='text-align:center' style='padding:0px 5px;'>Sno</th>
	  <th style='text-align:left'>Company Name</th>
	  <th style='text-align:left'>Registration Date</th>
	  <th style='text-align:center'>Assign Date</th>
	  <th style='text-align:center'>Expire Date</th>
	
	  </tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
	$qry_user_no="select user_no from user where company='".$rowtrans['company']."'";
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
	$j = $i+(15*($_REQUEST['p']-1));
    echo"><td style='text-align:center; padding:5px;'>".$j."</td>"
            . "<td style='text-align:left;'>".$rowtrans['company']."</td>"
            . "<td style='text-align:left;'>".$rowtrans['reg_date']."</td>"
            . "<td style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['acc_cre']."</td><td style='text-align:center;'>".$rowtrans['acc_exp']."</td></tr>";
    //echo "<td  style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['lead_cre']."</td><td  style='text-align:center;'>".$rowtrans['lead_exp']."</td><td  style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['support_cre']."</td><td  style='text-align:center;'>".$rowtrans['support_exp']."</td><td  style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['hr_cre']."</td><td  style='text-align:center;'>".$rowtrans['hr_exp']."</td><td  style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['task_cre']."</td><td  style='text-align:center;'>".$rowtrans['task_exp']."</td>";


    $i++;
}
echo '</table></div>';

//========== Pagination Coding ===============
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

