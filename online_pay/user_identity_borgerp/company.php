<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */

	date_default_timezone_set('Asia/Calcutta');
	$HOST = 'localhost';
    $USER = 'gsumer';
    $PASS = 'Kp_Sumer@09876';
    $db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
    mysql_select_db('goodpickborg', $db) or die (mysql_error($db));
	
	
    $name=$_POST['name'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $price_id = $_POST['price_id'];
    $price=$_POST['price'];
    $month=$_POST['month'];
    $tot_price=$_POST['tot_price'];
    $subtotal=$_POST['subtotal'];
    $discount=$_POST['discount'];
    $coupon_id=$_POST['coupon_id'];
    $prod_type = $_POST['prod_type'];


    $sql = "SELECT sno FROM `user` WHERE email='".$email."'";
    $sqlRun=  mysql_query($sql); 
    if(mysql_num_rows($sqlRun) > 0){
        header("Location: ".$_POST['page_url']."?mobile=".$mobile."&email=1&name=".$name);
        die();
    }

    $sql = "SELECT sno FROM `user` WHERE mobile='".$mobile."'";
    $sqlRun=  mysql_query($sql); 
    if(mysql_num_rows($sqlRun) > 0){
        header("Location: ".$_POST['page_url']."?mobile=1&email=".$email."&name=".$name);
        die();
    }

    $random = rand(2222, 9999);
    $random1 = "OTP for registration on BORG SUITE is ".$random." and valid till 10 minutes. Do not share this OTP to anyone for security reasons. www.borgerp.com";
    sendsms($mobile,$random1);

    leadofy_mail_api('YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=', 'OTP for registration on BORG SUITE', $email, '1', $random1, '#', 'Leadofy', 'sales@goodpickmart.com');
    

    $sqlInst="INSERT INTO `user_by_borgerp`(`name`, `email`, `phone`, `otp_phone`, `plan_id`, `price`, `month`, `tot_price`, `subtotal`, `discount`, `coupon_id`, `status`, `adddate`, `prod_type`) VALUES ('".$name."', '".$email."', '".$mobile."', '".$random."', '".$price_id."', '".$price."', '".$month."', '".$tot_price."', '".$subtotal."', '".$discount."', '".$coupon_id."', 0, curdate(), '".$prod_type."')";
    $sqlInstRun = mysql_query($sqlInst, $db) or die (mysql_error($db));

    $last_id = mysql_insert_id($db);

    $query="update user_by_borgerp set id_hash='".md5($last_id)."' where id= '".$last_id."'";
    $rstrans = mysql_query($query, $db) or die (mysql_error($db));
    

    function sendsms($number,$msg){
        $domain="smsby2.in";
        $username="mdlusm";//set your username here
        $password="1234";//set your password here
        $route="T";//set your route here
        $sender="BORGBA";//set your sender id here
        echo $url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=".$route;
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
	
    
    header("Location: ".$_POST['page_url']."?reg=".md5($last_id));



