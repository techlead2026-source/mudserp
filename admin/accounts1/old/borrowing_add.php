<!DOCTYPE html>
<!-- Page created by Deepak Jangir, on 28-Aug-2015 -->
<!-- Page edited by Deepak Jangir, on 04-Sep-2015 -->
<!-- Page edited by Deepak Jangir, on 07-Oct-2015 -->
<?php
include_once('chklogin.php');
     if ($val==1)
     {
   visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/ Add Bank Transaction Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	//======== START : SMS FUNCTION =================================

		function sendsms($number,$msg)
		{

		global $sms_api;
		$api=$sms_api;//set your api here
		//echo $api."<br>";
		//$domain="smsby2.in";//set your domain here
		global $userid;
		$username=$userid;//set your username here
		//echo $username."<br>";
		global $pswd;
		$password=$pswd;//set your password here
		//echo $password."<br>";
		//$route="T";//set your route here
		global $senderid;
		$sender=$senderid;//set your sender id here
		//echo $sender."<br>";

		$number = urlencode($number);
		//echo $number."<br>";
		$msg = urlencode($msg);
		//echo $msg."<br>";

		$api = str_replace("[@username]",$username,$api);
		//echo $api."<br>";
		$api = str_replace("[@password]",$password,$api);
		//echo $api."<br>";
		$api = str_replace("[@sender]",$sender,$api);
		//echo $api."<br>";
		$api = str_replace("[@number]",$number,$api);
		//echo $api."<br>";
		$api = str_replace("[@msg]",$msg,$api);

		$url=$api;
		//echo $url.'<br>';
		//$aa=file_get_contents($url);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$output = curl_exec($ch);
		curl_close($ch);
		//return $output;
		}
	//======== END   : SMS FUNCTION =================================	
		$qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
		
		$qrytra="select * from employee where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
	  $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
	  
	  $qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
		
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	  
	  if (isset($_POST['submit']))
         {
					 
        $qry5="select * from account_type where sno='".$_POST['acc_t']."'";
      $rs5 = mysql_query($qry5, $db) or die (mysql_error($db));
      $row5 = mysql_fetch_assoc($rs5);
	  
	$qry6="select * from account_type where sno='".$_POST['trans']."'";
      $rs6 = mysql_query($qry6, $db) or die (mysql_error($db));
      $row6 = mysql_fetch_assoc($rs6);
		 
		 
$query1="insert into borrowing (name,date,acc_for,bank,mode,ref_no,payment,remark,trans_type,acc_t,acc_n,company,company_id) 
	values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."' ,'".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_POST['trans'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$qrytrans2="select max(sno) as sno from borrowing where company_id='".$_SESSION['company_id']."'";
$result2=  mysql_query($qrytrans2);	
while($row2 = mysql_fetch_array($result2))
{
$sno = $row2['sno'];
}

$query2="insert into borrowing_trans (brw_id,name,date,bank,mode,ref_no,trans_type,payment,remark,company,company_id) values ('".mysql_real_escape_string($sno)."', '".mysql_real_escape_string($_POST['name'])."', '".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['trans'])."','".mysql_real_escape_string($_POST['payment'])."', '".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));


$qrytrans3="select max(sno) as eid from borrowing_trans where company_id='".$_SESSION['company_id']."'";
$result3=  mysql_query($qrytrans3);	
while($row3 = mysql_fetch_array($result3))
{
$eid = $row3['eid'];
}		

/****************************************
/* Begin Code for transaction type Income
*****************************************/
if ($_POST['trans']=='26')
{
if($_POST['type']=='Sale/Service')
{
$od = 0-$_POST['payment'];
$qry_sales="INSERT INTO sales (b_id,customer,bank,p_date,paid,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Income','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);
//=========================================
	$pay = $_POST['payment'];
	$qrycus="select * from customer where name='".$_POST['name']."' and company='".$_SESSION['company']."'";
      $rscus = mysql_query($qrycus, $db) or die (mysql_error($db));
      $rowcus = mysql_fetch_assoc($rscus);		 
      $mobile = $rowcus['contact'];
	  $message1 = "Hello, We have received Rs. " .$pay.". Cheque/Draft are subjected to clearance. We value your association. Thanks"; 
	
	  $qryuser="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser, $db) or die (mysql_error($db));
      $rowuser = mysql_fetch_assoc($rsuser);
	  $senderid = $rowuser['senderid'];
/****************************************
*Begin selecting business partner SMS API
*****************************************/

$qry_api="SELECT partners.sms_api as api,partners.sms_userid as userid,partners.sms_password as password FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
//echo $qry_api;
$rs_api=mysql_query($qry_api,$db);
$row_api=mysql_fetch_assoc($rs_api);
$sms_api=$row_api['api'];
//echo $sms_api;
$userid=$row_api['userid'];
$pswd=$row_api['password'];

/****************************************
*End selecting business partner SMS API
*****************************************/
	  
	  if($rowuser['od_sms_alert']=='Yes')
	  {
		  if($rowuser['od_sms']=='Activate')
		  {
	  sendsms($mobile,$message1);
	  //echo $message1;
		  }
	  }	
$message = <<<MSG
Hello,

Thank you for clearing your payment dues of $_SESSION[company].

We have received payment of INR $pay as on $_POST[p_date].

We value your association with us !!


Sincerely,

$_SESSION[company]


This is an automated e-mail alert to help you keep track of your Payment transactions. Hence, please do not reply to this e-mail.
The alert has been sent to the registered e-mail ID against your aforementioned account. In case you wish to register an alternate e-mail ID, Please intimate to sales/support Manager.
MSG;
$subject = 'Overdraft Update';
$from_name = $_SESSION['company'];
$from_mail = $rowuser['b_email'];	

$header = "From: ".$from_name." <".$from_mail.">\r\n";

if($rowuser['od_email_alert']=='Yes')
	  {
		  if($rowuser['od_email']=='Activate')
		  {
mail($rowcus['email'],$subject,$message,$header);	
//echo $message;
		  }
	  }

//==============================
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Income Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Income added successfully.");</script>';  
	
 //echo "<script language=javascript>window.location = 'banking.php?p=1'</script>";
 }
 elseif($_POST['type']=='TDS')
 {
 $od = 0-$_POST['payment'];
$qry_sales="INSERT INTO sales (b_id,customer,bank,p_date,tds,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

$query3="insert into bank_trans (b_id,name,service,bank,date,tds,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Sale-TDS','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_tds = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Current Assets','Duties and Taxes','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_tds);


visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Income Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Sales TDS added successfully.");</script>';  
	
 }
}
/****************************************
/* End Code for transaction type Income
*****************************************/


/****************************************
/* Begin Code for transaction type Payment
*****************************************/
if ($_POST['trans']=='27')
{
if($_POST['type']=='Purchase')
{
$od = 0-$_POST['payment'];
$qry_sales="INSERT INTO purchase (b_id,vendor,bank,p_date,paid,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Payment-Purchase','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(invest_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);


visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payment Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Purchase Payment added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'banking.php?p=1'</script>";
 }
 elseif($_POST['type']=='Purchase-TDS')
 {
 $od = 0-$_POST['payment'];
$qry_sales="INSERT INTO purchase (b_id,vendor,bank,p_date,tds,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

//$query3="insert into bank_trans (b_id,name,service,bank,date,tds,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Purchase-TDS','".$_SESSION['company']."','".$_SESSION['company_id']."')";
//$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_tds = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Current Liabilities','Duties and Taxes Payable','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_tds);


visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payment Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Purchase TDS added successfully.");</script>';  
	
 }
 elseif($_POST['type']=='Expense')
{
$od = 0-$_POST['payment'];
$qry_sales="INSERT INTO emp_expenses (b_id,emp_name,bank,date,payment,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Payment-Expense','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(invest_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);


visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payment Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Expense Payment added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'banking.php?p=1'</script>";
 }
 elseif($_POST['type']=='Expense-TDS')
 {
 $od = 0-$_POST['payment'];
$qry_sales="INSERT INTO emp_expenses (b_id,emp_name,bank,date,tds,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

//$query3="insert into bank_trans (b_id,name,service,bank,date,tds,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Purchase-TDS','".$_SESSION['company']."','".$_SESSION['company_id']."')";
//$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_tds = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Current Liabilities','Duties and Taxes Payable','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_tds);


visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payment Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Expense TDS added successfully.");</script>';  
	
 }
 elseif($_POST['type']=='Salary')
{
$qry_sales="INSERT INTO salary (b_id,name,bank,date,payment,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Payment-Salary','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(invest_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);


visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payment Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Salary Payment added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'banking.php?p=1'</script>";
 }
 
}
/****************************************
/* End Code for transaction type Payment
*****************************************/


// if bank trasaction type investment selected
 if ($_POST['trans']=='20')
         {
			 	 
			 
$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Investment','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(invest_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);

$qry_equity = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_equity);

visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Investment Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Investment added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
 
		 }
		 
		 
// if bank trasaction type Loan selected
 if ($_POST['trans']=='17')
         {
			 
			 
$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Loan','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_invest = "INSERT INTO profit_loss(loan_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);

$qry_equity = "INSERT INTO profit_loss(loan_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_equity);

    print'<script>alert ("Loan added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
 
		 }

if($_POST['type']=='Cash in hand')
{
	$acc_name1='Cash in hand';
}else
{
	$acc_name1='Bank';
}

		 
//if bank transaction type deposit
if ($_POST['trans']=='21')
         {
			 
$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Deposit','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_deposit = "INSERT INTO profit_loss(deposit_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_deposit);

$qry_deposit1 = "INSERT INTO profit_loss(deposit_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".$acc_name1."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_deposit1);

    print'<script>alert ("Deposit added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
 
		 }

//if bank transaction type Withdraw		 
		 if ($_POST['trans']=='22')
         {
$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Withdraw','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_withdraw = "INSERT INTO profit_loss(withdraw_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw);

$qry_withdraw1 = "INSERT INTO profit_loss(withdraw_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".$acc_name1."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw1);

    print'<script>alert ("Withdraw added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
 
		 }
		 
		 
//if bank transaction type Advance Received		 
		 if ($_POST['trans']=='23')
         {
$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Adv Received','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_withdraw = "INSERT INTO profit_loss(adv_rcv_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw);

$qry_withdraw1 = "INSERT INTO profit_loss(adv_rcv_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Current Liabilities','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw1);

    print'<script>alert ("Advance Received added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
 
		 }

//if bank transaction type Advance Paid		 
		 if ($_POST['trans']=='24')
         {
$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Adv Paid','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_withdraw = "INSERT INTO profit_loss(adv_paid_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw);

$qry_withdraw1 = "INSERT INTO profit_loss(adv_paid_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Current Assets','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw1);

    print'<script>alert ("Advance Paid added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
 
		 }		 
 		 

//if bank transaction type Capital Account	 
		 if ($_POST['trans']=='25')
         {
if($_POST['type']=='Deposit')
{
$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Cptl Acc','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_withdraw = "INSERT INTO profit_loss(cptl_acc_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw);

$qry_withdraw1 = "INSERT INTO profit_loss(cptl_acc_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Bank','Current','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw1);
}

if($_POST['type']=='Withdraw')
{
$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Cptl Acc','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$qry_withdraw = "INSERT INTO profit_loss(cptl_acc_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw);

$qry_withdraw1 = "INSERT INTO profit_loss(cptl_acc_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Bank','Current','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw1);
}
    print'<script>alert ("Capital Account added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
 
		 }
                 
}

	 
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	<script>
function showType(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("type").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getType.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

<script>
function showAccName(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp1 = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp1 = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp1.onreadystatechange = function() {
            if (xmlhttp1.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("acc_t").innerHTML = xmlhttp1.responseText;
            }
        }
        xmlhttp1.open("GET","getAccName.php?q="+str,true);
        xmlhttp1.send();
    }
}
</script>
	
	<script>
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper" style="min-height:480px;">
	

        <div class="container">
        <div class="container" style="padding:0px; margin:0px;">
		
		<style>
		#xyz a:link{ color:#FF8000; padding:8px; text-decoration:none; } 

#xyz a:active{ color:#FF8000; padding:8px; border-radius:5px; background-color:#E6E6E6;}
</style>
		<div style="color:#DF7401;padding:0px; margin:0px;" class="col-xs-8 col-sm-8 col-md-8">
		<a href="banking.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px;"><b>Banking Logs</b></span></a> &nbsp;
		<a href="borrowing_list.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>List Bank Transactions</b></span></a> &nbsp;
<a href="borrowing_add.php?p=1" class="fa fa-hand-o-up" style="color:#DF7401; text-decoration:none; padding:8px; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Bank Transactions</b></span></a>
<a href="banking_ob.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Opening Balance</b></span></a>
</div>
<div style="color:#DF7401;" class="col-xs-2 col-sm-2 col-md-2">		
<a href="../ledger/bank.php?p=1" class="btn-xs btn-primary btn-block" style="float:right; text-decoration:none; font-size:14px;text-align:center"><span style="font-family:verdana; font-size:14px;">Add New Bank</span></a>
</div>
<div style="color:#DF7401;" class="col-xs-2 col-sm-2 col-md-2">		
<a href="../ledger/employee_add.php?p=1" class="btn-xs btn-primary btn-block" style="float:right; text-decoration:none; font-size:14px;text-align:center"><span style="font-family:verdana; font-size:14px;">Add New Cr/Dr</span></a>
</div>
</div>
		
			 
		<div class="row centered-form">
        <div class="row centered-form" style="background-color:#e1e8f0; padding-top:0px; min-height:60px;">
		</div>
		
        <div class="col-xs-12 col-sm-12 col-md-12" style="margin-top:15px;">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;"><b>Banking >> Enter New Transaction Details </b></h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" action="borrowing_add.php?p=1">
									
									<!-- 25-8-2015 edited -->
									
									<div class="form-group col-xs-5 col-md-offset-1" style="margin-bottom:25px;">
									<label>Bank Transaction Type</label>
			<select name="trans" id="trans" class="form-control input-sm" required onchange="showType(this.value);showAccName(this.value);">
			<option value="">Select Bank Transaction Type</option>
			<option value="26">Income</option>
			<option value="27">Payment</option>
			<option value="20">Investment</option>
			<option value="17">Loan</option>
			<option value="21">Deposit</option>
			<option value="22">Withdraw</option>
			<option value="23">Advance Received</option>
			<option value="24">Advance Paid</option>
                        <option value="25">Capital Account</option>
			  </select>  					</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5" style="margin-bottom:25px;">
									<label>Transaction Sub-Type</label>
			<select name="type" id="type" class="form-control input-sm" required><option value="">Select Transaction Sub-Type</option></select>  
			    					</div>
									
									
									<!-- 25-8-2015 edited ends-->
									
			    				
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Name(Cr/Dr)</label>
			    						<select name="name" id="name" class="form-control input-sm" placeholder="Investor Name" required>
										<option value="">Select Name</option><?php echo $employee; ?>
										</select>
			    					</div>
									
									<div class="form-group col-xs-5">
									<label>Amount(<?php echo $currency; ?>)</label>
			    						<input type="number" step="0.01" name="payment" id="payment" class="form-control input-sm" placeholder="Amount(<?php echo $currency; ?>)" required>
			    					</div>
									
									<div id="tds">
									<div class="row">
										
									
			    			<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>Account Type</label>
			                <select name="acc_t" id="acc_t" class="form-control input-sm" placeholder="Select Account Type" onchange="showUser(this.value)" required><option value="">Select Account Type</option><option value="18">Bank</option><option value="19">Cash in hand</option></select>
			    			</div>
									
			    			<div class="form-group col-xs-5 col-sm-5 col-md-5">
							<label>Account Name</label>
			                <select name="acc_n" id="acc_n" class="form-control input-sm" placeholder="Select Account Name" required><option value="">-- Select Account Name --</option></select>
			    					</div>
									</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Account For</label>
			    						<input type="text" name="for" id="for" class="form-control input-sm" placeholder="Account For" required>
			    					</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Bank Name</label>
			    						<select name="bank" id="bank" class="form-control input-sm" required><option value="">-- Select Bank Name --</option><?php echo $bank ?></select>
			    					</div>
									
									<div class="row">
									
										<div class="form-group col-xs-5 col-md-offset-1">
										<label> Payment Mode:</label>
										
										<select name="mode" id="mode" class="form-control input-sm" placeholder=" Select Payment Mode" required>
										<option value="">Select Payment Mode</option>
										<option>Cheque</option>
										<option>Draft</option>
										<option>NEFT</option>
										<option>Cards</option>
										<option>Cash</option>
										</select>
										</div>
									
										<div class="form-group col-xs-5">
										<label> Cheque/Draft/Ref No:</label>
										
			                <input type="text" name="ref_no" id="ref_no" class="form-control input-sm" placeholder="Cheque/Draft/Ref No" required>
			    					</div>
																	
									</div>
								</div> <!--end of div id tds -->
									<div class="row">
									<div class="form-group col-xs-5 col-md-offset-1">
									<label>Select Date</label>
			    						<input type="text" name="p_date" id="p_date" class="form-control input-sm" placeholder="Select Date" required>
			    					</div>
									
									<div class="form-group col-xs-5">
									<label>Remark</label>
			    						<input type="text" name="remark" id="remark" class="form-control input-sm" placeholder="Remark" required>
			    					</div>
			    					</div>
									
									
									
									<div class="row">
							<div class="form-group col-xs-2 col-sm-2 col-md-2 col-md-offset-4">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
									
								<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    			<input type="submit" name="submit" value="Add Transaction" class="btn btn-primary btn-block">
							</div>
							</div>
							
			    		</form>
			    	</div>
	    		</div>
    		</div>
    	</div>
		
		</div>
		</div>
		
    
    <?php include_once('footer.php'); ?>
	</div>
<script type="text/javascript">
$(document).ready(function(){
    $("#type").change(function(){
        $(this).find("option:selected").each(function(){
            if($(this).attr("value")=="TDS" || $(this).attr("value")=="Purchase-TDS" || $(this).attr("value")=="Expense-TDS") {
                $('#acc_t').removeAttr('required');
				$('#acc_n').removeAttr('required');
				$('#for').removeAttr('required');
				$('#bank').removeAttr('required');
				$('#mode').removeAttr('required');
				$('#ref_no').removeAttr('required');
				$("#tds").hide();
            }
            else{
                $("#tds").show();
            }
        });
    }).change();
});
</script>
  </body>
</html>
<?php
}
	 ?>



