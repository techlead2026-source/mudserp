<!DOCTYPE html>
<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Banking Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	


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

//==================GET OPTIONS ==============================//



    if(isset($_GET['del'])){
		$query = "DELETE FROM `bank_trans_with_ticket` WHERE sno  = '".$_GET['del']."'";
		$rstr = mysql_query($query) or die (mysql_error($db)); 
		if($rstr){
			$query1 = "DELETE FROM `bank_trans_with_ticket_split` WHERE bank_trans_with_ticket_sno  = '".$_GET['del']."'";
			$rstr1 = mysql_query($query1) or die (mysql_error($db));
		}
		print'<script language=javascript>alert ("Delete Successfully");</script>'; 
		echo "<script language=javascript>window.location ='banking_ticket_update.php?p=".$_GET['p']."' </script>"; 
    }
 


    if(!empty($_GET['r_page'])){
        $r_page = $_GET['r_page'];
    } else {
        $r_page = "30";
    }
	
	
    if(date("m") > 3) {
		// If month is April (04) or later → current year start
		$year = date("Y");
		$date = $year . "-04-01";   // 1st April of current year
		$cdate = date("Y-m-d");     // today’s date
	} else {
		// If month is Jan/Feb/Mar → previous year start
		$year = date("Y") - 1;
		$date = $year . "-04-01";   // 1st April of previous year
		$cdate = date("Y-m-d");     // today’s date
	}

	
	$qrytra="select name from customer where company='".$_SESSION['company']."' AND name != '' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db)); 
      $cus='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank_list='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $bank_list.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';	
		  
      }
	  
	
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

    
		/*******************************
		* Begin Search Condition Code 
		********************************/
			if(isset($_GET['submit'])){
				
				$_GET['type'] = 'Income';
				// if($_GET['s_date'] != ''){
					$sdate=date('Y-m-d',strtotime($_GET['s_date'])); 
				// }else{
					// $sdate = $date;
				// }
					
				$edate=date('Y-m-d',strtotime($_GET['e_date']));

				$aaa="and date between '".$sdate."' and '".$edate."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%'  and company='".$_SESSION['company']."'";
				
				if($_GET['t_id'] != ''){
					$aaa .= " and ticket_id like '".$_GET['t_id']."'";
				}
				if($_GET['invoice_id'] != ''){
					$aaa .= " and invoice_id like '".$_GET['invoice_id']."'";
				}
				if($_GET['milestone_stage'] != ''){
					$aaa .= " and milestone_stage like '".$_GET['milestone_stage']."'";
				}
				if($_GET['amc_id'] != ''){
					$aaa .= " and amc_id like '".$_GET['amc_id']."'"; 
				}

				$userid=$_GET['userid'];
				$bank=$_GET['bank'];
				$type=$_GET['type'];
				$tid=$_GET['t_id'];
                   
			}else{
				$aaa="and date between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
				$sdate=$date;  
				$edate=$cdate;
				$userid='%%';
				$bank='%%';
				$type='%%';
				$tid='%%';
				$yr1 = date("Y");
				$month = date("m");
			}
			$aaa .= " AND t_type = 'Income'";
			
			// $customers = [];
			// $qry_customer = "select name from customer where company_id = '".$_SESSION['company_id']."'";
			// $rs_customer = mysqli_query($conn ,$qry_customer) or die (mysql_error($db));
			// while($row_customer = mysqli_fetch_array($rs_customer)){
				// $customers[] = trim($row_customer['name']);
			// }
			// $aaa .= " AND name IN ('" . implode("','", array_map('mysql_real_escape_string', $customers)) . "')";

			
    
		/*******************************
		 * End Search Condition Code 
		********************************/
    
 

//****total debtor calculation starts

 
    /**************************************
     * Begin Total Credit & Debit Code
     **************************************/
     $qrytrans1="select sum(credit) as credit, sum(debit) as debit from bank_trans_with_ticket where (credit <> 0 or debit <> 0 or tds <> 0) $aaa ";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
    $rowtrans1 = mysql_fetch_array($rstrans1);
    $credit=0.00+$rowtrans1['credit'];
    $debit =0.00+$rowtrans1['debit'];
    /**************************************
     * Begin Total Credit & Debit Code
     **************************************/         
              
   
    ?>
    <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
});
</script>
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li><a href="borrowing_add.php">Add Bank Transactions</a></li>
                <li class="active">Banking Transactions With Tickets</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Banking Transactions With Tickets</h1>
			<!-- <ul class="nav navbar-nav navbar-right">
                <li class="cus-btn"><a href="borrowing_add.php"><i class="fa fa-plus"></i></a> </li>
                
                <li class="">
                
                    <form role="form" method="get" action="banking_print.php" target="_blank" style="margin-right:10px;float:right;">
                    <input type='hidden' name='ps_date' value="<?php // echo $sdate; ?>">
                    <input type='hidden' name='pe_date' value="<?php // echo $edate; ?>">
                    <input type='hidden' name='userid' value="<?php // echo $userid; ?>">
                    <input type='hidden' name='bank' value="<?php // echo $bank; ?>">
                    <input type='hidden' name='type' value="<?php // echo $type; ?>">
                    <input type='hidden' name='tid' value="<?php // echo $tid; ?>">
                    <button type="submit" name="submit"  class="dow-btn" style="background-color: #26A69A;" value="Print Lead List"><i class="fa fa-print"></i></button>
                    </form>
                </li>
                
                <li class="">
                    <form role="form" method="get" action="banking_download.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="userid" value="<?php // echo $_GET['userid']; ?>">
                        <input type="hidden" name="bank" value="<?php // echo $_GET['bank']; ?>">
                        <input type="hidden" name="type" value="<?php // echo $_GET['type']; ?>">
                        <input type="hidden" name="t_id" value="<?php // echo $_GET['t_id']; ?>">
                        <input type="hidden" name="s_date" value="<?php // echo $sdate; ?>">
                        <input type="hidden" name="e_date" value="<?php // echo $edate; ?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
            </ul>-->
        </section>
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="banking_ticket_update.php?p=1">
                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="t_id" id="t_id" class="form-control" placeholder="Ticket Id">
                                </div>
                            </div>
							<div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="amc_id" id="amc_id" class="form-control" placeholder="AMC Id">
                                </div>
                            </div>
							<div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="invoice_id" id="invoice_id" class="form-control" placeholder="Invoice Id">
                                </div>
                            </div>
                            <!-- <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select name="type" id="type" class="form-control" required><option value="%%">Select Trans-Type</option><?php // echo $trans_type; ?></select>
                                </div>
                            </div> -->
                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
									<select name="userid" id="userid" class="form-control select2" placeholder="Customer Name"><option value="%%">Debited To/Credited From</option><?php echo $cus ?></select>  
                                </div>
                            </div>
                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select name="bank" id="bank" class="form-control" placeholder="Bank Details"><option value="%%">Select Bank</option><?php echo $bank_list ?></select>
                                </div>
                            </div>
                            <div class="col-md-1 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="s_date" id="s_date_id" class="form-control" autocomplete="off" placeholder="Select Start Date">
                                </div>
                            </div>
                            <div class="col-md-1 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="e_date" id="e_date_id" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                                </div>
                            </div>
                            <div class="col-md-1 no-padding-left">
                                <div class="form-group">
                                    <select class="form-control" name="r_page">
                                        <option value="<?=$r_page;?>"><?=$r_page;?> Records Per Page</option>
                                        <option value="30">30 Records Per Page</option>
                                        <option value="50">50 Records Per Page</option>
                                        <option value="100">100 Records Per Page</option>
                                        <option value="200">200 Records Per Page</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1 no-padding-left">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        
                       
                        <div class="col-md-3 no-padd-rht">   
                        <div class="form-group">
                                <button class="btn btn-success">Total Credit(Cr): <?php echo $currency.' '.number_format($credit,2); ?></button>
                            </div>
                            </div>
                            <div class="col-md-3 no-padd-rht">
                            <div class="form-group">
                                <button class="btn blue">Total Debit(Dr): <?php echo $currency.' '.number_format($debit,2); ?></button>
                            </div>
                            </div>
                            

                    </div>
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
                                              <th>Split</th>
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
                                                <th>Closing</th>
                                                <th>Account For</th>
                                                <th>Creditor/Debitor</th>
												 <th>Amount(INR)</th>
												  <th>Pending Amount</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php
											$closing = "0";
											// --- MAIN QUERY FOR RESULT STARTS HERE
											$qrytrans = "select * from bank_trans_with_ticket where company='".$_SESSION['company']."' $aaa order by date";
											$result1 = mysql_query($qrytrans);
											$a = mysql_num_rows($result1);
											$max = ceil($a / $r_page);
											if (isset($_GET['p'])) {
												if ($_GET['p'] < 1) {
													$p = 1;
												} else {
													$p = $_REQUEST['p'];
												}
											} else {
												$p = 1;
											}

											if ($p >= $max) {
												if ($p == 1) {
													$q = $r = 1;
												} else {
													$q = $p - 1;
													$r = $p;
												}
											} elseif ($p == "1") {
												$q = $p;
												$r = $p;
											} else {
												$q = $p - 1;
												$r = $p;
											}

											$s = ($p - 1) * $r_page;
											$t = ($r * $r_page);
										   $qrytrans = "select * from bank_trans_with_ticket where company='".$_SESSION['company']."' $aaa order by date ASC limit $s,$r_page";
											$rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
											$i = 1;
											$o = 0;
											while ($rowtrans = mysql_fetch_array($rstrans)) {
												
												
												/************************************
												 * Begin T_id define code
												 ************************************/
												if($rowtrans['trans_id']!='0' && $rowtrans['debit']=='0.00')
											{
												$salesid="select sales_id from sales_trans where sno = '".$rowtrans['trans_id']."' and company='".$_SESSION['company']."'";
											  $sales = mysql_query($salesid, $db) or die (mysql_error($db));
											$sale = mysql_fetch_array($sales);
												
												$tid=$sale['sales_id'];
												//$type='Sale';
											}
											elseif($rowtrans['trans_id']!='0' && $rowtrans['credit']=='0.00')
											{
												
												$purchaseid="select purchase_id from purchase_trans where sno = '".$rowtrans['trans_id']."' and company='".$_SESSION['company']."'";
											  $purchase = mysql_query($purchaseid, $db) or die (mysql_error($db));
											$purc = mysql_fetch_array($purchase);
												
												$tid=$purc['purchase_id'];
												//$type='Purchase';
											}
											elseif($rowtrans['exp_id']!='0')
											{
												$tid=$rowtrans['exp_id'];
												//$type='Expense';
											}
											elseif($rowtrans['b_id']!='0')
											{
												$tid=$rowtrans['b_id'];
												//$type='Borrowing';
											}
											elseif($rowtrans['salary_id']!='0')
											{
												
												$salaryid="select sal_id from salary_trans where sno = '".$rowtrans['salary_id']."' and company='".$_SESSION['company']."'";
											  $salary = mysql_query($salaryid, $db) or die (mysql_error($db));
											$salary = mysql_fetch_array($salary);
												$tid=$salary['sal_id'];
												//$type='Salary';
											}
												/************************************
												 * End T_id define code
												 ************************************/
												
												$j = (($_REQUEST['p'] - 1) * $r_page) + $i;
												$cno = $rowtrans['sno'];
												
												$query_bank_trans = "SELECT amc_id,sno FROM bank_trans WHERE 1 AND name = '".$rowtrans['name']."' AND invoice_id = '".$rowtrans['invoice_id']."' AND credit = '".$rowtrans['credit']."' AND debit = '".$rowtrans['debit']."' order by sno desc"; 
												$rs_bank_trans = mysqli_query($conn,$query_bank_trans);
												$row_bank_trans = mysqli_fetch_assoc($rs_bank_trans);
												$amc_id = '';
												
												if($row_bank_trans){
													$amc_id = $row_bank_trans['amc_id'];
												}
												
												echo"<tr>";
												echo "<td>";
												echo "<a href='banking_ticket_split.php?sno=".$rowtrans['sno']."&p=".$_REQUEST['p']."' title='Split transaction'><span  class='btn btn-default btn-xs fa fa-pencil'></span></a>";
												echo "</td>";
												
												echo "<td>".$rowtrans['t_type']."</td>";
												// if($row_bank_trans){
													$ticket = get_ticket($rowtrans['name'],$rowtrans['ticket_id'],'ticket');
													echo '
														<td>
															<select name="ticket" onchange="update_data(this.value, '.$rowtrans['sno'].',\'ticket_id\')">
																'.$ticket.'
															</select>
														</td>';


												// }
												 // echo "<td>".$rowtrans['ticket_id']."</td>";
												 // echo "<td>".$amc_id."</td>";
												  $amc_id = get_ticket($rowtrans['name'],$rowtrans['amc_id'],'amc');
													echo 	'<td> 
																<select name="amc_id" onchange="update_data(this.value, '.$rowtrans['sno'].',\'amc_id\')">
																'.$amc_id.'
																</select>
															</td>';
												 
												 
												 // echo "<td>".$rowtrans['invoice_id']."</td>";
												 $invoice = get_ticket($rowtrans['name'],$rowtrans['invoice_id'],'invoice');
													echo 	'<td>
																<select name="invoice" onchange="update_data(this.value, '.$rowtrans['sno'].',\'invoice_id\')">
																'.$invoice.'
																</select>
															</td>';
												
												$milestone_stage = $rowtrans['milestone_stage']; // current value from DB

												$milestone  = '<select name="milestone_stage" onchange="update_data(this.value, '.$rowtrans['sno'].',\'milestone_stage\')"><option value="fresh" '.($milestone_stage == "fresh" ? "selected" : "").'>Fresh</option>';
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
															   <option value="Final Payment" '.($milestone_stage == "Final Payment" ? "selected" : "").'>Final Payment</option>
															   
															    <option value="Legal Heir" '.($milestone_stage == "Legal Heir" ? "selected" : "").'>Legal Heir</option>
																 <option value="Stamp Paper" '.($milestone_stage == "Stamp Paper" ? "selected" : "").'>Stamp Paper</option>
																  <option value="Gazette" '.($milestone_stage == "Gazette" ? "selected" : "").'>Gazette</option>
																   <option value="Sucession" '.($milestone_stage == "Sucession" ? "selected" : "").'>Sucession</option>
															   </select>';
												 // echo "<td>".$rowtrans['milestone_stage']."</td>";
												 echo "<td>".$milestone."</td>";
												
												
												echo "<td>".$rowtrans['bank']."</td>";
												echo"<td>".date('d-m-Y',strtotime($rowtrans['date']))."</td>";
												echo"<td >".$rowtrans['p_mode']."</td>"; 
												echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['draft']."'>" .substr($rowtrans['draft'],0, 15). "</span></td>";
												?>
												<?php if($rowtrans['t_type'] == 'Sale-TDS'){ ?>
													<td><?=round($rowtrans['tds'],2);?></td>
												<?php } else { ?>
													<td><?=round($rowtrans['credit'],2);?></td>
												<?php } ?>
												<?php
												echo"<td>" .round($rowtrans['debit'],2). "</td>";
												?>
												<td>
													<?php 
													$credit_val = 0.00;
													$debit_val  = (float) $rowtrans['debit'];

													if ($rowtrans['t_type'] == 'Sale-TDS') {
														$credit_val = (float) $rowtrans['tds'];
													} else {
														$credit_val = (float) $rowtrans['credit'];
													}

													$closing1 = $credit_val - $debit_val;
													$closing += $closing1;

													echo number_format($closing, 2, '.', '');
													?>
												</td>
												<?php
													
													
													echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['service']."'>" .substr($rowtrans['service'],0, 15). "</span>";
													echo "</td>";
													echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['name']."'>" .substr($rowtrans['name'],0, 20). "</span></td>";
													echo "<td>".$rowtrans['total_amount']."</td>";
													echo "<td>".number_format(ceil($rowtrans['total_amount']-$rowtrans['credit']),2)."</td>";
													echo "<td>";
													echo "<a href=banking_ticket_update.php?del=".$rowtrans['sno']."&p=".$_REQUEST['p']."><span class='btn btn-default btn-xs fa fa-trash'></span></a>";
													echo "</td>";
													echo '</tr>';
												$i++;
											}
											?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Model for tacking log entry -->
                                <!-- Download Modal -->
                                <div class="modal fade" id="chatmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /Model for tracking log entry -->

                                <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + $r_page) {
                                                $end = $start + ($r_page-1);
                                            } else {
                                                $end = $a;
                                            } echo "Showing $start to $end of $a entries"; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
											<?php
											$change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
											$pag = 'p=' . $_REQUEST['p'];
											$lop = $_REQUEST['p'] - 1;
											$pop = $_REQUEST['p'] + 1;
											$amla = 'p=' . $lop;
											$amlp = 'p=' . $pop;
											$frt = 'p=1';
											$lst = 'p=' . $max;

											echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
											if ($_REQUEST['p'] > 1) {

												echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
											}
											for ($i = 1; $i <= $max; $i++) {
												if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
													$pag = 'p=' . $_REQUEST['p'];
													$aml = 'p=' . $i;
													if ($i == $_REQUEST['p']) {
														$active = 'active';
													} else {
														$active = '';
													}
													echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
													echo $i;

													echo "</a></li>";
												}
											}

											if ($_REQUEST['p'] < $max) {
												echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
											}

											echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
											?>
                                            </ul>
                                        </div>
                                    </div>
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
	$('.select2').select2(); 
		function update_data(value, sno,key) {
			$.ajax({
				url: "update_ticket_detail.php",
				type: "POST",
				data: { value: value, sno: sno ,key:key},
				success: function(response) {
					console.log("Update response:", response);
					// show confirmation (optional)
					alert("Updated successfully!");
				},
				error: function(xhr, status, error) {
					console.error("AJAX Error:", error);
				}
			});
		}
	</script>
    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>