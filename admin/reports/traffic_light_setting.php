 
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 visited($_SERVER['REMOTE_ADDR'], 'Visited:MIS Report Management/Set Minimum Monthly Cut-off for Traffic Light Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	 
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
		 
	
?>
<html lang="en">
  <head>
    
	<style>
	.control-label{
	text-align:left;
	float:left;
	}
	@media screen and (max-width:768px){
		.nav-tabs > li{	    
			width: 50%;
			text-align: center;
			margin-bottom:5px;
		}
		.col-md-1 .input-group{
			margin-top:-10px;
		}
		.btn.blue, .btn.default{
			margin-right:5px;
			margin-top:-18px;
		}
		}
	</style>
	
  </head>
  <body>
  <div id="main">
    <?php
	
      //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
		
		if(isset($_POST['submit'])){
			
			
			$task_per        = isset($_POST['task_percent']) ? intval($_POST['task_percent']) : 0;
			$ticket_per      = isset($_POST['ticket_percent']) ? intval($_POST['ticket_percent']) : 0;
			$attendance_per  = isset($_POST['attendance_percent']) ? intval($_POST['attendance_percent']) : 0;
			$conversion_per  = isset($_POST['conversion_percent']) ? intval($_POST['conversion_percent']) : 0;



			$qry_sel= "select * from traffic_light_setting where company_id='".$_SESSION['company_id']."'";
			$rs_qry= mysqli_query($conn,$qry_sel);
			if(mysqli_num_rows($rs_qry)>0){
				// $qry_update= "update traffic_light_setting set task_per='".$_POST['task_percent']."',ticket_per='".$_POST['ticket_percent']."',attendance_per='".$_POST['attendance_percent']."',conversion_per='".$_POST['conversion_percent']."' where company_id='".$_SESSION['company_id']."'";
				
				$qry_update = "UPDATE traffic_light_setting 
				   SET task_per='$task_per',
					   ticket_per='$ticket_per',
					   attendance_per='$attendance_per',
					   conversion_per='$conversion_per'
				   WHERE company_id='".$_SESSION['company_id']."'";

				mysqli_query($conn,$qry_update);
					 visited($_SERVER['REMOTE_ADDR'], 'Updated:MIS Report Management/Updated Set Minimum Monthly Cut-off for Traffic Light  ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

				echo "<script>alert('settings updated successfully');window.location.href='traffic_light_setting.php';</script>";
			}
			else{
				// $qry_insert= "insert into traffic_light_setting set task_per='".$_POST['task_percent']."',ticket_per='".$_POST['ticket_percent']."',attendance_per='".$_POST['attendance_percent']."',conversion_per='".$_POST['conversion_percent']."',company_id='".$_SESSION['company_id']."'";
				$qry_insert = "INSERT INTO traffic_light_setting 
				   SET task_per='$task_per',
					   ticket_per='$ticket_per',
					   attendance_per='$attendance_per',
					   conversion_per='$conversion_per',
					   company_id='".$_SESSION['company_id']."'";


				mysqli_query($conn,$qry_insert);
				echo "<script>alert('settings updated successfully');window.location.href='traffic_light_setting.php';</script>";
			}
		} 



$qry_fetch= "select * from traffic_light_setting where company_id='".$_SESSION['company_id']."'";
			$rs_fetch= mysqli_query($conn,$qry_fetch);	
			$data= mysqli_fetch_assoc($rs_fetch);			
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
           <!---     <li><a href="emp_list.php">Employee List</a></li>  -->
                <li class="active">Settings-MIS Report</li>
            </ol>
        </section>
      
       <section class="content-header">
          <h1>Set Minimum Monthly Cut-off for TL</h1>
        </section>
      
      

      
      
      
	<!--<div id="page-content-wrapper">-->
	  <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>Set Minimum Monthly Cut-off for TL</div>
              </div>
  
  
			 		<div class="portlet-body form">
			    		<form role="form" method="post" action="traffic_light_setting.php" enctype="multipart/form-data">
					
                                        
                                            
                                       <div class="row">

<div class="col-md-6">
    <div class="form-group">
        <label>Average Assign Task %</label>
        <input type="number" class="form-control"
               name="task_percent"
               value="<?= $data['task_per'] ?>">
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label>Average Assign Tickets %</label>
        <input type="number" class="form-control"
               name="ticket_percent"
               value="<?= $data['ticket_per'] ?>">
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label>Average Attendance %</label>
        <input type="number" class="form-control"
               name="attendance_percent"
               value="<?= $data['attendance_per'] ?>">
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label>Average Customer Conversion %</label>
        <input type="number" class="form-control"
               name="conversion_percent"
               value="<?= $data['conversion_per'] ?>">
    </div>
</div>

</div>
					<br/>				
					<div class="form-actions left" style="text-align:right;">
							<input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
							<!--<input type="reset" name="reset" value="Reset" class="btn default no-border-radius">-->
                                            </div>
                                        </div>		
								    		</form>
			    	</div>
	    		</div>
    		</div> <!-- Important Note about page -->
        <div class="row">
		<div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">Note-</h3>
		</div>
		<div class="box-body" >
		If Employee is not achieving his minimum Cut-Off Score, They will score zero in the respective vertical (Module).
		
		
		</div>
		</div>
		</div>
            </div>
		<!-- /Important Note about page -->
              
    	</div>

	
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>





