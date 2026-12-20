<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// visited($_SERVER['REMOTE_ADDR'], 'Visited:Activity Logs Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 

if (isset($_GET['search']) && !empty($_GET['t_date'])) {
    $t_date = $_GET['t_date']; // Assume t_date is in 'YYYY-MM-DD' format
} else {
    $t_date = date('Y-m-d'); // Use current date if t_date is not set
}
$aaa = "DATE(timestamp) = '$t_date'";

if (isset($_GET['user']) && ($_GET['user'] != '')) {
	$aaa .= " AND user_id = '".$_GET['user']."'";
}


 $qry_logs="select * from mudsborg_activities.user_activity where company_id='".$_SESSION['company_id']."' and $aaa order by id DESC";
      $rs_logs = mysql_query($qry_logs) or die (mysql_error());
	   $access_logs = '';
	  while($row_log = mysql_fetch_assoc($rs_logs))
	  {
			$qry_user="select name from user where userid='".$row_log['user_id']."'";
			$rs_user=mysql_query($qry_user);
			$row_user=mysql_fetch_assoc($rs_user);
			$user_name=$row_user['name'];
		  
		  $date = date('h:i:sa d-m-Y', strtotime($row_log['timestamp']));
		  $access_logs .="<b>IP Address: </b>".$row_log['ip_address'].", <b>User ID: </b>".$row_log['user_id'].", <b>User Name: </b>".$user_name.",<b> Time: </b>".$date.",<b> Activity:</b>".$row_log['action_performed']."<br>";
	  }
	 
 ?>
<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content ---->
   <style>
   @media screen and (max-width:768px){
   .call-action{
	   margin-top:10px;
   }
   .header-content2{
	   margin-top:0;
   }
   .btn.blue{
	   margin-bottom:5px;
   }
   .date-filter{
	   margin-top:8px;
   }
   }
   </style>
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Activity Logs</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Activity Logs </h1>
          <div class="call-action pull-right">
			<form method="get" action="export_activity.php">
		<button type="submit" name="export" class="btn blue export-btn">Export All Logs</button>
		</form>
          </div>
        </section>
		
		<section class="content-header md_dvice">
				
				<div class="row">
			<form class="mart15" method="get" action="activity_logs.php" style="float:right; width:100%">
					<div class="col-md-3">
						<div class="form-group">
						<input type="text" name="t_date" id="t_date" class="date-filter form-control" autocomplete="off" placeholder="Date" value="<?= (isset($_GET['t_date']) ? $_GET['t_date'] : date('Y-m-d'))?>"> 
					
						</div>
					</div>
					
				<div class="col-md-3">
				<div class="form-group">

        <select name="user" class="form-control select2" >

            <option value=''>--Select User--</option>

            <?php 

            $selected_assignee = isset($_GET['user']) 
                ? $_GET['user'] 
                : '';

            $qry_invoice = "SELECT sno,display_username,userid 
                            FROM user 
                            WHERE company = '".$_SESSION['company']."' 
                            ORDER BY display_username ASC";

            $row_rs = mysqli_query($conn,$qry_invoice);

            while($row_inv = mysqli_fetch_assoc($row_rs)){

                $selected = ($selected_assignee == $row_inv['userid']) 
                    ? 'selected' 
                    : '';

            ?>

                <option value="<?php echo $row_inv['userid']?>" <?php echo $selected; ?>>

                    <?php echo $row_inv['display_username']?> 
                    (<?php echo $row_inv['userid']?>)

                </option>

            <?php 
            }
            ?>

					</select>
					</div>
					</div>
							
							
					<div class="col-md-3">
					<button class="btn btn-primary" name="submit" type="submit">Submit</button>
					</div>
		</form>
		</div>

        </section>
		
        <!-- new section starts here-->
        <section class="wrap_logs">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="log-file">
                  <pre style="margin:0px; height:100%;"><?php echo $access_logs; ?></pre>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!--ends section here---->
      </div>
<!----------------------- End : Your page Content ----------------------->
<script>
$(function() {
	$('#t_date').datepick({dateFormat: 'yyyy-mm-dd'}); 
	$('#t_date').datepick(); 
});
</script>
 <?php include_once("footer.php");
}
 ?>
    