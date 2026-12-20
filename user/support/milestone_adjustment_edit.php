<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	// ini_set('display_errors', '1');
	// ini_set('display_startup_errors', '1');
	// error_reporting(E_ALL);
	$company = $_SESSION['company'];
	$company_id = $_SESSION['company_id'];
	$user_id = $_SESSION['user_id'];
		
		
	function get_script_name($script_id){
		global $conn;
		$query1 = "SELECT name_of_script FROM agreement_variable WHERE sno = '$script_id' ";
		$result1 = mysqli_query($conn, $query1);
		$row1 = mysqli_fetch_assoc($result1);
		$script_name = mysqli_real_escape_string($conn, $row1['name_of_script']); 
		return $script_name;
	}
	
	
	function get_sub_ticket($ticket_id){
		global $conn;
		$company_id = $_SESSION['company_id'];
		$query2 = "SELECT tkt_id,sub_ticket FROM support_tktdetails WHERE tkt_id = '$ticket_id' AND company_id='$company_id'";
		$result2 = mysqli_query($conn, $query2);
		$row2 = mysqli_fetch_assoc($result2);
		if($row2['sub_ticket']){
			if ($row2['sub_ticket'] == ' A') {
				$tkt_id = $row2['tkt_id'].$row2['sub_ticket'];
			}else{
				$tkt_id = $row2['sub_ticket'];
			}
		}else{
			$tkt_id = $row2['tkt_id'];
		}
		return $tkt_id;
	}

	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		

		$customer_id 			= mysqli_real_escape_string($conn, $_POST['customer_id']);
		$script_id 				= mysqli_real_escape_string($conn, $_POST['script_id']);	
		$milestone_stage 		= mysqli_real_escape_string($conn, $_POST['milestone_stage']);
		$settlement_amount 		= mysqli_real_escape_string($conn, $_POST['settlement_amount']);
		$settlement_reason 		= mysqli_real_escape_string($conn, $_POST['settlement_reason']);
		$remark 				= mysqli_real_escape_string($conn, $_POST['remark']); 
		$ticket_id 				= mysqli_real_escape_string($conn, $_POST['ticket_id']); 
		$id 					= mysqli_real_escape_string($conn, $_POST['id']); 
		
		
		
		
		$query = "SELECT name FROM customer WHERE sno = '$customer_id' AND company='$company'";
		$result = mysqli_query($conn, $query);
		$row = mysqli_fetch_assoc($result);
		$customer_name = mysqli_real_escape_string($conn, $row['name']); 
		
		$script_name = get_script_name($script_id);
		$tkt_id = get_sub_ticket($ticket_id);
		
		$to_milestone_stage 	= mysqli_real_escape_string($conn, $_POST['to_milestone_stage']); 
		$to_ticket_id 			= mysqli_real_escape_string($conn, $_POST['to_ticket_id']); 
		$to_script_id 			= mysqli_real_escape_string($conn, $_POST['to_script_id']);	
		
		$pi_id 					= mysqli_real_escape_string($conn, $_POST['pi_id']);	
		$to_pi_id 				= mysqli_real_escape_string($conn, $_POST['to_pi_id']);	
		
		
		$ti_id 					= mysqli_real_escape_string($conn, $_POST['ti_id']);	
		$to_ti_id 				= mysqli_real_escape_string($conn, $_POST['to_ti_id']);	
		
		$to_script_name = get_script_name($to_script_id);
		$to_tkt_id = get_sub_ticket($to_ticket_id);
		
		
		
		 $query3 = "UPDATE `milestone_adjustment`
			SET
				ticket_id          = '$ticket_id',
				sub_ticket         = '$tkt_id',
				customer_id        = '$customer_id',
				customer_name      = '$customer_name',
				script_id          = '$script_id',
				script_name        = '$script_name',
				milestone_stage    = '$milestone_stage',
				settlement_amount  = '$settlement_amount',
				settlement_reason  = '$settlement_reason',
				remark             = '$remark',
				company            = '$company',
				company_id         = '$company_id',
				created_by         = '$user_id',
				to_settlement_ticket_id = '$to_ticket_id',
				to_settlement_sub_tkt_id = '$to_tkt_id',
				to_script_id = '$to_script_id',
				to_script_name = '$to_script_name',
				from_proforma_pre = '$pi_id',
				to_proforma_pre = '$to_pi_id',
				from_sales_pre = '$ti_id',
				to_sales_pre = '$to_ti_id',
				to_milestone_stage = '$to_milestone_stage',
				
			WHERE id = '$id'";
		$result3 = mysqli_query($conn, $query3);
		
		if($result3){
			visited($_SERVER['REMOTE_ADDR'], 'Support/Milestone Adjustment Updated', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
			print'<script>alert ("Milestone Adjustment Updated successfully");window.location="milestone_adjustment_edit.php?id='.$id.'";</script>';  
		}
		
	}
	
		
	if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
		$id = $_GET['id'];
		$query4 = "SELECT * FROM milestone_adjustment WHERE id = '$id' AND company='$company'";
		$result4 = mysqli_query($conn, $query4);
		$row4 = mysqli_fetch_assoc($result4);
	}
	 
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Edit Milestone Adjustment Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/* ------------- */ include_once("head.php");  /* ---------- */
	/* ------------- */ include_once("header.php");  /* ---------- */
	/* ------------- */ include_once("sidebar1.php");  /* ---------- */
	//==============================================================// 

	$customers = '';
	$qrydist2="select * from customer where company_id='".$_SESSION['company_id']."' order by name ASC";
	$rsdist2 = mysqli_query($conn,$qrydist2) or die (mysqli_error($conn)); 
	while($rowdist2 = mysqli_fetch_assoc($rsdist2)){
		if($row4['customer_id'] == $rowdist2['sno']){
			$ss = 'selected';
		}else{
			$ss = '';
		}
		$customers.='<option '.$ss.' value="'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
	}
?>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Edit Milestone Settlement</h4>
                      </div>
                      
                    </div>
                  <div class="box-body">
                      <form method="post" action="milestone_adjustment_edit.php" class="form-horizontal">
						<input type="hidden" name="id" value="<?= $row4['id']?>"> 
                        <div class="form-body"> 
						
                            <div class="row">
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select Customer</label>
                                    <div class="col-md-12">
                                      <select name="customer_id" id="customer_id" class="form-control no-border-radius select2" onchange="show_ticket(this.value)" required>
                                        <option value="">Select Customer</option>
										<?= $customers?>
                                      </select>
                                    </div>
                                </div> 
                            </div> 
                            </div> 
                            <div class="row">
							
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select from Ticket</label>
                                    <div class="col-md-12">
                                      <select name="ticket_id" id="ticket_result" class="form-control no-border-radius select2"  onchange="get_script(this.value),get_milestone_amt()" required>
                                        <option value="">Select Ticket</option>  
                                      </select>
                                    </div>
                                </div> 
                            </div>
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select From Script</label>
                                    <div class="col-md-12">
                                      <select name="script_id" id="script_result"  onchange="get_milestone_amt()" class="form-control no-border-radius select2"  required>
                                        <option value="">Select Script</option> 
                                      </select>
                                    </div>
                                </div> 
                            </div>  
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select From Milestone Stage</label>
                                    <div class="col-md-12">
                                      <select name="milestone_stage"  id="milestone_stage"  onchange="get_milestone_amt()" class="form-control no-border-radius select2" required>
                                        
											<option value="" <?= ($row4['milestone_stage'] == "") ? 'selected' : ''?> >Select Milestone Stage</option> 
											<option value="ISR Forms" <?= ($row4['milestone_stage'] == "ISR Forms") ? 'selected' : ''?>  >ISR Forms</option>
											<option value="RTA Confirmation" <?= ($row4['milestone_stage'] == "RTA Confirmation") ? 'selected' : ''?>  >RTA Confirmation</option>
											<option value="SRN Filing" <?= ($row4['milestone_stage'] == "SRN Filing") ? 'selected' : ''?>  >SRN Filing</option>
											<option value="SRN Approved" <?= ($row4['milestone_stage'] == "SRN Approved") ? 'selected' : ''?>  >SRN Approved</option>
											<option value="Within 30 Days" <?= ($row4['milestone_stage'] == "Within 30 Days") ? 'selected' : ''?>  >Within 30 Days</option>
											<option value="Within 60 Days" <?= ($row4['milestone_stage'] == "Within 60 Days") ? 'selected' : ''?>  >Within 60 Days</option>
											<option value="Within 90 Days" <?= ($row4['milestone_stage'] == "Within 90 Days") ? 'selected' : ''?>  >Within 90 Days</option>
											<option value="Within 120 Days" <?= ($row4['milestone_stage'] == "Within 120 Days") ? 'selected' : ''?>  >Within 120 Days</option>
											<option value="Within 150 Days" <?= ($row4['milestone_stage'] == "Within 150 Days") ? 'selected' : ''?>  >Within 150 Days</option>
											<option value="Within 180 Days" <?= ($row4['milestone_stage'] == "Within 180 Days") ? 'selected' : ''?>  >Within 180 Days</option>
											<option value="Final Payment" <?= ($row4['milestone_stage'] == "Final Payment") ? 'selected' : ''?>  >Final Payment</option>
											<option value="Fresh Payment" <?= ($row4['milestone_stage'] == "Fresh Payment") ? 'selected' : ''?>  >Fresh Payment</option>
											<option value="Legal Heir" <?= ($row4['milestone_stage'] == "Legal Heir") ? 'selected' : ''?>  >Legal Heir</option>
											<option value="Stamp Paper" <?= ($row4['milestone_stage'] == "Stamp Paper") ? 'selected' : ''?>  >Stamp Paper</option>
											<option value="Gazette" <?= ($row4['milestone_stage'] == "Gazette") ? 'selected' : ''?>  >Gazette</option>
											<option value="Sucession" <?= ($row4['milestone_stage'] == "Sucession") ? 'selected' : ''?>  >Sucession</option>
                                      </select>
                                    </div>
                                </div> 
                            </div>
                            </div>
							
                            <div class="row">
							
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select To Ticket</label>
                                    <div class="col-md-12">
                                      <select name="to_ticket_id" id="to_ticket_result" class="form-control no-border-radius select2"  onchange="get_script_to(this.value),get_milestone_amt()">
                                        <option value="">Select To Ticket</option>  
                                      </select>
                                    </div>
                                </div> 
                            </div>
							
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select To Script</label>
                                    <div class="col-md-12">
                                      <select name="to_script_id" id="to_script_result" class="form-control no-border-radius select2"  >
                                        <option value="">Select To Script</option> 
                                      </select>
                                    </div>
                                </div> 
                            </div>  
							
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select To Milestone Stage</label>
                                    <div class="col-md-12">
                                      <select name="to_milestone_stage" id="to_milestone_stage" class="form-control no-border-radius select2" required>
											<option value="" <?= ($row4['to_milestone_stage'] == "") ? 'selected' : ''?> >Select Milestone Stage</option> 
											<option value="ISR Forms" <?= ($row4['to_milestone_stage'] == "ISR Forms") ? 'selected' : ''?>  >ISR Forms</option>
											<option value="RTA Confirmation" <?= ($row4['to_milestone_stage'] == "RTA Confirmation") ? 'selected' : ''?>  >RTA Confirmation</option>
											<option value="SRN Filing" <?= ($row4['to_milestone_stage'] == "SRN Filing") ? 'selected' : ''?>  >SRN Filing</option>
											<option value="SRN Approved" <?= ($row4['to_milestone_stage'] == "SRN Approved") ? 'selected' : ''?>  >SRN Approved</option>
											<option value="Within 30 Days" <?= ($row4['to_milestone_stage'] == "Within 30 Days") ? 'selected' : ''?>  >Within 30 Days</option>
											<option value="Within 60 Days" <?= ($row4['to_milestone_stage'] == "Within 60 Days") ? 'selected' : ''?>  >Within 60 Days</option>
											<option value="Within 90 Days" <?= ($row4['to_milestone_stage'] == "Within 90 Days") ? 'selected' : ''?>  >Within 90 Days</option>
											<option value="Within 120 Days" <?= ($row4['to_milestone_stage'] == "Within 120 Days") ? 'selected' : ''?>  >Within 120 Days</option>
											<option value="Within 150 Days" <?= ($row4['to_milestone_stage'] == "Within 150 Days") ? 'selected' : ''?>  >Within 150 Days</option>
											<option value="Within 180 Days" <?= ($row4['to_milestone_stage'] == "Within 180 Days") ? 'selected' : ''?>  >Within 180 Days</option>
											<option value="Final Payment" <?= ($row4['to_milestone_stage'] == "Final Payment") ? 'selected' : ''?>  >Final Payment</option>
											<option value="Fresh Payment" <?= ($row4['to_milestone_stage'] == "Fresh Payment") ? 'selected' : ''?>  >Fresh Payment</option>
											<option value="Legal Heir" <?= ($row4['to_milestone_stage'] == "Legal Heir") ? 'selected' : ''?>  >Legal Heir</option>
											<option value="Stamp Paper" <?= ($row4['to_milestone_stage'] == "Stamp Paper") ? 'selected' : ''?>  >Stamp Paper</option>
											<option value="Gazette" <?= ($row4['to_milestone_stage'] == "Gazette") ? 'selected' : ''?>  >Gazette</option>
											<option value="Sucession" <?= ($row4['to_milestone_stage'] == "Sucession") ? 'selected' : ''?>  >Sucession</option>
                                      </select>
                                    </div>
                                </div> 
                            </div>
                            </div>
							
                            <div class="row">
							
								<!--
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select From PI</label>
                                    <div class="col-md-12">
                                      <select name="pi_id" id="pi_id" class="form-control no-border-radius select2"  >
                                        <option value="">Select From PI</option> 
                                      </select>
                                    </div>
                                </div> 
                            </div>  
							
						
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select To PI</label>
                                    <div class="col-md-12">
                                      <select name="to_pi_id" id="to_pi_id" class="form-control no-border-radius select2"  >
                                        <option value="">Select To PI</option> 
                                      </select>
                                    </div>
                                </div> 
                            </div>  
							
							
							
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select From TI</label>
                                    <div class="col-md-12">
                                      <select name="ti_id" id="ti_id" class="form-control no-border-radius select2"  >
                                        <option value="">Select From TI</option> 
                                      </select>
                                    </div>
                                </div> 
                            </div>  
							
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Select To TI</label>
                                    <div class="col-md-12">
                                      <select name="to_ti_id" id="to_ti_id" class="form-control no-border-radius select2"  >
                                        <option value="">Select To TI</option> 
                                      </select>
                                    </div>
                                </div> 
                            </div> 
							-->
							
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Settlement Amount</label>
                                    <div class="col-md-12">
                                      <input class="form-control" type="number" value="<?= $row4['settlement_amount']?>" name="settlement_amount" id="milestone_amount" placeholder="Milestone Settlement Amount" >
                                    </div>
                                </div> 
                            </div>
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Settlement  Reason</label>
                                    <div class="col-md-12">
                                      <select name="settlement_reason"  class="form-control no-border-radius select2"  required>
                                        <option value="" <?= ($row4['settlement_reason'] == "") ? 'selected' : ''?>   >Select Refund Reason</option> 
                                        <option value="Notary Expense" <?= ($row4['settlement_reason'] == "Notary Expense") ? 'selected' : ''?>   >Notary Expense</option> 
                                        <option value="Stamp Paper Expense" <?= ($row4['settlement_reason'] == "Stamp Paper Expense") ? 'selected' : ''?>   >Stamp Paper Expense</option> 
                                        <option value="Other Legal Expense" <?= ($row4['settlement_reason'] == "Other Legal Expense") ? 'selected' : ''?>   >Other Legal Expense</option> 
                                        <option value="Number Of Shares Reduced" <?= ($row4['settlement_reason'] == "Number Of Shares Reduced") ? 'selected' : ''?>   >Number Of Shares Reduced</option> 
                                        <option value="Adjusted with Other Scripts" <?= ($row4['settlement_reason'] == "Adjusted with Other Scripts") ? 'selected' : ''?>   >Adjusted with Other Scripts</option> 
                                        <option value="Nill Holding" <?= ($row4['settlement_reason'] == "Nill Holding") ? 'selected' : ''?>   >Nill Holding</option> 
										 <option value="Already Demat" <?= ($row4['Already Demat'] == "Nill Holding") ? 'selected' : ''?>   >Already Demat</option> 
                                      </select>
                                    </div>
                                </div> 
                            </div>
							
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="col-md-12">Remark</label>
                                    <div class="col-md-12">
                                       <textarea class="form-control" id=""  name="remark" placeholder="Remark" type="text"><?= $row4['remark']?></textarea>
                                    </div>
                                </div> 
                            </div>
                            </div>
							
                          
                      </div>
                    </div>
                      <div class="box-footer">
                        <div class="form-actions">
                          <button type="submit" name="submit" class="btn blue">Update</button>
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
 
<!----------------------- End : Your page Content ---------------------->
<?php 
	include_once("footer.php"); 
} 
?>

<script>
$(window).on("load", function () {
    setTimeout(function () {
        $("#customer_id").trigger("change");
    }, 500); // 0.5 seconds
});


function show_ticket(customer_sno) {
	var select_ticket_id = '<?= $row4['ticket_id']?>';
	var select_to_ticket_id = '<?= $row4['to_settlement_ticket_id']?>';
	
	
	
    $.ajax({
        url: "get_ticket_ajax.php",   // PHP file
        type: "POST",
        data: { customer_sno: customer_sno,select_ticket_id:select_ticket_id },
        success: function (response) {
            $("#ticket_result").html(response);
        }
    });
	
	
    $.ajax({
        url: "get_ticket_ajax.php",   // PHP file
        type: "POST",
        data: { customer_sno: customer_sno,select_ticket_id:select_to_ticket_id },
        success: function (response) {
            $("#to_ticket_result").html(response);
        }
    });
	
	
	
	// var select_script_id = '<?php // echo $row4['script_id']?>';
	// var select_to_script_id = '<?php // echo $row4['to_script_id']?>';
	
	// var select_pi_id = '<?php // echo $row4['from_proforma_pre']?>';
	// var select_to_pi_id = '<?php // echo $row4['to_proforma_pre']?>';
	
	// var select_ti_id = '<?php // echo $row4['from_sales_pre']?>';
	// var select_to_ti_id = '<?php // echo $row4['to_sales_pre']?>';
	
	// $.ajax({
        // url: "get_script_ajax.php",   // PHP file
        // type: "POST",
        // data: { customer_sno: customer_sno,select_script_id:select_script_id },
        // success: function (response) {
            // $("#script_result").html(response);
        // }
    // });
	
	
	
	// $.ajax({
        // url: "get_pi_ajax.php",   // PHP file
        // type: "POST",
        // data: { customer_sno: customer_sno,select_pi_id:select_pi_id},
        // success: function (response) {
            // $("#pi_id").html(response);
        // }
    // });
	// $.ajax({
        // url: "get_ti_ajax.php",   // PHP file
        // type: "POST",
        // data: { customer_sno: customer_sno , select_ti_id:select_ti_id},
        // success: function (response) {
            // $("#ti_id").html(response);
        // }
    // });
	
	
	
	// $.ajax({
        // url: "get_script_ajax.php",   // PHP file
        // type: "POST",
        // data: { customer_sno: customer_sno,select_script_id:select_to_script_id },
        // success: function (response) {
            // $("#to_script_result").html(response);
        // }
    // });
	
	
	
	// $.ajax({
        // url: "get_pi_ajax.php",   // PHP file
        // type: "POST",
        // data: { customer_sno: customer_sno,select_pi_id:select_to_pi_id},
        // success: function (response) {
            // $("#to_pi_id").html(response);
        // }
    // });
	// $.ajax({
        // url: "get_ti_ajax.php",   // PHP file
        // type: "POST",
        // data: { customer_sno: customer_sno , select_ti_id:select_to_ti_id},
        // success: function (response) {
            // $("#to_ti_id").html(response);
        // }
    // });
	
	
	setTimeout(function () {
        $("#ticket_result").trigger("change");
        $("#to_ticket_result").trigger("change");
    }, 1000); // 0.5 seconds
	
	setTimeout(function () {
        $("#milestone_stage").trigger("change");
    }, 1500); // 0.5 seconds
}


function get_script(ticket_id){
	var select_script_id = '<?= $row4['script_id']?>';
	
	 var customer_sno = $('#customer_id').val(); // Get selected Select2 value
	$.ajax({
        url: "get_script_ajax.php",   // PHP file
        type: "POST",
        data: { customer_sno: customer_sno,ticket_id:ticket_id,select_script_id:select_script_id },
        success: function (response) {
            $("#script_result").html(response);
        }
    });
} 


function get_script_to(ticket_id){
	var select_to_script_id = '<?= $row4['to_script_id']?>';
	
	var customer_sno = $('#customer_id').val(); // Get selected Select2 value
	
	$.ajax({
        url: "get_script_ajax.php",   // PHP file
        type: "POST",
        data: { customer_sno: customer_sno,ticket_id:ticket_id,select_script_id:select_to_script_id},
        success: function (response) {
            $("#to_script_result").html(response);
        }
    });
} 


function get_milestone_amt(){
	var customer_sno = $("#customer_id").val();
	var script_id = $("#script_result").val();
	var milestone_stage = $("#milestone_stage").val();
	$.ajax({
        url: "get_milestone_amount.php",   // PHP file
        type: "POST",
        data: { customer_sno: customer_sno ,script_id:script_id,milestone_stage:milestone_stage},
        success: function (response) {
			
            response = parseFloat(response.trim());
            if (isNaN(response)) response = 0;

            // set value
            // $("#milestone_amount").val(response);

            // set maximum allowed value
           // $("#milestone_amount").attr("max", response);
		   
		   if(milestone_stage === "Final Payment" || milestone_stage === "Fresh Payment"){
                $("#milestone_amount").removeAttr("max");
            } else {
                $("#milestone_amount").attr("max", response);
            }
		}
    });
}

$("#milestone_amount").on("input", function () {
	
	 var milestone_stage = $("#milestone_stage").val();
    if(milestone_stage === "Final Payment"){
        return;
    }
	
    var max = parseFloat($(this).attr("max"));
    var val = parseFloat($(this).val());

    if (!isNaN(max) && val > max) {
        $(this).val(max);
		alert('Settlement amount can not be more than Milestone amount');
    }
});
</script>