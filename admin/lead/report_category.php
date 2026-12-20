<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    
//    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Stats by Category_Project Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
// BEGIN select list code of reports
 $select_report='<option value="">Select Report Type</option>';
  
   $qry_cust="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
        $rs_cust = mysql_query($qry_cust, $db) or die (mysql_error($db));
        $row_cust = mysql_fetch_assoc($rs_cust); 
         if($row_cust['sales_setup_custom'] =='Activate'){ 
            $qrycat1="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
            $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
            $lead_st='';
            $lead_field='';
            $ipi=0;
             $select_report .="<option value='report_person.php?p=1'>Stats by Sales Person</option>
<option value='report_followup.php?p=1'>Unattended Leads Details</option>
<option value='report_lead_assign.php?p=1'>Lead Assigned to Person</option>
<option value='report_source.php?p=1'>Stats by Source</option>
<option value='report_demography.php?p=1'>Stats by Demography</option>
<option value='report_category.php?p=1'>Stats by Category/Project</option>
<option value='report_service.php?p=1'>Stats by Product/Service</option>
<option value='state_by_status.php?p=1'>Stats by Status</option>
<option value='report_converted.php?p=1'>Converted Leads</option>
<option value='report_today_followup_done.php?p=1'>Today's Followup Done</option>
<option value='report_follow.php?p=1'>New Leads</option>";
            $page_custom='custome_status_lead.php';
            while($row_cat1 = mysql_fetch_assoc($rscat1))
            {  
                $lead_field = $row_cat1['field_name'];
            $df =  json_decode($row_cat1['status_data']);
                foreach($df as $re)
                {
                $select_report.='<option value="'.$page_custom.'?status='.$re.'">'.$re.'</option>';
                }
               
            }
         }else{
             $qry_report="select report_name,page_name from report_select";
            $rs_report = mysql_query($qry_report) or die (mysql_error($db));

             while($row_report = mysql_fetch_assoc($rs_report))
             {
                   $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
             }
         }
// END select list code of reports
 
	if(isset($_POST['submit']))
     {
        $s_date = date('Y-m-d',strtotime($_POST['s_date']));
        $e_date = date('Y-m-d',strtotime($_POST['e_date']));
        $aaa = "date between '".$s_date."' and '".$e_date."'";
        $bbb = "converted_date between '".$s_date."' and '".$e_date."'";
     }
     else
     {
        $aaa = "date like '%%'";
        $bbb = "converted_date like '%%'";
     }
	 
	  //** query for New Lead Reported and conversion rate by Category/Project starts here
	$rpt_cat = '[["Category","lead_number"]';
	$cnvt_cat = '[["Category","lead_number"]';
	$qry_rpt_cat = "select distinct product_s from lead_info where $aaa and product_s<>'' and company='".$_SESSION['company']."'";
	$rs_rpt_cat = mysql_query($qry_rpt_cat, $db) or die (mysql_error($db));
	
	while ($row_rpt_cat = mysql_fetch_array($rs_rpt_cat))
	{
	  $qryrptc="select * from lead_info where $aaa and product_s='".$row_rpt_cat['product_s']."' and company='".$_SESSION['company']."'";
      $rstrptc = mysql_query($qryrptc, $db) or die (mysql_error($db));
      $rowrptc = mysql_num_rows($rstrptc);
	  $rpt_cat .= ',["'.$row_rpt_cat['product_s'].'",'.$rowrptc.']';
	  
	  
	  $qrycnvtc="select * from lead_info where $bbb and product_s='".$row_rpt_cat['product_s']."' and status='Converted' and company='".$_SESSION['company']."'";
      $rstcnvtc = mysql_query($qrycnvtc, $db) or die (mysql_error($db));
      $rowcnvtc = mysql_num_rows($rstcnvtc);
	  
	  if($rowrptc != 0)
		{
		$rowcnvtc = round($rowcnvtc*100/$rowrptc,2);
		}
		else
		{
		$rowcnvtc = 0;	
		}
	  
	  $cnvt_cat .= ',["'.$row_rpt_cat['product_s'].'",'.$rowcnvtc.']';
	  
	}
	$rpt_cat .= ']';
	$cnvt_cat .= ']';
		
		
		//** query for New Lead Reported and conversion rate by category/project ends here
		
        
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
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
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Marketing & Sales</a></li>
                <li><a href="ana_rpts.php">Analytical Reports</a></li>
                <li class="active"><a href="report_category.php?p=1">Stats by Category/Project</a></li>
            </ol>
        </section>
       

 
<section class="content-header">
		<div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">Stats by Category/Project</h1>
		 </div>
		 <div class="col-md-7 col-sm-7 col-xs-7">
			<form class="mart15" method="post" action="report_select.php" style="float:right;">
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
                        <form class="mart15" method="post" action="report_category.php?p=1">
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select From Date">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" name="e_date" id="e_date" class="form-control" value=<?php echo date("d-m-Y"); ?> placeholder="Select To Date">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                            
                        </form>
                        
                    </div>
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Stats by Category/Project
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body" style="display: inline-block;">
                               
                                <div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left;">
    <div id="new_cat" style="height: 400px; width:178%;float:left;"></div>
	<table align="right" style="font-size:10px; text-align:center;">
	<tr><td>Ex: 15(22%) - </td><td> No. of leads reported(% share by Category/Project of leads ) </td></tr>
	</table>
</div>
	
<div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left;">
    <div id="con_cat" style="height: 400px; width:98%;float:left;"></div>
	<table align="right" style="font-size:10px; text-align:center;">
	<tr><td>Ex: 50(33%) - </td><td> % Conversion(% share by Category/Project of leads) </td></tr>
	</table>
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
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
    
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
	<!-- java script starts for New Leads Reported by Category/Project -->
	
	    <script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		  var data = google.visualization.arrayToDataTable(
		  <?php echo $rpt_cat; ?>
          );

        var options = {
          title: 'Leads Reported by Category/Project',
          is3D: true,
        };

        var chart = new google.visualization.PieChart(document.getElementById('new_cat'));
        chart.draw(data, options);
      }
    </script>
	<!-- java script ends for New Leads Reported by Category/Project -->
	
	<!-- java script starts for conversion rate by Category/Project -->
	<script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		var data = google.visualization.arrayToDataTable(
		<?php echo $cnvt_cat; ?>
		);

        var options = {
          title: 'Conversion Rate by Category/Project',
          is3D: true,
        };

        var chart = new google.visualization.PieChart(document.getElementById('con_cat'));
        chart.draw(data, options);
      }
    </script>
	<!-- java script ends for conversion rate by Category/Project -->    
    <script type="text/javascript">
        window.onload = function ()
        {
            // The plain javascript api is very similar to the jquery version with some exceptions.
            // There is no chaining like in the jquery api. So when you create a instance it
            // will return all methods and properties.
            //
            var $scrollbar = document.getElementById("scrollbar1")
                    , scrollbar = tinyscrollbar($scrollbar)
                    ;

            // You can now call methods liks scrollbar.update() or scrollbar.contentPosition

            // Here is a example how you can bind the move event to the scrollbar container.
            //
            $scrollbar.addEventListener("move", function ()
            {
                console.log(scrollbar.contentPosition);
            }, false);
        }
    </script>
    <?php
} //end of check login if condition
?>