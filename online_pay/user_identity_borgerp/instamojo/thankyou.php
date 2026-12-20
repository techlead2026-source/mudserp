<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 mysql_* compat */


	date_default_timezone_set('Asia/Calcutta');
	session_start();
	ignore_user_abort(true);
	$HOST = 'localhost';
    $USER = 'gsumer';
    $PASS = 'Kp_Sumer@09876';
    $db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
    mysql_select_db('goodpickborg', $db) or die (mysql_error($db));

    
	
	


	if($_GET['payment_status'] == 'Failed'){

        header("Location: https://borgerp.com/payment-error.html");
	} else {

		// Payment Success
		require_once("instamojo.php");
		$api = new Instamojo\Instamojo('8003af73e1b39620df56f145f29f75c9', '329b8ff9ccff6007f6d55ac5cf34144a','https://wwww.instamojo.com/api/1.1/');
        //$api = new Instamojo\Instamojo('test_37c9d16f988ac936a0ebafaff1d', 'test_75f95496dfd8cb7a50b35e836f1','https://test.instamojo.com/api/1.1/');

		$payid = $_GET["payment_request_id"];

		// Success Queries-----

		try {
		    $response = $api->paymentRequestStatus($payid);
		}
		catch (Exception $e) {
		    //print('Error: ' . $e->getMessage());
		}

		
		$order_amt = $response['amount'];
        $id_hash = $response['purpose'];

// INSERT INTO MAIN TABLES

$sqlData = "SELECT * FROM `user_by_borgerp` WHERE id_hash = '".$id_hash."'";
$sqlDataRun=  mysql_query($sqlData);
while($rowD = mysql_fetch_array($sqlDataRun)){
    $name = $rowD['name'];
    $email = $rowD['email'];
    $phone = $rowD['phone'];
    $userid_ub = $rowD['userid'];
    $user_pass = $rowD['user_pass'];
    $comp_name = $rowD['comp_name'];
    $billing_add = $rowD['billing_add'];
    $months = $rowD['month'];
    $prod_type_ub = $rowD['prod_type'];
    $tot_price = $rowD['tot_price'];
}    

// ===== Company Add =====


$dayss = ($months*30);

$s_date = date("Y-m-d");
$exp_date=date("Y-m-d",strtotime("+$dayss days"));
$year = date("Y")+5;
$month = date("m-d");
$e_date = $year."-".$month;

$qry_cmpy="insert into company_info(company_name) value('".mysql_real_escape_string($comp_name)."')";
$exe_cmpy= mysql_query($qry_cmpy, $db)  or die (mysql_error($db));
$company_id = mysql_insert_id($db);


$query1="insert into user (name,product_type,userid,password,level,company,company_id,mobile,email,s_date,e_date,acc_exp,user_no,r_type,account,lead,support,work,hr,email_alert,sms_alert) 
    values ('".mysql_real_escape_string($name)."','".$prod_type_ub."','".mysql_real_escape_string($userid_ub)."','".mysql_real_escape_string($user_pass)."','admin' ,'".mysql_real_escape_string($comp_name)."','".$company_id."','".mysql_real_escape_string($phone)."','".mysql_real_escape_string($email)."','".mysql_real_escape_string($s_date)."','".mysql_real_escape_string($e_date)."','2050-08-09',0,'partner001','yes','yes','yes','yes','yes','Yes','Yes')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));


$query2="insert into licence_info (company,company_id,partner_id,acc_cre,acc_exp,lead_cre,lead_exp,support_cre,support_exp,hr_cre,hr_exp,task_cre,task_exp) 
    values ('".mysql_real_escape_string($comp_name)."','".$company_id."','partner001','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));


// ===== Company Add #END =====

// ===== Licence Add FROM Super Admin =====

$query1="insert into lic_trans (partner_id,lic_cre,price,date,expiry_date) 
            values ('partner001','1','".mysql_real_escape_string($tot_price)."' ,'".date('Y-m-d')."' ,'".$exp_date."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));


$query2="update partners set licence_no=licence_no+'1' where partner_id='partner001'";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

if($rstrans && $rstrans2){
    $licexpired_date = $exp_date;
    
    $product_type = $prod_type_ub;
    for($ii=0;$ii< 1;$ii++)
    {
        $lic_key = date('ymd').'c'.randomPassword();
        $lic_pre = $tot_price/1;
        $qry_lic = "insert into partner_license_info(partner_id,lic_key,expired_date,status,lic_price,comp_type,product_type,cre_date)"
                . " values ('partner001'," 
                . "'".$lic_key."',"
                . "'".$licexpired_date."','Unassigned','".$lic_pre."','user','".$product_type."','".date('Y-m-d H:i:s')."')";
        $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
        $check_list = mysql_insert_id($db);
    }  
}

// ===== Licence Add FROM Super Admin #END =====

// ===== Licence Update FROM Partner Account =====
$company =$comp_name;
$product_type =$prod_type_ub;
$lic_snod =$check_list;
$total_row =1; // count($lic_snod);
$new_cre = date('Y-m-d');
$qry_prt = "select * from partners where partner_id='partner001' limit 1";
$rsqry_prt = mysql_query($qry_prt,$db) or die(mysql_error($db));
while($row_prt=mysql_fetch_array($rsqry_prt))
{
    $licence_no = $row_prt['licence_no'];
    $used_lic = $row_prt['used_lic'];
    $user_no = $row_prt['user_no'];
    $used_user = $row_prt['used_user'];
    $brand_name = $row_prt['brand_name'];
}
if($licence_no >=$total_row)
{
    $no_user = $total_row;
    $cr_date = date('Y-m-d');
      $qrytrans="select * from partner_license_info where partner_id='partner001' and status='Unassigned' and expired_date>='$cr_date' and sno='$lic_snod' and comp_type='company' order by sno";
    //echo "KKR1";
    $rsupqry = mysql_query($qrytrans,$db) or die(mysql_error($db));
    $abcc =  mysql_num_rows($rsupqry);
   if($abcc ==$no_user )
   {
        while($row_pr=mysql_fetch_array($rsupqry))
        {
            $new_exp = $row_pr['expired_date'];
             $lic_key = $row_pr['lic_key'];
                $licexpired_date = $row_pr['expired_date']; 
                 $qry_lic = "insert into user_license_info(lic_trans_id,partner_id,company,lic_key,expired_date,status,cre_date,product_type,comp_type)"
                         . " values ('".$lic_snod."','partner001',"
                         . "'".$comp_name."',"
                         . "'".$lic_key."',"
                         . "'".$licexpired_date."','Used','".date('Y-m-d H:i:s')."','".$product_type."','user')";
                 $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db)); 
            $qry = "update partner_license_info set status='Assigned' where partner_id='partner001' and lic_key='".$lic_key."'";
            $rsqry = mysql_query($qry,$db) or die(mysql_error($db)); 
        }
       
//               =====================
       $upqry = "update partners set used_lic=".$used_lic."+".$total_row.", licence_no=".$licence_no."-".$total_row." where partner_id='partner001'";
        $rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));

        $qry = "update user set account='yes',lead='yes',support='yes',hr='yes',lic_key='".$lic_key."' where company='".$comp_name."' and level='admin'";
        $rsqry = mysql_query($qry,$db) or die(mysql_error($db));

        $select_id = "select sno from lic_trans where partner_id='partner001' and lic_cre > lic_used order by sno limit 1";
        $rs_id = mysql_query($select_id,$db) or die(mysql_error($db));
        while($row_id = mysql_fetch_array($rs_id))
        {
                $trans_id = $row_id['sno'];
        }

        $lic_used =$total_row; // $_POST['duration'];
        $qry_trans = "update lic_trans set lic_used=lic_used+$lic_used  where partner_id='partner001' and lic_cre > lic_used order by sno limit 1";
        $rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
        
        
        $qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,lic_cre,date) values ('".$trans_id."','partner001','".$comp_name."',1,'".$new_cre."')";
        $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
        
        $qry = "update licence_info set acc_cre='".$new_cre."', acc_exp='".$new_exp."',lead_cre='".$new_cre."', lead_exp='".$new_exp."',support_cre='".$new_cre."', support_exp='".$new_exp."',hr_cre='".$new_cre."', hr_exp='".$new_exp."',task_cre='".$new_cre."', task_exp='".$new_exp."' where company='".$comp_name."'  and partner_id='partner001'";
          
        $rsqry = mysql_query($qry,$db) or die(mysql_error($db));              
   }             
}
// ===== Licence Update FROM Partner Account #END =====




/****************
 * SMS and email
 *******************/
$qry_partner="SELECT * FROM partners WHERE partner_id='partner001'";
$rs_partner = mysql_query($qry_partner, $db) or die (mysql_error($db));
$row_partner = mysql_fetch_array($rs_partner);

$userid=$row_partner['sms_userid'];
$pswd=$row_partner['sms_password'];
$senderid=$row_partner['sms_senderid'];
$alert_email=$row_partner['alert_email'];

$mobile = $phone;
$message1 = "Welcome to the ".$_SERVER['HTTP_HOST']." Network in India. Your Username- ".$userid." And password- ".$user_pass."";

 
$message ='<p>Dear Customer,<br><br>
Borg Suite welcomes you.<br>
Your registration details are as mentioned below-<br><br>
Company Name - '.$comp_name.'<br>
Name - '.$name.'<br>
Userid - '.$userid.'<br>
Password- '.$user_pass.'<br>
Creation Date- '.$s_date.'<br>
Note-  Kindly Verify & updates your details after login in the "Manage Profile" Tab.
<br><br>

Thanks<br><b>
Sincerely,<br>Team - Borg Suite</b></p>';
$subject = 'Borg Suite New Registration'; 
sendsms($mobile,$message1);
$message = str_replace("#mail_data", $message, $a_temp_message);
//send_mail($message,$subject,$email,$row_partner['alert_email'],$row_partner['company']);
leadofy_mail_api("YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=", $subject, $email, '1', $message, "#", $row_partner['company'], $row_partner['alert_email']);



		$query="update user_by_borgerp set status='1' where id_hash = '".$id_hash."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));

        
		echo "<h1>Payment Success .. Thanks!!!</h1>";
        header("Location: https://borgerp.com/payment-success.html");
	}



function sendsms($number,$msg){
    $domain="smsby2.in";//set your domain here
    global $userid;
    $username=$userid;//set your username here
    global $pswd;
    $password=$pswd;//set your password here
    $route="T";//set your route here
    global $senderid;
    $sender=$senderid;//set your sender id here
    $url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=$route";
    $aa=file_get_contents($url);
}

function send_mail($message,$subject,$e_mail,$comp_mails){
    if($comp_mails=='') { $comp_mails = "noreply@goodpickborg.com"; }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
    $payload = Array(
        'message' => $message,
        'subject' => $subject, 
        'email' => $e_mail,
        'comp_mails' => $comp_mails
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);  
}

function randomPassword() {
    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 4; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
    return implode($pass); //turn the array into a string
}

function leadofy_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://bulkmail.smsby2.in/api.html');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
    $payload = array(
        'api_key' => "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=",
        'subject' => $subject,
        'sender_name' => $sender_name,
        'sender_email' => $sender_email,
        'emails' => $emails,
        'type' => $type,
        'template' => $template,
        'url' => $url
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);
}

?>