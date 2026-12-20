<!DOCTYPE html>
<?php

include_once('chklogin.php');
//echo "string";
if ($val == 1) {
	if (!has_permissions('SD_5')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
    
  	visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Add New  AMC Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 


    
    
        
	  
	  
	   $dist = '';

 $qrydist2="select * from customer where company_id='".$_SESSION['company_id']."' order by name ASC";
      $rsdist2 = mysqli_query($db,$qrydist2) or die (mysqli_error($db)); 

$dist .= '<option disabled>---Select Customer---</option>';

while($rowdist2 = mysqli_fetch_assoc($rsdist2))
      {
        $dist.='<option value="'.$rowdist2['name'].'">'.$rowdist2['name'].'</option>';
      }
	  
	  
	   $qrydist="select * from distributors where company_id='".$_SESSION['company_id']."' order by enterprise_name ASC";
      $rsdist = mysqli_query($db,$qrydist) or die (mysqli_error($db));
    $dist .= '<option disabled>---Select Distributor---</option>';
        while($rowdist = mysqli_fetch_assoc($rsdist))
      {
        $dist.='<option value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';
      }


       $cat = '';

$qrycat = "select distinct(category) from products where company='" . $_SESSION['company'] . "' order by category ASC";
$rscat = mysqli_query($db,$qrycat) or die(mysqli_error($db));


$cat .= '<option disabled>---Product List---</option>';

while ($rowcat = mysqli_fetch_assoc($rscat)) {
    $cat .= '<option value="' . $rowcat['category'] . '">' . $rowcat['category'] . '</option>';
}


$qrycat1 = "select * from pr_category where company='".$_SESSION['company']."' order by name";
$rscat1 = mysqli_query($db,$qrycat1) or die(mysqli_error($db));


$cat .= '<option disabled>---Service List---</option>';

while ($rowcat1 = mysqli_fetch_assoc($rscat1)) {
     $cat.='<option value="'.$rowcat1['name'].'">'.$rowcat1['name'].'</option>';
}
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysqli_query($db,$qry_sub_cat) or die (mysqli_error($db));
      $sub_cat='';
        while($row_sub_cat = mysqli_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
	 function insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db){
              $ddadr="amc_id='".$amc_id."',inst_amt='".$inst_amt."',rcp_amt='".$rcp_amt."',status='".$status."',inst_date='".$inst_date."'," 
                        . "company_id='".$comp_id."'";
                $query1 = "INSERT INTO `installment_details` SET $ddadr "; 
                $rstrans = mysqli_query($db,$query1) or die (mysqli_error($db));
         }
	 if (isset($_POST['submit']))
         {
                $ins_e_date = date('Y-m-d',strtotime($_POST['ins_e_date']));
		 $s_date = date('Y-m-d',strtotime($_POST['p_date']));
                 if($_POST['e_date']){
                    $e_date = date('Y-m-d',strtotime($_POST['e_date'])); 
                 }
		 else{
                   $e_date =  $ins_e_date;
                 }
		 $ins_s_date = date('Y-m-d',strtotime($_POST['ins_s_date']));
		
                 
			$query2="INSERT INTO  `contract` (`ins_s_date`,`ins_e_date`,`installment`,`installment_amt`,`distributor` ,`category` , `service` , `c_date` ,`e_date`
                              ,`receivable_amt` ,`desciption`,`company`)
VALUES ('".$s_date."',  '".$e_date."', '".$_POST['installment']."','".$_POST['installment_amt']."','".$_POST['distributor']."', '".$_POST['category']."',  '".$_POST['product']."', "
. " '".$ins_s_date."',  '".$ins_e_date."',  '".$_POST['rate']."', '".$_POST['remark']."',  '".$_SESSION['company']."')";
			$rstrans2 = mysqli_query($db,$query2) or die (mysqli_error($db));
			$contact_id= mysqli_insert_id($db);
			
			$customer_name= $_POST['distributor'];
			
			 $com_name1= "select contact,email from customer where name='$customer_name'"; 
			 $com_details1 = $conn->query($com_name1);
			$c_name1= mysqli_fetch_assoc($com_details1);
			 $contact_no= $c_name1['contact'];
			 $cus_email= $c_name1['email'];
			$rate= $_POST['rate'];               
			  
			$expire_Date = date('Y-m-d',strtotime($_POST['ins_e_date'])); 
			
				$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."' limit 1";
$rs_info = mysqli_query($db,$qry_info) or die (mysqli_error($db));
$row_info = mysqli_fetch_assoc($rs_info);

			if($row_info['service_wttsup'] == 'Yes') {  
			 $qry_chk="SELECT * FROM whatsapp_template WHERE type = 'add_amc' AND company_id = '".$_SESSION['company_id']."'";
						 $rs_chk = $conn->query($qry_chk);
						$row_chk = mysqli_fetch_assoc($rs_chk);
						 $type = $row_chk['type']; 
						$messages = $row_chk['content'];
						
						
						$messages = str_replace('#customer_name',$customer_name,$messages);
						$messages = str_replace('#service_category',$_POST['category'],$messages);  
						$messages = str_replace('#service_name',$_POST['product'],$messages);  
						$messages = str_replace('#amc_amount',$rate,$messages);   
						$messages = str_replace('#expire_date',$expire_Date,$messages);  
						$messages = str_replace('#status','New-Open',$messages);  
						$messages = str_replace('#contract_id',$contact_id,$messages);  

						
						//$messages = str_replace('#status',$status,$messages);
						$template_name = $row_chk['template_name'];
						$mobile = $contact_no;       
						send_whatsapp_msg($mobile,$template_name,$type,$messages);
			}
			
									//email code starts now 
						
						if($row_info['email_alert_sup']==1)
{
    if($row_info['email_alert_user']==1){
		
		
		    	$qry_email="select email, leadofy_active, leadofy_api_key from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                $rs_email=$conn->query($qry_email);
                $row_email=$rs_email->fetch_assoc();
                $email=$row_email['email'];
				$leadofy_active=$row_email['leadofy_active'];
				$leadofy_api_key=$row_email['leadofy_api_key'];

	if($leadofy_active == 'Yes'){                                  
		$leadofy_api_key = $leadofy_api_key;
	} else {
		$leadofy_api_key = "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=";
	}
	
   
						
						$qry_email_temp = "
    SELECT * 
    FROM email_template 
    WHERE (company_id = '".$_SESSION['company_id']."' OR company_id = 0) 
      AND type = 'Add AMC' 
    ORDER BY (company_id = '".$_SESSION['company_id']."' ) DESC, id DESC 
    LIMIT 1
";
						$rs_email_temp= mysqli_query($db,$qry_email_temp);
						$res_email_temp= mysqli_fetch_assoc($rs_email_temp);
						
						$type = $res_email_temp['type']; 
						 $email_messages = $res_email_temp['content'];
						  $email_messages = str_replace('#mail_data',$email_messages,$a_temp_message1);
						  $email_messages = str_replace("#Company_name", $row_info['emailer_name'], $email_messages);
						$email_messages = str_replace('#customer_name',$customer_name,$email_messages);
						$email_messages = str_replace('#amc_amount',$rate,$email_messages);   
						$email_messages = str_replace('#expire_date',$expire_Date,$email_messages);

						$email_cus = $cus_email;

$api_key = getEmailApiKey($db);
 leadofy_mail_api(
 $api_key,
 $res_email_temp['subject'], 
 $email_cus, 
 '1', $email_messages, 
 "#", 
 $row_info['emailer_name'], 
 $email, 
 $row_info['reply_to_name'],  
 $row_info['reply_to_email']); 						
	}
}  
	
	
	
						
                        $qry_maxid="select max(sno) as maxid from contract";
                    $rs_maxid=mysqli_query($db,$qry_maxid) or die(mysqli_error($db));
                    $row_maxid=mysqli_fetch_array($rs_maxid);
                    $amc_id=$row_maxid['maxid'];
                    $rcp_amt=0; $status="Due"; $comp_id =$_SESSION['company_id'];
//                                            echo "=========================<br><br>";
                        $installment =$_POST['installment'];
                        $t_amt =$_POST['rate'];
                 $installment_amt =     round($t_amt/ $installment);
                        if($installment>1){
                        $now = strtotime($e_date);
                        $your_date = strtotime($s_date);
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
//                              echo "<pre>";
                               $s =$s_date;
                              $dd =$fin_date;
                                $s1 =date("Y-m-d",strtotime("+$dd days",strtotime($s)));
//                               echo "<br>$i Date is:".$s1."installment:".$installment_amt."<br>";
//                             echo "</pre>";
                                $inst_amt=$installment_amt; $inst_date=$s1;
                            insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db);
                              $tot_in +=$installment_amt;
                              $s_date =$s1;
                            }
                       }
                       
                       $p_amt =$t_amt-$tot_in;
                       $inst_amt=$p_amt; $inst_date=$e_date;
                        insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db);
//                        echo "Last Date".$e_date."Last Amount :".$p_amt;
                    }else{
                        $inst_amt=$t_amt; $inst_date=$s_date;
                        insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db);
//                       echo "Last Date".$s_date."Last Amount :".$t_amt;  
                    }
  	visited($_SERVER['REMOTE_ADDR'], 'Added:Help Desk Management/Added AMC Contract ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			print'<script>alert ("AMC Contract added successfully");window.location="list_contract.php?p=1";</script>';  

}

$menu_active="amc-dues";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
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
	  
	  <style>
	  @media screen and (max-width:700px){
		  .tab-info{
			margin-top:10px;  
		  }
		  .amc-formm{
			  padding:0;
		  }
	  }
	  </style>
      
        
        
        <section class="tab-info">
          <div class="container-fluid">
		   <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>  
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12 amc-formm">
                  <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Add New AMC</h4>
                      </div>
                      
                    </div>
                  <div class="box-body">
                    <!--<div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Add New AMC
                      </div>
                    </div>
                    <div class="portlet-body form">-->
                      <!-- BEGIN FORM-->
                      <form method="post" action="amc-dues.php?p=1" class="form-horizontal">
                        <div class="form-body"> 
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select Customer / Distributor </label>
                                    <div class="col-md-12">
                                      <select name="distributor"  class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                        <option value="">Select Customer / Distributor</option>  <?php echo $dist; ?>
                                      </select>
                                    </div>
                                </div> 
                            </div>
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
                              <select name="product" id="product" class="form-control" required><option value="">-- Select Service Nanme --</option></select>
                            </div>
                          </div> 
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Contact Start Date</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" readonly="" type="text" name="ins_s_date" required="" value="<?php echo date("d-m-Y");?>"  id="s_date" placeholder="Contact Start Date" autocomplete="off">
                            </div>
                        </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Contact End Date</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" readonly="" type="text" name="ins_e_date" required="" value="<?php echo date("d-m-Y");?>"  id="e_date" placeholder="Contact End Date" autocomplete="off">
                            </div>                                               
                        </div>
                            </div>
                            
                            <div class="col-md-4">
                                  <div class="form-group">
                            <label class="col-md-12">Total AMC Amount(<?php echo $currency; ?>)</label>
                            <div class="col-md-12">
                              <input class="form-control no-border-radius" type="number" step="0.01" name="rate" id="rate" onmouseover="get_inst();" onmouseout='get_inst();' onkeydown='get_inst();' onkeyup="get_inst()" required=""  placeholder="Total AMC Amount(<?php echo $currency; ?>)" autocomplete="off">
                            </div>
                        </div>   
                            </div> 
                            <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Installments Start Date</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" readonly="" type="text" name="p_date" required="" value="<?php echo date("d-m-Y");?>"  id="ins_s_date" placeholder="Contact End Date" autocomplete="off">
                            </div>                                               
                        </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                            <label class="col-md-12">Installments End Date</label>
                            <div class="col-md-12">
                                <input class="form-control no-border-radius" readonly="" type="text" name="e_date"  value=""  id="ins_e_date" placeholder="Contact End Date" autocomplete="off">
                            </div>                                               
                        </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-12">No. of Installments</label>
                                    <div class="col-md-12">
                                        <input class="form-control no-border-radius"  type="number" value="1" onmouseover="get_inst();" onmouseout='get_inst();' onkeydown='get_inst();' onkeyup="get_inst()" name="installment" id="installment" required=""  placeholder="Installment" autocomplete="off">
                                    </div>
                                </div>   
                            </div> 
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-12">Installment Amount</label>
                                    <div class="col-md-12">
                                        <input class="form-control no-border-radius" type="number" onmouseover="get_inst();" name="installment_amt" id="installment_amt"  readonly="">
                                    </div>
                                </div>   
                            </div> 
                          <div class="form-group">
                              <div class="col-md-12">
                                  <label class="col-md-12">Contract Description (If Any)</label>
                                    <div class="col-md-12">                              
                                        <textarea class="form-control input-circle" id="editor1"  name="remark" placeholder="Contract Desciption (If Any)" type="text"></textarea>
                                    </div>
                              </div>
                          </div>
                        
                          
                      </div>
                      
                      
                    </div>
                      <div class="box-footer">
                        <div class="form-actions">
                          <button type="submit" name="submit" class="btn blue">Submit Contract</button>
                          <button type="reset"  class="btn default">Reset</button>
                        </div>
                    </div>
                    </form>
                    <!-- END FORM-->
                  </div>
                </div>
          </div>
        </section>
      </div>
      
   <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
$('#ins_s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#ins_e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#ins_s_date').datepick();
$('#ins_e_date').datepick();
});
</script>    
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>
 <script type="text/javascript">
    $(document).ready(function() {
        $('#editor1').summernote({
            height: 200
        });
    });
 </script>
    <?php
} //end of check login if condition
?>