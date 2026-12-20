<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
// BEGIN select list code of reports
  $qry_report="select report_name,page_name from hr_report_select";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
	 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
// END select list code of reports
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Report Attendance Monthly', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	// BEGIN select list code of reports
	  $qry_report="select report_name,page_name from hr_report_select";
      $rs_report = mysql_query($qry_report) or die (mysql_error($db));
      $select_report='<option value="">Select Report Type</option>';
	   while($row_report = mysql_fetch_assoc($rs_report))
       {
	     $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
	   }
	// END select list code of reports
 
	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Human Resource</a></li>
                <li><a href="report_payroll_de.php"></i>Analytical Reports</a></li>
                <li class="active"><a href="report_payroll_de.php?p=1">Attendance Report</a></li>
            </ol>
        </section>
       <?php 
	if(isset($_POST['submit']))
	 {
	 $s_date = date('Y-m-d',strtotime($_POST['s_date']));
	 $e_date = date('Y-m-d',strtotime($_POST['e_date']));
	$aaa = "date between '".$s_date."' and '".$e_date."'";
	 }
	 else
	 {
	 $aaa = "date like '%%'";
	 }
	 
	  //** query for New Lead Reported and conversion rate by sales person starts here
	$rpt_sale = '[["Name","lead_number"]';
	$cnvt_sale = '[["Name","lead_number"]';
	$qry_rpt_sale = "select distinct lead_adder from lead_info where $aaa and lead_adder<>'' and company='".$_SESSION['company']."'";
	$rs_rpt_sale = mysql_query($qry_rpt_sale, $db) or die (mysql_error($db));
	
	while ($row_rpt_sale = mysql_fetch_array($rs_rpt_sale))
	{
	  $qryrpt="select * from lead_info where $aaa and lead_adder='".$row_rpt_sale['lead_adder']."' and company='".$_SESSION['company']."'";
      $rstrpt = mysql_query($qryrpt, $db) or die (mysql_error($db));
      $rowrpt = mysql_num_rows($rstrpt);
	  $rpt_sale .= ',["'.$row_rpt_sale['lead_adder'].'",'.$rowrpt.']';
	  
	  
	  $qrycnvts="select * from lead_info where $aaa and assign_to='".$row_rpt_sale['lead_adder']."' and status='Converted' and company='".$_SESSION['company']."'";
      $rstcnvts = mysql_query($qrycnvts, $db) or die (mysql_error($db));
      $rowcnvts = mysql_num_rows($rstcnvts);
	  
	  if($rowrpt != 0)
		{
		$rowcnvts = round($rowcnvts*100/$rowrpt,2);
		}
		else
		{
		$rowcnvts = 0;	
		}
	  
	  $cnvt_sale .= ',["'.$row_rpt_sale['lead_adder'].'",'.$rowcnvts.']';
	  
	}
	$rpt_sale .= ']';
	$cnvt_sale .= ']';
		
		
		//** query for New Lead Reported and conversion rate by Sales Person ends here
		
        ?>  

 <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>         
        <section class="content-header">
		<div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">Attendance Report </h1>
		 </div>
		 <div class="col-md-7 col-sm-7 col-xs-7">
			<form class="mart15" method="post" action="hr_report_select.php" style="float:right;">
					<div class="col-md-9">
						<div class="form-group">
							<select name="select_report" class="form-control" style="width:350px" onchange="this.form.submit()" required>
							<?php echo $select_report; ?>
							</select>
						</div>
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
                                    <i class="fa fa-cogs"></i>Attendance Report
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body" style="display: inline-block;width: 100%">
                                <div class="col-md-12">
                                    <?php  
                                    if(isset($_POST['submit']))  {
                                               $sDate = date('Y-m-d',strtotime($_POST['s_date']));
                                                $eDate = isset($_POST['e_date']) && $_POST['e_date'] != NULL ? date('Y-m-d',strtotime($_POST['e_date'])) : date('Y-m-d');

                                             }else{
                                    $sDate = date('Y-m');
                                    $sDate = $sDate."-01";
                                      $eDate = date('Y-m-d'); 
                                             }
                                        ?>
                                     <form class="mart15" method="post" action="report_payroll_de.php?p=1">
                                        <div class="col-md-2 no-padding">
                                            <div class="form-group">
                                                <input type="hidden" name="p" value="1">
                                                <input type="text" name="s_date" id="s_date_id" class="form-control" value="<?php echo date('d-m-Y',strtotime($sDate)); ?>" placeholder="Select From Date">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="text" name="e_date" id="e_date_id" class="form-control" value="<?php echo date('d-m-Y',strtotime($eDate));  ; ?>" placeholder="Select To Date">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="submit" name="submit" value="Search" class="btn blue">
                                            </div>
                                        </div>

                                    </form> 
                                </div>
                                <div class="col-md-12">
                                    <div class="table-scrollable" style="overflow-x:scroll;">
                                        <table id="table1" class="table table-hover">
                                            <thead>
                                              <tr>
                                                  <th>EMP ID</th>
                                                  <th>Name</th>
                                                  <th>PF</th>
                                                  <th>ESI</th>
                                                  <th>TDS</th>
                                                  <th>Other Deduction</th>
                                                  <th>Total Deduction</th> 
                                              </tr>
                                            </thead>
                                           <tbody> 
                                               	<?php
					   
                                             $start = strtotime($sDate);
                                                $end = strtotime($eDate);

                                                 $days_between = ceil(abs($end - $start) / 86400);
                                                $days_between = $days_between+1;
             //                                distinct(empid)
                                             $aaa = "(date between '" . $sDate . "' and '" . $eDate . "')  and company='" . $_SESSION['company'] . "'";
                                               $qrytrans="select * from `employee` where company='" . $_SESSION['company']. "'";
                                             $rstrans = $conn->query($qrytrans); 
                                             while ($rowtrans = $rstrans->fetch_assoc())
                                                 {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rowtrans['eid'];  ?></td> 
                                                        <td><?php echo $rowtrans['name'];  ?></td> 
                                                       
                                                       <?php  
                                                      $att_count="select sum(pf) as pf,sum(esi) as esi,sum(tds) as tds,sum(other) as other, sum(total_d) as total_d from `salary` where code = '".$rowtrans['eid']."' and $aaa"; 
                                                        $result_1 = $conn->query($att_count);
                                                       $rowcount=mysqli_num_rows($result_1);
                                                        if($rowcount==1){
//                                                        
                                                            while ($result1 = $result_1->fetch_assoc())
                                                            {
                                                                ?>
                                                                    
                                                                 <td><?php if($result1['pf']){ echo $result1['pf'];} else { echo "0";};   ?></td>     
                                                                 <td><?php if($result1['esi']){ echo $result1['esi'];} else { echo "0";};   ?></td>     
                                                                 <td><?php if($result1['tds']){ echo $result1['tds'];} else { echo "0";};   ?></td>     
                                                                 <td><?php if($result1['other']){ echo $result1['other'];} else { echo "0";};   ?></td>     
                                                                 <td><?php if($result1['total_d']){ echo $result1['total_d'];} else { echo "0";};   ?></td>     
                                                                <?php
                                                            }
                                                        }else{
                                                           
                                                        }
                                                        $result_1='';
							unset($result_1);
                                                        ?>
                                                         
                                                       
                                                    </tr>
                                                 <?php
                                                 }
                                             ?>

                                           </tbody> 
                                        </table>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                         
                     </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
    <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
});
</script>

    <?php
} //end of check login if condition
?>