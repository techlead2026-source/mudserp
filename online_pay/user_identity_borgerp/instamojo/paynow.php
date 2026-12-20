<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 mysql_* compat */


	$HOST = 'localhost';
	$USER = 'gsumer';
	$PASS = 'Kp_Sumer@09876';
	$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
	mysql_select_db('goodpickborg', $db) or die (mysql_error($db));
	
	$id=$_GET['id'];

	$sql = "SELECT * FROM `user_by_borgerp` WHERE id_hash='".$id."'";
    $sqlRun=  mysql_query($sql); 
    while($row = mysql_fetch_array($sqlRun)){
        $name = $row['name'];
        $email = $row['email'];
        $phone = $row['phone'];
        $tot_price = $row['tot_price'];
    }
	


	require_once("instamojo.php");
	$api = new Instamojo\Instamojo('8003af73e1b39620df56f145f29f75c9', '329b8ff9ccff6007f6d55ac5cf34144a','https://www.instamojo.com/api/1.1/');
	//$api = new Instamojo\Instamojo('test_37c9d16f988ac936a0ebafaff1d', 'test_75f95496dfd8cb7a50b35e836f1','https://test.instamojo.com/api/1.1/');


	try {
	    $response = $api->paymentRequestCreate(array(
	        "purpose" => $id,
	        "amount" => $tot_price,
	        "buyer_name" => $name,
	        "phone" => $phone,
	        "send_email" => true,
	        "send_sms" => true,
	        "email" => $email,
	        'allow_repeated_payments' => false,
	        "redirect_url" => 'https://app.goodpickborg.com/online_pay/user_identity_borgerp/instamojo/thankyou.php',
	        "webhook" => 'https://app.goodpickborg.com/online_pay/user_identity_borgerp/instamojo/Webhook.php'
	        ));
	    

	    $pay_ulr = $response['longurl'];
	    
	    header("Location: $pay_ulr");
	    exit();

	}
	catch (Exception $e) {
	    print('Error: Something Went Wrong!!!!' . $e->getMessage());
	}


?>