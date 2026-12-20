<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {
    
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
			$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
                        $qry_maxid="select max(sno) as maxid from contract";
                    $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
                    $row_maxid=mysql_fetch_array($rs_maxid);
                    $amc_id=$row_maxid['maxid'];
                    $rcp_amt=0; $status="Due"; $comp_id =$_SESSION['company_id'];
//                                            echo "=========================<br><br>";


//mange milstone

$milestone_dates = $_POST['milestone_date'];
// print_r($milestone_dates); die;
$milestone_stages = $_POST['milestone_stage'];
$milestone_amounts = $_POST['milestone_amount'];
$customer_id= $_POST['distributor'];
$agreement_id= $amc_id;
for ($i = 0; $i < php8_count($milestone_dates); $i++) {
    $milestone_date = date('Y-m-d', strtotime($milestone_dates[$i]));
    $milestone_stage = $milestone_stages[$i];
    $milestone_amount = $milestone_amounts[$i];  

    $qry_ins = "INSERT INTO `stage_milestone` (`milestone_date`, `milestone_stage`, `milestone_amount`, `customer_id`, `agreement_id`, `company_id`) 
                VALUES ('$milestone_date', '$milestone_stage', '$milestone_amount', '$customer_id', '$agreement_id', '".$_SESSION['company_id']."')";
    
    mysql_query($qry_ins);
}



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
			visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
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
							
<div class="col-md-6 col-12">
   <b>Milestone Details</b>
   	
   <span class="bg-primary" style="padding:10px 15px;" id="addrowss">Add Row</span>
	 
  
  	<div class="">
      <table class="table" id="addedRowss" style="margin-top:10px">
     <thead>
       
        </thead>
         <tbody id="tableBodys">
		 
          <tr>
		 
            <td class="column2">
			<input type="date" name="milestone_date[]" id="milestone_date1" class="form-control" style="" placeholder="Milestone Date">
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


    
</select></td>
             
              <td class="column3"><input type="number" name="milestone_amount[]" id="milestone_amount1" class="form-control" placeholder="Milestone Amount" style=""></td>
               
          </tr>
        </tbody>
      </table>
	  </div

      <!-- Modal footer -->
      

    </div>
	
  
 
   
   </div>
							<!--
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
							-->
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
 


 <script>
 
 

$(document).ready(function () {
    var counter = $('#addedRowss tr').length; // Initialize counter with existing rows

    $("#addrowss").on("click", function () {
		if (counter >= 6) { 
            alert("You can only add 6 rows."); 
            return; 
        }
		
        var sNo = counter + 1; 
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