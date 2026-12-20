<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 mysql_* compat */ include('Crypto1.php')?>
<?php
date_default_timezone_set('Asia/Calcutta');
session_start();
ignore_user_abort(true);
$ht=$_SERVER['HTTP_HOST'];
$iplp = gethostbyname($ht);
$HOST = 'localhost';
$USER = 'goodpickborg';
$PASS = 'goodpick@123';
$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
mysql_select_db('goodpickborg', $db) or die (mysql_error($db));

    
    error_reporting(0);
    
    $workingKey='48369F679E228DD9782E116F45BB44F4';     //Working Key should be provided here.
    $encResponse=$_POST["encResp"];         //This is the response sent by the CCAvenue Server
    $rcvdString=decrypt($encResponse,$workingKey);      //Crypto Decryption used as per the specified working key.
    $order_status="";
//        print_r($rcvdString);
    $decryptValues=explode('&', $rcvdString);
        
//        $str_desc = implode(',', $rcvdString); 
    $dataSize=php8_count($decryptValues);
//  echo "<center>";

    for($i = 0; $i < $dataSize; $i++) 
    {
        $information=explode('=',$decryptValues[$i]);
                if($i==0){  $order_id=$information[1];}
                if($i==1){  $tracking_id=$information[1];}
                if($i==2){  $ref_no=$information[1];}
                if($i==3){  $order_status=$information[1];}
                if($i==5){  $payment_mode=$information[1];}
                if($i==10){ $order_amt=$information[1];}
                if($i==17){ $mobile_no=$information[1];}
                if($i==18){ $email_id=$information[1];}
    }
//        echo $order_id;
$qrytrans3p="select * from borg_crm_demo where order_id='$order_id'";
    $result3p=  mysql_query($qrytrans3p); 
    while($row3p = mysql_fetch_array($result3p))
    {
        $plan_type = $row3p['plan_type'];
        $order_id = $row3p['order_id'];
        $comp_name = $row3p['comp_name'];
        $contact_name = $row3p['contact_name'];
        $email = $row3p['email'];
        $mobile = $row3p['mobile'];
        $billing_add = $row3p['billing_add'];
        $userid = $row3p['sno'];
        $user_id = $row3p['userid'];
        $password = $row3p['password'];
    }
//        echo "<br><br>KKR";
//        echo $order_status;
//        echo "KKR";
    $str_desc='';
//     echo "<table cellspacing=4 cellpadding=4>";
//  for($i = 0; $i < $dataSize; $i++) 
//  {
//      $information=explode('=',$decryptValues[$i]);
//                $str_desc.=$information[0]."=".$information[1].",";
//          echo '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
//  }
//
//  echo "</table>";
        $query1="insert into  payment_trans (order_id,user_id,status,payment_desc) "
            . "values ('".$order_id."',"
                 . "'".$userid."','".$order_status."','".$str_desc."')";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
            
    if($order_status==="Success")
//  if($order_status==="Aborted")
    {
           
          $query="update borg_crm_demo set ac_st='done' where sno= '".$userid."' and order_id='".$order_id."'";
            $rstrans = mysql_query($query, $db) or die (mysql_error($db)); 
        
            $acc_cre =date('Y-m-d');
             $acc_exp =date('Y-m-d', strtotime('+365 day', strtotime($acc_cre)));
             if($plan_type =='3'){
                $plan_name ="Yearly PRO";
                $plan_price_m ="399";
                $plan_price_t="4788";
                $taxable_price="4788";
                $amount=$plan_price_t+$plan_price_t*18/100;
                 $lic_exp =date('Y-m-d', strtotime('+365 day', strtotime($acc_cre)));
            }
            elseif($plan_type =='2'){
                $plan_name ="Quarterly PRO";
                $plan_price_m ="499";
                $plan_price_t="2994";
                $taxable_price="2994";
                $amount=$plan_price_t+$plan_price_t*18/100;
                 $lic_exp =date('Y-m-d', strtotime('+91 day', strtotime($acc_cre))); 
            }
            else{
               $plan_name ="Monthly PRO";
                $plan_price_m ="599";
                $plan_price_t="599";
                $taxable_price="599";
                $amount=$plan_price_t+$plan_price_t*18/100;
                $lic_exp =date('Y-m-d', strtotime('+30 day', strtotime($acc_cre)));
            }
//            echo "Total Order Amount :-".$order_amt;
//            echo "1 licence Amount :-".$amount;
            $total_lic = $order_amt/$amount;
//           ===========================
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
             $lpp=0;
//             echo "KKR1<br>";
             for($lp=0;$lp<$total_lic;$lp++){
                  $lic_key = date('ymd').'c'.randomPassword();
//            $lic_key = $rowtrans['lic_key'];
            $product_type='CRM';
                        $licexpired_date = $lic_exp; 
                        $qry_lic1_q = "insert into partner_license_info(partner_id,lic_key,expired_date,status,cre_date,lic_price,product_type,comp_type)"
                                 . " values ('partner001',"
                                 . "'".$lic_key."',"
                                 . "'".$licexpired_date."','Assigned','".date('Y-m-d H:i:s')."','".$plan_price_t."','".$product_type."','user')";
                         $rsqry_lic = mysql_query($qry_lic1_q,$db) or die(mysql_error($db)); 
                         
                        $qry_lic11_q = "insert into user_license_info(lic_trans_id,partner_id,company,lic_key,expired_date,status,cre_date,product_type,comp_type)"
                                 . " values ('".$lic_sno."','partner001',"
                                 . "'".$comp_name."',"
                                 . "'".$lic_key."',"
                                 . "'".$licexpired_date."','Unused','".date('Y-m-d H:i:s')."','".$product_type."','user')";
                         $rsqry_lic = mysql_query($qry_lic11_q,$db) or die(mysql_error($db)); 
                        $lpp++;
//                        echo "<br>KKR2<br>";
//                    $qry = "update partner_license_info set status='Assigned' where partner_id='".$_COOKIE['user_id']."' and lic_key='".$lic_key."'";
//                    $rsqry = mysql_query($qry,$db) or die(mysql_error($db)); 
//            ==================
             }
             ?>
              <form method="post" name="myForm" id="payf" action="order_cc_success.php">
                                        
                                    <table class="table table-hover table-bordered table-striped text-left display" id="payment_list">
                                    <thead>
                                        <input type=hidden name="amount" value="<?php echo $order_amt; ?>">
                                         <input type="hidden" name="tracking_id" value="<?php echo $tracking_id;?>">
                                        <input type=hidden name="Payment_Mode" value="<?php echo $payment_mode; ?>">
                                        <input type="hidden" name="Transacton_Date_and_Time" value="<?php echo date('Y-m-d H:i:s');?>">
                                        <input type="hidden" name="Transacton_Reference_Number" value="<?php echo $ref_no;?>">
                                        <input type="hidden" name="Transacton_Status" value="<?php echo $order_status;?>"/>
                                        <input type="hidden" name="billing_tel" value="<?php echo $mobile_no;?>">
                                        <input type="hidden" name="billing_email" value="<?php echo $email_id;?>">
                                        
                                    </thead>
                                    <tbody>
                                       
                                        <tr style="display: none;">
                                                <td colspan="4">  
                                                    <INPUT TYPE="submit" class="btn btn-info" id="subn" value="submit">
                                                </td>
                                         </tr> 
                                    </tbody>
                                    </table>
                                 </form>   
            <?php 
//         echo  $rurl="order_cc_success.php";
//       redirect($rurl);
    }
//  else if($order_status==="Success")
    else if($order_status==="Aborted")
    {
            $datas = array(
                    'status' => 'Aborted_ccavenue'
                );
//               
            ?>
            <form method="post" name="myForm" id="payf" action="order_cc_aborted.php">
                                        
                                    <table class="table table-hover table-bordered table-striped text-left display" id="payment_list">
                                    <thead>
                                        <input type=hidden name="amount" value="<?php echo $order_amt; ?>">
                                         <input type="hidden" name="tracking_id" value="<?php echo $tracking_id;?>">
                                        <input type=hidden name="Payment_Mode" value="<?php echo $payment_mode; ?>">
                                        <input type="hidden" name="Transacton_Date_and_Time" value="<?php echo date('Y-m-d H:i:s');?>">
                                        <input type="hidden" name="Transacton_Reference_Number" value="<?php echo $ref_no;?>">
                                        <input type="hidden" name="Transacton_Status" value="<?php echo $order_status;?>"/>
                                        <input type="hidden" name="billing_tel" value="<?php echo $mobile_no;?>">
                                        <input type="hidden" name="billing_email" value="<?php echo $email_id;?>">
                                        
                                    </thead>
                                    <tbody>
                                       
                                        <tr style="display: none;">
                                                <td colspan="4">  
                                                    <INPUT TYPE="submit" class="btn btn-info" id="subn" value="submit">
                                                </td>
                                         </tr> 
                                    </tbody>
                                    </table>
                                 </form>  <?php
//              echo   $rurl="order_cc_aborted.php";
//       redirect($rurl);

    }
    else if($order_status==="Failure")
    {
             ?>
            <form method="post" name="myForm" id="payf" action="order_cc_failed.php">
                                        
                                    <table class="table table-hover table-bordered table-striped text-left display" id="payment_list">
                                    <thead>
                                        <input type=hidden name="amount" value="<?php echo $order_amt; ?>">
                                        <input type=hidden name="Payment_Mode" value="<?php echo $payment_mode; ?>">
                                        <input type="hidden" name="Transacton_Date_and_Time" value="<?php echo date('Y-m-d H:i:s');?>">
                                        <input type="hidden" name="tracking_id" value="<?php echo $tracking_id;?>">
                                        <input type="hidden" name="Transacton_Reference_Number" value="<?php echo $ref_no;?>">
                                        <input type="hidden" name="Transacton_Status" value="<?php echo $order_status;?>"/>
                                        <input type="hidden" name="billing_tel" value="<?php echo $mobile_no;?>">
                                        <input type="hidden" name="billing_email" value="<?php echo $email_id;?>">
                                        
                                    </thead>
                                    <tbody>
                                       
                                        <tr style="display: none;">
                                                <td colspan="4">  
                                                    <INPUT TYPE="submit" class="btn btn-info" id="subn" value="submit">
                                                </td>
                                         </tr> 
                                    </tbody>
                                    </table>
                                 </form>  <?php
            $datas = array(
                    'status' => 'Failed_ccavenue'
                );
//                $this->db->where('oid',$order_id);
//                $this->db->where('oid !=','');
//                $odd = $this->db->update('order',$datas);
//       echo  $rurl="order_cc_failed.php";
//       redirect($rurl);
    }
    else
    {
        echo "<br>Security Error. Illegal access detected";
    
    }

//  echo "<br><br>";

//  echo "<table cellspacing=4 cellpadding=4>";
//  for($i = 0; $i < $dataSize; $i++) 
//  {
//      $information=explode('=',$decryptValues[$i]);
//          echo '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
//  }
//
//  echo "</table><br>";
    echo "</center>";
?>
<script>document.getElementById('payf').submit();</script>