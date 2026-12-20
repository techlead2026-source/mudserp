<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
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
//    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Stats by Source Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

 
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
				<li><a href="index.php">Marketing & Sales</a></li>
                <li><a href="ana_rpts.php"></i>Analytical Reports</a></li>
                <li class="active"><a href="report_source.php?p=1">Stats by Source</a></li>
            </ol>
        </section>
       <?php 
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
	 
	 //** query for New Leads Reported by Lead Source starts here
		/*
		$qry_rpt_web = "select * from lead_info where $aaa and source='Web Search' and company='".$_SESSION['company']."'";
		$rs_rpt_web = mysql_query($qry_rpt_web,$db) or die(mysql_error($db));
		$num_rpt_web = mysql_num_rows($rs_rpt_web);
		
		$qry_rpt_tv = "select * from lead_info where $aaa and source='TV Media' and company='".$_SESSION['company']."'";
		$rs_rpt_tv = mysql_query($qry_rpt_tv,$db) or die(mysql_error($db));
		$num_rpt_tv = mysql_num_rows($rs_rpt_tv);
		
		$qry_rpt_ref = "select * from lead_info where $aaa and source='Referral' and company='".$_SESSION['company']."'";
		$rs_rpt_ref = mysql_query($qry_rpt_ref,$db) or die(mysql_error($db));
		$num_rpt_ref = mysql_num_rows($rs_rpt_ref);
		
		$qry_rpt_cold = "select * from lead_info where $aaa and source='Cold Calling' and company='".$_SESSION['company']."'";
		$rs_rpt_cold = mysql_query($qry_rpt_cold,$db) or die(mysql_error($db));
		$num_rpt_cold = mysql_num_rows($rs_rpt_cold);
		
		$qry_rpt_chat = "select * from lead_info where $aaa and source='Chat' and company='".$_SESSION['company']."'";
		$rs_rpt_chat = mysql_query($qry_rpt_chat,$db) or die(mysql_error($db));
		$num_rpt_chat = mysql_num_rows($rs_rpt_chat);
		
		$qry_rpt_print = "select * from lead_info where $aaa and source='Print Media' and company='".$_SESSION['company']."'";
		$rs_rpt_print = mysql_query($qry_rpt_print,$db) or die(mysql_error($db));
		$num_rpt_print = mysql_num_rows($rs_rpt_print);
		
		$qry_rpt_mob = "select * from lead_info where $aaa and source='Mobile Messaging' and company='".$_SESSION['company']."'";
		$rs_rpt_mob = mysql_query($qry_rpt_mob,$db) or die(mysql_error($db));
		$num_rpt_mob = mysql_num_rows($rs_rpt_mob);
		
		$qry_rpt_mass = "select * from lead_info where $aaa and source='Mass Mailing' and company='".$_SESSION['company']."'";
		$rs_rpt_mass = mysql_query($qry_rpt_mass,$db) or die(mysql_error($db));
		$num_rpt_mass = mysql_num_rows($rs_rpt_mass);
		
		$qry_rpt_oth = "select * from lead_info where $aaa and source='Other Source' and company='".$_SESSION['company']."'";
		$rs_rpt_oth = mysql_query($qry_rpt_oth,$db) or die(mysql_error($db));
		$num_rpt_oth = mysql_num_rows($rs_rpt_oth);
		//** query for New Leads Reported by Lead Source End here
		
		//** query for Conversion Rate by Lead Source starts here
		$qry_cnvt_web = "select * from lead_info where $aaa and source='Web Search' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_web = mysql_query($qry_cnvt_web,$db) or die(mysql_error($db));
		$num_cnvt_web = mysql_num_rows($rs_cnvt_web);
		if($num_rpt_web != 0)
		{
		$rate_cnvt_web = round($num_cnvt_web*100/$num_rpt_web,2);
		}
		else
		{
		$rate_cnvt_web = 0;	
		}
		
		$qry_cnvt_tv = "select * from lead_info where $aaa and source='TV Media' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_tv = mysql_query($qry_cnvt_tv,$db) or die(mysql_error($db));
		$num_cnvt_tv = mysql_num_rows($rs_cnvt_tv);
		if($num_rpt_tv != 0)
		{
		$rate_cnvt_tv = round($num_cnvt_tv*100/$num_rpt_tv,2);
		}
		else
		{
		$rate_cnvt_tv = 0;	
		}
		
		$qry_cnvt_ref = "select * from lead_info where $aaa and source='Referral' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_ref = mysql_query($qry_cnvt_ref,$db) or die(mysql_error($db));
		$num_cnvt_ref = mysql_num_rows($rs_cnvt_ref);
		if($num_rpt_ref != 0)
		{
		$rate_cnvt_ref = round($num_cnvt_ref*100/$num_rpt_ref,2);
		}
		else
		{
		$rate_cnvt_ref = 0;	
		}
		
		$qry_cnvt_cold = "select * from lead_info where $aaa and source='Cold Calling' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_cold = mysql_query($qry_cnvt_cold,$db) or die(mysql_error($db));
		$num_cnvt_cold = mysql_num_rows($rs_cnvt_cold);
		if($num_rpt_cold != 0)
		{
		$rate_cnvt_cold = round($num_cnvt_cold*100/$num_rpt_cold,2);
		}
		else
		{
		$rate_cnvt_cold = 0;	
		}
		
		$qry_cnvt_chat = "select * from lead_info where $aaa and source='Chat' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_chat = mysql_query($qry_cnvt_chat,$db) or die(mysql_error($db));
		$num_cnvt_chat = mysql_num_rows($rs_cnvt_chat);
		if($num_rpt_chat != 0)
		{
		$rate_cnvt_chat = round($num_cnvt_chat*100/$num_rpt_chat,2);
		}
		else
		{
		$rate_cnvt_chat = 0;	
		}
		
		$qry_cnvt_print = "select * from lead_info where $aaa and source='Print Media' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_print = mysql_query($qry_cnvt_print,$db) or die(mysql_error($db));
		$num_cnvt_print = mysql_num_rows($rs_cnvt_print);
		if($num_rpt_print != 0)
		{
		$rate_cnvt_print = round($num_cnvt_print*100/$num_rpt_print,2);
		}
		else
		{
		$rate_cnvt_print = 0;	
		}
		
		$qry_cnvt_mob = "select * from lead_info where $aaa and source='Mobile Messaging' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_mob = mysql_query($qry_cnvt_mob,$db) or die(mysql_error($db));
		$num_cnvt_mob = mysql_num_rows($rs_cnvt_mob);
		if($num_rpt_mob != 0)
		{
		$rate_cnvt_mob = round($num_cnvt_mob*100/$num_rpt_mob,2);
		}
		else
		{
		$rate_cnvt_mob = 0;	
		}
		
		$qry_cnvt_mass = "select * from lead_info where $aaa and source='Mass Mailing' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_mass = mysql_query($qry_cnvt_mass,$db) or die(mysql_error($db));
		$num_cnvt_mass = mysql_num_rows($rs_cnvt_mass);
		if($num_rpt_mass != 0)
		{
		$rate_cnvt_mass = round($num_cnvt_mass*100/$num_rpt_mass,2);
		}
		else
		{
		$rate_cnvt_mass = 0;	
		}
		
		$qry_cnvt_oth = "select * from lead_info where $aaa and source='Other Source' and status='Converted' and company='".$_SESSION['company']."'";
		$rs_cnvt_oth = mysql_query($qry_cnvt_oth,$db) or die(mysql_error($db));
		$num_cnvt_oth = mysql_num_rows($rs_cnvt_oth);
		if($num_rpt_oth != 0)
		{
		$rate_cnvt_oth = round($num_cnvt_oth*100/$num_rpt_oth,2);
		}
		else
		{
		$rate_cnvt_oth = 0;	
		}
		*/
		//** query for Conversion Rate by Lead Source ends here
		
		//** query for New Lead Reported and conversion rate by source of leads here
	$rpt_source = '[["Source","lead_number"]';
	$cnvt_source = '[["Source","lead_number"]';
	$qry_rpt_source = "select distinct source from lead_info where $aaa and source<>'' and company='".$_SESSION['company']."'";
	$rs_rpt_source = mysql_query($qry_rpt_source, $db) or die (mysql_error($db));
	
	while ($row_rpt_source = mysql_fetch_array($rs_rpt_source))
	{
	  $qryweb="select * from lead_info where $aaa and source='".$row_rpt_source['source']."' and company='".$_SESSION['company']."'";
      $rstweb = mysql_query($qryweb, $db) or die (mysql_error($db));
      $rowweb = mysql_num_rows($rstweb);
	  $rpt_source .= ',["'.$row_rpt_source['source'].'",'.$rowweb.']';
	  
	  
	  $qrycnvt="select * from lead_info where $bbb and source='".$row_rpt_source['source']."' and status='Converted' and company='".$_SESSION['company']."'";
      $rstcnvt = mysql_query($qrycnvt, $db) or die (mysql_error($db));
      $rowcnvt = mysql_num_rows($rstcnvt);
	  
	  if($rowweb != 0)
		{
		$rowcnvt = round($rowcnvt*100/$rowweb,2);
		}
		else
		{
		$rowcnvt = 0;	
		}
	  
	  $cnvt_source .= ',["'.$row_rpt_source['source'].'",'.$rowcnvt.']';
	  
	}
	$rpt_source .= ']';
	$cnvt_source .= ']';
		
	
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
            <h1 style="float:left;">Stats by Source</h1>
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
                        <form class="mart15" method="post" action="report_source.php?p=1">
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
                                    <i class="fa fa-cogs"></i>Stats by Source
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body" style="display: inline-block;">
                               
                                <div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left; ">
    <div id="new_source" style="height: 400px; width:198%;float:left;"></div>
	<table align="right" style="font-size:10px; text-align:center;">
	<tr><td>Ex: 15(22%) - </td><td> No. of leads reported(% share by Source of leads) </td></tr>
	</table>
</div>
	
<div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left;">
    <div id="con_source" style="height: 400px; width:98%;float:left;"></div>
	<table align="right" style="font-size:10px; text-align:center;">
	<tr><td>Ex: 50(33%) - </td><td> % Conversion(% share by Source of leads) </td></tr>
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
	<!-- java script starts for New Leads Reported by Demography -->
	
	    <script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		  var data = google.visualization.arrayToDataTable(
		  <?php echo $rpt_source; ?>
          );

        var options = {
          title: 'Leads Reported by Lead Source',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('new_source'));
        chart.draw(data, options);
      }
    </script>
	<!-- java script ends for New Leads Reported by Demography -->
	
	<!-- java script starts for conversion rate by Demography -->
	<script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		var data = google.visualization.arrayToDataTable(
		<?php echo $cnvt_source; ?>
		);

        var options = {
          title: 'Conversion Rate by Lead Source',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('con_source'));
        chart.draw(data, options);
      }
    </script>
	<!-- java script ends for conversion rate by lead source -->
	

    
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