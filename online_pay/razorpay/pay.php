<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */ 


include_once('chklogin.php');




$HOST = 'localhost';
	$USER = 'gsumer';
	$PASS = 'Kp_Sumer@09876';
	$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
	mysql_select_db('mudsborg', $db) or die (mysql_error($db));
	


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


        // print_r($_REQUEST);


        // die;



 //        echo "string";
	// die;

		// if(empty($r_type)){
		// 	print'<script>alert ("Something went wront. Please try Again");</script>';  
	 // 		print'<script>window.location="https://app.goodpickborg.com/admin/buy_license.php"</script>';
	 // 		die();
		// }
		// if(empty($product_type)){
		// 	print'<script>alert ("Something went wront. Please try Again");</script>';  
	 // 		print'<script>window.location="https://app.goodpickborg.com/admin/buy_license.php"</script>';
	 // 		die();
		// }
   $invoice_no=$_REQUEST['nid'];

 $invoice_no = base64_decode($invoice_no, TRUE);




			 $qrytra="select * from invoice where invoice_no='".$invoice_no."' ";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['invoice_to'];
	  $shipped_to = $rst['shipped_to'];


	    $qrytra1="select * from customer where name='".$name."' ";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);

	   $qrytra2="select * from user where level='admin' and company='".$company."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);

    		$user_id = $rst1['sno'];

    	$total_amount = $rst['total'];

    	// print_r($total_amount);


    	// die;
		$n=4;
		//$Order_Id = getName($n).''.time();

		// $order_Id = $_REQUEST['order_id'];
        
        function rand_pass(){
    $alphabet = "012ABCDERTYUPXCBMNL567abcdefghijklmnlopzx8934";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 4; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
   return implode($pass);
}


      //   $pricefinal = $_REQUEST['amount'];
      //   $total_price = $_REQUEST['total_price'];
      //   $names = $_REQUEST['name'];
	     // $emails = $_REQUEST['email'];
	     // $phones = $_REQUEST['phone'];
	     // $citys = $_REQUEST['city'];
	     // $states = $_REQUEST['state'];
	     // $zips = $_REQUEST['pincode'];
	     // $countrys = $_REQUEST['country'];
	     // $addresss = $_REQUEST['address'];
	     // $comp_name1 = $_REQUEST['comp_name'];
	     // $person_name = $_REQUEST['name'];
	     // $plan_type = $_REQUEST['license_type'];
	     // $c_id = $_REQUEST['c_id'];
	     // $dis_amounts = $_REQUEST['dis_amounts'];
	     // $lic_type = $_REQUEST['lic_type'];
	     // $admin_lic_amt = $_REQUEST['admin_lic_amt'];
         $order_id =date('dmyhsi')."".rand_pass();
         
		$query1="insert into invoice_payment (contact,email,order_id,user_ip,amount_pay,user_id) "
		. "values ('".$rst1['contact']."','".$rst1['email']."','".$order_id."','".$user_ip."','".$total_amount."','".$user_id."')";
		$rstrans = mysql_query($query1, $db) or die (mysql_error($db));


		$price = $pricefinal;
		$name = $person_name;

		$phones12 = validating($rst1['contact']);
		if($phones12 == 'ok'){
			$phone = $phones;
		} else {
			$phone = "8800004865";
		}
		$email = $emails;



error_reporting(0);
include('header.php');
?>
<title>Muds Payment</title>
<?php include('container.php');?>
<div class="container">
	<div class="row">
	<h2>Invoice Bill </h2>
	<br><br><br>
<?php
require('config.php');
require('razorpay-php/Razorpay.php');
session_start();
use Razorpay\Api\Api;
$api = new Api($keyId, $keySecret);
$orderData = [
    'receipt'         => 3456,
    'amount'          => $rst['total'] * 100,
    // 'amount'          => 1 * 100,
    'currency'        => 'INR',
    'payment_capture' => 1
];
$razorpayOrder = $api->order->create($orderData);
$razorpayOrderId = $razorpayOrder['id'];
$_SESSION['razorpay_order_id'] = $razorpayOrderId;
$displayAmount = $amount = $rst['total'];
if ($displayCurrency !== 'INR') {
    $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
    $exchange = json_decode(file_get_contents($url), true);

    $displayAmount = $exchange['rates'][$displayCurrency] * $amount / 100;
}

// die;

$data = [
    "key"               => $keyId,
    "amount"            => $amount,
    "name"              => 'Invoice Bill',
    "description"       => 'Invoice Bill',
    "image"             => "",
    "prefill"           => [
    "name"              => $rst1['name'],
    "email"             => $rst1['email'],
    "contact"           => $rst1['contact'],
    ],
    "notes"             => [
    "address"           => $rst1['address'],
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