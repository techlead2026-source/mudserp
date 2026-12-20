<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */ 

$HOST = 'localhost';
	$USER = 'gsumer';
	$PASS = 'Kp_Sumer@09876';
	$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
	mysql_select_db('goodpickborg', $db) or die (mysql_error($db));
	

	function getName($n) { 
	    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'; 
	    $randomString = ''; 
	  
	    for ($i = 0; $i < $n; $i++) { 
	        $index = rand(0, strlen($characters) - 1); 
	        $randomString .= $characters[$index]; 
	    } 
	  
	    return $randomString; 
	}

	function validating($phone){
		if(preg_match('/^[0-9]{10}+$/', $phone)) {
			//echo "ok";
		}else{
			//echo "Invalid Phone";
		}
	}

    function user_ip_address(){
		if(!empty($_SERVER['HTTP_CLIENT_IP'])){
	        //ip from share internet
	        $ip = $_SERVER['HTTP_CLIENT_IP'];
	    }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
	        //ip pass from proxy
	        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
	    }else{
	        $ip = $_SERVER['REMOTE_ADDR'];
	    }
	    return $ip;
	}


    $user_ip = user_ip_address();
		$r_type = $_SESSION['r_type'];
		$product_type = $_SESSION['product_type'];
		if(!empty($r_type)){
            $r_type = $r_type;
        } else {
            $r_type = $_REQUEST['r_type'];
        }
        if(!empty($product_type)){
            $product_type = $product_type;
        } else {
            $product_type = $_REQUEST['product_type'];
        }

		if(empty($r_type)){
			print'<script>alert ("Something went wront. Please try Again");</script>';  
	 		print'<script>window.location="https://app.goodpickborg.com/admin/buy_license.php"</script>';
	 		die();
		}
		if(empty($product_type)){
			print'<script>alert ("Something went wront. Please try Again");</script>';  
	 		print'<script>window.location="https://app.goodpickborg.com/admin/buy_license.php"</script>';
	 		die();
		}
		

		$n=4;
		//$Order_Id = getName($n).''.time();

		$order_Id = $_REQUEST['order_id'];
        
        $pricefinal = $_REQUEST['amount'];
        $total_price = $_REQUEST['total_price'];
        
        $names = $_REQUEST['name'];
       
	     $emails = $_REQUEST['email'];
	     $phones = $_REQUEST['phone'];
	     $citys = $_REQUEST['city'];
	     $states = $_REQUEST['state'];
	     $zips = $_REQUEST['pincode'];
	     $countrys = $_REQUEST['country'];
	     $addresss = $_REQUEST['address'];
	     $comp_name1 = $_REQUEST['comp_name'];
	     $person_name = $_REQUEST['name'];
	     $plan_type = $_REQUEST['license_type'];
	     $c_id = $_REQUEST['c_id'];
	     $dis_amounts = $_REQUEST['dis_amounts'];
	     $lic_type = $_REQUEST['lic_type'];
	     $admin_lic_amt = $_REQUEST['admin_lic_amt'];
         
         
		$query1="insert into borg_crm_demo (comp_name,contact_name,mobile,email,billing_add,plan_type,order_id,c_id,amount_pay,amount,dis_amounts,user_ip,lic_type,admin_lic_amt,r_type,product_type) "
		. "values ('".$comp_name1."','".$person_name."','".$phones."','".$emails."','".$addresss."','".$plan_type."','".$order_Id."', '".$c_id."', '".$pricefinal."', '".$total_price."', '".$dis_amounts."', '".$user_ip."','".$lic_type."', '".$admin_lic_amt."','".$r_type."', '".$product_type."')";
		$rstrans = mysql_query($query1, $db) or die (mysql_error($db));


		$price = $pricefinal;
		$name = $person_name;

		$phones12 = validating($phones);
		if($phones12 == 'ok'){
			$phone = $phones;
		} else {
			$phone = "8800004865";
		}
		$email = $emails;



error_reporting(0);
include('header.php');
?>
<title>BorgERP Payment</title>
<?php include('container.php');?>
<div class="container">
	<div class="row">
	<h2>Online Buy License </h2>
	<br><br><br>
<?php
require('config.php');
require('razorpay-php/Razorpay.php');
session_start();
use Razorpay\Api\Api;
$api = new Api($keyId, $keySecret);
$orderData = [
    'receipt'         => 3456,
    'amount'          => $_POST['amount'] * 100,
    'currency'        => $_POST['currency'],
    'payment_capture' => 1
];
$razorpayOrder = $api->order->create($orderData);
$razorpayOrderId = $razorpayOrder['id'];
$_SESSION['razorpay_order_id'] = $razorpayOrderId;
$displayAmount = $amount = $orderData['amount'];
if ($displayCurrency !== 'INR') {
    $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
    $exchange = json_decode(file_get_contents($url), true);

    $displayAmount = $exchange['rates'][$displayCurrency] * $amount / 100;
}
$data = [
    "key"               => $keyId,
    "amount"            => $amount,
    "name"              => $_POST['item_name'],
    "description"       => $_POST['item_description'],
    "image"             => "",
    "prefill"           => [
    "name"              => $_POST['cust_name'],
    "email"             => $_POST['email'],
    "contact"           => $_POST['contact'],
    ],
    "notes"             => [
    "address"           => $_POST['address'],
    "merchant_order_id" => "12312321",
    ],
    "theme"             => [
    "color"             => "#F37254"
    ],
    "order_id"          => $razorpayOrderId,
];

if ($displayCurrency !== 'INR')
{
    $data['display_currency']  = $displayCurrency;
    $data['display_amount']    = $displayAmount;
}

$json = json_encode($data);


require("checkout/manual.php");
?>
</div>
<?php include('footer.php');?>