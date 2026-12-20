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
     
     	
		#... 1 - Employee on Roll / Trainee / Contract
     	$traineez  = $contractieez = $permanenteez = $othereez = 0;
//		$qrytrans  = "select * from employee where company='".$_SESSION['company']."' and p_type='Trainee' or p_type='Permanent' or p_type='Contract' ";  
//     	$rstrans   = mysql_query($qrytrans, $db) or die (mysql_error($db));
//		while($row = mysql_fetch_array($rstrans)){
//        	$ptxt  = $row['p_type'];
//        	$ptxt != 'Trainee' ? ($ptxt != 'Contract' ? ($ptxt != 'Permanent' ? $othereez++ : $permanenteez++ ) : $contractieez++ ) : $traineez++ ;
//        }
        $st_date= Date('Y-m');
        $sDate = $st_date.'-01';
        $eDate= Date('Y-m-d');
        $aaa = "date between '" . $sDate . "' and '" . $eDate . "' and (empid='" . $_SESSION['user_id'] . "') and company_id='" . $_SESSION['company_id'] . "'";
   //                     print'<script>alert ("'.$aaa.'");</script>';
        $qrytrans="select IFNULL(sum(work_hour),0) as Total_att from `attendance` where  $aaa";
    $rstrans   = mysql_query($qrytrans, $db) or die (mysql_error($db));
    while($row = mysql_fetch_array($rstrans)){
       $total_attendance=$row['Total_att']; 
    }
      
        #... 1 - Today All Leaves Count 
    $no_of_days=0;
    $aaa = "((s_date between '" . $sDate . "' and '" . $eDate . "' ) or (s_date between '" . $sDate . "' and '" . $eDate . "' ))and user_id = '".$_SESSION['user_id']."' and company_id='" . $_SESSION['company_id'] . "'";
      $qrytrans1  = "select * from `request_leave` where ".$aaa.""; 
        $rstrans1 = $conn->query($qrytrans1);
         while ($rowtrans = $rstrans1->fetch_assoc())
            {
            $startdate=strtotime($rowtrans['s_date']);
            $enddate=strtotime($rowtrans['e_date']);
            $no_of_days+=($enddate-$startdate)/(60*60*24)+1;
            }
     
     	#... 1 - Today assets Count
         $qrytrans="select * from `assets` where (issue_date between '" . $sDate . "' and '" . $eDate . "' ) and company_id='".$_SESSION['company_id']."' and empid ='".$_SESSION['user_id']."'";
            $result1 = $conn->query($qrytrans);
            $total_assets=  $result1->num_rows; 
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
                     <?php echo $total_attendance; ?> <!--- Total number of leads count -->
                  </div>
                  <div class="desc">
                     Current Month Working Hrs
                  </div>
                </div>
                <a class="more" href="attendance.php?p=1">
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
                    <?php echo $no_of_days; ?> <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                      Current Month Total Leave
                  </div>
                </div>
                <a class="more" href="request.php?p=1">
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
                     <?php echo $total_assets; ?> <!--- New leads count -->
                  </div>
                  <div class="desc">
                      Current Month Issued Assets
                  </div>
                </div>
                <a class="more" href="asset_view.php?p=1">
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
                     <?php echo $total_clm; ?> <!-- converted leads count -->
                  </div>
                  <div class="desc">
                      Current Month Claim Applied
                  </div>
                </div>
                <a class="more" href="view_claim.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
      </div>   <!--  End Content Wrapper. Contains page content -->
     
      <!-- Starts Employees Today on Leave   -->
      <div class="row">
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">My Leave Details</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">

                   
                  
                  <!-- PHP Code to be written here to show Employees on Leave  -->
                <?php
                //$qry_leave="select a.user_id,a.type, a.reason, a.manager, a.s_date, a.e_date, a.status from `request_leave` a LEFT JOIN `employee` b ON a.company_id = b.sno AND a.user_id = b.eid AND a.company_id ='".$_SESSION['company_id']."' AND a.user_id = '".$_SESSION['user_id']."'";
                //$qry_leave = "select a.user_id,a.type, a.reason, a.manager, a.s_date, a.e_date, a.status, b.name  from `request_leave` a LEFT JOIN `employee` b ON a.user_id = b.eid WHERE CURDATE() BETWEEN date(a.s_date) AND date(a.e_date) order by a.id desc limit 5";
                $qry_leave = "SELECT a.*, b.`name` FROM `request_leave` a, `employee` b WHERE a.`user_id` = b.`eid` AND a.`company_id` ='".$_SESSION['company_id']."' AND a.`user_id` = '".$_SESSION['user_id']."' AND a.`s_date` <= CURDATE() AND a.`e_date` >= CURDATE()";
                //echo $qry_leave;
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
                  <a href="request.php" class="btn btn-default pull-right"><i class="fa fa-eye"></i> View leave Details</a>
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
//                select * from `assets` where assets_status ='Issued'  and company_id='".$_SESSION['company_id']."' order by sno limit $s,15
                $qry_asse="select * from assets where assets_status ='Issued'  and company_id='".$_SESSION['company_id']."' AND `empid` = '".$_SESSION['user_id']."' order by sno desc limit 5";
                
                $rs_asse=mysql_query($qry_asse);
                while($row_asse=mysql_fetch_assoc($rs_asse))
                {
                    $returnBtn   = "<a href='assets.php?p=1&r=".$row_asse['sno']."' class='text-red' title='Return'>Return</a>";
                echo "<li>";
				echo '<span class="handle ui-sortable-handle">';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '</span>';
				echo "<b>Emp ID.</b>".$row_asse['empid'].", <b>Name-</b>".$row_asse['name']." <b>Issue Dtae.</b>".$row_asse['issue_date']."<small class='label label-info pull-right'><strong>".$returnBtn."</strong></small></li>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a href="assets.php?p=1" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Go to Asset Details</a>
                </div>
              </div>
            </div>
          </div>
		   <!--------Start  Latest Issued Asset  --->
      
      
          
          </div>
    
          
          <!------    Top Div---->            
          </div>      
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