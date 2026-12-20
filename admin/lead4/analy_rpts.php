<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
// BEGIN select list code of reports
  $qry_report="select report_name,page_name from report_select";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
	 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
// END select list code of reports
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Analytical Business Reports Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	// BEGIN select list code of reports
	 /* $qry_report="select report_name,page_name from report_select";
      $rs_report = mysql_query($qry_report) or die (mysql_error($db));
      $select_report='<option value="">Select Report Type</option>';
	   while($row_report = mysql_fetch_assoc($rs_report))
       {
	     $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
	   }*/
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
                <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="lead.php">Manage All Leads</a></li>
                <li><a href="analy_rpts.php"></i>Analytical Reports</a></li>
                <li class="active"><a href="analy_rpts.php">Analytical Business Reports</a></li>
            </ol>
        </section>
         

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
            <h1 style="float:left;">Analytical Business Reports</h1>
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

		
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    
                    
                    <div class="col-md-12 col-sm-12 col-xs-12"> 
                        <h1 style="font-size: 47px !important;" class="alert alert-info" role="alert">Sorry!! Plz buy license for this service.</h1>
                          </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Analytical Business Reports
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body" style="display: inline-block;">
                               
                                <div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left;">
    <div id="new_sale" style="height: 400px; width:198%;float:left;"></div>
	<table align="right" style="font-size:10px; text-align:center;">
	<tr><td>Ex: 15(22%) - </td><td> No. of leads reported(% share by Sales Person of leads ) </td></tr>
	</table>
</div>
	
<div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left;">
    <div id="con_sale" style="height: 400px; width:98%;float:left;"></div>
	<table align="right" style="font-size:10px; text-align:center;">
	<tr><td>Ex: 50(33%) - </td><td> % Conversion(% share by Sales Person of leads) </td></tr>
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
	<!-- java script starts for New Leads Reported by Sales Person -->
	
	    <script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		  var data = google.visualization.arrayToDataTable(
		  [["Name","lead_number"],["Demo",48],["Ankita Singh",3],["Minakshi",1],["Missed Call",5],["API Integration",1],["8882220105",1],["testing",10],["vk001114",1],["kri0001",2],["taxsmooth",7],["Web Search",15],["KRishna Singh",2],["vivek Singh",1],["dist1",1]]          );

        var options = {
          title: 'Leads Reported by Sales Person',
          //pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('new_sale'));
        chart.draw(data, options);
      }
    </script>
	<!-- java script ends for New Leads Reported by Sales Person -->
	
	<!-- java script starts for conversion rate by Sales Person -->
	<script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		var data = google.visualization.arrayToDataTable(
		[["Name","lead_number"],["Demo",14.58],["Ankita Singh",66.67],["Minakshi",100],["Missed Call",0],["API Integration",0],["8882220105",0],["testing",60],["vk001114",0],["kri0001",0],["taxsmooth",0],["Web Search",0],["KRishna Singh",200],["vivek Singh",100],["dist1",0]]		);

        var options = {
          title: 'Conversion Rate by Sales Person',
          //pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('con_sale'));
        chart.draw(data, options);
      }
    </script>

    <?php
} //end of check login if condition
?>