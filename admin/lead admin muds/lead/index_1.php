<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Dashboard', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         $qry_total="select * from lead_info where company='".$_SESSION['company']."'";
         $rs_total=mysql_query($qry_total);
         $total=mysql_num_rows($rs_total);
         
         $qry_new="select * from lead_info where status='New Lead' and company='".$_SESSION['company']."'";
         $rs_new=mysql_query($qry_new);
         $new=mysql_num_rows($rs_new);
         
         $qry_converted="select * from lead_info where status='Converted' and company='".$_SESSION['company']."'";
         $rs_converted=mysql_query($qry_converted);
         $converted=mysql_num_rows($rs_converted);
         
         $qry_not_int="select * from lead_info where status='Not interested' and company='".$_SESSION['company']."'";
         $rs_not_int=mysql_query($qry_not_int);
         $not_int=mysql_num_rows($rs_not_int);
         
         $qry_quo_snt="select * from lead_info where status='Quotation Sent' and company='".$_SESSION['company']."'";
         $rs_quo_snt=mysql_query($qry_quo_snt);
         $quo_snt=mysql_num_rows($rs_quo_snt);
         
         $today=date('Y-m-d');
         $qry_followup="select * from lead_info where next_call='".$today."' and company='".$_SESSION['company']."'";
         $rs_followup=mysql_query($qry_followup);
         $followup=mysql_num_rows($rs_followup);
         
         //** start query for no of leads in different status
	$rpt_status = '[["Status","No. of leads"]';
	$qry_rpt_status = "select distinct status from lead_info where status<>'' and company='".$_SESSION['company']."'";
	$rs_rpt_status = mysql_query($qry_rpt_status, $db) or die (mysql_error($db));
	
	while ($row_rpt_status = mysql_fetch_array($rs_rpt_status))
	{
	  $qryweb="select * from lead_info where status='".$row_rpt_status['status']."' and company='".$_SESSION['company']."'";
      $rstweb = mysql_query($qryweb, $db) or die (mysql_error($db));
      $rowweb = mysql_num_rows($rstweb);
	  $rpt_status .= ',["'.$row_rpt_status['status'].'",'.$rowweb.']';
	  
  
	}
	$rpt_status .= ']';
	//** stop query for no of leads in different status
		
	//** start query for Time taken by new leads to get converted
	$time_taken = '[["No. of days","No. of leads"]';
	$qry_days = "select distinct datediff(last_update,date) as days from lead_info where status='Converted' and company='".$_SESSION['company']."'";
	$rs_days = mysql_query($qry_days, $db) or die (mysql_error($db));
	
	while ($row_days = mysql_fetch_array($rs_days))
	{
	  $qry_leads="select * from lead_info where status='Converted' and datediff(last_update,date)='".$row_days['days']."' and company='".$_SESSION['company']."'";
      $rs_leads = mysql_query($qry_leads, $db) or die (mysql_error($db));
      $leads_no = mysql_num_rows($rs_leads);
	  $time_taken .= ',["'.$row_days['days'].'",'.$leads_no.']';
	  
  
	}
	$time_taken .= ']';
	//** stop query for Time taken by new leads to get converted
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 681px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Marketing & Sales</a></li>
		  </ol>
        </section>
        <section class="content-header">
          <h1>Dashbord</h1>
        </section>
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-cube"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $total; ?> <!--- Total number of leads count -->
                  </div>
                  <div class="desc">
                     Total Leads
                  </div>
                </div>
                <a class="more" href="lead.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-comment"></i>
                </div>
                <div class="details">
                  <div class="number">
                    <?php echo $followup; ?> <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                     Total Follow Up Lead
                  </div>
                </div>
                <a class="more" href="report_followup.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-thumbs-up"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $new; ?> <!--- New leads count -->
                  </div>
                  <div class="desc">
                     New Lead
                  </div>
                </div>
                <a class="more" href="report_follow.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $converted; ?> <!-- converted leads count -->
                  </div>
                  <div class="desc">
                     Converted Leads
                  </div>
                </div>
                <a class="more" href="report_converted.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recently Added Leads</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                    <?php
                $qry_tkt="select * from lead_info where company='".$_SESSION['company']."' order by sno desc limit 5";
                $rs_tkt=mysql_query($qry_tkt);
                while($row_tkt=mysql_fetch_assoc($rs_tkt))
                {
                echo "<li>";
				echo '<span class="handle ui-sortable-handle">';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '</span>';
				echo "<a href='lead.php?p=1' style='text-decoration:none;'><b>Tracking Id-</b>".$row_tkt['sno'].", <b>Company-</b> ".$row_tkt['lead_company'].", <b>Contact Person-</b> ".$row_tkt['person_name']." </b><small class='label label-danger'><i class='fa fa-status'></i>".$row_tkt['status']."</small></a>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a href="lead.php" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Add New Lead</a>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="box box-success no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recent Quotation</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                    
                <?php
                $qry_news="select * from lead_quotepro where company='".$_SESSION['company']."' order by sno desc limit 5";
                $rs_news=mysql_query($qry_news);
                while($row_news=mysql_fetch_assoc($rs_news))
                {
                echo "<li>";
				echo '<span class="handle ui-sortable-handle">';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '</span>';
				echo "<a href='quotation_list.php?p=1' style='text-decoration:none;'><b>Quotation No.</b>".$row_news['q_no'].", <b>Quotation for-</b>".$row_news['category']."<small class='label label-danger pull-right'><i class='fa fa-edit'></i>".$row_news['q_adder']."</small></li> </a>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a href="lead.php?p=1" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Create New Quotation</a>
                </div>
              </div>
            </div>
          </div>
		  
		   <!-- column chart -->
		<div class="row"> 
		<div class="col-md-6">
		<div class="box box-warning no-border-radius">
		 <div id="chart_column" style="width: 100%; height: 400px;"></div>
		  </div>
		</div>
		
		  <!-- /colummn chart -->
		  <!-- area chart -->
		  
		<div class="col-md-6">
		<div class="box box-warning no-border-radius">
		 <div id="donutchart" style="width: 100%; height: 400px;"></div>
		  </div>
		</div>
		</div>
		  <!-- /area chart -->
		 
		  
		
		  
        <!-- Important Note about page -->
        <!--
		<div class="row">
		<div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">Welcome to Leadofy !!!</h3>
		</div>
		<div class="box-body" >
		1.	Leadofy dashboard facilitates overview of recent added leads & quotations followed by lead statistics.
		<br>2.	Start leadofy followed by completing settings given on the right top.
		
		</div>
		</div>
		</div>
		</div>
		-->
		<!-- /Important Note about page -->

<!-- Model for profile update notification -->
<div class="modal fade" style="padding-top:200px;" id="profile_alert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog modal-md" role="document">
<div class="modal-content">
<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel">Hey, Your profile is not updated, please update it.</h4>
</div>

</div>
</div>
</div>
<!-- /Model for profile update notification -->

<!-- Model for quotation update notification -->
<div class="modal fade" style="padding-top:200px;" id="quote_alert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog modal-md" role="document">
<div class="modal-content">
<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel">Hey, Your settings are not updated, please update it.</h4>
</div>

</div>
</div>
</div>
<!-- /Model for quotation update notification -->

<!-- Model for category update notification -->
<div class="modal fade" style="padding-top:200px;" id="category_alert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog modal-md" role="document">
<div class="modal-content">
<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel">Hey, You didn't add Categories, please add Categories.</h4>
</div>

</div>
</div>
</div>
<!-- /Model for category update notification -->

<!-- Model for product update notification -->
<div class="modal fade" style="padding-top:200px;" id="product_alert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog modal-md" role="document">
<div class="modal-content">
<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel">Hey, You didn't add Products/Services, please add Products/Services.</h4>
</div>

</div>
</div>
</div>
<!-- /Model for product update notification -->
<?php 
/***********************************
*Start coding for alert pop-up
************************************/
$qry_profile="SELECT * FROM user WHERE (designation='' or dob='' or email='' or mobile='' or inv_cnt='' or inv_mail='' or tin_no='' or tax_no='' or pan_no='' or cst='' or type='' or address='') and company_id='".$_SESSION['company_id']."' and userid='".$_SESSION['user_id']."'";
//echo $qry_profile;
$rs_profile=mysql_query($qry_profile);
if($num=mysql_num_rows($rs_profile))
{
//echo $num;
$n=1;
}
else{
$qry_quotation="select * from user where level='admin' and quo_note='' and company_id='".$_SESSION['company_id']."'";
$rs_quotation=mysql_query($qry_quotation);
if($num=mysql_num_rows($rs_quotation))
{
$n=2;
}
else{
$qry_category="select * from pr_category where company_id='".$_SESSION['company_id']."' and name<>'Test Category'";
$rs_category=mysql_query($qry_category);
if(!$num=mysql_num_rows($rs_category))
{
$n=3;
}
else{
$qry_product="select * from products where company_id='".$_SESSION['company_id']."' and product<>'Test Product'";
$rs_product=mysql_query($qry_product);
$num_product=mysql_num_rows($rs_product);

echo $qry_service="select * from services where company_id='".$_SESSION['company_id']."' and service<>'Test Service'";
$rs_service=mysql_query($qry_service);
$num_service=mysql_num_rows($rs_service);
$num=$num_product+$num_service;
if($num<=0)
{
$n=4;
}
}
}
}




switch($n){
case 1:
 {
	echo "<a style='display:none;' id='conditions' data-toggle='modal' data-keyboard='false' data-target='#profile_alert'></a>";
 }
 break;
case 2:
 {
	echo "<a style='display:none;' id='conditions' data-toggle='modal' data-keyboard='false' data-target='#quote_alert'></a>";
 }
 break;
case 3:
 {
	echo "<a style='display:none;' id='conditions' data-toggle='modal' data-keyboard='false' data-target='#category_alert'></a>";
 }
 break;
case 4:
 {
	echo "<a style='display:none;' id='conditions' data-toggle='modal' data-keyboard='false' data-target='#product_alert'></a>";
 }
 break; 
}

/***********************************
*Stop coding for alert pop-up
************************************/
?>	 
		</div>
      </div>
<!-- End : Your page Content -->
<?php include_once("footer.php"); ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
google.charts.load('current', {packages: ['corechart', 'bar']});
google.charts.setOnLoadCallback(drawColColors);

function drawColColors() {
      var data = google.visualization.arrayToDataTable(
	  <?php echo $time_taken; ?>
	  );

      var options = {
        title: 'Time taken by new leads to get converted',
        colors: ['#9575cd', '#33ac71'],
        hAxis: {
          title: 'No. of Day',
          viewWindow: {
            min: [7, 30, 0],
            max: [17, 30, 0]
          }
        },
        vAxis: {
          title: 'No. of leads'
        }
      };

      var chart = new google.visualization.ColumnChart(document.getElementById('chart_column'));
      chart.draw(data, options);
    }
    </script>
	<script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
		<?php echo $rpt_status; ?>
		);

        var options = {
          title: 'Status wise lead ratio',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
        chart.draw(data, options);
      }
    </script>
<script>document.getElementById('conditions').click();</script>
<?php
}
?>