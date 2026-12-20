<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
     
     
        $qrytrans="SELECT count(*) As 'num_of_employees'  FROM `employee` WHERE `company` ='".$_SESSION['company']."' AND p_type<>'Contract' AND (p_type != 'Resigned' AND p_type != 'Terminated' AND p_type != '')";
        $rstrans   = mysql_query($qrytrans, $db) or die (mysql_error($db));
        $row1 = mysql_fetch_assoc($rstrans);
        $permanenteez=$row1['num_of_employees'];
        
        $qrytrans1="SELECT count(*) As 'num_of_employees'  FROM `employee` WHERE `company` ='".$_SESSION['company']."' AND p_type='Contract'";
        $rstrans1  = mysql_query($qrytrans1, $db) or die (mysql_error($db));
        $row2 = mysql_fetch_assoc($rstrans1);
        $contractieez=$row2['num_of_employees'];        
        
     	$dateToday = date('Y-m-d');
        #... 1 - Today All Leaves Count 
		$qrytrans  = "select * from `leave` where company_id='".$_SESSION['company_id']."' AND s_date='".$dateToday."'";
		$qryRes1   = $conn->query($qrytrans);
		$total_lvs = $qryRes1->num_rows;
     
     	#... 1 - Today All Claims Count 
		$qrytrans  = "select * from `claim_trans` where company='".$_SESSION['company']."' AND date='".$dateToday."'";
		$qryRes2   = $conn->query($qrytrans);
		$total_clm = $qryRes2->num_rows;
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Human Resource</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Dashboard</h1>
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
                     <?php echo $permanenteez; ?> <!--- Total number of leads count -->
                  </div>
                  <div class="desc">
                     Total No of Employee
                  </div>
                </div>
				
				<?php if(has_permissions('hr_1')){?>
                <a class="more" href="emp_list.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
				<?php } ?>
              </div>
            </div>
          
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-comment"></i>
                </div>
                <div class="details">
                  <div class="number">
                    <?php echo $contractieez; ?> <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                      Employees on Contract
                  </div>
                </div>
				<?php if(has_permissions('hr_2')){?>
                <a class="more" href="contract_detail.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
				<?php } ?>
              </div>
            </div>   
          
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-thumbs-up"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $total_lvs; ?> <!--- New leads count -->
                  </div>
                  <div class="desc">
                      Employees on Leave Today
                  </div>
                </div>
				
				  <?php if(has_permissions('hr_7')){?>
                <a class="more" href="request.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
				  <?php } ?>
              </div>
            </div>
          
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $total_clm; ?> <!-- converted leads count -->
                  </div>
                  <div class="desc">
                      Total Claim Applied
                  </div>
                </div>
				
					  <?php if(has_permissions('hr_11')){?>
                <a class="more" href="view_claim.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
					  <?php } ?> 
              </div>
            </div>
      </div>   
      <!-- Starts Employees Today on Leave   -->
      <div class="row">
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Employees Today on Leave</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                  
                  <!-- PHP Code to be written here to show Employees on Leave  -->
                <?php
                //$qrytrans="select a.user_id,a.type, a.reason, a.manager, a.s_date, a.e_date, a.status from `request_leave` a LEFT JOIN `employee` b ON a.company_id = b.sno AND a.user_id = b.eid AND a.company_id ='".$_SESSION['company_id']."'";
				
                $qry_leave = "select a.user_id,a.type, a.reason, a.manager, a.s_date, a.e_date, a.status, b.name  from `request_leave` a LEFT JOIN `employee` b ON a.user_id = b.eid WHERE CURDATE() BETWEEN date(a.s_date) AND date(a.e_date) and a.company_id='".$_SESSION['company_id']."' order by a.id desc limit 5";
                $rs_leave  = mysql_query($qry_leave);
     			$no_leave = mysql_num_rows($rs_leave);
     			if($no_leave > 0){
                	while($rleave=mysql_fetch_assoc($rs_leave))
                        {
                            echo "<li title='Reason - ".$rleave['reason']."'>";
                            echo '<span class="handle ui-sortable-handle">';
                            echo '<i class="fa fa-ellipsis-v"></i>';
                            echo '<i class="fa fa-ellipsis-v"></i>';
                            echo '</span>';
                            echo "<a href='request.php?p=1' style='text-decoration:none;' ><b>UserId-</b>".$rleave['user_id'].", <b>Name-</b> ".ucfirst($rleave['name'])."(~".$rleave['reason']."), <b>Type-</b> ".$rleave['type']."  </b><small class='label label-danger'><i class='fa fa-status'></i>".$rleave['status']."</small></a>";
                        }
                }else{
                	 echo "<li title='Reason - ".$rleave['reason']."'>";
                            echo '<span class="handle ui-sortable-handle">';
                            echo '<i class="fa fa-ellipsis-v"></i> <h4 class="text text-danger">No leave today</h4>';
                            echo '</span>';
                }
                
                ?>    
                  
                </ul>
                  </div>
               <div class="box-footer clearfix no-border">
			    <?php if(has_permissions('hr_7')){?>
                  <a href="request.php" class="btn btn-default pull-right"><i class="fa fa-eye"></i> View leave Details</a>
				<?php } ?>
                </div>
              
              </div>
            
            
            </div>
      <!-------- End Employees Today on Leave   --->
      
       <!--------Start  Latest Issued Asset  --->
      <div class="col-md-6">
              <div class="box box-success no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Latest Issued Asset</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                    
                <?php
				
                $qry_asse="select * from assets where assets_status ='Issued'  and company_id='".$_SESSION['company_id']."' order by sno desc limit 5";
                $rs_asse=mysql_query($qry_asse);
                while($row_asse=mysql_fetch_assoc($rs_asse))
                {
                    $returnBtn   = "<a href='assets.php?p=1&r=".$row_asse['sno']."' class='text-red' title='Return'>Return</a>";
                echo "<li>";
				echo '<span class="handle ui-sortable-handle">';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '</span>';
				echo "<b>Emp ID.</b>".$row_asse['empid'].", <b>Name-</b>".$row_asse['name']." <b>Issue Date.</b>".$row_asse['issue_date']."<small class='label label-info pull-right'><strong>".$returnBtn."</strong></small></li>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
				 <?php if(has_permissions('hr_10')){?>
                  <a href="assets.php?p=1" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Go to Asset Details</a>
				 <?php } ?> 
                </div>
              </div>
            </div>
          </div>
		   <!--------Start  Latest Issued Asset  --->
      
      
          
          </div>
    
          
          <!------    Top Div---->            
          </div>      
         
   
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
<script src="https://www.amcharts.com/lib/3/pie.js"></script>
<script src="https://www.amcharts.com/lib/3/themes/light.js"></script>
<script type="text/javascript" src="libs/jquery.slimscroll.min.js"></script>
<script type="text/javascript">

		  var rpt_web=<?php echo $web ?>+0;
		  var rpt_tv=<?php echo $tv ?>+0;
		  var rpt_ref=<?php echo $ref ?>+0;
		  var rpt_cold=<?php echo $call ?>+0;
		  var rpt_chat=<?php echo $chat ?>+0;
		  var rpt_print=<?php echo $print ?>+0;
		  var rpt_mob=<?php echo $mobile ?>+0;
		  var rpt_mass=<?php echo $mail ?>+0;
		  var rpt_oth=<?php echo $other ?>+0;
		  
var chart = AmCharts.makeChart("chartdiv", {
    "type": "pie",
    "theme": "light",
    "innerRadius": "40%",
    "gradientRatio": [-0.4, -0.4, -0.4, -0.4, -0.4, -0.4, 0, 0.1, 0.2, 0.1, 0, -0.2, -0.5],
    "dataProvider": [ {
    "country": "Web Search",
    "litres": rpt_web
  }, {
    "country": "Other Source",
    "litres": rpt_oth
  }, {
    "country": "Referal",
    "litres": rpt_ref
  }, {
    "country": "Print Media",
    "litres": rpt_print
  }, {
    "country": "Mass Calling",
    "litres": rpt_mass
  }, {
    "country": "Mobile Messaging",
    "litres": rpt_mob
  }, {
    "country": "Cold Calling",
    "litres": rpt_cold
  }, {
    "country": "TV Media",
    "litres": rpt_tv
  }, {
    "country": "Chat",
    "litres": rpt_chat
  } ],
  "balloonText": "[[value]]",
    "valueField": "litres",
    "titleField": "country",
    "balloon": {
        "drop": true,
        "adjustBorderColor": false,
        "color": "#FFFFFF",
        "fontSize": 16
    },
    "export": {
        "enabled": true
    }
});
</script>
<?php
}

	 ?>