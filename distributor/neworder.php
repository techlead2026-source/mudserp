<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

function sendsms_inventory($user_phone,$cu_msg,$user_api)
 {
    $number = urlencode($user_phone);
    $msg = urlencode($cu_msg); 
    $api = str_replace("[@number]",$number,$user_api);
    $api = str_replace("[@msg]",$msg,$api);

    $url2=$api;
    $aa=file_get_contents($url2);
 }
     $qrydist="select * from distributors where id ='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."'";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
      $dist='';
        while($rowdist = mysql_fetch_assoc($rsdist))
      {
          $enterprise_name = $rowdist['enterprise_name'];
//        $dist.='<option value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';
      }
     $qrydist2="select * from customer where company_id='".$_SESSION['company_id']."';";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        $dist.='<option value="'.$rowdist2['name'].'">'.$rowdist2['name'].'</option>';
      }


      $qrycat="select * from pr_category where company='".$_SESSION['company']."';";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
	 
	 if (isset($_POST['submit']))
         {
             $min_or=0;
		 $p_date = date('Y-m-d',strtotime($_POST['p_date']));
 $qryinv="select * from products where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
			while($rowinv = mysql_fetch_assoc($rsinv))
			{
                          $min_or = $rowinv['moq'];  
                        }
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
                        if($_POST['unit']>=$min_or){
                            $today = date("Ymd");
                                $rand = sprintf("%04d", rand(0,9999));
                                $purchase_id = $today . $rand; 
                              $order_date = date('Y-m-d',strtotime($_POST['p_date']));
			  $query2="INSERT INTO  `track_order` (`order_id` ,`distributor` , `user_id` , `product` ,`category` ,`quantity` ,`model_no` ,`date` ,`remark` ,`company` ,`status` ,`price` ,`balance`)
VALUES ('$purchase_id',  '".$enterprise_name."', '".$_SESSION['user_id']."',  '".$_POST['product']."',  '".$_POST['category']."',  '".$_POST['unit']."',  '".$_POST['model_no']."',  '".$order_date."',  '".$_POST['remark']."',  '".$_SESSION['company']."',  'New',  '".$_POST['rate']."',  '".$_POST['unit']*$_POST['rate']."')";
//				  $query2="insert into track (product_id,product,quantity,balance,price,asset,category,date, remark,company,status,purchase_id) values ('".mysql_real_escape_string($rowinv['sno'])."','".mysql_real_escape_string($rowinv['product'])."','".mysql_real_escape_string($_POST['unit'])."','".$balance."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','New','".$purchase_id."')";
			$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
//			}
//                        ============SMS& Email Alert----------------------------------
                    $qry_amc_details="select * from inventory_setting  where sms_alert_sup = '1' and company_id = '".$_SESSION['company_id']."'";
                    $rs_amc_details = mysql_query($qry_amc_details, $db) or die (mysql_error($db));
                    while($row_amc_details = mysql_fetch_array($rs_amc_details))
                    {
                    $company_id = $row_amc_details['company_id'];
                    $sms_receiver = $row_amc_details['sms_receiver'];      
                    $p_userid=$row_amc_details['sms_userid'];
                    $p_pswd=$row_amc_details['sms_pswd'];
                    $p_senderid=$row_amc_details['sms_senderid'];
                    $inventory_msg=$row_amc_details['inventory_msg'];
                    $sms_alert_user=$row_amc_details['sms_alert_user'];
                    $email_alert_user=$row_amc_details['email_alert_user'];
                    $emailer_name=$row_amc_details['emailer_name'];
                       
                    $qrytrans1="select * from user where level = 'admin' and company_id = '".$company_id."'";
                    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
                    while($rowtrans1 = mysql_fetch_array($rstrans1))
                    { 
                        $partner_id = $rowtrans1['r_type'];
                        $company_name = $rowtrans1['company'];
                    /***************
                    *BEGIN Selecting Business Partner sms account details And URL
                    ****************/

                   $qry_partner="SELECT * from partners where partner_id='".mysql_real_escape_string($partner_id)."'";
                    $rs_partner=mysql_query($qry_partner, $db);
                    $row_partner=mysql_fetch_array($rs_partner);    
                    $p_sms_api=$row_partner['sms_api']; 
                    $api = str_replace("[@username]",$p_userid,$p_sms_api);
                    $api = str_replace("[@password]",$p_pswd,$api);
                   $user_api = str_replace("[@sender]",$p_senderid,$api);  
                   }  
                   if($sms_alert_user ==1)
                   {
                    $inventory_msg ="We have requested Order- $purchase_id  has been submitted sucessfully. Kindly process the same as earlier as possbile. Thanks Regards $enterprise_name";
                     sendsms_inventory($sms_receiver,$inventory_msg,$user_api);   
                   }
                   if($email_alert_user == 1)
                   {
                    $subject = "Order- $purchase_id Request from Distributor- $enterprise_name";
                $message='Hello Sir,<br><br>  We have requested Order- '.$purchase_id.' has been submitted successfully. Kindly process the same as earlier as possible <br><br><b>
                     Thanks<br> Regards <br>';$message.=$enterprise_name."</b><br><br>";
                    $message = str_replace("#mail_data", $message, $a_temp_message1); 
                    $message = str_replace("#Company_name", $enterprise_name, $message);
                    $dis_email_id='';
                    send_mail($message,$subject,$emailer_name,$dis_email_id,$enterprise_name);
                   }
                        

                } 
                        }
                           else{
                              echo "<script>alert('Please Place Order More Than MOQ');</script>";
                     echo "<script language=javascript>window.location = 'trackorder.php?p=1'</script>"; 
                           }    
//                        ----------------------------------
			visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			print'<script>alert ("New Order Generated successfully");window.location="trackorder.php?p=1";</script>';  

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
                document.getElementById('amt').value = result.toFixed(2);
            }
        }
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Request Order</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Request Order</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Request Order
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form method="post" action="neworder.php?p=1" class="form-horizontal">
                        <div class="form-body"> 
                        
<!--                     <div class="form-group ">
                            <label class="col-md-3 control-label">Select Distributor</label>
                            <div class="col-md-4">
                              <select name="distributor" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                <option value="">Select Distributor Name</option>  <?php // echo $dist; ?>
                              </select>
                            </div>
                          </div>   -->
                        
                        
                        
                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Product Category</label>
                            <div class="col-md-4">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                <option value="">Select Product Category</option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name</label>
                            <div class="col-md-4">
                              <select name="product" id="product" class="form-control" required><option value="">-- Select Product/Service --</option></select>
                            </div>
                          </div>
						  <div class="form-group">
                            <label class="col-md-3 control-label">Product Quantity(Units)</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" required="" placeholder="Product Quantity(Units)" autocomplete="off">
                            </div>
                          </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Price(<?php echo $currency; ?>)</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="number" step="0.01" name="rate" required=""  placeholder="Product Unit Price(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Model Number</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" type="text" step="0.01" name="model_no" id="model_no"  placeholder="Product Model No.(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                        </div>
                        
						 
						  <div class="form-group">
                            <label class="col-md-3 control-label">Date of Order</label>
                            <div class="col-md-4">
                                <input class="form-control no-border-radius" type="text" name="p_date" required="" value="<?php echo date("d-m-Y");?>"  id="p_date" placeholder="Select Date of Order" autocomplete="off">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark (If Any)</label>
                            <div class="col-md-4">
                              
                                <textarea class="form-control input-circle"  name="remark" placeholder="Remark (If Any)" type="text"></textarea>
                             
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Generate Order</button>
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
 <script>
$(function() {
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
</script>
    <?php
} //end of check login if condition
?>