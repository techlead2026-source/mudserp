<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Analytical Reports/Ticket summary - Priority wise Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 
// BEGIN select list code of reports
  $qry_report="select report_name,page_name from support_report_select";
  $rs_report = mysqli_query($db,$qry_report) or die (mysqli_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysqli_fetch_assoc($rs_report))
   {
	 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
// END select list code of reports
$menu_active="";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar1.php");  /* ---------- */
    //==============================================================// 
//    echo "<pre>";
//    print_r($_SESSION);
//    echo "<pre>";
    $aaa_d='';
     if(isset($_GET['s_date']))
      {
        $s_date = date('Y-m-d',strtotime($_GET['s_date']));
        $e_date = date('Y-m-d',strtotime($_GET['e_date']));
         $aaa_d = "date(date) between '".$s_date."' and '".$e_date."' and ";
      }
   
	 //** start query for no of leads in different status
	$rpt_status = '[["Status","No. of leads"]';
	 $qry_rpt_status = "select * from support_tktdetails where $aaa_d status='Closed' and company_id='".$_SESSION['company_id']."' group by assign_to";
	$rs_rpt_status = mysqli_query($db,$qry_rpt_status) or die (mysqli_error($db));	
	while ($row_rpt_status = mysqli_fetch_array($rs_rpt_status))
	{
            $qryweb="select * from support_tktdetails where $aaa_d assign_to='".$row_rpt_status['assign_to']."' and status='Closed' and company_id='".$_SESSION['company_id']."'";
            $rstweb = mysqli_query($db,$qryweb) or die (mysqli_error($db));
            $rowweb = mysqli_num_rows($rstweb);
            $ass_name = $row_rpt_status['assign_to'];
            if($row_rpt_status['assign_to']==''){
                $ass_name = $row_rpt_status['assign_to'];
            }
            $rpt_status .= ',["'.$ass_name.'",'.$rowweb.']'; 
  	}
	$rpt_status .= ']';
	//** stop query for no of leads in different status	    
	 //** start query for no of leads in different level
	$rpt_status1 = '[["level","No. of leads"]';
	 $qry_rpt_status = "select * from support_tktdetails where $aaa_d company_id='".$_SESSION['company_id']."' group by level";
	$rs_rpt_status = mysqli_query($db,$qry_rpt_status) or die (mysqli_error($db));	
	while ($row_rpt_status = mysqli_fetch_array($rs_rpt_status))
	{
            $qryweb="select * from support_tktdetails where $aaa_d level='".$row_rpt_status['level']."' and company_id='".$_SESSION['company_id']."'";
            $rstweb = mysqli_query($db,$qryweb) or die (mysqli_error($db));
            $rowweb = mysqli_num_rows($rstweb);
            $ass_name = $row_rpt_status['level']; 
            $rpt_status1 .= ',["'.$ass_name.'",'.$rowweb.']'; 
  	}
	$rpt_status1 .= ']';
	//** stop query for no of leads in different status	    
	 //** start query for no of leads in different status
	$rpt_status2 = '[["status","No. of leads"]';
	 $qry_rpt_status = "select * from support_tktdetails where $aaa_d company_id='".$_SESSION['company_id']."' group by status";
	$rs_rpt_status = mysqli_query($db,$qry_rpt_status) or die (mysqli_error($db));	
	while ($row_rpt_status = mysqli_fetch_array($rs_rpt_status))
	{
            $qryweb="select * from support_tktdetails where $aaa_d status='".$row_rpt_status['status']."' and company_id='".$_SESSION['company_id']."'";
            $rstweb = mysqli_query($db,$qryweb) or die (mysqli_error($db));
            $rowweb = mysqli_num_rows($rstweb);
            $ass_name = $row_rpt_status['status']; 
            $rpt_status2 .= ',["'.$ass_name.'",'.$rowweb.']'; 
  	}
	$rpt_status2 .= ']';
	//** stop query for no of leads in different status	    
	 //** start query for no of leads in different esc_lvl
	$rpt_status3 = '[["esc_lvl","No. of leads"]';
	 $qry_rpt_status = "select * from support_tktdetails where $aaa_d company_id='".$_SESSION['company_id']."' group by esc_lvl";
	$rs_rpt_status = mysqli_query($db,$qry_rpt_status) or die (mysqli_error($db));	
	while ($row_rpt_status = mysqli_fetch_array($rs_rpt_status))
	{
            $qryweb="select * from support_tktdetails where $aaa_d esc_lvl='".$row_rpt_status['esc_lvl']."' and company_id='".$_SESSION['company_id']."'";
            $rstweb = mysqli_query($db,$qryweb) or die (mysqli_error($db));
            $rowweb = mysqli_num_rows($rstweb);
            if($row_rpt_status['esc_lvl']=='1') {$ass_name = "Lavel-1"; } 
            elseif($row_rpt_status['esc_lvl']=='2') {$ass_name = "Lavel-2"; } 
            elseif($row_rpt_status['esc_lvl']=='3') {$ass_name = "Lavel-3"; } 
            else {$ass_name = "Lavel-4"; } 
            
            $rpt_status3 .= ',["'.$ass_name.'",'.$rowweb.']'; 
  	}
	$rpt_status3 .= ']';
	//** stop query for no of leads in different status	    
	 //** start query for no of leads in different esc_lvl
	$service_wise = '[["service","No. of leads"]';
	  $qry_rpt_status = "select * from support_tktdetails where $aaa_d company_id='".$_SESSION['company_id']."' group by service";
	$rs_rpt_status = mysqli_query($db,$qry_rpt_status) or die (mysqli_error($db));	
	while ($row_rpt_status = mysqli_fetch_array($rs_rpt_status))
	{
             $qryweb="select * from support_tktdetails where $aaa_d service='".$row_rpt_status['service']."' and company_id='".$_SESSION['company_id']."'";
            $rstweb = mysqli_query($db,$qryweb) or die (mysqli_error($db));
            $rowweb = mysqli_num_rows($rstweb);
            $ass_name = $row_rpt_status['service'];  
            
            $service_wise .= ',["'.$ass_name.'",'.$rowweb.']'; 
  	}
	$service_wise .= ']';
	//** stop query for no of leads in different status	    
	$department_wise = '[["department","No. of leads"]';
	  $qry_rpt_status = "select * from support_tktdetails where $aaa_d company_id='".$_SESSION['company_id']."' group by department";
	$rs_rpt_status = mysqli_query($db,$qry_rpt_status) or die (mysqli_error($db));	
	while ($row_rpt_status = mysqli_fetch_array($rs_rpt_status))
	{
             $qryweb="select * from support_tktdetails where $aaa_d department='".$row_rpt_status['department']."' and company_id='".$_SESSION['company_id']."'";
            $rstweb = mysqli_query($db,$qryweb) or die (mysqli_error($db));
            $rowweb = mysqli_num_rows($rstweb);
            $ass_name = $row_rpt_status['department'];  
            
            $department_wise .= ',["'.$ass_name.'",'.$rowweb.']'; 
  	}
	$department_wise .= ']';
	//** stop query for no of leads in different status	    
	?>
    <!----------------------- Start : Your page Content ----------------------->
 
    <!-- Content Wrapper. Contains page content -->
    <!----- Pagination ---->
<style>
.sm_dev{
	display:none;
}

@media screen and (max-width:700px){
	.sm_dev{
	display:block;
}
.lg_dev{
	display:none;
}
.res_devv{
		  margin-top:-40px;
	  } 

}

</style>

<section class="content-header col-md-12 res_devv">
<div class="row" style="margin-bottom: 12px;">

    <div class="col-md-12">
    <div class="col-md-5 ">
        <h4 class="caption">Help Desk Ticket Analytics</h4>
    </div>
    <div class="col-md-7 text-right">
        <div class="row">
            <div class="col-md-6">

            </div>
            <div class="col-md-6 no-padding-left lg_dev">
                <form method="post" action="report_select.php" >
                    <div class="form-group">
                        <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                        <?php echo $select_report; ?>
                        </select>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    <!--- Pagination #END --->
    
    <div class="col-md-12">
    <section class="search">
     <div class="col-md-2 no-padding-left sm_dev">
	  <form method="post" action="report_select.php" >
            <div class="form-group">
                <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                        <?php echo $select_report; ?>
                        </select>
            </div>
			</form>
        </div>
        <form method="get" action="help_desk_status.php?p=1" name="seach-box" id="search-box">
        <input type="hidden" name="p" value="1">
        <div class="col-md-2 no-padding-left">
            <div class="form-group">
                <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date">
            </div>
        </div>
        <div class="col-md-2 no-padding-left">
            <div class="form-group">
                <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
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
    
    
    </div>
    </section>

        
      
       
        
        

        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    
                    <div class="col-md-6">
                        <!--<div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Ticket Closing Based Team Performance
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body"> -->
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Ticket Closing Based Team Performance </h4>
                                </div>
                                
                            </div>
                            <div class="box-body">
                               <!--========================main Content========================-->
                               <!--<div class="box box-warning no-border-radius">-->
		 <div id="donutchart" style="width: 100%; height: 400px;"></div>
		
		  <!--</div>-->
                               <!--========================main Content========================-->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!---<div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Tickets vs Priority Analysis
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">-->
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Tickets vs Priority Analysis </h4>
                                </div>
                                
                            </div>
                            <div class="box-body">
                               <!--========================main Content========================-->
                                <div id="level_wise" style="width: 100%; height: 400px;"></div>
                               <!--========================main Content========================-->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!--<div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Tickets vs Status Analysis
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">-->
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Tickets vs Status Analysis </h4>
                                </div>
                                
                            </div>
                            <div class="box-body">
                                <!--========================main Content========================-->
                                <div id="status_wise" style="width: 100%; height: 400px;"></div>
                               <!--========================main Content========================-->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!--<div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Tickets vs Escalation Level Analysis
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">-->
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Tickets vs Escalation Level Analysis </h4>
                                </div>
                                
                            </div>
                            <div class="box-body">
                                 <div id="ass_lav_wise" style="width: 100%; height: 400px;"></div>
                                
                               <!--========================main Content========================-->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!--<div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Tickets vs Products/Services Analysis
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">-->
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Tickets vs Products/Services Analysis </h4>
                                </div>
                                
                            </div>
                            <div class="box-body">
                                 <div id="service_wise" style="width: 100%; height: 400px;"></div>
                                 
                               <!--========================main Content========================-->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!--<div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Tickets vs Departments Analysis
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">-->
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Tickets vs Departments Analysis </h4>
                                </div>
                                
                            </div>
                            <div class="box-body">
                                <div id="department_wise" style="width: 100%; height: 400px;"></div>
                               <!--========================main Content========================-->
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
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
		<?php echo $rpt_status; ?>
		);

        var options = {
          title: ' Service Executive vs Closed Ticket Ratio',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
        chart.draw(data, options);
      }
    </script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
		<?php echo $rpt_status1; ?>
		);

        var options = {
          title: 'Priority based Ticket ratio',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('level_wise'));
        chart.draw(data, options);
      }
    </script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
		<?php echo $rpt_status2; ?>
		);

        var options = {
          title: 'Status based Ticket ratio',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('status_wise'));
        chart.draw(data, options);
      }
    </script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
		<?php echo $rpt_status3; ?>
		);

        var options = {
          title: 'Escalation-Level based Ticket ratio',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('ass_lav_wise'));
        chart.draw(data, options);
      }
    </script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
		<?php echo $service_wise; ?>
		);

        var options = {
          title: 'Products /Services based Ticket ratio',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('service_wise'));
        chart.draw(data, options);
      }
    </script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
		<?php echo $department_wise; ?>
		);

        var options = {
          title: 'Department based Ticket ratio',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('department_wise'));
        chart.draw(data, options);
      }
    </script>
    <?php
} //end of check login if condition
?>

<script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>