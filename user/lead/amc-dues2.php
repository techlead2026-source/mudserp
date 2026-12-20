<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
    // print_r($_GET['id']);


 $customer_id = $_GET['id'];


$contract_start_date = date('Y-m-d');

$contract_expire_date=date('Y-m-d', strtotime('+1 year', strtotime($contract_start_date)) );

$Installments_Start_Date = $contract_start_date;
$Installments_end_Date = $contract_expire_date;
// $Total_AMC_Amount = 100;
$No_of_Installments = 2;
// $Installment_Amount = $Total_AMC_Amount / $No_of_Installments;





$query = 'Select * from customer where sno = "'.$customer_id.'" ';
    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
    $customer_data =  mysql_fetch_array($rstrans);

     $customer_id  = $customer_data['name'];
     $Rate  = $customer_data['fixxed_fee'];
     $lead_service  = $customer_data['shares1'];
     $qryser11="select * from services WHERE service = '".$lead_service."' ";
      $rsser11 = mysql_query($qryser11,$db) or die (mysql_error($db));
     $get_sac = mysql_fetch_assoc($rsser11);
     $sac = $get_sac['sac'];
     $service_category = $get_sac['category'];




  $_POST['distributor'] = $customer_id;
  $_POST['category'] = $service_category;
  $_POST['product'] = $lead_service;
  $_POST['ins_s_date'] = $contract_start_date;
  $_POST['ins_e_date'] = $contract_expire_date;
  // $_POST['rate'] = $Total_AMC_Amount;
  $_POST['p_date'] = $Installments_Start_Date;
  $_POST['e_date'] = $Installments_end_Date;
  $_POST['installment'] = $No_of_Installments;
  $_POST['installment_amt'] = $Installment_Amount;
  $_POST['contact'] = $customer_data['contact'];
  $_POST['created_by'] = $_SESSION['user_id'];
  // $_POST['installment_amt'] = $Installment_Amount;
  $_POST['submit'] = "";



// print_r($_POST);


//   die;



       



visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/AMC Dues Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 


     $qrydist="select * from distributors where company_id='".$_SESSION['company_id']."' order by enterprise_name ASC";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
      $dist='';
        while($rowdist = mysql_fetch_assoc($rsdist))
      {
        $dist.='<option value="'.$rowdist['enterprise_name'].'">'.$rowdist['enterprise_name'].'</option>';
      }
     $qrydist2="select * from customer where company_id='".$_SESSION['company_id']."' order by name ASC";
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
	 function insert_installment($amc_id,$inst_amt,$rcp_amt,$status,$inst_date, $comp_id,$db){
              $ddadr="amc_id='".$amc_id."',inst_amt='".$inst_amt."',rcp_amt='".$rcp_amt."',status='".$status."',inst_date='".$inst_date."'," 
                        . "company_id='".$comp_id."'";
                $query1 = "INSERT INTO `installment_details` SET $ddadr "; 
                $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
         }




	 if (isset($_POST['submit']))
         {


       $variable = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP','AQ','AR','AS','AT','AU','AV','AW','AX','AY','AZ','AAA','AAB','AAC','AAD','AAE','AAF','AAG','AAH','AAI','AAJ','AAK','AAL','AAM','AAN','AAO','AAP','AAQ','AAR','AAS','AAT','AAU','AAV','AAW','AAX','AAY','AAZ','ABA','ABB','ABC','ABD','ABE','ABF','ABG','ABH','ABI','ABJ','ABK','ABL','ABM','ABN','ABO','ABP','ABQ','ABR','ABS','ABT','ABU','ABV','ABW','ABX','ABY','ABZ','ACA','ACB','ACC','ACD','ACE','ACF','ACG','ACH','ACI','ACJ','ACK','ACL','ACM','ACN','ACO','ACP','ACQ','ACR','ACS','ACT','ACU','ACV','ACW','ACX','ACY','ACZ','ADA','ADB','ADC','ADD','ADE','ADF','ADG','ADH','ADI','ADJ','ADK','ADL','ADM','ADN','ADO','ADP','ADQ','ADR','ADS','ADT','ADU','ADV','ADW','ADX','ADY','ADZ','AEA','AEB','AEC','AED','AEE','AEF','AEG','AEH','AEI','AEJ','AEK','AEL','AEM','AEN','AEO','AEP','AEQ','AER','AES','AET','AEU','AEV','AEW','AEX','AEY','AEZ','AFA','AFB','AFC','AFD','AFE','AFF','AFG','AFH','AFI','AFJ','AFK','AFL','AFM','AFN','AFO','AFP','AFQ','AFR','AFS','AFT','AFU','AFV','AFW','AFX','AFY','AFZ');
       $i = 0;
       $last_id = "";
       foreach ($variable as $key => $value) {
         $i++;
         $check = "check"."$i" ;

	if ($_POST[$check]) {

		$qry_ag_var="select * from agreement_variable where sno='".$_POST['agreement_variable_id_'.$i]."'  ";
		$rs_ag_var = mysql_query($qry_ag_var, $db) or die (mysql_error($db));
		$row_ag_var = mysql_fetch_assoc($rs_ag_var);

         $value = $last_id.' '.$value;
         $inv_description1 = $row_ag_var['shares'];
         $stShareholder1 = $row_ag_var['1stShareholder'];
         $JT2ndholder1 = $row_ag_var['JT2ndholder'];
         $JT3ndholder1 = $row_ag_var['JT3ndholder'];
         $CertificatesAvailable1 = $row_ag_var['CertificatesAvailable'];
         $Case_of_original1 = $row_ag_var['Case_of_original'];
         $case_of_name_change1 =  $row_ag_var['case_of_name_change'];
         $Address_Change1 =  $row_ag_var['Address_Change'];
         $CorporateAction1 =  $row_ag_var['CorporateAction'];
         $Case_History1 =  $row_ag_var['Case_History'];
         $Drive_Link1 =  $row_ag_var['Drive_Link'];
         $RTA_Name1 =  $row_ag_var['RTA_Name'];
         $follio_no =  $row_ag_var['folio'];
         $price_of_shares1 =  $row_ag_var['price_of_shares'];
         $value_of_shares1 =  $row_ag_var['value_of_shares'];
         $shares1 =  $row_ag_var['name_of_script'];
         $no_of_shares1 =  $row_ag_var['no_of_shares'];
         $milestone_date1 =  $row_ag_var['milestone_date'];
		 $_POST['product'] = $row_ag_var['shares'];

         
         $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."'
and user_id='ticket'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowtransv1 = mysql_fetch_array($rstransv);
  $vars = array(
  '{$folliono}'       => $customer_data[$follio_no],
  '{$name_of_script}'        => $customer_data[$shares1],
  '{$name_of_shares}'        => $customer_data[$no_of_shares1],
  '{$price_of_shares}'        => $customer_data[$price_of_shares1],
  '{$value_of_shares}'        => $customer_data[$value_of_shares1],
  '{$mile_stone_date}'        => $customer_data[$milestone_date1],
  '{$first_share_holder}'        => $customer_data[$stShareholder1],
  '{$second}'        => $customer_data[$JT2ndholder1],
  '{$third}'        => $customer_data[$JT3ndholder],
  '{$certificates_avilable}'        => $customer_data[$CertificatesAvailable1],
  '{$original}'        => $customer_data[$Case_of_original1],
  '{$any_case}'        => $customer_data[$case_of_name_change1],
  '{$address}'        => $customer_data[$Address_Change1],
  '{$corporate_action}'        => $customer_data[$CorporateAction1],
  '{$case_hiostory}'        => $customer_data[$Case_History1],
  '{$drive_link}'        => $customer_data[$Drive_Link1],
  '{$rta_name}'        => $customer_data[$RTA_Name1],
  

);
    $description =  strtr($rowtransv1['sla'],$vars);



// print_r($description);
//     die;




      
            $data = 'folio'.$i;
             $follio  = $row_ag_var['folio'];

             $value_of_shares = 'fixed_fee'.$i;
             $Total_AMC_Amount = $row_ag_var['fixed_fee'];
               $_POST['rate'] = $Total_AMC_Amount;
               $Installment_Amount = $Total_AMC_Amount / 2;
                 $_POST['installment_amt'] = $Installment_Amount;

                 

        if(!empty($row_ag_var['shares'])){




                $ins_e_date = date('Y-m-d',strtotime($_POST['ins_e_date']));
		 $s_date = date('Y-m-d',strtotime($_POST['p_date']));
                 if($_POST['e_date']){
                    $e_date = date('Y-m-d',strtotime($_POST['e_date'])); 
                 }
		 else{
                   $e_date =  $ins_e_date;
                 }
		 $ins_s_date = date('Y-m-d',strtotime($_POST['ins_s_date']));
		  
                 
        			$query2="INSERT INTO  `contract` (`created_by`,`contact_number`,`sub_contract`, `ins_s_date`,`ins_e_date`,`installment`,`installment_amt`,`distributor` ,`category` , `service` , `c_date` ,`e_date`
                                      ,`receivable_amt` ,`desciption`,`company`)
        VALUES ('".$_POST['created_by']."','".$_POST['contact']."','".$value."','".$s_date."',  '".$e_date."', '".$_POST['installment']."','".$_POST['installment_amt']."','".$_POST['distributor']."', '".$_POST['category']."',  '".$_POST['product']."', "
        . " '".$ins_s_date."',  '".$ins_e_date."',  '".$_POST['rate']."', '".$description."',  '".$_SESSION['company']."')";
        $rstrans2 = $conn->query($query2);
        			// $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
              if (empty($last_id)) {
                # code...
                 
                  $last_id += $conn->insert_id;

              } 
              // print_r($last_id);


              // die;
                        $qry_maxid="select max(sno) as maxid from contract";
                    $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
                    $row_maxid=mysql_fetch_array($rs_maxid);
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
                  }
}

}







			visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			print'<script>alert ("AMC Contract added successfully");window.location="amc_invoice_new.php?id='.$_GET['id'].'";</script>';   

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
      
        
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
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
                                  <label class="col-md-12">Contract Desciption (If Any)</label>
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