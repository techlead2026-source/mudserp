<!DOCTYPE html>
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
	  
        if (isset($_POST['loandata']))
        {
            //		-------------New Bank Add-------------
           
        $qrytraq="select * from bank where company='".$_SESSION['company']."' and name='".$_POST['bank']."'";
         $rs5q = mysql_query($qrytraq, $db) or die (mysql_error($db));
     $abc_bank = mysql_num_rows($rs5q); 
     if($abc_bank==0)
     {
        $queryq1="insert into bank (sno,name,holder,company) 
            values (null,'".mysql_real_escape_string($_POST['bank'])."','".$_SESSION['company']."','".$_SESSION['company']."')";
            $rstrans = mysql_query($queryq1, $db) or die (mysql_error($db));
    }
//		---------New Bank Add-------------------------
            $p_date = $_POST['p_date'];
            $aff = "payment";  
           $qry5="select * from account_type where sno='".$_POST['acc_t']."'";
             $rs5 = mysql_query($qry5, $db) or die (mysql_error($db));
             $row5 = mysql_fetch_assoc($rs5);

               $qry6="select * from account_type where sno='".$_POST['trans']."'";
             $rs6 = mysql_query($qry6, $db) or die (mysql_error($db));
             $row6 = mysql_fetch_assoc($rs6);
            if(($_POST['type']=='Unsecured Loan') || ($_POST['type']=='Secured Loan') || ($_POST['type']=='Investment - More than 1 year') || ($_POST['type']=='Investment - Less than 1 year'))	 
            {
               $aff = "paid";                 
            }
            if($_POST['type']=='Interest')	 
            {
               $aff = "paid_int";  
             }
              $query1="insert into borrowing (name,date,acc_for,bank,mode,ref_no,$aff,remark,trans_type,acc_t,acc_n,company,company_id) 
                    values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."' ,'".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_POST['trans'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
            $payment = $_POST['payment'];
            $qrytrans2="select max(sno) as sno from borrowing where company_id='".$_SESSION['company_id']."'";
            $result2=  mysql_query($qrytrans2);	
            while($row2 = mysql_fetch_array($result2))
            {
            $tid = $row2['sno'];
            } 
//            ----------------------
             if ($_POST['acc_t']=='19')
             {
                $new_bank = "Cash in hand"; 
             }
             else{
                $new_bank = "Bank"; 
             }
//            ----------------------
            
                if ($_POST['trans']=='28')
                {
                    $query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$tid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($p_date)."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$tid."','".mysql_real_escape_string($_POST['type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
                    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
                    // Insert Into Ledger ---------
                    $qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
                    $result3p = mysql_query($qrytrans3p);
                    while ($row3p = mysql_fetch_array($result3p)){
                        $bid = $row3p['bid'];
                    }
                    $sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
                    VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','0','".mysql_real_escape_string($_POST['payment'])."','" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
                    $sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
                    // Insert Into Ledger #END ----
                   $qry_loan = "INSERT INTO profit_loss(loan_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$tid."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($p_date)."','".$new_bank."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
                    $result = mysql_query($qry_loan);

                    if(($_POST['type']=='Unsecured Loan') || ($_POST['type']=='Secured Loan'))	 
                    {
                   $qry_equity = "INSERT INTO profit_loss(loan_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$tid."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($p_date)."','Loan Fund','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
                        $result = mysql_query($qry_equity);
                    }
                    if($_POST['type']=='Interest')	 
                    {
                   $qry_equity = "INSERT INTO profit_loss(loan_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$tid."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($p_date)."','Equity','Capital','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
                        $result = mysql_query($qry_equity);
                    } 
                }
                 if ($_POST['trans']=='29')
                 {
                    $query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$tid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($p_date)."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$tid."','".mysql_real_escape_string($_POST['type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
                    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
                    // Insert Into Ledger ---------
                    $qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
                    $result3p = mysql_query($qrytrans3p);
                    while ($row3p = mysql_fetch_array($result3p)){
                        $bid = $row3p['bid'];
                    }
                    $sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
                    VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$p_date."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['payment'])."', '0', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
                    $sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
                    // Insert Into Ledger #END ----
                    
                    $qry_loan = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$tid."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($p_date)."','".$new_bank."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
                    $result = mysql_query($qry_loan);
                    
                    if(($_POST['type']=='Investment - Less than 1 year') || ($_POST['type']=='Investment - More than 1 year'))	 
                    {
                        $qry_equity = "INSERT INTO profit_loss(invest_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$tid."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($p_date)."','Investment','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
                        $result = mysql_query($qry_equity);
                    }
                    if($_POST['type']=='Interest')	 
                    {
                        $qry_equity = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$tid."','".mysql_real_escape_string($payment)."','".mysql_real_escape_string($p_date)."','Equity','Capital','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
                        $result = mysql_query($qry_equity);
                    }
                 }
          
         //GIVER RECEIVER OB PAMET ENDS
            print'<script language=javascript>alert ("Updated Successfully");</script>';  
//                 $url = "borrowing_list.php?p=".$_POST['p'];

          echo "<script language=javascript>window.location ='borrowing_add.php?p=1' </script>"; 
         }
	 if (isset($_POST['submit']))
         {
					 
        //		-------------New Bank Add-------------
           
        $qrytraq="select * from bank where company='".$_SESSION['company']."' and name='".$_POST['bank']."'";
         $rs5q = mysql_query($qrytraq, $db) or die (mysql_error($db));
     $abc_bank = mysql_num_rows($rs5q); 
     if($abc_bank==0)
     {
        $queryq1="insert into bank (sno,name,holder,company) 
            values (null,'".mysql_real_escape_string($_POST['bank'])."','".$_SESSION['company']."','".$_SESSION['company']."')";
            $rstrans = mysql_query($queryq1, $db) or die (mysql_error($db));
    }
//		---------New Bank Add-------------------------
        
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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['payment'])."', '0', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----
$qry_invest = "INSERT INTO profit_loss(invest_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_invest);
//=========================================
	$pay = $_POST['payment'];
	$qrycus="select * from customer where name='".$_POST['name']."' and company='".$_SESSION['company']."'";
      $rscus = mysql_query($qrycus, $db) or die (mysql_error($db));
      $rowcus = mysql_fetch_assoc($rscus);		 
      $mobile = $rowcus['contact'];
	  $message1 = "Hello, We have received Rs. " .$pay.". Cheque/Draft are subjected to clearance. We value your association. Thanks-".$_SESSION['company']; 
	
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
//	  echo $message1;
		  }
	  }	
$message = '
Hello,<br><br>

Thank you for clearing your payment dues of '.$_SESSION[company].'.<br><br>

We have received payment of INR '.$pay.' as on '.$_POST[p_date].'.<br><br>

We value your association with us !!<br><br>


Sincerely,<br><br>
'.
$_SESSION[company].'

<br><br>
This is an automated e-mail alert to help you keep track of your Payment transactions. Hence, please do not reply to this e-mail.<br>
The alert has been sent to the registered e-mail ID against your aforementioned account. In case you wish to register an alternate e-mail ID, Please intimate to sales/support Manager.
';
$subject = 'Overdraft Update';
$from_name = $_SESSION['company'];
$from_mail = $rowuser['b_email'];	

$header = "From: ".$from_name." <".$from_mail.">\r\n";

if($rowuser['od_email_alert']=='Yes')
	  {
		  if($rowuser['od_email']=='Activate')
		  {
                       $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
                 $message3 = str_replace("#Company_name", $from_name, $message2); 
                    send_mail($message3,$subject,$rowcus['email'],$from_mail,$from_name); 
                    //mail($rowcus['email'],$subject,$message,$header);	
//echo $message;
		  }
	  }

//==============================
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Income Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    print'<script>alert ("Income added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'banking.php?p=1'</script>";
 }
 elseif($_POST['type']=='TDS')
 {
 $od = 0-$_POST['payment'];
$qry_sales="INSERT INTO sales (b_id,customer,bank,p_date,tds,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

$query3="insert into bank_trans (b_id,name,service,bank,date,tds,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Sale-TDS','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','0', '0', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----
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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '0', '".mysql_real_escape_string($_POST['payment'])."', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----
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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '0', '".mysql_real_escape_string($_POST['payment'])."', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','0','".mysql_real_escape_string($_POST['payment'])."', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','0', '".mysql_real_escape_string($_POST['payment'])."', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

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
			 
			 
$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','".mysql_real_escape_string($_POST['type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '".mysql_real_escape_string($_POST['payment'])."', '0', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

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
    $ac_name='';
        if($_POST['trans_sub'] == 'Deposit') { $ac_name ="Contra-Deposit"; } 	
        if($_POST['trans_sub'] == 'Withdraw') { $ac_name ="Contra-Withdraw"; } 	
        
$query3="insert into bank_trans (b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".$ac_name."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','Contra','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Deposit','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '".mysql_real_escape_string($_POST['payment'])."', '0', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '0', '".mysql_real_escape_string($_POST['payment'])."', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '".mysql_real_escape_string($_POST['payment'])."', '0', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '0', '".mysql_real_escape_string($_POST['payment'])."', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----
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
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '".mysql_real_escape_string($_POST['payment'])."', '0', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

$qry_withdraw = "INSERT INTO profit_loss(cptl_acc_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw);

$qry_withdraw1 = "INSERT INTO profit_loss(cptl_acc_id,amount,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Bank','Current Account','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw1);
}

if($_POST['type']=='Withdraw')
{
$query3="insert into bank_trans (b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Cptl Acc','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
// Insert Into Ledger ---------
$qrytrans3p = "select max(sno) as bid from bank_trans where company='" . $_SESSION['company'] . "'";
$result3p = mysql_query($qrytrans3p);
while ($row3p = mysql_fetch_array($result3p)){
    $bid = $row3p['bid'];
}
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
VALUES ('".$bid."','Banking','".mysql_real_escape_string($_POST['bank'])."','".$_POST['p_date']."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."', '0', '".mysql_real_escape_string($_POST['payment'])."', '" . mysql_real_escape_string($_POST['type']) . "','" . mysql_real_escape_string($_POST['name']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----

$qry_withdraw = "INSERT INTO profit_loss(cptl_acc_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw);

$qry_withdraw1 = "INSERT INTO profit_loss(cptl_acc_id,debit,date,acc_type,acc_name,company,company_id) VALUES('".$sno."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($_POST['p_date'])."','Bank','Current Account','".mysql_real_escape_string($_SESSION['company'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
$result = mysql_query($qry_withdraw1);
}
    print'<script>alert ("Capital Account added successfully.");</script>';  
	
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>";
 
		 }
                 
}

	
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 


 ?>
<!----------------------- Start : Your page Content ----------------------->
<?php include_once('head.php'); ?>
<script>
function showType(str) {
    var ser=str.options[str.selectedIndex].getAttribute('data-id');
    var ser3=str.options[str.selectedIndex].getAttribute('value');
    if((ser=='28') && ((ser3=='Secured Loan') || (ser3=='Unsecured Loan') || (ser3=='Interest')))
    { 
       $('button[type="submit"]').attr('name','loandata'); 
//        alert(ser3+"rwe"+ser);
    }
    else if((ser=='29') && ((ser3=='Investment - More than 1 year') || (ser3=='Investment - Less than 1 year') || (ser3=='Interest')))
    {
        $('button[type="submit"]').attr('name','loandata');   
    }
    else{ 
        $('button[type="submit"]').attr('name','submit');
    }
//    alert("rwe"+ser);
    
//    alert("rwe"+ser3);
    document.getElementById("trans").value = ser; 
   showAccName(ser);
   cre_name(ser);
   paymode_name(ser);
    }
function showType1(str) {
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
        xmlhttp.open("GET","getType1.php?q="+str,true);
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
            function cre_name(us_name)
            {
//                alert(''+us_name);
              if((us_name == '21') || (us_name == '22')  || (us_name == '25') ) 
              {
                 $(".crname_data").hide(); 
                  $(".crname_data").find('.trdp3').prop('required',false);
              }              
              else{
                 $(".crname_data").show();  
                  $(".crname_data").find('.trdp3').prop('required',true);
              }
            }
            function paymode_name(us_name)
            {
//                alert(''+us_name);
              if((us_name == '21')) 
              {
                 $(".crname_data1").hide(); 
                  $(".crname_data1").find('.trdp4').prop('required',false);
              }              
              else{
                 $(".crname_data1").show();  
                  $(".crname_data1").find('.trdp4').prop('required',true);
              }
            }
function show_bank(bankname)
{
    if(bankname == '18')
    {
        $(".bank_data").show();
        $(".bank_data").find('.trdp').prop('required',true); 
    }
    else{
       $(".bank_data").hide(); 
       $(".bank_data").find('.trdp').prop('required',false); 
    }
    if(bankname == '19')
    {
        $('#mode  option[value=Cash]').attr('selected','selected');
        $(".crname_data1").hide(); 
// $("#mode select").val('Cash');
 

//  alert('bankname');
// $("#mode options[value='Cash']").prop('selected',true);
    }
    else{
       $(".crname_data1").show();  
      
    }
   
}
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

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li><a href="banking.php">Banking</a></li>
                <li class="active">Add Bank Transactions</li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Add Bank Transactions</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
   <!--     <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                           <li class="">
                                <a href="borrowing_add.php?p=1">Add Bank Transactions</a>
                            </li>    
<!--                         <li class="active">
                                <a href="borrowing_list.php?p=1">List Bank Transactions</a>
                            </li>-->
                  <!--      <li class="">
                                <a href="banking.php?p=1">List Bank Transactions</a>
                            </li>
                           
                           
                            <li class="">
                                <a href="banking_ob.php?p=1">Add Opening Balance</a>
                            </li>
                </ul>
              </div>
            </div>
          </div>
        </section>  -->
        <!--END TAB SECTION-->
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add Bank Transactions
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="borrowing_add.php?p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Bank Transaction Type</label>
                                  <select name="trans_sub" id="trans_sub" class="form-control" required onchange="showType1(this.value);">
                                        <option value="">Select Bank Transaction Type</option>
                                        <option value="Receipt">Receipt</option> 
                                        <option value="Payment">Payment</option>   
                                        <option value="Deposit">Contra-Deposit</option>
                                        <option value="Withdraw">Contra-Withdraw</option> 
                                        <option value="Capital Account">Capital Account</option>
                                  </select>
                                  <input type="hidden" name="trans" id="trans" value="" />
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Transaction Sub-Type</label>
                                  <select name="type" id="type" class="form-control" onchange="showType(this);" required><option value="">Select Transaction Sub-Type</option></select>  
                                </div>
                              </div>
                              <!--/span-->
                            
                             
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Select Date</label>
                                <input type="text" name="p_date" id="p_date" class="form-control" placeholder="Select Date" required>
                              </div>
                                 <input type="hidden" name="remark">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Amount(INR)</label>
                                  <input type="number" step="0.01" name="payment" id="payment" class="form-control" placeholder="Amount(<?php echo $currency; ?>)" required>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Account Type</label>
                                  <select name="acc_t" id="acc_t" class="form-control" placeholder="Select Account Type" onchange="showUser(this.value); show_bank(this.value);" required><option value="">Select Account Type</option><option value="18">Bank</option><option value="19">Cash in hand</option></select>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Account Name</label>
                                  <select name="acc_n" id="acc_n" class="form-control" placeholder="Select Account Name" required><option value="">-- Select Account Name --</option></select>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Cheque/Draft/Ref No:</label>
                                  <input type="text" name="ref_no" id="ref_no" class="form-control" placeholder="Cheque/Draft/Ref No">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Account For</label>
                                  <input type="text" name="for" id="for" class="form-control" placeholder="Account For">
                                </div>
                              </div>
                              <div class="col-md-3 bank_data">
                                <div class="form-group">
                                  <label class="control-label">Bank Name</label>
                                  <input list="bank"  class="form-control no-border-radius" name="bank">
                                  <datalist name="bank" id="bank" >
                                      <?php echo $bank ?>
                                  </datalist>
                                
                                  <!--<select name="bank" id="bank" class="form-control trdp" required><option value="">-- Select Bank Name --</option><?php echo $bank ?></select>-->
                                </div>
                              </div>
                              <div class="col-md-3 crname_data1">
                                <div class="form-group">
                                  <label>Payment Mode:</label>
                                  <select name="mode" id="mode" class="form-control trdp4" placeholder=" Select Payment Mode" required>
                                        <option value="">Select Payment Mode</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Draft">Draft</option>
                                        <option value="NEFT">NEFT</option>
                                        <option value="Cards">Cards</option>
                                        <option value="Cash">Cash</option>
                                    </select>
                                </div>
                              </div>
                            <div class="col-md-3 crname_data">
                                <div class="form-group">
                                  <label class="control-label">Name(Cr/Dr)</label>
                                  <select name="name" id="name" class="form-control trdp3" placeholder="Investor Name" required>
									<option value="">Select Name</option><?php echo $employee; ?>
									</select>
                                </div>
                              </div>
                            
                              <!--/span-->
                              <!--/span-->
                            </div>
                            <!--/row-->
                             
                            <!--/span-->
                                                         <!--/span-->
<!--                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Remark</label>
                                <input type="hidden" name="remark">
                               <input type="text" name="remark" id="remark" class="form-control" placeholder="Remark">
                              </div>
                            </div>-->
                            
                            <div class="form-actions right" style="text-align:right;">
                                <button type="submit" name="submit" class="btn blue no-border-radius">Add Transaction</button>
								<button type="reset" class="btn default no-border-radius">Reset</button>
                              
                            </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
                              
            </div>
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
<script>
$(function() {
$('#p_date').datepick({dateFormat: 'yyyy-mm-dd'});
//$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
</script>
      
<?php
} //end of check login if condition
?>