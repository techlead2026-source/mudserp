<!DOCTYPE html>
<?php
include_once "chklogin.php";


if ($val == 1) {
	

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:View sales report page",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );



    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */ include_once "head.php"; /* ---------- */
    /* ------------- */ include_once "header.php"; /* ---------- */
    /* ------------- */ include_once "sidebar.php"; /* ---------- */
    //==============================================================//
	
	
	function generateFinancialYearOptions($startYear = 2015, $selectedYear = null)
{
    $currentYear = date('Y');

    // default selected year
    if ($selectedYear === null) {
        $selectedYear = $currentYear;
    }

    $options = "<option value=''>Please Select Year</option>\n";

    for ($year = $currentYear; $year >= $startYear; $year--) {
        $nextYear = $year + 1;

        if ($year == $selectedYear) {
            $selected = " selected='selected'";
        } else {
            $selected = "";
        }

        $options .= "<option value='".$year."'".$selected.">".$year."-".$nextYear."</option>\n";
    }

    return $options;
}


if(isset($_GET['submit'])){
	
	$date = $_GET['date'];

}

 else {
   $date = date('Y-m-d');
    
}
   
    ?>
    <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">


               <section class="content-header md_dvice">
		<div class="row">
         <div class="col-md-6 col-sm-5 col-xs-12">
            <h1 style="float:left;">Bank Reco Report</h1>
		 </div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
	
		</div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
			<form class="mart15" method="get" action="bank_reco.php" style="float:right; width:100%">
					<div class="col-md-9">
						<div class="form-group">
						<input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d')?>">
						</div>
					</div>
					<div class="col-md-3">
					<button class="btn btn-primary" name="submit" type="submit">Submit</button>
					</div>
		</form>
		</div>
		</div>
        </section>
		
		


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                  
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Bank Reco Till (<?php echo $date;?>)
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                   <table class="table table-hover table-bordered" id="lead_info">
<thead>
<tr>
    <th>Account Name</th>
    <th>ERP Account Name</th>
    <th>GST Type</th>
    <th>Account No.</th>
    <th>Bank name</th>
    <th>Bank Balance</th>
    <th>Balance as per ERP</th>
</tr>
</thead>

<tbody>
<?php


$qry_bank = "
SELECT 
    bank,
    SUM(credit) AS total_credit,
    SUM(debit) AS total_debit
FROM bank_trans
WHERE company = '".$_SESSION['company']."'
AND date <= '".$date."'
AND bank IS NOT NULL
AND bank != ''
GROUP BY bank";
$rs_bank = mysql_query($qry_bank, $db);
while ($rowre_bank = mysql_fetch_assoc($rs_bank)) {

    $bank_balance = $rowre_bank['total_debit'] - $rowre_bank['total_credit'];
?>
    <tr>
        <td></td>
        <td><?php echo $rowre_bank['bank']; ?></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		  <td><?php echo number_format($bank_balance,2); ?></td>
    </tr>
<?php
}
?>
</tbody>
</table>


                                </div>
                               



                               
                              

                           
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>
                    
                </div>
         
           </div>
        
        </section>
        <!--END TAB INFO-->
   
    </div>
    <!-- End : Your page Content -->
    <?php include_once "footer.php"; ?>
    <script src="js/leadScript.js"></script>  <!------------View All Leads Page Script ------------>  
    



    <?php
}

//end of check login if condition
?>





