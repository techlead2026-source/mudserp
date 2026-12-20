<!DOCTYPE html>
<?php
require('chklogin.php');
 if ($val==1)
     { 
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Ticket Summary Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
 	 
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
  </head>
  <body>
  <div id="main">
    <?php include_once('header1.php'); ?>
    <?php include_once('submenu.php'); ?>

    <!-- calculation of tickets -->
    <?php
    //***** calculation of todays tickets start
    $today=  date('Y-m-d');
    //**** today's open ticket
    $qry_today_open="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Open' and cust_id='".$row_name['email']."'";
    $rs_today_open=$conn->query($qry_today_open);
    $row_today_open=$rs_today_open->fetch_assoc();
    $today_open=$row_today_open['total'];
    
    //**** today's Assigned ticket
    $qry_today_assigned="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Assigned' and cust_id='".$row_name['email']."'";
    $rs_today_assigned=$conn->query($qry_today_assigned);
    $row_today_assigned=$rs_today_assigned->fetch_assoc();
    $today_assigned=$row_today_assigned['total'];
    
    //**** today's in-progress ticket
    $qry_today_progress="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='In-Progress' and cust_id='".$row_name['email']."'";
    $rs_today_progress=$conn->query($qry_today_progress);
    $row_today_progress=$rs_today_progress->fetch_assoc();
    $today_progress=$row_today_progress['total'];
    
    //**** today's open-idle ticket
    $qry_today_idle="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Open-Idle' and cust_id='".$row_name['email']."'";
    $rs_today_idle=$conn->query($qry_today_idle);
    $row_today_idle=$rs_today_idle->fetch_assoc();
    $today_idle=$row_today_idle['total'];
    
    //**** today's Customer Pending ticket
    $qry_today_cus_pending="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Customer Pending' and cust_id='".$row_name['email']."'";
    $rs_today_cus_pending=$conn->query($qry_today_cus_pending);
    $row_today_cus_pending=$rs_today_cus_pending->fetch_assoc();
    $today_cus_pending=$row_today_cus_pending['total'];
    
    //**** today's Vendor Pending ticket
    $qry_today_ven_pending="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Vendor Pending' and cust_id='".$row_name['email']."'";
    $rs_today_ven_pending=$conn->query($qry_today_ven_pending);
    $row_today_ven_pending=$rs_today_ven_pending->fetch_assoc();
    $today_ven_pending=$row_today_ven_pending['total'];
    
    //**** today's Rejected ticket
    $qry_today_rejected="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Rejected' and cust_id='".$row_name['email']."'";
    $rs_today_rejected=$conn->query($qry_today_rejected);
    $row_today_rejected=$rs_today_rejected->fetch_assoc();
    $today_rejected=$row_today_rejected['total'];
    
    //**** today's Resolved ticket
    $qry_today_resolved="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Resolved' and cust_id='".$row_name['email']."'";
    $rs_today_resolved=$conn->query($qry_today_resolved);
    $row_today_resolved=$rs_today_resolved->fetch_assoc();
    $today_resolved=$row_today_resolved['total'];
    
    //**** today's Reopen ticket
    $qry_today_reopen="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Reopen' and cust_id='".$row_name['email']."'";
    $rs_today_reopen=$conn->query($qry_today_reopen);
    $row_today_reopen=$rs_today_reopen->fetch_assoc();
    $today_reopen=$row_today_reopen['total'];
    
    //**** today's closed ticket
    $qry_today_closed="select count(*) as total from support_tktdetails where date(date)='".$today."' and status='Closed' and cust_id='".$row_name['email']."'";
    $rs_today_closed=$conn->query($qry_today_closed);
    $row_today_closed=$rs_today_closed->fetch_assoc();
    $today_closed=$row_today_closed['total'];
    //***** calculation of today's tickets end
    
    
    //***** calculation of this month's tickets start
    $month=  date('Y-m');
    //**** month's open ticket
    $qry_month_open="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Open' and cust_id='".$row_name['email']."'";
    $rs_month_open=$conn->query($qry_month_open);
    $row_month_open=$rs_month_open->fetch_assoc();
    $month_open=$row_month_open['total'];
    
    //**** month's Assigned ticket
    $qry_month_assigned="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Assigned' and cust_id='".$row_name['email']."'";
    $rs_month_assigned=$conn->query($qry_month_assigned);
    $row_month_assigned=$rs_month_assigned->fetch_assoc();
    $month_assigned=$row_month_assigned['total'];
    
    //**** month's in-progress ticket
    $qry_month_progress="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='In-Progress' and cust_id='".$row_name['email']."'";
    $rs_month_progress=$conn->query($qry_month_progress);
    $row_month_progress=$rs_month_progress->fetch_assoc();
    $month_progress=$row_month_progress['total'];
    
    //**** month's open-idle ticket
    $qry_month_idle="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Open-Idle' and cust_id='".$row_name['email']."'";
    $rs_month_idle=$conn->query($qry_month_idle);
    $row_month_idle=$rs_month_idle->fetch_assoc();
    $month_idle=$row_month_idle['total'];
    
    //**** month's Customer Pending ticket
    $qry_month_cus_pending="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Customer Pending' and cust_id='".$row_name['email']."'";
    $rs_month_cus_pending=$conn->query($qry_month_cus_pending);
    $row_month_cus_pending=$rs_month_cus_pending->fetch_assoc();
    $month_cus_pending=$row_month_cus_pending['total'];
    
    //**** month's Vendor Pending ticket
    $qry_month_ven_pending="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Vendor Pending' and cust_id='".$row_name['email']."'";
    $rs_month_ven_pending=$conn->query($qry_month_ven_pending);
    $row_month_ven_pending=$rs_month_ven_pending->fetch_assoc();
    $month_ven_pending=$row_month_ven_pending['total'];
    
    //**** month's Rejected ticket
    $qry_month_rejected="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Rejected' and cust_id='".$row_name['email']."'";
    $rs_month_rejected=$conn->query($qry_month_rejected);
    $row_month_rejected=$rs_month_rejected->fetch_assoc();
    $month_rejected=$row_month_rejected['total'];
    
    //**** month's Resolved ticket
    $qry_month_resolved="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Resolved' and cust_id='".$row_name['email']."'";
    $rs_month_resolved=$conn->query($qry_month_resolved);
    $row_month_resolved=$rs_month_resolved->fetch_assoc();
    $month_resolved=$row_month_resolved['total'];
    
    //**** month's Reopen ticket
    $qry_month_reopen="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Reopen' and cust_id='".$row_name['email']."'";
    $rs_month_reopen=$conn->query($qry_month_reopen);
    $row_month_reopen=$rs_month_reopen->fetch_assoc();
    $month_reopen=$row_month_reopen['total'];
    
    //**** month's closed ticket
    $qry_month_closed="select count(*) as total from support_tktdetails where date(date) like '".$month."%' and status='Closed' and cust_id='".$row_name['email']."'";
    $rs_month_closed=$conn->query($qry_month_closed);
    $row_month_closed=$rs_month_closed->fetch_assoc();
    $month_closed=$row_month_closed['total'];
    //***** calculation of month's tickets end
    
    
    //***** calculation of this year's tickets start
    $year=  date('Y');
    //**** year's open ticket
    $qry_year_open="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Open' and cust_id='".$row_name['email']."'";
    $rs_year_open=$conn->query($qry_year_open);
    $row_year_open=$rs_year_open->fetch_assoc();
    $year_open=$row_year_open['total'];
    
    //**** year's Assigned ticket
    $qry_year_assigned="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Assigned' and cust_id='".$row_name['email']."'";
    $rs_year_assigned=$conn->query($qry_year_assigned);
    $row_year_assigned=$rs_year_assigned->fetch_assoc();
    $year_assigned=$row_year_assigned['total'];
    
    //**** year's in-progress ticket
    $qry_year_progress="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='In-Progress' and cust_id='".$row_name['email']."'";
    $rs_year_progress=$conn->query($qry_year_progress);
    $row_year_progress=$rs_year_progress->fetch_assoc();
    $year_progress=$row_year_progress['total'];
    
    //**** year's open-idle ticket
    $qry_year_idle="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Open-Idle' and cust_id='".$row_name['email']."'";
    $rs_year_idle=$conn->query($qry_year_idle);
    $row_year_idle=$rs_year_idle->fetch_assoc();
    $year_idle=$row_year_idle['total'];
    
    //**** year's Customer Pending ticket
    $qry_year_cus_pending="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Customer Pending' and cust_id='".$row_name['email']."'";
    $rs_year_cus_pending=$conn->query($qry_year_cus_pending);
    $row_year_cus_pending=$rs_year_cus_pending->fetch_assoc();
    $year_cus_pending=$row_year_cus_pending['total'];
    
    //**** year's Vendor Pending ticket
    $qry_year_ven_pending="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Vendor Pending' and cust_id='".$row_name['email']."'";
    $rs_year_ven_pending=$conn->query($qry_year_ven_pending);
    $row_year_ven_pending=$rs_year_ven_pending->fetch_assoc();
    $year_ven_pending=$row_year_ven_pending['total'];
    
    //**** year's Rejected ticket
    $qry_year_rejected="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Rejected' and cust_id='".$row_name['email']."'";
    $rs_year_rejected=$conn->query($qry_year_rejected);
    $row_year_rejected=$rs_year_rejected->fetch_assoc();
    $year_rejected=$row_year_rejected['total'];
    
    //**** year's Resolved ticket
    $qry_year_resolved="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Resolved' and cust_id='".$row_name['email']."'";
    $rs_year_resolved=$conn->query($qry_year_resolved);
    $row_year_resolved=$rs_year_resolved->fetch_assoc();
    $year_resolved=$row_year_resolved['total'];
    
    //**** year's Reopen ticket
    $qry_year_reopen="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Reopen' and cust_id='".$row_name['email']."'";
    $rs_year_reopen=$conn->query($qry_year_reopen);
    $row_year_reopen=$rs_year_reopen->fetch_assoc();
    $year_reopen=$row_year_reopen['total'];
    
    //**** year's closed ticket
    $qry_year_closed="select count(*) as total from support_tktdetails where date(date) like '".$year."%' and status='Closed' and cust_id='".$row_name['email']."'";
    $rs_year_closed=$conn->query($qry_year_closed);
    $row_year_closed=$rs_year_closed->fetch_assoc();
    $year_closed=$row_year_closed['total'];
    //***** calculation of year's tickets end
    ?>
    <!-- /calculation of tickets -->
	<div id="page-content-wrapper">
            <div style="margin:1.5%;">        
            <ol class="breadcrumb">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li class="active">Ticket Summary</li>
            </ol>
            </div>
            <div class="container">
                    
			 <div class="row centered-form">
		<!--
                <div style="background-color:#e1e8f0; padding-top:0px; min-height:60px; margin-bottom: 10px;">
		
		</div>
                -->
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
                            <h3 class="panel-title" style="text-align:left; color:white;"><b>TICKETS DETAILS </b></h3>
			 			</div>
		<div class="panel-body">
                    <table class="table table-striped" style="text-align: center; font-size: 17px; color: #138de6; border:1px solid lightgrey;">
                        <tr style="background-color:#A4A4A4; color: white;"><th style="width:5%;"></th><th style="width:23%;">STATUS</th><th style="width:24%;text-align: center;">TODAY'S TICKET</th><th style="width:24%;text-align: center;">THIS MONTH'S TICKET</th><th style="width:24%;text-align: center;">THIS YEAR'S TICKET</th></tr>
                        <tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">OPEN</td><td><?php echo $today_open; ?></td><td><?php echo $month_open; ?></td><td><?php echo $year_open; ?></td></tr>
                        <tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">ASSIGNED</td><td><?php echo $today_assigned; ?></td><td><?php echo $month_assigned; ?></td><td><?php echo $year_assigned; ?></td></tr>
			<tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">IN-PROGRESS</td><td><?php echo $today_progress; ?></td><td><?php echo $month_progress; ?></td><td><?php echo $year_progress; ?></td></tr>
                        <tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">OPEN-IDLE</td><td><?php echo $today_idle; ?></td><td><?php echo $month_idle; ?></td><td><?php echo $year_idle; ?></td></tr>
			<tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">CUSTOMER PENDING</td><td><?php echo $today_cus_pending; ?></td><td><?php echo $month_cus_pending; ?></td><td><?php echo $year_cus_pending; ?></td></tr>
			<tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">VENDOR PENDING</td><td><?php echo $today_ven_pending; ?></td><td><?php echo $month_ven_pending; ?></td><td><?php echo $year_ven_pending; ?></td></tr>
                        <tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">REJECTED</td><td><?php echo $today_rejected; ?></td><td><?php echo $month_rejected; ?></td><td><?php echo $year_rejected; ?></td></tr>
                        <tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">RESOLVED</td><td><?php echo $today_resolved; ?></td><td><?php echo $month_resolved; ?></td><td><?php echo $year_resolved; ?></td></tr>
                        <tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">REOPEN</td><td><?php echo $today_reopen; ?></td><td><?php echo $month_reopen; ?></td><td><?php echo $year_reopen; ?></td></tr>
                        <tr><td style="background-color:#A4A4A4; color: white;"></td><td style="text-align: left;background-color:#A4A4A4; color: white;">CLOSED</td><td><?php echo $today_closed; ?></td><td><?php echo $month_closed; ?></td><td><?php echo $year_closed; ?></td></tr>
                    </table>
		</div>
            </div>
	</div>
	
		</div>
		</div>
	</div>
       
     
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
?>