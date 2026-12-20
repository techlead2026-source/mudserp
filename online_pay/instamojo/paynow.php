<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */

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
			echo "ok";
		}else{
			echo "Invalid Phone";
		}
	}





	if(1 == 1){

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

		$phones12 = validating('8708114568');
		if($phones12 == 'ok'){
			$phone = $phones;
		} else {
			$phone = "8800004865";
		}
		$email = $emails;	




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

    	

    	$total_amount = $rst['total'];

    



		require_once("instamojo.php");
		$api = new Instamojo\Instamojo('8003af73e1b39620df56f145f29f75c9', '329b8ff9ccff6007f6d55ac5cf34144a','https://www.instamojo.com/api/1.1/');
		//$api = new Instamojo\Instamojo('test_37c9d16f988ac936a0ebafaff1d', 'test_75f95496dfd8cb7a50b35e836f1','https://test.instamojo.com/api/1.1/');


		try {
		    $response = $api->paymentRequestCreate(array(
		        "purpose" => "Online Pay",
		        "amount" => $total_amount,
		        "buyer_name" => $rst1['name'],
		        "phone" => $rst1['contact'],
		        "send_email" => true,
		        "send_sms" => true,
		        "email" => $rst1['email'],
		        'allow_repeated_payments' => false,
		        "redirect_url" => 'https://mudserp.co.in/online_pay/instamojo/thankyou.php',
		        "webhook" => 'https://mudserp.co.in/online_pay/instamojo/Webhook.php'
		        ));

		   // echo "<pre>";
		   // print_r($response);

		    //die();

		    $pay_ulr = $response['longurl'];
		    
		    //Redirect($response['longurl'],302); //Go to Payment page

		    header("Location: $pay_ulr");
		    exit();

		}
		catch (Exception $e) {
		    print('Error: Something Went Wrong!!!!' . $e->getMessage());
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


?>