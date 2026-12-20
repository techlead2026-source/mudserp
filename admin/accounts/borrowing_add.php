<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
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

		$qrytra="select * from employee where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
	  $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
	  
	  $qrytra="select * from customer where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."' order by name";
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
                    $query3="insert into bank_trans ( ticket_id,amc_id,invoice_id,  b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$tid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($p_date)."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$tid."','".mysql_real_escape_string($_POST['type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
                    $query3="insert into bank_trans (ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,`credit`,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$tid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($p_date)."', '".mysql_real_escape_string($payment)."','".mysql_real_escape_string($row5['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$tid."','".mysql_real_escape_string($_POST['type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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

if (isset($_POST['submit'])){
	
	// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);


	
	if($_POST['type']=='Withdraw'){
		$types= 'Cptl Acc';
	}
	
	if ($_POST['trans']=='25')
         {
	if($_POST['type']=='Deposit')
{
	$types= 'Cptl Acc';
		 }}
		  if ($_POST['trans']=='24')
		  {
			 $types= 'Adv Paid'; 
		  }
		  
		 if ($_POST['trans']=='23')

		  {
			 $types= 'Adv Received'; 
		  }
		   if ($_POST['trans']=='22')


		  {
			 $types= 'Withdraw'; 
		  }
		  
		if ($_POST['trans']=='21')


		  {
			 $types= 'Deposit'; 
		  }
		  
		  if ($_POST['trans']=='17')


		  {
			 $types= mysql_real_escape_string($_POST['type']); 
		  }
		  if ($_POST['trans']=='20')



		  {
			 $types= 'Investment'; 
		  }

if ($_POST['trans']=='20')

		  {
			 $types= 'Investment'; 
		  }
		   if ($_POST['type']=='Salary')

		  {
			 $types= 'Payment-Salary'; 
		  }
		  
		   if ($_POST['type']=='Expense')

		  {
			 $types= 'Payment-Expense'; 
		  }
		  


if ($_POST['type']=='TDS')

		  {
			 $types= 'Sale-TDS'; 
		  }
		  
		  if ($_POST['trans']=='26')

		  {
			 $types= 'Income'; 
		  }
		  
		  
		    if ($_POST['trans']=='29')


		  {
			 $types= mysql_real_escape_string($_POST['type']); 
		  }
		  
		   if ($_POST['trans']=='28')


		  {
			 $types= mysql_real_escape_string($_POST['type']); 
		  }
		  
		  if ($_POST['trans']=='27')
{
if($_POST['type']=='Purchase'){
$types='Payment-Purchase';
}
}
		   
		  
		  

	$selected_ticket_ids = explode(',', $_POST['selected_ticket_ids']);
	$selectedstagemilestone = explode(',', $_POST['selectedstagemilestone']);
    $selected_total_amounts = explode(',', $_POST['selected_total_amounts']);
	$selected_credit_amounts = explode(',', $_POST['selected_credit_amounts']);
	
	
	

    if (php8_count($selected_ticket_ids) === php8_count($selected_total_amounts)) {
        for ($i = 0; $i < php8_count($selected_ticket_ids); $i++) {
            $ticket_id = mysql_real_escape_string($selected_ticket_ids[$i]);
            $stage_milestone = mysql_real_escape_string($selectedstagemilestone[$i]);
            $taxable_amount = mysql_real_escape_string($_POST['taxable_amount'][$i]);
            $gst_percent = mysql_real_escape_string($_POST['gst_percent'][$i]);
            $total_amount = mysql_real_escape_string($selected_total_amounts[$i]);
			$credit_amount = mysql_real_escape_string($selected_credit_amounts[$i]);
			
 
           $query = "INSERT INTO bank_trans_with_ticket (gst_percent,taxable_amount,ticket_id,total_amount,company,company_id,invoice_id,name,date,acc_n,c_id,p_mode,draft,t_type,bank,service,credit,milestone_stage) VALUES ('$gst_percent','$taxable_amount','$ticket_id', '$total_amount','".$_SESSION['company']."','".$_SESSION['company_id']."','".$_POST['invoice_no']."','".$_POST['name']."','".$_POST['p_date']."','".$_POST['type']."','".$tid."','".$_POST['mode']."','".$_POST['ref_no']."','$types','".$_POST['bank']."','".$_POST['for']."','$credit_amount','".$stage_milestone."')";  
            $result = mysql_query($query, $db) or die(mysql_error($db));
        }
		
		
		
		/*
		| Lead Status Update
		| Multiple tickets me se sirf first ticket id se lead check karenge.
		| Agar Payment Received log already hai to dobara update/log nahi hoga.
		*/

		if (!empty($selected_ticket_ids[0])) {

			$ticket_no = $selected_ticket_ids[0];

			$lead_sno = '';
			$old_status = '';

			if (substr($ticket_no, -2) == ' A') {

				$parts = explode(' ', $ticket_no);

				$tkt_id = mysqli_real_escape_string($conn, trim($parts[0]));
				$sub_ticket = mysqli_real_escape_string($conn, ' '.trim($parts[1]));

				$qry_supporttkt = "
					SELECT cust_id 
					FROM support_tktdetails 
					WHERE tkt_id = '".$tkt_id."'
					AND sub_ticket = '".$sub_ticket."'
					AND company_id = '".$_SESSION['company_id']."'
					LIMIT 1
				";

			} else {

				$ticket_no_safe = mysqli_real_escape_string($conn, $ticket_no);

				$qry_supporttkt = "
					SELECT cust_id 
					FROM support_tktdetails 
					WHERE sub_ticket = '".$ticket_no_safe."'
					AND company_id = '".$_SESSION['company_id']."'
					LIMIT 1
				";
			}

			$rs_tkt = mysqli_query($conn, $qry_supporttkt);
			$row_tkt = mysqli_fetch_assoc($rs_tkt);

			if (!empty($row_tkt['cust_id'])) {

				$customer_email = mysqli_real_escape_string($conn, $row_tkt['cust_id']);

				$qry_cust = "
					SELECT email, contact 
					FROM customer 
					WHERE email = '".$customer_email."'
					AND company_id = '".$_SESSION['company_id']."'
					LIMIT 1
				";

				$rs_cust = mysqli_query($conn, $qry_cust);
				$row_cust = mysqli_fetch_assoc($rs_cust);

				if (!empty($row_cust['email'])) {

					$email = mysqli_real_escape_string($conn, $row_cust['email']);
					$contact = mysqli_real_escape_string($conn, $row_cust['contact']);

					$qry_lead = "
						SELECT sno, status 
						FROM lead_info 
						WHERE email = '".$email."'
						AND contact = '".$contact."'
						AND status NOT IN ('Repeat New Lead','Duplicate Lead')
						LIMIT 1
					";

					$rs_lead = mysqli_query($conn, $qry_lead);
					$row_lead = mysqli_fetch_assoc($rs_lead);

					if (!empty($row_lead['sno'])) {
						$lead_sno = $row_lead['sno'];
						$old_status = $row_lead['status'];
					}
				}
			}


			/*
			| Agar ticket se lead nahi mili to customer name se lead check karenge
			*/

			if (empty($lead_sno) && !empty($_POST['name'])) {

				$customer_name = mysqli_real_escape_string($conn, $_POST['name']);

				$qry_cust_by_name = "
					SELECT email, contact 
					FROM customer 
					WHERE name = '".$customer_name."'
					AND company_id = '".$_SESSION['company_id']."'
					LIMIT 1
				";

				$rs_cust_by_name = mysqli_query($conn, $qry_cust_by_name);
				$row_cust_by_name = mysqli_fetch_assoc($rs_cust_by_name);

				if (!empty($row_cust_by_name['email'])) {

					$email = mysqli_real_escape_string($conn, $row_cust_by_name['email']);
					$contact = mysqli_real_escape_string($conn, $row_cust_by_name['contact']);

					$qry_lead_by_name = "
						SELECT sno, status 
						FROM lead_info 
						WHERE email = '".$email."'
						AND contact = '".$contact."'
						AND status NOT IN ('Repeat New Lead','Duplicate Lead')
						LIMIT 1
					";

					$rs_lead_by_name = mysqli_query($conn, $qry_lead_by_name);
					$row_lead_by_name = mysqli_fetch_assoc($rs_lead_by_name);

					if (!empty($row_lead_by_name['sno'])) {
						$lead_sno = $row_lead_by_name['sno'];
						$old_status = $row_lead_by_name['status'];
					}
				}
			}


			/*
			| Pehle check karenge Payment Received log already hai ya nahi
			| Agar log nahi hai tabhi lead_info update aur lead_logs insert hoga
			*/

			if (!empty($lead_sno)) {

				$qry_check = "
					SELECT sno 
					FROM lead_logs_trans 
					WHERE lead_id = '".$lead_sno."'
					AND visits = 'Payment Received'
					LIMIT 1
				";

				$rs_check = mysqli_query($conn, $qry_check);

				if (mysqli_num_rows($rs_check) == 0) {

					$qry_update = "
						UPDATE lead_info 
						SET status = 'Payment Received' 
						WHERE sno = '".$lead_sno."'
					";
					mysqli_query($conn, $qry_update);

					$cnt_log = "Lead status has been updated from ".$old_status." to Payment Received";
					$cnt_log = mysqli_real_escape_string($conn, $cnt_log);

					$qryupdt1 = "
						INSERT INTO lead_logs_trans 
						(visits, lead_id, user_id, comment, company) 
						VALUES 
						(
							'Payment Received',
							'".$lead_sno."',
							'".$_SESSION['user_id']."',
							'".$cnt_log."',
							'".$_SESSION['company']."'
						)
					";

					mysqli_query($conn, $qryupdt1);
				}
			}
		}
		
		/*
						if(!empty($_POST['ticket_no'])){
	$ticket_no = $_POST['ticket_no'];
	
	  if(substr($ticket_no, -2) == ' A'){

        $parts = explode(' ', $ticket_no);

        $tkt_id = trim($parts[0]);
        $sub_ticket = ' '.trim($parts[1]); 

        $qry_supporttkt = "
            SELECT cust_id 
            FROM support_tktdetails 
            WHERE tkt_id = '".$tkt_id."'
            AND sub_ticket = '".$sub_ticket."'
            AND company_id ='".$_SESSION['company_id']."'
        "; 

    }else{

       
        $qry_supporttkt = "
            SELECT cust_id 
            FROM support_tktdetails 
            WHERE sub_ticket = '".$ticket_no."'
            AND company_id ='".$_SESSION['company_id']."'
        "; 
    }

    $rs_tkt = mysqli_query($conn,$qry_supporttkt);
    $row_tkt = mysqli_fetch_assoc($rs_tkt);
	
	$email = $row_tkt['cust_id'];
	
	$qry_cust = "select * from customer where email = '$email' and company_id ='".$_SESSION['company_id']."'";
		$rs_cust = mysqli_query($conn,$qry_cust);
		$row_cust = mysqli_fetch_assoc($rs_cust);
		$email = $row_cust['email'];
		$contact = $row_cust['contact'];
		
		$qry_lead = "select * from lead_info where email = '$email' and contact = '$contact' AND status NOT IN ('Repeat New Lead','Duplicate Lead')";
		$rs_lead = mysqli_query($conn,$qry_lead);
		$row_lead = mysqli_fetch_assoc($rs_lead);
		$lead_sno = $row_lead['sno'];
		$status = $row_lead['status'];
		
		$qry_update = "update lead_info set status = 'Payment Received' where sno ='$lead_sno'";
		mysqli_query($conn,$qry_update);
		
				
$qry_check = "SELECT sno 
FROM lead_logs_trans 
WHERE lead_id = '".$lead_sno."' 
AND visits = 'Payment Received
LIMIT 1";

$rs_check = mysqli_query($conn, $qry_check);

if(mysqli_num_rows($rs_check) == 0){

    $cnt_log = "Lead status has been updated from ".$status." to Payment Received";

    $qryupdt1 = "INSERT INTO lead_logs_trans 
        (visits, lead_id, user_id, comment, company) 
        VALUES (
            'Payment Received',
            '".$lead_sno."',
            '".$_SESSION['user_id']."',
            '".$cnt_log."',
            '".$_SESSION['company']."'
        )";

    mysqli_query($conn, $qryupdt1);
}
	}*/

	
    } 
	
	
	
	//for debit refund 
	
	
	if(!empty($_POST['credit_note'])){
		$qry_get_credit = "select * from credit_not where sno = '".$_POST['credit_note']."'";
		$rs_get_credit = mysql_query($qry_get_credit,$db);
		$rowre_credit = mysql_fetch_assoc($rs_get_credit);
		$cn_note = $rowre_credit['credit_not_no'];

	
	$selected_credit_ticket_ids = explode(',', $_POST['selected_credit_ticket_ids']);
    $selected_credit_total_amounts = explode(',', $_POST['selected_credit_total_amounts']);
	$selected_debit_amounts = explode(',', $_POST['selected_debit_amounts']);

    if (php8_count($selected_credit_ticket_ids) === php8_count($selected_credit_total_amounts)) {
        for ($i = 0; $i < php8_count($selected_credit_ticket_ids); $i++) {
            $credit_ticket_id = mysql_real_escape_string($selected_credit_ticket_ids[$i]);
            $credit_taxable_amount = mysql_real_escape_string($_POST['taxable_credit_amount'][$i]);
            $credit_gst_percent = mysql_real_escape_string($_POST['gst_credit_percent'][$i]);
            $credit_total_amount = mysql_real_escape_string($selected_credit_total_amounts[$i]);
			$debit_amount = mysql_real_escape_string($selected_debit_amounts[$i]);
            $query = "INSERT INTO bank_trans_with_ticket (gst_percent,taxable_amount,ticket_id,total_amount,company,company_id,invoice_id,name,date,acc_n,c_id,p_mode,draft,t_type,bank,service,debit,milestone_stage,credit_note_sno,credit_not_id) VALUES ('$credit_gst_percent','$credit_taxable_amount','$credit_ticket_id', '$credit_total_amount','".$_SESSION['company']."','".$_SESSION['company_id']."','".$_POST['invoice_no']."','".$_POST['name']."','".$_POST['p_date']."','".$_POST['type']."','".$tid."','".$_POST['mode']."','".$_POST['ref_no']."','$types','".$_POST['bank']."','".$_POST['for']."','$debit_amount','".$stage_milestone."','".$_POST['credit_note']."','$cn_note')"; 
            $result = mysql_query($query, $db) or die(mysql_error($db));
        }
    }
}   	

					 
  //-------------New Bank Add-------------         
  $qrytraq="select * from bank where company='".$_SESSION['company']."' and name='".$_POST['bank']."'";
  $rs5q = mysql_query($qrytraq, $db) or die (mysql_error($db));
  $abc_bank = mysql_num_rows($rs5q); 
  if($abc_bank==0){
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
      while($row2 = mysql_fetch_array($result2)){
        $sno = $row2['sno'];
      }

      $query2="insert into borrowing_trans (brw_id,name,date,bank,mode,ref_no,trans_type,payment,remark,company,company_id) values ('".mysql_real_escape_string($sno)."', '".mysql_real_escape_string($_POST['name'])."', '".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".mysql_real_escape_string($_POST['trans'])."','".mysql_real_escape_string($_POST['payment'])."', '".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
      $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));


      $qrytrans3="select max(sno) as eid from borrowing_trans where company_id='".$_SESSION['company_id']."'";
      $result3=  mysql_query($qrytrans3);	
      while($row3 = mysql_fetch_array($result3)){
        $eid = $row3['eid'];
      }		

/****************************************
/* Begin Code for transaction type Income
*****************************************/
if ($_POST['trans']=='26'){

  
  if($_POST['type']=='Sale/Service'){
    $od = 0-$_POST['payment'];
    $qry_sales="INSERT INTO sales (b_id,customer,bank,p_date,paid,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
    $rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

    $query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Income','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
	  
	  if($rowuser['od_sms_alert']=='Yes'){
		  if($rowuser['od_sms']=='Activate'){
	      sendsms($mobile,$message1);
        //echo $message1;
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

if($rowuser['od_email_alert']=='Yes'){
	if($rowuser['od_email']=='Activate'){
    $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
    $message3 = str_replace("#Company_name", $from_name, $message2); 
    //send_mail($message3,$subject,$rowcus['email'],$from_mail,$from_name);
    leadofy_mail_api("YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=", $subject, $rowcus['email'], '1', $message3, "#", $from_name, $from_mail);
    //mail($rowcus['email'],$subject,$message,$header);	
    //echo $message;
	}
}



//==============================
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Income Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
print'<script>alert ("Income added successfully.");</script>'; 	
echo "<script language=javascript>window.location = 'banking.php?p=1'</script>";

} elseif($_POST['type']=='TDS'){
 $od = 0-$_POST['payment'];
$qry_sales="INSERT INTO sales (b_id,customer,bank,p_date,tds,od,company) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($od)."','".$_SESSION['company']."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));

$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,tds,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Sale-TDS','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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

$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Payment-Purchase','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
 
 
 else if($_POST['type']=='Refund')
{
	//echo "string"; die;
	
$od = 0-$_POST['payment'];
$qry_sales="INSERT INTO credit_not (b_id,customer,p_date,company,od,paid) values ('".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['p_date'])."','".$_SESSION['company']."','".mysql_real_escape_string($od)."','".mysql_real_escape_string($_POST['payment'])."')";
$rs_sales = mysql_query($qry_sales, $db) or die (mysql_error($db));



$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id,credit_not_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Payment-Refund','".$_SESSION['company']."','".$_SESSION['company_id']."','".$_POST['credit_note']."')";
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
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Refund Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
    print'<script>alert ("Refund Payment added successfully.");</script>';  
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

$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Payment-Expense','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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

$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$sno."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Payment-Salary','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
			 	 
			 
$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Investment','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
			 
			 
$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','".mysql_real_escape_string($_POST['type'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
        
$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$eid."','".$ac_name."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','Contra','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Deposit','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Withdraw','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Adv Received','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."',	'".mysql_real_escape_string($_POST['p_date'])."', '".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Adv Paid','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,credit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Cptl Acc','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
$query3="insert into bank_trans (milestone_stage,ticket_id,amc_id,invoice_id,b_id,name,service,bank,date,debit,acc_t,acc_n,p_mode,draft,c_id,t_type,company,company_id) values ('".$_POST['milestone']."','".$_POST['ticket_no']."','".$_POST['amc_no']."','".$_POST['invoice_no']."','".$eid."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['for'])."','".mysql_real_escape_string($_POST['bank'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['payment'])."','".mysql_real_escape_string($row6['name'])."','".mysql_real_escape_string($_POST['type'])."','".mysql_real_escape_string($_POST['mode'])."','".mysql_real_escape_string($_POST['ref_no'])."','".$sno."','Cptl Acc','".$_SESSION['company']."','".$_SESSION['company_id']."')";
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
 						<style>
  .hidden {
    display: none;
  }
</style>

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!----------------------- Start : Your page Content ----------------------->
<?php include_once('head.php'); ?>
<script>
function showType(str) {
	 if (str.value === 'Refund') {
        document.getElementById('creditNoteDiv').style.display = 'block';
        document.getElementById('invoicediv').style.display = 'none';
		
    } else {
        document.getElementById('creditNoteDiv').style.display = 'none';
		 document.getElementById('invoicediv').style.display = 'block';
    }
	
	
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
       $(".bank_data").show(); 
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
						<input type="hidden" name="selected_ticket_ids" id="selected_ticket_ids" value="" />
						<input type="hidden" name="selectedstagemilestone" id="selectedstagemilestone" value="" />
      <input type="hidden" name="selected_total_amounts" id="selected_total_amounts" value="" />
	  <input type="hidden" name="selected_credit_amounts" id="selected_credit_amounts" value="" />
	   <input type="hidden" name="selected_credit_ticket_ids" id="selected_credit_ticket_ids" value="" />
	    <input type="hidden" name="selected_credit_total_amounts" id="selected_credit_total_amounts" value="" />
		 <input type="hidden" name="selected_debit_amounts" id="selected_debit_amounts" value="" />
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
                                <input type="text" name="p_date" id="p_date" class="form-control" placeholder="Select Date" autocomplete="off" required>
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
                                  <select onchange="get_order(this);" name="name" id="userid" class="form-control trdp3" placeholder="Investor Name" required>
									<option value="">Select Name</option><?php echo $employee; ?>
									</select>
                                </div>
                              </div>
                            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
                            <script>
							
							$('select').select2();
                              
function get_order(b)
{
    // var pat2 = $("#userid").find(':selected').attr('data-idd'); //$(b).data('idd');
    // var bb =$(b).val();
                var pat2 = document.getElementById("userid").value;

    // $.get('customer_invoice_cnt.php', {customer_name:bb}, function(result){
    //     $('#inv_orderno').val(result);
    // });
    // $.get('customer_shipped_to.php', {customer_id:pat2}, function(result){
    //     $('#shipped_to').val(result);
    // });

    console.log(pat2);

    $.get('bank_trans_ticket_get.php', {customer_id:pat2}, function(result){
            var data = JSON.parse(result);
                    console.log(data['ticket']);

        $('#ticket_no').html(data['ticket']);
        $('#amc_no').html(data['amc']);
        $('#invoice_no').html(data['invoice']);
        $('#milestone').html(data['milestone']);
        $('#credit_note').html(data['credit_note']);
    //     var selOpts = "";
    //      for (i=0;i<result.length;i++)
    //         {
    //             var id = result[i]['id'];
    //             // var val = data[i]['laboratory_name'];
    //             selOpts += "<option value='"+id+"'>"+id+"</option>";
    //         }
    //         $('#ticket_no').append(selOpts);


    });
}  
                            </script>
                              <!--/span-->
                              <!--/span-->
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


                              <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Select Ticket</label>
                                <select name="ticket_no" id="ticket_no" class="form-control">
                                    
                                </select>
                              </div>
                            </div>


                             <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Select AMC</label>
                                <select name="amc_no" id="amc_no" class="form-control">
                                    
                                </select>
                              </div>
                            </div>




                             <div class="col-md-3" id="invoicediv">
                              <div class="form-group">
                                <label class="control-label">Select Invoice</label>
                                <select name="invoice_no" id="invoice_no" class="form-control" onchange="getinvoice(this.value)">
                                    
                                </select>
                              </div>
                            </div>
							
							  <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Select Milestone</label>
                                <select name="milestone" id="milestone" class="form-control">
                                    <option value="fresh">Fresh</option>
                                </select>
                              </div>
                            </div>
							
							 <div class="col-md-3" id="creditNoteDiv" style="display:none;">
                              <div class="form-group">
                                <label class="control-label">Select Credit Note</label>
                                <select name="credit_note" id="credit_note" class="form-control" onchange="getcredit(this.value)">
                                    
                                </select>
                              </div>
                            </div>

                          </div>
                            
                           
                          </div>
                        
                        <!-- END FORM-->
						


						
						<table class="table hidden invoice_table">
				<thead>
				<tr>
				<th>S.no</th>
				<th></th>
				<th>Particulars</th>
				<th>Description</th>
				<th>Ticket Id</th>
				<th>Milestone Stage</th>
				<th>HSN/SAC</th>
				<th>Amount</th>
				<th>IGST Rate(%)</th>
				<th>IGST Amt</th>
				<th>UTGST Rate(%)</th>
				<th>UTGST Amt</th>
				<th>CGST Rate(%)</th>
				<th>CGST Amt</th>
				<th>SGST Rate(%)</th>
				<th>SGST Amt</th>
				<th>Total Amount(INR)</th>
				<th>Credit Amount(INR)</th>
				</tr>
				</thead>
				<tbody>
				<tr>
				
				</tr>
				</tbody>
				</table>
				
				
				<!--cn data -->
				
			<table class="table credit_table hidden">
				<thead>
				<tr>
				<th>S.no</th>
				<th></th>
				<th>Particulars</th>
				<th>Description</th>
				<th>Ticket Id</th>
				<th>HSN/SAC</th>
				<th>Amount</th>
				<th>IGST Rate(%)</th>
				<th>IGST Amt</th>
				<th>UTGST Rate(%)</th>
				<th>UTGST Amt</th>
				<th>CGST Rate(%)</th>
				<th>CGST Amt</th>
				<th>SGST Rate(%)</th>
				<th>SGST Amt</th>
				<th>Total Amount(INR)</th>
				<th>Debit Amount(INR)</th>  
				</tr>
				</thead>
				<tbody>
				<tr>
				
				</tr>
				</tbody>
				</table>
				
				
				<div class="form-actions right" style="text-align:right;">
                                <button type="submit" name="submit" class="btn blue no-border-radius" onclick="prepareDataForSubmission()">Add Transaction</button>
								<button type="reset" class="btn default no-border-radius">Reset</button>
                              
                            </div>
		</form>
                      </div>
                    </div>
                  </div>
                </div>
				
				
                               
            </div>
          </div>
        </section>
		 
		<script>  
function getinvoice(invoice_no) {
    $.ajax({
        url: 'getinvoicedetails.php',
        type: 'GET',
        data: { invoice_no: invoice_no },
        success: function(response) {
            var data = JSON.parse(response);
            var tableBody = '';
 if (data.length > 0) {
                $('.invoice_table').removeClass('hidden');
            for (var i = 0; i < data.length; i++) {
				let totalGstPercent = parseFloat(data[i].igst || 0) + 
									parseFloat(data[i].utgst || 0) + 
									parseFloat(data[i].cgst || 0) + 
									parseFloat(data[i].sgst || 0);
									
                tableBody += '<tr>';
                tableBody += '<td>' + (i + 1) + '</td>';
				tableBody += '<td><input type="checkbox" name="select_invoice" value="' + data[i].ticket_id + '|' + data[i].total_amount + '|' + data[i].milestone_stage + '" onclick="fillAmount(this)"></td>';
                tableBody += '<td>' + data[i].service + '</td>';
                tableBody += '<td>' + data[i].description + '</td>';
				tableBody += '<td>' + data[i].ticket_id + '</td>';
				tableBody += '<td>' + data[i].milestone_stage + '</td>';
				tableBody += '<td>' + data[i].hsn + '</td>';
				tableBody += '<td>' + data[i].amt + '<input type="hidden" name="taxable_amount[]" value="'+ data[i].amt +'"></td>';
				tableBody += '<td>' + data[i].igst + '</td>';
				tableBody += '<td>' + data[i].igst_amt + '</td>';
				tableBody += '<td>' + data[i].utgst + '</td>';
				tableBody += '<td>' + data[i].utgst_amt + '</td>';
				tableBody += '<td>' + data[i].cgst + '</td>';
				tableBody += '<td>' + data[i].cgst_amt + '</td>';
				tableBody += '<td>' + data[i].sgst + '</td>';
				tableBody += '<td>' + data[i].sgst_amt + '<input type="hidden" name="gst_percent[]" value="'+ totalGstPercent +'"></td>';
				tableBody += '<td>' + data[i].total_amount + '</td>';
				tableBody += '<td><input type="number" onkeyup="fillAmount()"  name="credit_amount" class="credit-amount"></td>';
                tableBody += '</tr>';
            } 

            $('table.invoice_table tbody').html(tableBody);
			 } else {
                $('.invoice_table').addClass('hidden');
			 }
        },
        error: function() {
            console.error('Error fetching invoice details');
        }
    });
}
function fillAmount(checkbox) {
   var totalCreditAmount = 0;
    var checkboxes = document.querySelectorAll('input[name="select_invoice"]:checked');
    checkboxes.forEach(function(cb) {
        // Find the corresponding credit amount input
        var creditInput = cb.closest('tr').querySelector('input[name="credit_amount"]');
        var creditAmount = parseFloat(creditInput.value) || 0; // default to 0 if not a number
        totalCreditAmount += creditAmount;
    });
    document.getElementById('payment').value = totalCreditAmount.toFixed(2);
}







function getcredit(credit_no) {
    $.ajax({
        url: 'getcreditdetails.php',
        type: 'GET',
        data: { credit_no: credit_no },
        success: function(response) {

            var creditItems = JSON.parse(response);
            var tableRows = '';

            if (creditItems.length > 0) {
                $('.credit_table').removeClass('hidden');

                for (var idx = 0; idx < creditItems.length; idx++) {

                    let totalGstRate =
                        parseFloat(creditItems[idx].igst || 0) +
                        parseFloat(creditItems[idx].utgst || 0) +
                        parseFloat(creditItems[idx].cgst || 0) +
                        parseFloat(creditItems[idx].sgst || 0);

                    tableRows += '<tr>';
                    tableRows += '<td>' + (idx + 1) + '</td>';
                    tableRows += '<td><input type="checkbox" name="select_credit" value="' +
                        creditItems[idx].ticket_id + '|' + creditItems[idx].total_amount +
                        '" onclick="filldebitAmount(this)"></td>';
                    tableRows += '<td>' + creditItems[idx].service + '</td>';
                    tableRows += '<td>' + creditItems[idx].description + '</td>';
                    tableRows += '<td>' + creditItems[idx].ticket_id + '</td>';
                    tableRows += '<td>' + creditItems[idx].hsn + '</td>';
                    tableRows += '<td>' + creditItems[idx].amt +
                        '<input type="hidden" name="taxable_credit_amount[]" value="' + creditItems[idx].amt + '"></td>';
                    tableRows += '<td>' + creditItems[idx].igst + '</td>';
                    tableRows += '<td>' + creditItems[idx].igst_amt + '</td>';
                    tableRows += '<td>' + creditItems[idx].utgst + '</td>';
                    tableRows += '<td>' + creditItems[idx].utgst_amt + '</td>';
                    tableRows += '<td>' + creditItems[idx].cgst + '</td>';
                    tableRows += '<td>' + creditItems[idx].cgst_amt + '</td>';
                    tableRows += '<td>' + creditItems[idx].sgst + '</td>';
                    tableRows += '<td>' + creditItems[idx].sgst_amt +
                        '<input type="hidden" name="gst_credit_percent[]" value="' + totalGstRate + '"></td>';
                    tableRows += '<td>' + creditItems[idx].total_amount + '</td>';
                    tableRows += '<td><input type="number" onkeyup="filldebitAmount()" name="debit_amount" class="debit-amount"></td>';
                    tableRows += '</tr>';
                }

                $('table.credit_table tbody').html(tableRows);

            } else {
                $('.credit_table').addClass('hidden');
            }
        },
        error: function() {
            console.error('Error fetching invoice details');
        }
    });
}


function filldebitAmount(checkbox) {
   var totaldebitAmount = 0;
    var checkboxes = document.querySelectorAll('input[name="select_credit"]:checked');
    checkboxes.forEach(function(cb) {
        // Find the corresponding credit amount input
        var debitInput = cb.closest('tr').querySelector('input[name="debit_amount"]');
        var debitAmount = parseFloat(debitInput.value) || 0; // default to 0 if not a number
        totaldebitAmount += debitAmount;
    });
    document.getElementById('payment').value = totaldebitAmount.toFixed(2);
}



function prepareDataForSubmission() {

    var invoiceCheckboxes = document.querySelectorAll('input[name="select_invoice"]:checked');

    if (invoiceCheckboxes.length > 0) {

        var selectedTicketIds = [];
        var selectedTotalAmounts = [];
        var selectedStageMilestone = [];
        var selectedCreditAmounts = [];

        invoiceCheckboxes.forEach(function (cb) {
            var values = cb.value.split('|');

            selectedTicketIds.push(values[0]);
            selectedTotalAmounts.push(values[1]);
            selectedStageMilestone.push(values[2]);

            var creditInput = cb.closest('tr').querySelector('input[name="credit_amount"]');
            selectedCreditAmounts.push(creditInput.value);
        });

        document.getElementById('selected_ticket_ids').value = selectedTicketIds.join(',');
        document.getElementById('selectedstagemilestone').value = selectedStageMilestone.join(',');
        document.getElementById('selected_total_amounts').value = selectedTotalAmounts.join(',');
        document.getElementById('selected_credit_amounts').value = selectedCreditAmounts.join(',');

        return; 
    }


    var creditCheckboxes = document.querySelectorAll('input[name="select_credit"]:checked');
    if (creditCheckboxes.length > 0) {
        var selectedCreditTicketIds = [];
        var selectedCreditTotalAmounts = [];
        var selectedDebitAmounts = [];
        creditCheckboxes.forEach(function (cb) {
            var values = cb.value.split('|');

            selectedCreditTicketIds.push(values[0]);
            selectedCreditTotalAmounts.push(values[1]);

            var debitInput = cb.closest('tr').querySelector('input[name="debit_amount"]');
            selectedDebitAmounts.push(debitInput.value);
        });

        document.getElementById('selected_credit_ticket_ids').value = selectedCreditTicketIds.join(',');
        document.getElementById('selected_credit_total_amounts').value = selectedCreditTotalAmounts.join(',');
        document.getElementById('selected_debit_amounts').value = selectedDebitAmounts.join(',');
    }
}


</script>
		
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