<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include_once('chklogin.php');
if ($val == 1) {
	
	
	
	 if(isset($_GET['del'])){
		
			$query1 = "DELETE FROM `bank_trans_with_ticket_split` WHERE bank_trans_with_ticket_sno  = '".$_GET['del']."'";
			$rstr1 = mysql_query($query1) or die (mysql_error($db));
		print'<script language=javascript>alert ("Deleted Successfully");history.back();</script>'; 
		//echo "<script language=javascript>window.location ='banking_ticket_split.php?p=".$_GET['p']."' </script>"; 
    }
	
	
	//==================GET OPTIONS ==============================//
	if(isset($_POST['update'])){
		
		$bank_trans_with_ticket_sno = mysqli_real_escape_string($conn, $_POST['sno']);

		$ticket_ids = $_POST['ticket_id'];
		$amc_ids = $_POST['amc_id'];
		$invoice_ids = $_POST['invoice_id'];
		$amounts = $_POST['amount'];
		$milestone_stages = $_POST['milestone_stage'];
		$name = $_POST['name'];

		for ($i = 0; $i < php8_count($ticket_ids); $i++) {
			if($ticket_ids[$i] != ''){
				$ticket_id = mysqli_real_escape_string($conn, $ticket_ids[$i]);
				$amc_id = mysqli_real_escape_string($conn, $amc_ids[$i]);
				$invoice_id = mysqli_real_escape_string($conn, $invoice_ids[$i]);
				$credit = mysqli_real_escape_string($conn, $amounts[$i]);
				$milestone_stage = mysqli_real_escape_string($conn, $milestone_stages[$i]);
				$name = mysqli_real_escape_string($conn, $name);
				$company = $_SESSION['company'];
				$company_id = $_SESSION['company_id'];
				
				$query_insert = "
					INSERT INTO `bank_trans_with_ticket_split`
					SET 
						bank_trans_with_ticket_sno = '$bank_trans_with_ticket_sno',
						credit = '$credit',
						ticket_id = '$ticket_id',
						amc_id = '$amc_id',
						invoice_id = '$invoice_id',
						name = '$name',
						company = '$company',
						company_id = '$company_id',
						milestone_stage = '$milestone_stage'";

				$rs_insert = mysqli_query($conn, $query_insert) or die(mysqli_error($conn));
			}
		}
		 
		$query_update = "UPDATE `bank_trans_with_ticket` SET split = '1' WHERE sno = '$bank_trans_with_ticket_sno'";
 
		$rs_insert = mysqli_query($conn, $query_update) or die(mysqli_error($conn));
		
		print'<script language=javascript>alert ("Transaction Splited Successfully");</script>'; 
		echo "<script language=javascript>window.location ='banking_ticket_split.php?sno=".$bank_trans_with_ticket_sno."&p=1' </script>"; 
	} 
	if (isset($_POST['update_single'])) {
		
		$sno = intval($_POST['update_single']);
		$ticket_id1 = 'ticket_id_'.$sno;
		$amc_id1 = 'amc_id_'.$sno;
		$invoice_id1 = 'invoice_id_'.$sno;
		$milestone_stage1 = 'milestone_stage_'.$sno;
		$credit1 = 'credit_'.$sno;
		
		
		$ticket_id = $_POST[$ticket_id1];
		$amc_id = $_POST[$amc_id1];
		$invoice_id = $_POST[$invoice_id1];
		$milestone_stage = $_POST[$milestone_stage1];
		$credit = $_POST[$credit1];

		 $update = "UPDATE bank_trans_with_ticket_split SET 
			ticket_id='$ticket_id', 
			amc_id='$amc_id', 
			invoice_id='$invoice_id', 
			milestone_stage='$milestone_stage', 
			credit='$credit'
			WHERE sno='$sno'";
		mysqli_query($conn, $update);

		echo "<script>alert('Row updated successfully');</script>";
		echo "<script language=javascript>window.location ='banking_ticket_split.php?sno=".$_GET['sno']."&p=1' </script>"; 
	}

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Banking Ticket Split Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	


    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar1.php");  /* ---------- */
    //==============================================================// 


		
	//==================GET OPTIONS ==============================//

	function get_ticket($customer, $selected, $type){
		global $conn;
		global $db;

		$ser = '<option value="">Select Ticket </option>';
		$customer_id = mysqli_real_escape_string($conn, $customer);

		$qrypro = "SELECT email, name 
				   FROM customer 
				   WHERE (name='".$customer_id."' OR billing_customer='".$customer_id."') 
				   AND company='".$_SESSION['company']."'";
		$rspro = mysqli_query($conn, $qrypro) or die(mysqli_error($conn));

		// collect all customer rows
		$customers = [];
		while ($rowpro1 = mysqli_fetch_assoc($rspro)) {
			$customers[] = $rowpro1;
		}
		 

		// ================= Tickets =================
		foreach ($customers as $cust) {
			$queryck = "SELECT * 
						FROM support_tktdetails 
						WHERE cust_id='".$cust['email']."' 
						AND company_id='".$_SESSION['company_id']."'";
			$rstrans = mysqli_query($conn, $queryck);
			while ($row_name = mysqli_fetch_assoc($rstrans)) {
				if ($row_name['sub_ticket']) {
					if ($row_name['sub_ticket'] == ' A') {
						$tkt_id = $row_name['tkt_id'].$row_name['sub_ticket'];
					} else {
						$tkt_id = $row_name['sub_ticket'];
					}
				} else {
					$tkt_id = $row_name['tkt_id'];
				}
				$ss = ($tkt_id == $selected) ? 'selected' : '';
				$ser .= '<option '.$ss.' value="'.$tkt_id.'">'.$tkt_id.'</option>'; 
			}
		}
		if($type == 'ticket'){
			return $ser;
		}

		// ================= AMC =================
		$ser1 = '<option value="">Select AMC </option>';
		foreach ($customers as $cust) {
			$queryck = "SELECT * 
						FROM contract 
						WHERE distributor='".$cust['name']."' 
						AND company='".$_SESSION['company']."'";
			$rstrans = mysqli_query($conn, $queryck) or die(mysqli_error($conn));
			while ($rowpro = mysqli_fetch_assoc($rstrans)) {  
				$st = ($rowpro['sno'] == $selected) ? 'selected' : '';
				$ser1 .= '<option '.$st.' value="'.$rowpro['sno'].'">'.$rowpro['sno'].'</option>';
			}
		}
		if($type == 'amc'){
			return $ser1;
		}

		// ================= Invoice =================
		$ser2 = '<option value="">Select Invoice </option>';
		foreach ($customers as $cust) {
			$queryck = "SELECT * 
						FROM invoice 
						WHERE invoice_to='".$cust['name']."' 
						AND company='".$_SESSION['company']."'";
			$rstrans = mysqli_query($conn, $queryck) or die(mysqli_error($conn));
			while ($rowpro = mysqli_fetch_assoc($rstrans)) {
				$sa = ($rowpro['invoice_no'] == $selected) ? 'selected' : '';
				$ser2 .= '<option '.$sa.' value="'.$rowpro['invoice_no'].'">'.$rowpro['invoice_no'].'</option>';
			}
		}
		if($type == 'invoice'){
			return $ser2;
		}
	}

	
 
    ?>
    <!----------------------- Start : Your page Content ----------------------->
	<style>
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #ccc; padding: 6px; text-align: center; }
        .btn { padding: 4px 10px; border: none; cursor: pointer; border-radius: 4px; }
        .btn-add { background-color: #28a745; color: white; }
        .btn-remove { background-color: #dc3545; color: white; }
    </style>
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;margin-left: 0px !important;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li><a href="borrowing_add.php">Add Bank Transactions</a></li>
                <li class="active">Banking Transactions With Tickets Split</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Split Banking Transactions With Tickets</h1>
			
        </section>
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    
                  
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Banking Logs
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr>
												<th>T-Type</th>
												<th>Ticket Id</th>
												<th>AMC Id</th>
												<th>Invoice</th>
												<th>Milestone stage</th>
												<th>Bank Name</th>
												<th>Date</th>
												<th>Mode</th>
												<th>Ref No</th>
												<th>Credit(Cr)</th>
												<th>Debit(Dr)</th>
												<th>Account For</th>
												<th>Creditor/Debitor</th>
												<th>Amount(INR)</th>
												<th>Pending Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
											$qry_bank_trans = "select * from bank_trans_with_ticket where sno = '".$_REQUEST['sno']."'";
											$rs_bank_trans = mysqli_query($conn ,$qry_bank_trans) or die (mysql_error($db));
											$rowtrans = mysqli_fetch_array($rs_bank_trans);
										?>	
										<tr>
											<td><?= $rowtrans['t_type']?></td>
											<td><?= $rowtrans['ticket_id']?></td>
											<td><?= $rowtrans['amc_id']?></td>
											<td><?= $rowtrans['invoice_id']?></td>
											<td><?= $rowtrans['milestone_stage']?></td>
											<td><?= $rowtrans['bank']?></td>
											<td><?= date('d-m-Y',strtotime($rowtrans['date']))?></td>
											<td><?= $rowtrans['p_mode']?></td>
											<td><span data-toggle='tooltip' data-placement='top' title='<?= $rowtrans['draft']?>'><?= substr($rowtrans['draft'],0, 15)?></span></td>
											<td><input type="hidden" class="credit-input-limit" value="<?= $rowtrans['credit']?>"><?= round($rowtrans['credit'],2)?></td>
											<td><?= round($rowtrans['debit'],2)?></td>
											<td><span data-toggle='tooltip' data-placement='top' title='<?= $rowtrans['service']?>'><?= substr($rowtrans['service'],0, 15)?></span></td>
											<td><span data-toggle='tooltip' data-placement='top' title='<?= $rowtrans['name']?>'><?= substr($rowtrans['name'],0, 20)?></span></td>
											<td><?= $rowtrans['total_amount']?></td>
											<td><?= number_format(ceil($rowtrans['total_amount']-$rowtrans['credit']),2)?></td>
											
										</tr>	
												
										
											 
                                        </tbody>
                                    </table>
								 </div> 
								 <hr> 
								 <br>
								<div >
									<form action="" method="POST">
										<table class="table table-hover table-bordered" id="ticketTable">  
											<input type="hidden" name="sno" value="<?= $rowtrans['sno']?>">
											<input type="hidden" name="name" value="<?= $rowtrans['name']?>"> 
											
											<tr>
												<th>Ticket Id</th>
												<th>AMC Id</th>
												<th>Invoice </th>
												<th>Milestone Stage</th>
												<th>Credit(Cr)</th> 
												<th>Creditor/Debitor</th>
												<td>Action</td> 
											</tr>
												
											<?php 
												$qry_bank_trans_split = "select * from bank_trans_with_ticket_split where bank_trans_with_ticket_sno = '".$rowtrans['sno']."'";
												$rs_bank_trans_split = mysqli_query($conn ,$qry_bank_trans_split) or die (mysql_error($db));
												while($rowtrans_split = mysqli_fetch_array($rs_bank_trans_split)){
											?>
												<tr data-id="<?= $rowtrans_split['sno'] ?>">
													<?php 
														$ticket = get_ticket($rowtrans_split['name'],$rowtrans_split['ticket_id'],'ticket');
														$amc_id = get_ticket($rowtrans_split['name'],$rowtrans_split['amc_id'],'amc');
														$invoice = get_ticket($rowtrans_split['name'],$rowtrans_split['invoice_id'],'invoice');
														$milestone_stage = $rowtrans_split['milestone_stage']; // current value from DB
	 
														$milestone  = '<select name="milestone_stage_'.$rowtrans_split['sno'].'" onchange="update_data(this.value, '.$rowtrans_split['sno'].',\'milestone_stage\')" style="display:none" class="edit-field"><option value="fresh" '.($milestone_stage == "fresh" ? "selected" : "").'>Fresh</option>';
														$milestone .= '<option value="ISR Forms" '.($milestone_stage == "ISR Forms" ? "selected" : "").'>ISR Forms</option>
													   <option value="RTA Confirmation" '.($milestone_stage == "RTA Confirmation" ? "selected" : "").'>RTA Confirmation</option>
													   <option value="SRN Filing" '.($milestone_stage == "SRN Filing" ? "selected" : "").'>SRN Filing</option>
													   <option value="SRN Approved" '.($milestone_stage == "SRN Approved" ? "selected" : "").'>SRN Approved</option>
													   <option value="Within 30 Days" '.($milestone_stage == "Within 30 Days" ? "selected" : "").'>Within 30 Days</option>
													   <option value="Within 60 Days" '.($milestone_stage == "Within 60 Days" ? "selected" : "").'>Within 60 Days</option>
													   <option value="Within 90 Days" '.($milestone_stage == "Within 90 Days" ? "selected" : "").'>Within 90 Days</option>
													   <option value="Within 120 Days" '.($milestone_stage == "Within 120 Days" ? "selected" : "").'>Within 120 Days</option>
													   <option value="Within 150 Days" '.($milestone_stage == "Within 150 Days" ? "selected" : "").'>Within 150 Days</option>
													   <option value="Within 180 Days" '.($milestone_stage == "Within 180 Days" ? "selected" : "").'>Within 180 Days</option>
													   <option value="Final Payment" '.($milestone_stage == "Final Payment" ? "selected" : "").'>Final Payment</option></select>';
													
													?>
													
													 <td>
														<span class="display-val"><?= $rowtrans_split['ticket_id'] ?></span>
														<select name="ticket_id_<?= $rowtrans_split['sno'] ?>" class="edit-field" style="display:none;">
															<?= $ticket ?>
														</select>
													</td>

													<td>
														<span class="display-val"><?= $rowtrans_split['amc_id'] ?></span>
														<select name="amc_id_<?= $rowtrans_split['sno'] ?>" class="edit-field" style="display:none;">
															<?= $amc_id ?>
														</select>
													</td>

													<td>
														<span class="display-val"><?= $rowtrans_split['invoice_id'] ?></span>
														<select name="invoice_id_<?= $rowtrans_split['sno'] ?>" class="edit-field" style="display:none;">
															<?= $invoice ?>
														</select>
													</td>

													<td>
														<span class="display-val"><?= $rowtrans_split['milestone_stage'] ?></span>
														<?= $milestone?>
													</td>

													<td>
														<span class="display-val"><?= $rowtrans_split['credit'] ?></span>
														<input type="number" name="credit_<?= $rowtrans_split['sno'] ?>" class="credit-input edit-field form-control form-control-sm" 
															   style="display:none;" value="<?= $rowtrans_split['credit'] ?>">
													</td>

													<td><?= $rowtrans_split['name'] ?></td>

													<td>
														<button type="button" class="btn btn-sm btn-primary edit-btn">Edit</button>
														<button type="submit" name="update_single" value="<?= $rowtrans_split['sno'] ?>" 
																class="btn btn-sm btn-success save-btn" style="display:none;">Save</button>
														<button type="button" class="btn btn-sm btn-secondary cancel-btn" style="display:none;">Cancel</button>
														<?php 
															echo "<a href=banking_ticket_split.php?del=".$rowtrans_split['sno']."&p=".$_REQUEST['p']."><span class='btn btn-default btn-xs fa fa-trash'></span></a>";
														?>
													</td>
												</tr>
												<?php } ?>
											<tr>
												<?php
													$ticket = get_ticket($rowtrans['name'],$rowtrans['ticket_id'],'ticket');
													$amc_id = get_ticket($rowtrans['name'],$rowtrans['amc_id'],'amc');
													$invoice = get_ticket($rowtrans['name'],$rowtrans['invoice_id'],'invoice');
													$milestone_stage = $rowtrans['milestone_stage']; // current value from DB
 
													$milestone  = '<select name="milestone_stage[]" onchange="update_data(this.value, '.$rowtrans['sno'].',\'milestone_stage\')"><option value="fresh" '.($milestone_stage == "fresh" ? "selected" : "").'>Fresh</option>';
													$milestone .= '<option value="ISR Forms" '.($milestone_stage == "ISR Forms" ? "selected" : "").'>ISR Forms</option>
												   <option value="RTA Confirmation" '.($milestone_stage == "RTA Confirmation" ? "selected" : "").'>RTA Confirmation</option>
												   <option value="SRN Filing" '.($milestone_stage == "SRN Filing" ? "selected" : "").'>SRN Filing</option>
												   <option value="SRN Approved" '.($milestone_stage == "SRN Approved" ? "selected" : "").'>SRN Approved</option>
												   <option value="Within 30 Days" '.($milestone_stage == "Within 30 Days" ? "selected" : "").'>Within 30 Days</option>
												   <option value="Within 60 Days" '.($milestone_stage == "Within 60 Days" ? "selected" : "").'>Within 60 Days</option>
												   <option value="Within 90 Days" '.($milestone_stage == "Within 90 Days" ? "selected" : "").'>Within 90 Days</option>
												   <option value="Within 120 Days" '.($milestone_stage == "Within 120 Days" ? "selected" : "").'>Within 120 Days</option>
												   <option value="Within 150 Days" '.($milestone_stage == "Within 150 Days" ? "selected" : "").'>Within 150 Days</option>
												   <option value="Within 180 Days" '.($milestone_stage == "Within 180 Days" ? "selected" : "").'>Within 180 Days</option>
												   <option value="Final Payment" '.($milestone_stage == "Final Payment" ? "selected" : "").'>Final Payment</option></select>';
												 
												?>
												<td><select name="ticket_id[]" ><?= $ticket?></select></td>
												<td><select name="amc_id[]" ><?= $amc_id?></select></td>
												<td><select name="invoice_id[]" ><?= $invoice?></select></td>
												<td><?= $milestone?></td>
												<td><input type="number" class="credit-input" name="amount[]" placeholder="Amount"></td>
												<td><?= $rowtrans['name']?></td> 
												
												<td><button type="button" class="btn btn-add">+</button></td>
											</tr>
										</table>
										<p style="text-align:right;margin:0px 10px;"><button class="btn btn-primary" type="submit" name="update">Update</button></p>
									</form> 
								</div>
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>
                </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
	<script>
		$(document).ready(function() {
			// Add row
			$(document).on("click", ".btn-add", function() {
				var row = $(this).closest("tr").clone();
				row.find("input").val(""); // clear input values
				row.find("select").val(""); // clear select values
				row.find(".btn-add")
					.removeClass("btn-add")
					.addClass("btn-remove")
					.text("−");
				$("#ticketTable tbody").append(row);
			});

			// Remove row
			$(document).on("click", ".btn-remove", function() {
				$(this).closest("tr").remove();
			});
		});
	</script>
	
	<script>
		document.querySelectorAll('.edit-btn').forEach(btn => {
			btn.addEventListener('click', function() {
				let row = this.closest('tr');
				row.querySelectorAll('.display-val').forEach(e => e.style.display = 'none');
				row.querySelectorAll('.edit-field').forEach(e => e.style.display = 'inline-block');

				row.querySelector('.edit-btn').style.display = 'none';
				row.querySelector('.save-btn').style.display = 'inline-block';
				row.querySelector('.cancel-btn').style.display = 'inline-block';
			});
		});

		document.querySelectorAll('.cancel-btn').forEach(btn => {
			btn.addEventListener('click', function() {
				let row = this.closest('tr');
				row.querySelectorAll('.display-val').forEach(e => e.style.display = 'inline');
				row.querySelectorAll('.edit-field').forEach(e => e.style.display = 'none');

				row.querySelector('.edit-btn').style.display = 'inline-block';
				row.querySelector('.save-btn').style.display = 'none';
				row.querySelector('.cancel-btn').style.display = 'none';
			});
		});
		</script>
		
		<script>
			$(document).on('input', '.credit-input', function () {

				let maxTotal = parseFloat($('.credit-input-limit').val()) || 0;

				let total = 0;
				console.log(maxTotal);

				$('.credit-input').each(function () {
					total += parseFloat($(this).val()) || 0;
				});

				if (total > maxTotal) {
					$('#credit_error').show();
					$(this).val('');
					alert('Total credit amount should not be more than '+maxTotal+' !');
				} else {
					$('#credit_error').hide();
				}
			});

			// block form submit
			// $('form').on('submit', function (e) {
				// let maxTotal = 1000;
				// let total = 0;

				// $('.credit-input').each(function () {
					// total += parseFloat($(this).val()) || 0;
				// });

				// if (total > maxTotal) {
					// $('#credit_error').show();
					// e.preventDefault();
					// alert('Please reduce credit amount');
				// }
			// });
			</script>

    <!-- End : Your page Content -->
<?php include_once("footer.php"); 
} 
?>