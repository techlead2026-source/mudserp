<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {

  function sendsms_apis($number, $msg, $username, $password, $sender){
    $domain="smsby2.in";
    $username= $username;
    $password= $password;
    $route="T";
    $sender=$sender;
    $url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=".$route;
    $aa=file_get_contents($url);
  }
    

$distributor='';
$Category='';
$Product_Name=''; 
       $qry_sub_cat1="select *  from contract where company='".$_SESSION['company']."' and sno ='".$_GET['id']."'";
      $rs_sub_cat1 = mysql_query($qry_sub_cat1) or die (mysql_error($db));    
        while($row_sub_cat1 = mysql_fetch_assoc($rs_sub_cat1))
        {
          $distributor =$row_sub_cat1['distributor'];
          $Category =$row_sub_cat1['category'];
          $Product_Name =$row_sub_cat1['service'];
          $start_date =date('d-m-Y',strtotime($row_sub_cat1['c_date']));//$row_sub_cat1['c_date'];
          $end_date =date('d-m-Y',strtotime($row_sub_cat1['e_date']));//$row_sub_cat1['e_date'];
          $amt =$row_sub_cat1['receivable_amt'];
          $remarks =$row_sub_cat1['desciption'];
          $status =$row_sub_cat1['status'];
          $installment_amt =$row_sub_cat1['installment_amt'];
          $installment =$row_sub_cat1['installment'];
          $ins_s_date = date('d-m-Y',strtotime($row_sub_cat1['ins_s_date']));
        $ins_e_date = date('d-m-Y',strtotime($row_sub_cat1['ins_e_date']));
//          $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
        }
//echo $distributor;
     $qrydist="select * from distributors where company_id='".$_SESSION['company_id']."';";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
      $dist='';
        while($rowdist = mysql_fetch_assoc($rsdist))
      {
            if($distributor == $rowdist['enterprise_name']) {
              $dist.='<option selected="" value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';  
            }else{
            //$dist.='<option value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';
            }
      }
      $qrydist2="select * from customer where company_id='".$_SESSION['company_id']."';";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
      while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
           if($distributor == $rowdist2['name']) {
               $dist.='<option selected=""  value="'.$rowdist2['name'].'">'.$rowdist2['name'].'</option>';
           }
           else{
            //$dist.='<option value="'.$rowdist2['name'].'">'.$rowdist2['name'].'</option>';   
           }
        
      }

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
       function insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db){
              $ddadr="amc_id='".$amc_id."',inst_amt='".$inst_amt."',rcp_amt='".$rcp_amt."',status='".$status."',inst_date='".$inst_date."'," 
                        . "company_id='".$comp_id."'";
                $query1 = "INSERT INTO `installment_details` SET $ddadr "; 
                $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
         }
	 
	 if (isset($_POST['submit']))
         {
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
//                    $n_Distributor=$_POST['Distributor'];
                    $n_category=$_POST['category'];
                    $n_product=$_POST['product'];
                    $n_p_date = date('Y-m-d',strtotime($_POST['p_date'])); 
                    $n_e_date = date('Y-m-d',strtotime($_POST['e_date'])); 
                    $ins_s_date = date('Y-m-d',strtotime($_POST['ins_s_date'])); 
                    $ins_e_date = date('Y-m-d',strtotime($_POST['ins_e_date'])); 
                    $old_p_date = date('Y-m-d',strtotime($_POST['old_p_date'])); 
                    $old_e_date = date('Y-m-d',strtotime($_POST['old_e_date'])); 
                    $n_rate=$_POST['rate'];
                    $old_rate=$_POST['old_rate'];
                    $n_remark=$_POST['remark'];
                    $n_status=$_POST['status'];
                      $installment =$_POST['installment'];
                      $old_installment =$_POST['old_installment'];
                      $old_installment_amt =$_POST['old_installment_amt'];
                      $installment_amt =$_POST['installment_amt'];
                    $av_qr = "category='$n_category',service='$n_product',ins_s_date = '$n_p_date',ins_e_date = '$n_e_date',c_date = '$ins_s_date',"
                            . "e_date ='$ins_e_date',receivable_amt = '$n_rate', status = '$n_status',desciption='$n_remark'";
                                
				    $query2="update contract SET $av_qr where sno='".$_GET['id']."'";
                                $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
//                                ----------------------------
if(($n_p_date!=$old_p_date) || ($n_e_date!=$old_e_date) || ($n_rate !=$old_rate) || ($installment!=$old_installment) || ($installment_amt !=$old_installment_amt) ){
//   echo $n_p_date; echo $old_p_date;
//   echo $n_e_date; echo $old_e_date;
    $rcp_amt=0; $status="Due"; $comp_id =$_SESSION['company_id'];
   
                      $amc_id=$_GET['id'];
                      $invstrans="delete from installment_details where amc_id='".$amc_id."' and company_id='".$_SESSION['company_id']."'";
      $invtrans = mysql_query($invstrans, $db) or die (mysql_error($db));
                        $t_amt =$_POST['rate'];
                        $installment_amt =     round($t_amt/ $installment);
                        if($installment>1){
                            $s_date =$n_p_date;
                        $now = strtotime($n_e_date);
                        $your_date = strtotime($n_p_date);
                        $datediff = $now - $your_date;
                        $day_cnt= round($datediff / (60 * 60 * 24)); 
//                       echo "Total Day is:".$day_cnt."<br>";
                       $fin_date =round($day_cnt/$installment);
//                       echo "Date is: ".$s_date." Ist:".$installment_amt;
                        $inst_amt=$installment_amt; $inst_date=$s_date;
                        insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db);
                       $tot_in=$installment_amt;
                       if($installment>2){
                            for($i=1;$i<$installment-1;$i++){
                               $s =$s_date;
                              $dd =$fin_date;
                                $s1 =date("Y-m-d",strtotime("+$dd days",strtotime($s)));
                                $inst_amt=$installment_amt; $inst_date=$s1;
                            insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db);
                              $tot_in +=$installment_amt;
                              $s_date =$s1;
                            }
                       }
                       
                       $p_amt =$t_amt-$tot_in;
                       $inst_amt=$p_amt; $inst_date=$n_e_date;
                        insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db);
                    }else{
                        $inst_amt=$t_amt; $inst_date=$s_date;
                        insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db);
                    }                               
}     
                     
//                                ----------------------------
//			}
			if($status != $n_status)
                        {
                            
//                                --------------------Start Mail Data-------------------
                   $qrydist2="select * from customer where name='".$distributor."' and company='".$_SESSION['company']."';";
                    $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
                    while($rowdist2 = mysql_fetch_assoc($rsdist2))
                      {
                       $user_phone=$rowdist2['contact'];
                       $to_mail=$rowdist2['email'];
                      }
                                $cr_date=date('Y-m-d');
                    $subject="AMC Status Update Notification ";
                    $comp_mails="no-reply@borgsoftware.com";
                    $msg_data = "<p>Dear Customer,<br><br>

It is to inform that your Annual Maintenance Account has been set to $n_status Status on Dated $cr_date. 

<br><br>
Kindly Contact to your Account Manager for more information or open Support Ticket or mail to support team.

<br><br><strong>
Happy Business Day !!<br>
<br>
Thanks<br>
Regards<br>
Team -Borg Suite<strong><br></p>";
                    $message = str_replace("#mail_data", $msg_data, $a_temp_message1); 
                    $message = str_replace("#Company_name", $_SESSION['company'], $message); 
//                    echo $message;
//                    echo $subject;
//                    echo $_SESSION['company'];
//                    echo $comp_mails;
//                    echo $comp_name;
                    send_mail($message,$subject,$to_mail,$comp_mails,$_SESSION['company']);
//                                --------------------End Mail Data-------------------
                        }


//==== Start Message =============
$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."'";
$rs_info = mysqli_query($conn, $qry_info) or die (mysqli_error($conn));
$row_info = mysqli_fetch_assoc($rs_info);
if($row_info['sms_alert_sup']==1){
	  if($row_info['sms_alert_user']==1){
      $sms_senderid = $row_info['sms_senderid'];
      $sms_userid = $row_info['sms_userid'];
      $sms_pswd = $row_info['sms_pswd'];
      $sms_receiver = $row_info['sms_receiver'];
      $ins_e_date = date('Y-m-d',strtotime($_POST['ins_e_date']));

      // Find Brand Name
      $brand_name="";
      $sqlBrand="SELECT `brand_name` FROM `company_info` WHERE `company_name` = '".$_SESSION['company']."'";
      $sqlBrand=mysqli_query($conn, $sqlBrand) or die(mysqli_error($conn));
      $sqlBrandRow=mysqli_fetch_array($sqlBrand);
      $brand_name = $sqlBrandRow['brand_name'];


      $compName = $sms_receiver."".$brand_name;
      $cu_msg = "Dear Customer ,Your AMC Contract- ".$_GET['id']." has been renewed successfully and valid till ".$ins_e_date.".We Value your association.Thanks-".$compName;
      if(!empty($user_phone)){
        if($_POST['status'] == 'Renewed'){
          sendsms_apis($user_phone, $cu_msg, $sms_userid, $sms_pswd, $sms_senderid);
        }
      }
    }
}


$milestone_dates = $_POST['milestone_date'];
$milestone_stages = $_POST['milestone_stage'];
$milestone_amounts = $_POST['milestone_amount'];
$customer_id = $distributor;  
 $agreement_id = $_GET['id'];  

for ($i = 0; $i < php8_count($milestone_dates); $i++) {
    $milestone_date = date('Y-m-d', strtotime($milestone_dates[$i]));
    $milestone_stage = $milestone_stages[$i];
    $milestone_amount = $milestone_amounts[$i];

    
    $milestone_id = $_POST['milestone_id'][$i]; 

    if (!empty($milestone_id)) {
        
        $qry_update = "UPDATE stage_milestone 
                       SET milestone_date = '$milestone_date', milestone_stage = '$milestone_stage', milestone_amount = '$milestone_amount' 
                       WHERE id = '$milestone_id'";
        mysql_query($qry_update);
    } else {
        // If 'id' doesn't exist, insert a new record
        $qry_insert = "INSERT INTO stage_milestone (milestone_date, milestone_stage, milestone_amount, customer_id, agreement_id, company_id) 
                       VALUES ('$milestone_date', '$milestone_stage', '$milestone_amount', '$customer_id', '$agreement_id', '".$_SESSION['company_id']."')";
        mysql_query($qry_insert);  
    }
}




//==== Start Message #END ========

        visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Contract Details/Edit Contract Details successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

			print'<script>alert ("Update Order Status successfully");window.location="list_contract.php?p=1";</script>';  

}
    else{
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Contract Details/Edit Contract Details', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    }


    
    $menu_active="list_contract";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->
<!--<script>
$(function() {
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
</script>-->
   <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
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
                document.getElementById('amt').value = result.toFixed(2);
            }
        }
        function get_inst()
 {
       var rate = document.getElementById('rate').value;
       var installmentValue = document.getElementById('installment').value;
        if (installmentValue==0||installmentValue<0){ 
             document.getElementById('installment').value='';
//         document.getElementById('installment').focus();
        } 
       var result = parseFloat(rate)/parseFloat(installmentValue);
//       alert("rate"+rate+"installment"+installmentValue+" Total"+result);
        if (!isNaN(result)) {
            document.getElementById('installment_amt').value = result.toFixed(2);
        }
 }
</script>
      <!-- Content Wrapper. Contains page content -->
      
        
       
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Edit Contract Details</h4>
                      </div>
                      
                    </div>
                  <div class="box-body">
                    <!--
                    <div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Edit Contract Details
                      </div>
                    </div>
                    <div class="portlet-body form"> 
                    -->
                      <!-- BEGIN FORM-->
                      <form method="post" action="update_list_contract.php?id=<?php echo $_GET['id']; ?>" class="form-horizontal">
                        <div class="form-body">
<!--                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label class="col-md-12">Select Distributor / Customer</label>
                                    <div class="col-md-12">
                                      <select name="Distributor" id="Distributor" class="form-control no-border-radius">
                                        <option value="">Select Distributor / Customer</option>  <?php // echo $dist; ?>
                                      </select>
                                    </div>
                                </div>
                            </div>-->
  <div class="col-md-4">
                                <div class="form-group ">
                            <label class="col-md-12">Select Service Category</label>
                            <div class="col-md-12">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                <option value="">Select Service Category</option>
                                <?php echo $cat; ?>
                              </select>
                            </div>
                          </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Service Name</label>
                            <div class="col-md-12">
                              <select name="product" id="product" class="form-control" required>
                                  
                                         <option value="<?php echo $Product_Name; ?>"><?php echo $Product_Name; ?></option></select>
                            </div>
                          </div> 
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Contact Start Date</label>
                            <div class="col-md-12">                               
                                <input class="form-control no-border-radius" type="text" name="ins_s_date" required="" value="<?php echo $start_date; ?>"  id="s_date" placeholder="Contact Start Date" autocomplete="off">
                            </div>
                        </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Contact End Date</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" type="text" name="ins_e_date" required="" value="<?php echo $end_date;?>"  id="e_date" placeholder="Contact End Date" autocomplete="off">
                            </div>                                               
                        </div>
                            </div>
                            <div class="col-md-4">
                                  <div class="form-group">
                            <label class="col-md-12">Total Contract Value(<?php echo $currency; ?>)</label>
                            <div class="col-md-12">
                                <input type="hidden" name="old_rate"  value="<?php echo $amt;?>" />
                                <input class="form-control no-border-radius" type="number" step="0.01" name="rate" id="rate" onmouseover="get_inst();" onmouseout='get_inst();' onkeydown='get_inst();' onkeyup="get_inst()" required="" value="<?php echo $amt; ?>"  placeholder="Total AMC Amount(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                        </div>   
                            </div> 
							
                             <!-- <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Installments Start Date</label>
                            <div class="col-md-12">
                                 <input type="hidden" name="old_p_date" value="<?php echo $ins_s_date; ?>" />
                                <input type="hidden" name="old_e_date" value="<?php echo $ins_e_date;?>" />
                                <input class="form-control no-border-radius" type="text" name="p_date" required="" value="<?php echo $ins_s_date;?>"  id="ins_s_date" placeholder="Contact End Date" autocomplete="off">
                            </div>                                               
                        </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Installments End Date</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" type="text" name="e_date" required="" value="<?php echo $ins_e_date;?>"  id="ins_e_date" placeholder="Contact End Date" autocomplete="off">
                            </div>                                               
                        </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-12">No. of Installments</label>
                                    <div class="col-md-12">
                                        <input type="hidden" name="old_installment"  value="<?php echo $installment;?>" />
                                        <input class="form-control no-border-radius" type="number" onmouseover="get_inst();" onmouseout='get_inst();' onkeydown='get_inst();' onkeyup="get_inst()" value="<?php echo $installment;?>"   name="installment" id="installment" required=""  placeholder="Installment" autocomplete="off">
                                    </div>
                                </div>   
                            </div> 
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-12">Installment Amount</label>
                                    <div class="col-md-12">
                                        <input type="hidden" name="old_installment_amt"  value="<?php echo $installment_amt;?>" />
                                        <input class="form-control no-border-radius" type="number" onmouseover="get_inst();" name="installment_amt" id="installment_amt" value="<?php echo $installment_amt;?>"  readonly="">
                                    </div>
                                </div>   
                            </div>  -->
							
							 <div class="col-md-4">
                               <div class="form-group">
                                <label class="col-md-12">Status</label>
                                <div class="col-md-12">  
                                    <select name="status" class="form-control input-circle">
                                        <?php if($status == 'New-Open') { echo "<option selected='selected' value='New-Open'>New-Open</option>";} else{ echo "<option  value='New-Open'>New-Open</option>"; } ?>
                                        <?php if($status == 'Progress') { echo "<option selected='selected' value='Progress'>Progress</option>";} else{ echo "<option  value='Progress'>Progress</option>"; } ?>
                                        <?php if($status == 'Renewed') { echo "<option selected='selected' value='Renewed'>Renewed</option>";} else{ echo "<option  value='Renewed'>Renewed</option>"; } ?>
                                        <?php if($status == 'Pause') { echo "<option selected value='Pause'>Pause</option>";} else{ echo "<option  value='Pause'>Pause</option>"; } ?>
                                        <?php if($status == 'Closed') { echo "<option selected value='Closed'>Closed</option>";} else{ echo "<option  value='Closed'>Closed</option>"; } ?> 
                                        <?php if($status == 'Expired') { echo "<option selected value='Expired'>Expired</option>";} else{ echo "<option  value='Expired'>Expired</option>"; } ?>
                                        <?php if($status == 'Resolved') { echo "<option selected value='Resolved'>Resolved</option>";} else{ echo "<option  value='Resolved'>Resolved</option>"; } ?> 

                                    </select>
                                </div>
                              </div>
                            </div>
							
							
							<div class="col-md-8 col-12">
   <b>Milestone Details</b>
   <span class="bg-primary" style="padding:10px 15px;" id="addrowss">Add Row</span>

   <div class="">
      <table class="table" id="addedRowss" style="margin-top:10px">
         <thead>
         
         </thead>
         <tbody id="tableBodys">
            <?php 
           
            $qry_milestone = "SELECT * FROM stage_milestone WHERE agreement_id='" . $_GET['id'] . "'";
            $rowre_data = mysql_query($qry_milestone);

           
            $milestone_found = false;
            while($data = mysql_fetch_assoc($rowre_data)) { 
                $milestone_found = true;
            ?>
                
                <input type="hidden" value="<?= $data['id']?>" name="milestone_id[]">
                <tr>
                    <td class="column2">
                        <input type="date" name="milestone_date[]" id="milestone_date1" class="form-control" value="<?= $data['milestone_date'] ?>" style="" placeholder="Milestone Date">
                    </td>

                    <td class="column1">
                        <select class="form-control" name="milestone_stage[]" id="milestone_stage1">
                            <option value="" selected disabled>--Milestone Stage--</option>
                            <option value="ISR Forms" <?php if($data['milestone_stage'] == 'ISR Forms'){ echo 'selected'; } ?>>ISR Forms</option>
                            <option value="Entitlement Letter" <?php if($data['milestone_stage'] == 'Entitlement Letter'){ echo 'selected'; } ?>>Entitlement Letter</option>
                            <option value="SRN Filing" <?php if($data['milestone_stage'] == 'SRN Filing'){ echo 'selected'; } ?>>SRN Filing</option>
                            <option value="Within 30 Days" <?php if($data['milestone_stage'] == 'Within 30 Days'){ echo 'selected'; } ?>>Within 30 Days</option>
                            <option value="Within 60 Days" <?php if($data['milestone_stage'] == 'Within 60 Days'){ echo 'selected'; } ?>>Within 60 Days</option>
                            <option value="Within 90 Days" <?php if($data['milestone_stage'] == 'Within 90 Days'){ echo 'selected'; } ?>>Within 90 Days</option>
                        </select>
                    </td>

                    <td class="column3">
                        <input type="number" name="milestone_amount[]" id="milestone_amount1" class="form-control" placeholder="Milestone Amount" value="<?= $data['milestone_amount'] ?>" style="">
                    </td>
                </tr>
            <?php } 

            
            if (!$milestone_found) { ?>
                <input type="hidden" value="" name="milestone_id[]"> <!-- Hidden field with empty value -->
                <tr>
                    <td class="column2">
                        <input type="date" name="milestone_date[]" id="milestone_date1" class="form-control" placeholder="Milestone Date">
                    </td>

                    <td class="column1">
                        <select class="form-control" name="milestone_stage[]" id="milestone_stage1">
                            <option value="" selected disabled>--Milestone Stage--</option>
                            <option value="ISR Forms">ISR Forms</option>
                            <option value="Entitlement Letter">Entitlement Letter</option>
                            <option value="SRN Filing">SRN Filing</option>
                            <option value="Within 30 Days">Within 30 Days</option>
                            <option value="Within 60 Days">Within 60 Days</option>
                            <option value="Within 90 Days">Within 90 Days</option>
                        </select>
                    </td>

                    <td class="column3">
                        <input type="number" name="milestone_amount[]" id="milestone_amount1" class="form-control" placeholder="Milestone Amount">
                    </td>
                </tr>
            <?php } ?>
         </tbody>
      </table>
   </div>
</div>

   
   
                           
                          
                        
                          <div class="form-group ">
                              <div class="col-md-12">
                                <label class="col-md-12 ">Contract Desciption (If Any)</label>
                            <div class="col-md-12">
                              
                                <textarea class="form-control input-circle" id="editor1"  name="remark" placeholder="Contract Desciption (If Any)" type="text"><?php echo $remarks; ?></textarea>
                             
                            </div>
                            </div>
                            
                          </div> 
                           
                        
                        
                      </div>
                      
                      <!-- END FORM-->
                    </div>
                    <div class="box-footer">
                      <div class="form-actions">
                        <button type="submit" name="submit" class="btn blue">Update Contract </button>
                        <button type="reset"  class="btn default">Reset</button>
                      </div>
                    </div>
                    </form>
                  </div>
                </div>
          </div>
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>
 <script type="text/javascript">
            $(document).ready(function() {
                $('#editor1').summernote({
                    height: 200
                });
            });
         </script>
   <script>
$(function() {
$('#ins_s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#ins_e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#ins_s_date').datepick();
$('#ins_e_date').datepick();
});
</script> 

<script>
 
 

$(document).ready(function () {
    var counter = $('#addedRowss tr').length; // Initialize counter with existing rows

    $("#addrowss").on("click", function () {
		if (counter >= 6) { 
            alert("You can only add 6 rows."); 
            return; 
        }
		
        var sNo = counter + 1; // Increment the counter
        var newRow = $("<tr>");
        var cols = "";

        // Create input fields and dropdown for the new row
        cols += '<td><b><input class="form-control" id="milestone_date' + sNo + '" type="date" name="milestone_date[]" placeholder="Milestone Date" /></b></td>';
        cols += '<td><select class="form-control" name="milestone_stage[]" id="milestone_stage' + sNo + '" required>';
        cols += '<option value="" selected disabled>--Milestone Stage--</option>';
        cols += '<option value="ISR Forms">ISR Forms</option>';
        cols += '<option value="Entitlement Letter">Entitlement Letter</option>';
        cols += '<option value="SRN Filing">SRN Filing</option>';
        cols += '<option value="Within 30 Days">Within 30 Days</option>';
        cols += '<option value="Within 60 Days">Within 60 Days</option>';
        cols += '<option value="Within 90 Days">Within 90 Days</option>';
        cols += '</select></td>';
        cols += '<td><b><input class="form-control" id="milestone_amount' + sNo + '" type="number" name="milestone_amount[]" placeholder="Milestone Amount" /></b></td>';
        cols += '<td><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel"></a></td>';

        // Append the new row
        newRow.append(cols);
        $('#addedRowss').append(newRow);
        counter++;

        // Initialize Select2 for dynamically added select elements
        // $('#milestone_stage' + sNo).select2();
    });

    // Delete row functionality
    $("#addedRowss").on("click", "#ibtnDel", function () {
        $(this).closest("tr").remove();
		counter--; 
    });
});

</script>

    <?php
} //end of check login if condition
?>