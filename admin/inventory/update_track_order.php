<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  function sendsms1($number,$msg){
    $domain="smsby2.in";
    $username="mdlusm";//set your username here
    $password="1234";//set your password here
    $route="T";//set your route here
    $sender="BORGBA";//set your sender id here
    echo $url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=".$route;
    $aa=file_get_contents($url);
  }

  function sendsms($username,$password,$route,$sender,$number,$msg){
    $domain="smsby2.in";
    $username=$username;//set your username here
    $password=$password;//set your password here
    $route=$route;//set your route here
    $sender=$sender;//set your sender id here
    echo $url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=".$route;
    $aa=file_get_contents($url);
  }

  
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
$dis_mobile_no = "7838274896";
$distributor='';
$Category='';
$Product_Name=''; 
      $qry_sub_cat1="select *  from track_order where company='".$_SESSION['company']."' and sno ='".$_GET['id']."'";
      $rs_sub_cat1 = mysql_query($qry_sub_cat1) or die (mysql_error($db));    
        while($row_sub_cat1 = mysql_fetch_assoc($rs_sub_cat1))
        {
          $distributor =$row_sub_cat1['distributor']; 
          $order_id =$row_sub_cat1['order_id'];
          $Category =$row_sub_cat1['category'];
          $Product_Name =$row_sub_cat1['product'];
          $quantity =$row_sub_cat1['quantity'];
          $model_no =$row_sub_cat1['model_no'];
          $order_date =$row_sub_cat1['date'];
          $remarks =$row_sub_cat1['remark'];
          $status =$row_sub_cat1['status'];
          $rate = $row_sub_cat1['price'];
          $warehouse_edit = $row_sub_cat1['warehouse'];
//          $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
        }
//echo $distributor;
    // --====== Distributers  -====

     $dist='';
     $qrydist1="select id, enterprise_name from distributors where company_id='".$_SESSION['company_id']."';";
      $rsdist1 = mysql_query($qrydist1) or die (mysql_error($db));
      
        while($rowdist = mysql_fetch_assoc($rsdist1))
      {
            if($distributor == '1-'.$rowdist['id']) {
              $dist.='<option selected value="1-'.$rowdist['id'].'">'.$rowdist['enterprise_name'].'</option>';  
            } 
      }

      

      $qrydist2="select sno, name from customer where company_id='".$_SESSION['company_id']."' order by name ASC";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        if($distributor == '2-'.$rowdist2['sno']) {
          $dist.='<option selected="" value="2-'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
        }
      }
      $dist.='<option value="">---Distributers---</option>';
      $qrydist="select id, enterprise_name from distributors where company_id='".$_SESSION['company_id']."' order by enterprise_name ASC";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
        while($rowdist = mysql_fetch_assoc($rsdist))
      {
        $dist.='<option value="1-'.$rowdist['id'].'">'.$rowdist['enterprise_name'].'</option>';
      }
      $dist.='<option value="">---Customers---</option>';
     $qrydist2="select sno, name from customer where company_id='".$_SESSION['company_id']."';";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        $dist.='<option value="2-'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
      }

      // --====== Distributers #END -====


      $qrycat="select * from pr_category where company='".$_SESSION['company']."';";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
            if($Category == $rowcat['name']) {
              $cat.='<option selected="" value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';  
            }else{
                $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>'; 
            }            
       
      }
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
           $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>'; 
        
      }
	$qrydist="select * from distributors where enterprise_name='".$distributor."' and company_id='".$_SESSION['company_id']."';";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db)); 
        while($rowdist = mysql_fetch_assoc($rsdist))
        {
            $distributors_id = $rowdist['id'];
        }
        
        if($distributors_id !='')
        {
           $qrydist1="select * from user where sno='".$distributors_id."' and company_id='".$_SESSION['company_id']."';";
            $rsdist1 = mysql_query($qrydist1) or die (mysql_error($db)); 
              while($rowdis1t = mysql_fetch_assoc($rsdist1))
              {
                  $dis_email_id = $rowdis1t['email'];
                  $dis_mobile_no = $rowdis1t['mobile'];
                  $company_name = $rowdis1t['company'];
              } 
            $qry_info="select * from inventory_setting where company_id='".$_SESSION['company_id']."' limit 1";
            $rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
            $row_info = mysql_fetch_assoc($rs_info);
            $company_mail = $row_info['emailer_name'];
        } 
	 if (isset($_POST['submit'])){
		 $p_date = date('Y-m-d',strtotime($_POST['p_date']));
//echo $qryinv="select * from products where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
//			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
//			while($rowinv = mysql_fetch_assoc($rsinv))
//			{
//				$quantity = $rowinv['quantity'] + $_POST['unit'];
//				$asset = $_POST['rate'] * $quantity;
//				$query="update products set quantity='".$quantity."',price='".$_POST['rate']."', asset='".$asset."' where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
//				$rstran = mysql_query($query, $db) or die (mysql_error($db));		  
//				
//				if($rowinv['quantity']<0)
//				{
//					$balance = $_POST['unit'] + $rowinv['quantity'];
//				}
//				else {
//					$balance = $_POST['unit'];
//				}
//				if($balance<0)
//				{
//						$balance = 0;
//				}
                    $n_cat=$_POST['category'];
                    $n_product=$_POST['product'];
                    $n_quantity=$_POST['unit'];
                    $n_model_no=$_POST['model_no'];
                    $n_remark=$_POST['remark'];
                    $n_date = date('Y-m-d',strtotime($_POST['p_date'])); 
                    $n_status=$_POST['status'];
                    $n_rate=$_POST['rate'];
                    $av_qr = "category='$n_cat',product='$n_product',quantity='$n_quantity',model_no = '$n_model_no',remark ='$n_remark',date = '$n_date',status='$n_status', warehouse='".$_POST['warehouse']."', distributor = '".$_POST['distributor']."', price = '".$n_rate."'";
                                
				    $query2="update track_order  SET $av_qr where sno='".$_GET['id']."'";
            $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

            


            // If Status is Approved -=========
if($n_status == 'Approved'){

  $get_track="select sno from stock_trans where company='".$_SESSION['company']."' and track_id ='".$_GET['id']."'";
  $get_track = mysql_query($get_track) or die (mysql_error($db));
  $track_count = mysql_num_rows($get_track); 
  if($track_count > 0){
    //"Update values";

//============
$qryinv="select * from products where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
$rsinv = mysql_query($qryinv) or die (mysql_error($db));
while($rowinv = mysql_fetch_assoc($rsinv)){

  $query_3="update stock_trans set 
          `customer_id` = '".$_POST['distributor']."',
          `remarks_o` = '".$_POST['remark']."',
          `price` = '".$_POST['rate']."',
          `cate_name` = '".$_POST['category']."',
          `product_id` = '".$rowinv['sno']."',
          `product_name` = '".$rowinv['product']."',
          `product_dr` = '0',
          `warehouse` = '".$_POST['warehouse']."',
          `lock_stock` = '".$_POST['unit']."',
          `date` = '".$p_date."',
          `remarks` = 'Locked Stock',
          `order_id` = '".$order_id."'
          where `track_id` ='".$_GET['id']."'";
  $rstrans3 = mysql_query($query_3, $db) or die (mysql_error($db));
}
//========



  } else {

    //"Insert Values";
//============
$qryinv="select * from products where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
$rsinv = mysql_query($qryinv) or die (mysql_error($db));
while($rowinv = mysql_fetch_assoc($rsinv)){
  
  $query_3="INSERT INTO `stock_trans` (`sno`,`customer_id`,`remarks`, `remarks_o`,`price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`, `warehouse`, `date`, `track_id`, `lock_stock`, `order_id`)"
            . " VALUES (NULL,'".$_REQUEST['distributor']."','Locked Stock','".$_POST['remark']."','".$_POST['rate']."','".$_POST['category']."', '".$rowinv['sno']."', '".$rowinv['product']."', '', '0', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP, '".$_POST['warehouse']."', '".$p_date."', '".$_GET['id']."', '".$_POST['unit']."', '".$order_id."');";
  $rstrans3 = mysql_query($query_3, $db) or die (mysql_error($db));
}
//========
  }

}


            // If Status is Approved #END -====


//			} 
  // Sender Email
  $qry_email="select email, leadofy_active, leadofy_api_key from user where level='admin' and company_id='".$_SESSION['company_id']."'";
  $rs_email=$conn->query($qry_email);
  $row_email=$rs_email->fetch_assoc();
  $sender_email=$row_email['email'];
  $leadofy_active=$row_email['leadofy_active'];
  $leadofy_api_key=$row_email['leadofy_api_key'];

  // Get Email/SMS Template =----
  $qry_tmp="select t_sender, t_email, t_subject, t_message, t_user_id, t_password, t_route, t_sender_id, t_message_sms from user_lead where company ='".$_SESSION['company']."'";
  $rs_tmp=$conn->query($qry_tmp);
  $rowTmp=$rs_tmp->fetch_assoc();
  $t_sender = $rowTmp['t_sender'];
  $t_email = $rowTmp['t_email'];
  $t_subject = $rowTmp['t_subject'];
  $t_message = $rowTmp['t_message'];
  $t_user_id = $rowTmp['t_user_id'];
  $t_password = $rowTmp['t_password'];
  $t_route = $rowTmp['t_route'];
  $t_sender_id = $rowTmp['t_sender_id'];
  $t_message_sms = $rowTmp['t_message_sms'];

  // Get SMS Details ---
  $qry_inv1= "select * from inventory_setting where company_id='".$_SESSION['company_id']."'";
  $rs_inv1 = mysql_query($qry_inv1,$db) or die (mysql_error($db));
  $row_inv1 = mysql_fetch_array($rs_inv1);
  $smsActive = $row_inv1['sms_alert_sup'];
  $emailAcive = $row_inv1['email_alert_sup'];
  $username = $row_inv1['sms_userid'];
  $password = $row_inv1['sms_pswd'];
  $sender = $row_inv1['sms_senderid'];
  $route = "T";//set your route here
  // Get SMS Details #END ---


  // Get Reciver Email/Phone ---------
  $customer_contact="";
  $customer_email="";
  if(substr($_POST['distributor'], 0, 2) == '1-'){
    // Distributer
    $cust_idss = substr($_POST['distributor'], 2);
    $qryUsr= "select mobile, email from user where sno = '".$cust_idss."'";
    $rsUsr = mysql_query($qryUsr,$db) or die (mysql_error($db));
    $rowUsr = mysql_fetch_array($rsUsr);
    $customer_contact = $rowUsr['mobile'];
    $customer_email = $rowUsr['email'];
  } else {
    // Customer 
    $cust_idss = substr($_POST['distributor'], 2);
    $qryUsr= "select contact, email from customer where sno = '".$cust_idss."'";
    $rsUsr = mysql_query($qryUsr,$db) or die (mysql_error($db));
    $rowUsr = mysql_fetch_array($rsUsr);
    $customer_contact = $rowUsr['contact'];
    $customer_email = $rowUsr['email'];
  }
  // Get Reciver Email/Phone #END ----



      if($status !=$n_status) {
        
          $subject = "Order update Notification for Order $order_id ";
          /*$message='Dear Distributor,<br><br>

          Your order- '.$order_id.' has been '.$n_status.', Kindly contact to your account Manager for any details.
      <br><br><b>
        Thanks
        Regards<br> ';
          $message.=$company_name."</b><br><br>";
          $comp_mails='';
          $message = str_replace("#mail_data", $message, $a_temp_message1); 
          $message = str_replace("#Company_name", $company_name, $message);
          //send_mail($message,$subject,$dis_email_id,$company_mail,$company_name);
          */
          /*
          $message = str_replace("order_id", $order_id, $t_message);
          $message = str_replace("status_name", $n_status, $message);
          */
          

          $qrycat1="select qualified_data, qualified_followup from custom_track_order_status where company_id='".$_SESSION['company_id']."' ";
          $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
          $qualified_followup='';
          $qualified_data = "";
          while($row_cat1 = mysql_fetch_assoc($rscat1)){
            $qualified_followup = json_decode($row_cat1['qualified_followup']);
            $qualified_data = json_decode($row_cat1['qualified_data']);
          }
          if (in_array($_POST['status'], $qualified_followup)){
            // Mail Sent... 
            // Get Email Template ---
            $sqlET="select message from user_lead_track_order where company='".$_SESSION['company']."' AND status = '".$_POST['status']."' AND type = 'Email'";
            $sqlET = mysql_query($sqlET) or die (mysql_error($db));
            $email_temp='';
            while($rowET = mysql_fetch_assoc($sqlET)){
              $email_temp = $rowET['message'];
            }
            // Get Email Template #END ---
            // Template Replace --
            $email_temp = str_replace("order_id", $order_id, $email_temp);
            $email_temp = str_replace("status_name", $n_status, $email_temp);
            // Template Replace #END---
            if($leadofy_active == 'Yes'){
              $leadofy_api_key = $leadofy_api_key;
            } else {
              $leadofy_api_key = "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=";
            }
           
            if($emailAcive == '1'){
              if(!empty($customer_email)){
                leadofy_mail_api($leadofy_api_key, $subject, $customer_email, '1', $email_temp, "#", $_SESSION['company'], $sender_email, $_SESSION['company'], $sender_email);
              }
            }
          }

          if (in_array($_POST['status'], $qualified_data)){
            // SMS Sent... 
            // Get Template ---
            $sqlST="select message from user_lead_track_order where company='".$_SESSION['company']."' AND status = '".$_POST['status']."' AND type = 'SMS'";
            $sqlST = mysql_query($sqlST) or die (mysql_error($db));
            $sms_temp='';
            while($rowST = mysql_fetch_assoc($sqlST)){
              $sms_temp = $rowST['message'];
            }
            // Get Template #END ---
            
            // Template Replace --
            $sms_temp = str_replace("order_id", $order_id, $sms_temp);
            $sms_temp = str_replace("status_name", $n_status, $sms_temp);
            // Template Replace #END---
            if(!empty($sms_temp)){
              if($smsActive == '1'){
                if(!empty($customer_contact)){
                  sendsms($username,$password,$route,$sender,$customer_contact,$sms_temp);
                }
              }
            }
          }

          

          


                            
      }
      visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
      print'<script>alert ("Update Order Status successfully");window.location="trackorder.php?p=1";</script>';  

    }

    

    

  

    
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
</script>
<script>
function showCategory(str) {
	str = encodeURIComponent(str);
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
                document.getElementById("product").innerHTML = xmlhttp.responseText;
				document.getElementById("service").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcategory.php?q="+str,true);
        xmlhttp.send();
    }
}

function add() {
           var txtFirstNumberValue = document.getElementById('rate').value;
            var txtSecondNumberValue = document.getElementById('unit').value;
            var result = parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue);
            if (!isNaN(result)) {
                document.getElementById('amt').value = result.toFixed(3);
            }
        }
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Update Track Order</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Track Order</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Update Track Order
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form method="post" action="update_track_order.php?id=<?php echo $_GET['id']; ?>" class="form-horizontal">
                        <div class="form-body">
                        
                     <div class="form-group ">
                            <label class="col-md-3 control-label">Select Distributor / Customer</label>
                            <div class="col-md-4">
                              <select name="distributor" id="Distributor" class="form-control no-border-radius">
                                <option value="">Select Distributor / Customer</option>  
                                <?php echo $dist; ?>
                              </select>
                            </div>
                          </div>   
                        
                        
                        
                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Product Category</label>
                            <div class="col-md-4">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)">
                                <option value="<?php echo $Category; ?>"><?php echo $Category; ?></option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name/Grade</label>
                            <div class="col-md-4">
                              <select name="product" id="product" class="form-control">
                                 <option value="<?php echo $Product_Name; ?>"><?php echo $Product_Name; ?></option>
                              </select>
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Product Quantity(Units)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" value="<?php echo  $quantity; ?>" placeholder="Product Quantity(Units)" autocomplete="off" onchange="check_order_qty(this.value)">
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-3 control-label">Price(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="number" step="0.001" name="rate" required=""  placeholder="Product Unit Price(<?php echo $currency; ?>)" autocomplete="off" value="<?=$rate;?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Model Number</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="text" step="0.001" name="model_no" id="model_no"  placeholder="Product Model No.(<?php echo $currency; ?>)" autocomplete="off" value="<?=$model_no;?>">
                            </div>
                        </div>



                        <div class="form-group">
                          <label class="col-md-3 control-label">Warehouse Name <b class="text-danger">*</b></label>
                          <div class="col-md-4">
                            <select name="warehouse" class="form-control" required>
                              <option value="">-- Select Warehouse Name --</option>
      <?php
      $qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "'";
        $rsware = mysql_query($qryware) or die(mysql_error($db));
        while ($rowware = mysql_fetch_assoc($rsware)) { ?>
          <option  <?php if($warehouse_edit == $rowware['id']){ echo "selected";} ?> value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
      <?php  }
      ?>
                            </select>
                          </div>
                        </div>
						 
						  <div class="form-group">
                            <label class="col-md-3 control-label">Date of Order</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" value="<?php echo date('d-m-Y',strtotime($order_date)); ?>" placeholder="Select Date of Order" autocomplete="off">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark (If Any)</label>
                            <div class="col-md-4">  
                                <textarea class="form-control input-circle" name="remark" placeholder="Remark (If Any)" type="text"><?php echo $remarks; ?></textarea>
                            </div>
                          </div>

                          <?php
                          $track_order_status = "";
                          $qrySt="select * from custom_track_order_status where company_id='".$_SESSION['company_id']."'";
                          $qrySt = mysql_query($qrySt) or die (mysql_error($db));
                          while($qryR = mysql_fetch_assoc($qrySt)){ 
                            $track_order_status = $qrySt['track_order_status'];
                          }
                          ?>


                          <div class="form-group">
                            <label class="col-md-3 control-label">Status</label>
                            <div class="col-md-4"> 
                                <select name="status" class="form-control input-circle" <?php if($track_order_status == '3'){ echo "required"; } ?>>
                                  <option value='<?=$status;?>'><?=$status;?></option>
                                <?php
                                if($track_order_status != 'No'){
                                  $qrycat1="select * from custom_track_order_status where company_id='".$_SESSION['company_id']."'";
                                  $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
                                  $lead_st='';
                                  $lead_field='';
                                  while($row_cat1 = mysql_fetch_assoc($rscat1)){  
                                    $lead_field = $row_cat1['field_name'];
                                    $df =  json_decode($row_cat1['status_data']);
                                    foreach($df as $re){
                                      echo "<option value='$re'>$re</option>";
                                    }
                                  }
                                }
                                 ?>
                                    <!--<?php if($status == 'new') { echo "<option selected='selected' value='New'>New</option>";} else{ } ?>
                                    <?php if($status == 'Confirmed') { echo "<option selected='selected' value='Confirmed'>Confirmed</option>";} else{ echo "<option  value='Confirmed'>Confirmed</option>"; } ?>
                                    <?php if($status == 'Shipped') { echo "<option selected value='Shipped'>Shipped</option>";} else{ echo "<option  value='Shipped'>Shipped</option>"; } ?>
                                    <?php if($status == 'Invoiced') { echo "<option selected value='Invoiced'>Invoiced</option>";} else{ echo "<option  value='Invoiced'>Invoiced</option>"; } ?> 
                                    <?php if($status == 'Delivered') { echo "<option selected value='Delivered'>Delivered</option>";} else{ echo "<option  value='Delivered'>Delivered</option>"; } ?> 
                                    <?php if($status == 'Received') { echo "<option selected value='Received'>Received</option>";} else{ echo "<option  value='Received'>Received</option>"; } ?> 
                                <?php if($status == 'Approved') { echo "<option selected value='Approved'>Approved</option>";} else{ echo "<option  value='Approved'>Approved</option>"; } ?>--> 
                                    
                                </select>
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Update status</button>
							  <button type="reset"  class="btn default">Reset</button>
                            </div>
                      </div>
                      </form>
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>

 <script type="text/javascript">
  function check_order_qty(qty){
    var qty = qty;
    var product = $("#product").val();
    var category = $("#category").val();
    var ord_type = "out";


    $.ajax({
      url: "find_order_qty.php",
      type: "POST",
      data: "qty="+qty+"&category="+category+"&product="+product+"&ord_type="+ord_type,
      dataType: "html",
      success: function (response) {
        var remainQty = parseInt(response);
        var currQty = remainQty-qty;
        if(currQty < 0){
          alert("You have exceed the Stock IN Quantity. You have Availbale Quantity:- "+remainQty+" !!!");
        }

      }
    });
  }
 </script>
 
    <?php
} //end of check login if condition
?>