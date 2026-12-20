<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */ 

	$HOST = 'localhost';
	$USER = 'gsumer';
	$PASS = 'Kp_Sumer@09876';
	$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
	mysql_select_db('mudsborg', $db) or die (mysql_error($db));
	
	function randomPassword() {
		$alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
		$pass = array(); //remember to declare $pass as an array
		$alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
		for ($i = 0; $i < 8; $i++) {
			$n = rand(0, $alphaLength);
			$pass[] = $alphabet[$n];
		}
		return implode($pass); //turn the array into a string
	}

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
	 		print'<script>window.location="https://mudserp.co.in/admin/buy_license.php"</script>';
	 		die();
		}
		if(empty($product_type)){
			print'<script>alert ("Something went wront. Please try Again");</script>';  
	 		print'<script>window.location="https://mudserp.co.in/admin/buy_license.php"</script>';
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


		//===== Licening----------======



    // Update Order table if online payment successs---

    $user_ip = user_ip_address();

    $qrytrans3p="select * from invoice_payment where user_ip='".$user_ip."'";
    $result3p=  mysql_query($qrytrans3p); 
    while($row3p = mysql_fetch_array($result3p))
    {
        // $plan_type = $row3p['plan_type'];
        $order_id = $row3p['order_id'];
        // $comp_name = $row3p['comp_name'];
        // $contact_name = $row3p['contact_name'];
        // $email = $row3p['email'];
        // $mobile = $row3p['mobile'];
        // $billing_add = $row3p['billing_add'];
        // $userid = $row3p['sno'];
        // $user_id = $row3p['userid'];
        // $password = $row3p['password'];
        // $amount_pay = $row3p['amount_pay'];
        // $amount_tot = $row3p['amount'];
        // $amt_discount = $row3p['dis_amounts'];
        // $lic_type = $row3p['lic_type'];
        // $admin_lic_amt = $row3p['admin_lic_amt'];
        // $r_type_demo = $row3p['r_type'];
        // $product_type_demo = $row3p['product_type'];
    }

	

    $r_type = $_SESSION['r_type'];
    $product_type = $_SESSION['product_type'];
    if(!empty($r_type)){
        $r_type = $r_type;
    } else {
        $r_type = $r_type_demo;
    }
    if(!empty($product_type)){
        $product_type = $product_type;
    } else {
        $product_type = $product_type_demo;
    }

    // Set User Account As Free to Paid
    $qryUsr = "update user set ac_type='' where company='".$comp_name."' and level='admin'";
    $qryUsr = mysql_query($qryUsr,$db) or die(mysql_error($db));
	
	

    if($lic_type == '1' || $lic_type == '3'){

        
        $acc_cre = date('Y-m-d');
        if($plan_type =='3'){
            $plan_name ="Yearly PRO";
            $plan_price_m ="1199";
            $plan_price_t="14388";
            $taxable_price="14388";
            $amount=$plan_price_t+$plan_price_t*18/100;
            $lic_exp =date('Y-m-d', strtotime('+365 day', strtotime($acc_cre)));
            $admin_lic_amt=($admin_lic_amt*12);
        }
        elseif($plan_type =='2'){
            $plan_name ="Quarterly PRO";
            $plan_price_m ="1499";
            $plan_price_t="4497";
            $taxable_price="4497";
            $amount=$plan_price_t+$plan_price_t*18/100;
            $lic_exp =date('Y-m-d', strtotime('+91 day', strtotime($acc_cre))); 
            $admin_lic_amt=($admin_lic_amt*3);
        }
        else{
           $plan_name ="Monthly PRO";
            $plan_price_m ="1799";
            $plan_price_t="1799";
            $taxable_price="1799";
            $amount=$plan_price_t+$plan_price_t*18/100;
            $lic_exp =date('Y-m-d', strtotime('+30 day', strtotime($acc_cre)));
            $admin_lic_amt=$admin_lic_amt;
        }


        if($lic_type == '3'){
            $amount_tot = $amount_tot-$admin_lic_amt;
        }
        $amount_tot1=$amount_tot;
        $total_lic = $amount_tot1/$plan_price_t;

		

        // === Add User Licence by Super Admin ======
        $query1="insert into lic_trans (partner_id,user_cre,price,date) 
            values ('".$r_type."','".$total_lic."','".$plan_price_t."' ,'".date('Y-m-d')."')";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
		
        $query2="update partners set user_no=user_no+'".$total_lic."' where partner_id='".$r_type."'";
        $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

        $licexpired_date = $lic_exp;
        
        
        for($ii=0;$ii<$total_lic;$ii++){
			
            $lic_key = date('ymd').'a'.randomPassword();
            $lic_pre = $amount_tot1/$total_lic;

		
            $qry_lic = "insert into partner_license_info(partner_id,lic_key,expired_date,status,lic_price,comp_type,product_type,cre_date)"
                    . " values ('".$r_type."'," 
                    . "'".$lic_key."',"
                    . "'".$licexpired_date."','Unassigned','".$lic_pre."','user','".$product_type."','".date('Y-m-d H:i:s')."')";
            $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
            $partner_license_id[] = mysql_insert_id($db);
        }
        // === Add User Licence by Super Admin #END ===

       

        // === Update User Licence by Partner #END ===
        $company =$comp_name;
        $lic_snod =$partner_license_id;
        $total_row = php8_count($lic_snod);
        $new_cre = date('Y-m-d');
        $qry_prt = "select * from partners where partner_id='".$r_type."' limit 1";
        $rsqry_prt = mysql_query($qry_prt,$db) or die(mysql_error($db));
        while($row_prt=mysql_fetch_array($rsqry_prt))
        {
            $licence_no = $row_prt['licence_no'];
            $used_lic = $row_prt['used_lic'];
            $user_no = $row_prt['user_no'];
            $used_user = $row_prt['used_user'];
            $brand_name = $row_prt['brand_name'];
        }
		
        if($user_no >= $total_row)
        {
            $no_user = $total_row;
            $cr_date = date('Y-m-d');
              $qrytrans="select * from partner_license_info where partner_id='".$r_type."' and status='Unassigned' and expired_date>='$cr_date' order by sno";
            //echo "KKR1";
            $rsupqry = mysql_query($qrytrans,$db) or die(mysql_error($db));
            $abcc =  mysql_num_rows($rsupqry);
           if($abcc >=$no_user )
           {
                 $upqry = "update partners set used_user=".$used_user."+".$total_row.", user_no=".$user_no."-".$total_row." where partner_id='".$r_type."'";
                $rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));

                $qry = "update user set user_no=user_no+'".$total_row."' where company='".$comp_name."' and level='admin'";
                $rsqry = mysql_query($qry,$db) or die(mysql_error($db));

        
                 $select_id = "select * from lic_trans where partner_id='".$r_type."' and lic_cre >= lic_used order by sno limit 1";
                 $rs_id = mysql_query($select_id,$db) or die(mysql_error($db));
                    $user_used = $total_row;
                    while($row_id = mysql_fetch_array($rs_id))
                    {               
                        $left_users = $row_id['user_cre'] - $row_id['user_used']; 
                        $trans_id = $row_id['sno'];
                        if($user_used > 0){
                            if($user_used > $left_users){
                                $qry_trans   = "update lic_trans set user_used=user_used+$left_users where partner_id='".$r_type."' and sno = '$trans_id' ";
                                $rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
                                $user_used   = $user_used - $left_users;
                            }
                            else{
                                $qry_trans = "update lic_trans set user_used=user_used+$user_used where partner_id='".$r_type."' and sno = '$trans_id' ";
                                $rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
                                $user_used = $user_used - $user_used;
                            } 
                           
                            $qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,user_cre,date) values ('".$trans_id."','".$r_type."','".$comp_name."',1,'".$new_cre."')";
                            $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
                            break;
                        }  
                    }
                    for($ij=0;$ij<$total_row;$ij++){
                    $lic_sno=  $lic_snod[$ij];
        
                    $qrytrans="select * from partner_license_info where partner_id='".$r_type."' and status='Unassigned' and expired_date>=$cr_date and sno=$lic_sno"; // order by sno limit $no_user";
                    $rsupqry = mysql_query($qrytrans,$db) or die(mysql_error($db));
                    while ($rowtrans = mysql_fetch_array($rsupqry))
                    {
                        $lic_key = $rowtrans['lic_key'];
                        $licexpired_date = $rowtrans['expired_date']; 
                         $qry_lic = "insert into user_license_info(lic_trans_id,partner_id,company,lic_key,expired_date,status,cre_date,product_type,comp_type)"
                                 . " values ('".$lic_sno."','".$r_type."',"
                                 . "'".$comp_name."',"
                                 . "'".$lic_key."',"
                                 . "'".$licexpired_date."','Unused','".date('Y-m-d H:i:s')."','".$product_type."','user')";
                         $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db)); 
                    $qry = "update partner_license_info set status='Assigned' where partner_id='".$r_type."' and lic_key='".$lic_key."'";
                    $rsqry = mysql_query($qry,$db) or die(mysql_error($db));    
                    }
                }                     
           }              
        }
        
    }

    if($lic_type == '2' || $lic_type == '3'){
        // Admin Licence Add
        $acc_cre = date('Y-m-d');
        if($plan_type =='3'){
            if($product_type == "ERP"){
                $plan_price_t="14388";
            } else {
                $plan_price_t="14388";
            }
            
            $lic_exp =date('Y-m-d', strtotime('+365 day', strtotime($acc_cre)));
        }
        elseif($plan_type =='2'){
            if($product_type == "ERP"){
                $plan_price_t="4497";
            } else {
                $plan_price_t="4497";
            }
            $lic_exp =date('Y-m-d', strtotime('+91 day', strtotime($acc_cre))); 
        }
        else{
            if($product_type == "ERP"){
                $plan_price_t="1799";
            } else {
                $plan_price_t="1799";
            }
            $lic_exp =date('Y-m-d', strtotime('+30 day', strtotime($acc_cre)));
        }
        $query1="insert into lic_trans (partner_id,lic_cre,price,date,expiry_date) 
        values ('".$r_type."','1','".$plan_price_t."' ,'".date('Y-m-d')."' ,'".$lic_exp."')";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));

        $query2="update partners set licence_no=licence_no+1 where partner_id='".$r_type."'";
        $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

        if($rstrans && $rstrans2){

            $licexpired_date = $lic_exp;
            

            $lic_key = date('ymd').'c'.randomPassword();
            $qry_lic = "insert into partner_license_info(partner_id,lic_key,expired_date,status,lic_price,comp_type,product_type,cre_date)" . " values ('".$r_type."'," 
                    . "'".$lic_key."',"
                    . "'".$licexpired_date."','Unassigned','".$plan_price_t."','company','".$product_type."','".date('Y-m-d H:i:s')."')";
            $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
            $partner_license_id = mysql_insert_id($db);
        }
       

        // === Updated By Partner For Admin====


        $company =$comp_name;
        $lic_snod =$partner_license_id;
        $total_row =1;
        
        $new_cre = date('Y-m-d');
        $qry_prt = "select * from partners where partner_id='".$r_type."' limit 1";
        $rsqry_prt = mysql_query($qry_prt,$db) or die(mysql_error($db));
        while($row_prt=mysql_fetch_array($rsqry_prt))
        {
            $licence_no = $row_prt['licence_no'];
            $used_lic = $row_prt['used_lic'];
            $user_no = $row_prt['user_no'];
            $used_user = $row_prt['used_user'];
            $brand_name = $row_prt['brand_name'];
        }

        if($licence_no >=$total_row){
            $no_user = $total_row;
            $cr_date = date('Y-m-d');
            $qrytrans="select * from partner_license_info where partner_id='".$r_type."' and status='Unassigned' and expired_date>='$cr_date' and sno='$lic_snod' and comp_type='company' order by sno";
            $rsupqry = mysql_query($qrytrans,$db) or die(mysql_error($db));
            $abcc =  mysql_num_rows($rsupqry);

            
            if($abcc ==$no_user ){
                while($row_pr=mysql_fetch_array($rsupqry)){
                    $new_exp = $row_pr['expired_date'];
                     $lic_key = $row_pr['lic_key'];
                        $licexpired_date = $row_pr['expired_date']; 
                         $qry_lic = "insert into user_license_info(lic_trans_id,partner_id,company,lic_key,expired_date,status,cre_date,product_type,comp_type)"
                                 . " values ('".$lic_snod."','".$r_type."',"
                                 . "'".$comp_name."',"
                                 . "'".$lic_key."',"
                                 . "'".$licexpired_date."','Used','".date('Y-m-d H:i:s')."','".$product_type."','company')";
                         $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db)); 
                    $qry = "update partner_license_info set status='Assigned' where partner_id='".$r_type."' and lic_key='".$lic_key."'";
                    $rsqry = mysql_query($qry,$db) or die(mysql_error($db)); 
                }
               

               $upqry = "update partners set used_lic=".$used_lic."+".$total_row.", licence_no=".$licence_no."-".$total_row." where partner_id='".$r_type."'";
                $rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));

                $qry = "update user set account='yes',lead='yes',support='yes',hr='yes',lic_key='".$lic_key."' where company='".$comp_name."' and level='admin'";
                $rsqry = mysql_query($qry,$db) or die(mysql_error($db));

                $select_id = "select sno from lic_trans where partner_id='".$r_type."' and lic_cre > lic_used order by sno limit 1";
                $rs_id = mysql_query($select_id,$db) or die(mysql_error($db));
                while($row_id = mysql_fetch_array($rs_id))
                {
                        $trans_id = $row_id['sno'];
                }

                $lic_used =$total_row; 
                $qry_trans = "update lic_trans set lic_used=lic_used+$lic_used  where partner_id='".$r_type."' and lic_cre > lic_used order by sno limit 1";
                $rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
                
                
                $qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,lic_cre,date) values ('".$trans_id."','".$r_type."','".$comp_name."','1','".$new_cre."')";
                $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
                
                $qry = "update licence_info set acc_cre='".$new_cre."', acc_exp='".$new_exp."',lead_cre='".$new_cre."', lead_exp='".$new_exp."',support_cre='".$new_cre."', support_exp='".$new_exp."',hr_cre='".$new_cre."', hr_exp='".$new_exp."',task_cre='".$new_cre."', task_exp='".$new_exp."' where company='".$comp_name."'  and partner_id='".$r_type."'";

                $rsqry = mysql_query($qry,$db) or die(mysql_error($db));
                                              
           }            
        }


    }
    // === Update User Licence by Partner #END ===

    // Payment Success
    echo "<h1>Payment Success .. Thanks!!!</h1>";
	header("Location: ../../../admin/payment_successs.php?payid=".$order_id."&amount=".$amount_pay."&order=".$order_id);


