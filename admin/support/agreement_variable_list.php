<?php
include_once('chklogin.php');
if ($val == 1)
{

	$customer_id = $_GET['customer_id'];
 
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Service Desk/Agreement Variable List', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    //  ------------------------------Insert Customer Code------------------------------
    
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */
    include_once ("head.php"); /* ---------- */
    /* ------------- */
    include_once ("header.php"); /* ---------- */
    /* ------------- */
    include_once ("sidebar1.php"); /* ---------- */
    //==============================================================//

	$qrypro="select * from services where company='".$_SESSION['company']."' order by service";
	$rspro = mysqli_query($conn, $qrypro) or die (mysqli_error($conn));
	$pro='';
	while($rst = mysqli_fetch_assoc($rspro)){
		$pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	}

    
	
	$aaa = '';
	
	if (isset($_GET['s_date'])) {
		$s_date = date('Y-m-d', strtotime($_GET['s_date']));
	} else {
		$s_date = '';
	}

	if (isset($_GET['e_date'])) {
		$e_date = date('Y-m-d', strtotime($_GET['e_date']));
	} else {
		$e_date = date('Y-m-d');
	}

	if (isset($_GET['search'])) {
		if ($s_date != '' && $s_date != '1970-01-01') {
			$aaa .= " AND DATE(`created_at`) BETWEEN '" . $s_date . "' AND '" . $e_date . "' ";
		}
		
		if (isset($_GET['service']) && $_GET['service'] != '') {
			$aaa .= " AND shares = '" . $_GET['service'] . "' ";
		}
	}

?>
 
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px; margin-left: 0px !important;"  class="content-wrapper">
       <!-- <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
            <li class="active">Agreement List</li>
          </ol>
        </section> -->
        <section class="content-header">
          <h1>Agreement variable List</h1>
        </section>
 
        <div class="container-fluid">
            <div class="row">
				<div class="col-md-12">
				  <section class="search">
				  
					<form method="get" action="agreement_variable_list.php?p=1" name="seach-box" id="search-box"> 
						<input type="hidden" name="p" value="1">
						<input type="hidden" name="customer_id" value="<?= $_GET['customer_id']?>">
					 
					  <div class="col-md-2 no-padding-left">  
						<div class="form-group">
						  <select name="service" id="service" class="form-control select2" placeholder="Bank Details">
							<option value="">Select Product / Service</option><?php echo $pro ?>
						  </select>
						</div>
					  </div>
					  
					  <div class="col-md-2 no-padding-left">
						<div class="form-group">
						  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
						</div>
					  </div>
					  
					  <div class="col-md-2 no-padding-left">
						<div class="form-group">
						  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
						</div>
					  </div>
					  
					  <div class="col-md-1 no-padding-left">
						<div class="form-group">
						  <input type="submit" name="search" value="Filter" class="btn blue">
						</form>
						
						 
						</div>
					  </div>

					  
				  </section>
				</div>
             <div class="col-md-12 " >
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                       Agreement variable List
                      </div>
                    </div>
                    <div class="portlet-body form" >
                    <form class="horizontal-form" method="post" action="agreement_generate.php">
                        
                            <div class="row" >
                              
									<div class=" form">
									<div class="form-body"> 
									<div class="table-scrollable">
										<table class="table table-hover table-bordered">
											<tr> 
												<th>Select</th>
												<th>Id</th>
												<th>Quote Id</th>
												<th>Folio</th>                                    
												<th>Service/Product</th>                        
												<th>Name Of Script</th>            
												<th>No. Of Shares</th>
												<th>Created By</th>
												<th>Created At</th>
												<th>Action</th>
											</tr>
											<?php
											$qrydist1="select * from agreement_variable where cust_id = '$customer_id' $aaa";
											$rsdist = mysqli_query($conn,$qrydist1) or die (mysqli_error($conn));
											$dist='';
											$i=1;
											$o=0;
											while ($rowdist = mysqli_fetch_assoc($rsdist)) {
												
												$qry_customer = "select sno,contact,email from customer where sno = '$customer_id' AND company = '".$_SESSION['company']."'"; 
												$rs_customer = mysqli_query($conn, $qry_customer);
												$row_customer = mysqli_fetch_assoc($rs_customer);
												
												$qry_lead = "select sno,product,source from lead_info where contact = '".trim($row_customer['contact'])."' AND email = '".trim($row_customer['email'])."' AND company = '".$_SESSION['company']."'"; 
												$rs_lead = mysqli_query($conn, $qry_lead);
												$row_lead = mysqli_fetch_assoc($rs_lead);
												
												$qrytra="select q_no,sno from lead_quotepro where lead_id='".$row_lead['sno']."' and company='".$_SESSION['company']."'";
												
												$rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
												$lead_quotes = "";
												while($lead_quotepro = mysqli_fetch_assoc($rstr)){
													$lead_quotes .= "<option value=".$lead_quotepro['sno'].">".$lead_quotepro['q_no']."</option>";
												}
												
												$lead_id = $rst['lead_id'];
											 
											  
												$j = (($_REQUEST['p'] - 1) * 15) + $i;
												echo "<tr>";
												echo "<td>
														<input type='checkbox'
															   name='script_ids[]'
															   class='script_checkbox'
															   value='".$rowdist['sno']."'
															   data-shares='".$rowdist['shares']."'>
													</td>";
													echo "<td>".$i."</td>";
													echo "<td>";
													echo $rowdist['quotation_id'];
													
													echo "</td>";
													echo "<td>" . (!empty($rowdist['folio']) ? $rowdist['folio'] : 'NA') . "</td>";
													echo "<td>" . (!empty($rowdist['shares']) ? $rowdist['shares'] : 'NA') . "</td>";
													echo "<td>" . (!empty($rowdist['name_of_script']) ? $rowdist['name_of_script'] : 'NA') . "</td>";
													echo "<td>" . (!empty($rowdist['no_of_shares']) ? $rowdist['no_of_shares'] : '0') . "</td>";
													echo "<td>" . (!empty($rowdist['created_by']) ? display_usernamebyuserid($rowdist['created_by']) : '-') . "</td>";
													echo "<td>" . (!empty($rowdist['created_at']) ? date('d-m-Y H:i', strtotime($rowdist['created_at'])) : '-') . "</td>";

										  ?>

													<td><a href="#" class="btn btn-default btn-xs"><i class="fa fa-eye"></i></td>
												</tr>
															  <?php
															  
															
														  $i++;
																
														  }
														
														?>
														</table>

													</div>
<?php
$qry_invoice_company = "
    SELECT id, company_id, short_company
    FROM company_invoice_master
    WHERE company_id = '".(int)$_SESSION['company_id']."'
      AND short_company IS NOT NULL
      AND short_company != ''
	  AND status = 1
    ORDER BY short_company ASC
";

$rs_invoice_company = mysqli_query($conn, $qry_invoice_company)
    or die(mysqli_error($conn));

?>


<div class="form-actions text-right">

   
	  <select name="sub_company"
			required
            id="sub_company"
            class="form-control"
            style="display:inline-block; width:250px; margin-right:10px;">
       <option value="">Select Sub Company</option>

            <?php
            while ($row_invoice_company = mysqli_fetch_assoc($rs_invoice_company)) {
            ?>
               <option
				value="<?php echo (int)$row_invoice_company['id']; ?>"
				<?php
				if (
					isset($_REQUEST['sub_company']) &&
					(int)$_REQUEST['sub_company'] == (int)$row_invoice_company['id']
				) {
					echo 'selected="selected"';
				}
				?>
			>
				<?php echo htmlspecialchars($row_invoice_company['short_company']); ?>
			</option>
            <?php
            }
            ?>

    </select>

    <button type="submit" class="btn btn-success" id="generateAgreementBtn">
        <i class="fa fa-file-text"></i> Generate Agreement
    </button>

</div>
							   
												</div>
											</div>
										</div>
									</div>
								</form>
							</div>
					  </div>
                    </div>
            </div>


       
      </div>

<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once ("footer.php"); ?>
    <?php
} //end of check login if condition

?>
<script>
/*
$(document).on('change', '.script_checkbox', function () {

    var checked = $('.script_checkbox:checked');

    if (checked.length == 0) {
        // Enable all if nothing is selected
        $('.script_checkbox').prop('disabled', false);
        return;
    }

    var shares = checked.first().data('shares');

    $('.script_checkbox').each(function () {
        if ($(this).data('shares') != shares && !$(this).is(':checked')) {
            $(this).prop('disabled', true);
        } else {
            $(this).prop('disabled', false);
        }
    });

});

*/

$(document).on('change', '.script_checkbox', function () {

    var checked = $('.script_checkbox:checked');

    if (checked.length == 0) {
        $('.script_checkbox').prop('disabled', false);
        return;
    }

    var shares = checked.first().data('shares');

    $('.script_checkbox').each(function () {
        if ($(this).data('shares') != shares && !$(this).is(':checked')) {
            $(this).prop('disabled', true);
        } else {
            $(this).prop('disabled', false);
        }
    });

});

$('#generateAgreementBtn').click(function(e){

    if($('.script_checkbox:checked').length == 0){
        alert('Please select at least one script.');
        e.preventDefault();
    }

});

</script>


<script>
$(function() {
	$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>