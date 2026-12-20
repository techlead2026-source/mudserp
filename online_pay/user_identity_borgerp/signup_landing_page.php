<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */

	date_default_timezone_set('Asia/Calcutta');
	$HOST = 'localhost';
    $USER = 'gsumer';
    $PASS = 'Kp_Sumer@09876';
    $db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
    mysql_select_db('goodpickborg', $db) or die (mysql_error($db));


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
	
	$page_url = $_POST['page_url'];
    $prod_type = $_POST['prod_type'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $comp_name=$_POST['comp_name'];
    $userid=$_POST['userid'];
    $user_pass=$_POST['user_pass'];
    $billing_address = $_POST['billing_address'];
    $user_otp = $_POST['user_otp'];


    $sql = "SELECT sno FROM `user` WHERE email='".$email."'";
    $sqlRun=  mysql_query($sql); 
    if(mysql_num_rows($sqlRun) > 0){
        header("Location: ".$_POST['page_url']."?name=".$name."&mobile=".$mobile."&email=&comp_name=".$comp_name."&userid=".$userid."&user_pass=".$user_pass."&billing_add=".$billing_address."&otp=".$user_otp."&prod_type=".$prod_type."#register");
        die();
    }

    $sql = "SELECT sno FROM `user` WHERE mobile='".$mobile."'";
    $sqlRun=  mysql_query($sql); 
    if(mysql_num_rows($sqlRun) > 0){
        header("Location: ".$_POST['page_url']."?name=".$name."&mobile=&email=".$email."&comp_name=".$comp_name."&userid=".$userid."&user_pass=".$user_pass."&billing_add=".$billing_address."&otp=".$user_otp."&prod_type=".$prod_type."#register");
        die();
    }

    //=====
    $sql = "SELECT sno FROM `user` WHERE company='".$comp_name."'";
    $sqlRun=  mysql_query($sql); 
    if(mysql_num_rows($sqlRun) > 0){
        header("Location: ".$_POST['page_url']."?name=".$name."&mobile=".$mobile."&email=".$email."&comp_name=&userid=".$userid."&user_pass=".$user_pass."&billing_add=".$billing_address."&otp=".$user_otp."&prod_type=".$prod_type."#register");
        die();
    }

    $sql = "SELECT sno FROM `user` WHERE userid='".$userid."'";
    $sqlRun=  mysql_query($sql); 
    if(mysql_num_rows($sqlRun) > 0){
        header("Location: ".$_POST['page_url']."?name=".$name."&mobile=".$mobile."&email=".$email."&comp_name=".$comp_name."&userid=&user_pass=".$user_pass."&billing_add=".$billing_address."&otp=".$user_otp."&prod_type=".$prod_type."#register");
        die();
    }

    $s_date = date("Y-m-d");
    if($prod_type == 'CRM'){
        $exp_date=date("Y-m-d",strtotime("+365 days"));
    } else {
        $exp_date=date("Y-m-d",strtotime("+15 days"));
    }
    $year = date("Y")+5;
    $month = date("m-d");
    $e_date = $year."-".$month;

    $qry_cmpy="insert into company_info(company_name) value('".mysql_real_escape_string($comp_name)."')";
    $exe_cmpy= mysql_query($qry_cmpy, $db)  or die (mysql_error($db));

    $company_id = mysql_insert_id($db);
    
    $query1="insert into user (name,product_type,userid,password,level,company,company_id,mobile,email,s_date,e_date,acc_exp,user_no,r_type,account,lead,support,work,hr,email_alert,sms_alert, user_status, ac_type, inv_lim, lead_lim) 
        values (
        '".mysql_real_escape_string($name)."',
        '".$prod_type."',
        '".mysql_real_escape_string($userid)."',
        '".mysql_real_escape_string($user_pass)."',
        'admin' ,
        '".mysql_real_escape_string($comp_name)."',
        '".$company_id."',
        '".mysql_real_escape_string($mobile)."',
        '".mysql_real_escape_string($email)."',
        '".mysql_real_escape_string($s_date)."',
        '".mysql_real_escape_string($e_date)."',
        '".mysql_real_escape_string($e_date)."',
        0,
        'partner001',
        'yes',
        'yes',
        'yes',
        'yes',
        'yes',
        'Yes',
        'Yes', 
        'active', 
        'free', 
        '10', 
        '20'
    )";

    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
    
    $query2="insert into licence_info (company,company_id,partner_id,acc_cre,acc_exp,lead_cre,lead_exp,support_cre,support_exp,hr_cre,hr_exp,task_cre,task_exp) 
        values ('".mysql_real_escape_string($comp_name)."','".$company_id."','partner001','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."')";
    $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));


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
    leadofy_mail_api("YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=", $subject, $email, "1", $message, "#", $row_partner['company'], $row_partner['alert_email']);

    header("Location: https://borgerp.com/registration/thanks.php?succ=1");
    




