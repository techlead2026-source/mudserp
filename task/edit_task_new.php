<?php
include_once('chklogin.php');
if ($val==1)
    {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Edit Time Sheet Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);if (isset($_POST['submit']))


{
	if(empty($_POST['sno'])){
		$query3="INSERT INTO `task_timer_history` (`sno`, `company_id`, `company`, `user_id`, `start_date`, `end_date`, `start_time`, `end_time`, `task_id`, `status`, `total_second`) VALUES (NULL, '".$_SESSION['company_id']."', '".$_SESSION['company']."', '".$_POST['user_id']."', '".$_POST['start_date']."', '".$_POST['end_date']."', '".$_POST['start_time']."', '".$_POST['end_time']."', '".$_POST['task_id']."', NULL, '".$_POST['total_second']."')";
$rstrans3 = mysqli_query($conn,$query3) or die (mysqli_error($conn));
visited($_SERVER['REMOTE_ADDR'], 'Updated:Task Management/Updated Time Sheet ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
echo '<script>alert ("Time Added Successfully");window.location.href="task_editss.php?p=1"</script>'; exit();
		
	}
	
	if (!empty($_POST['sno'])) {


   $update_distributor = "UPDATE task_timer_history SET start_date='".mysqli_real_escape_string($conn,$_POST['start_date'])."',end_date='".$_POST['end_date']."',start_time='".$_POST['start_time']."', end_time='".mysqli_real_escape_string($conn,$_POST['end_time'])."', total_second='".mysqli_real_escape_string($conn,$_POST['total_second'])."' WHERE sno='".$_POST['sno']."' and task_id = '".$_POST['task_id']."' and company_id='".$_SESSION['company_id']."'"; 
                        $exe_distributor = mysqli_query($conn,$update_distributor);



visited($_SERVER['REMOTE_ADDR'], 'Visited: Distributor Management/Distributor Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
print'<script>alert ("Updated Successfully");</script>'; 
$xyz = 	"task_editss.php?p=".$_POST['p'];
//echo $xyz;
 echo "<script language=javascript>window.location = '$xyz'</script>";  
	}
}
  	 
	    // selecting data from user table start
		$qrytransv="select * from user where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
		$rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
		$rowre = mysqli_fetch_assoc($rstransv);
		// selecting data from user table end
		
		
	  
		// selecting data from distributor table start
		$select_distributor="SELECT * FROM task_timer_history WHERE sno='".$_REQUEST['id']."'";
		$rs_distributor = mysqli_query($conn,$select_distributor) or die (mysqli_error($conn));
		$row_distributor = mysqli_fetch_array($rs_distributor);
		$sno= $row_distributor['sno'];
		$task_id= $row_distributor['task_id'];
		
		if(empty($sno) && empty($task_id)){
			$sno='';
			$task_id=$_REQUEST['id'];
		}
		
		
		// selecting data from distributor table end

		// sales manager dropdown start
		$qrymngr="select * from user where level='user' and company='".$_SESSION['company']."' order by name";
		$rsmngr = mysqli_query($conn,$qrymngr) or die (mysqli_error($conn));
		$sales_manager='';
		while($rowmngr = mysqli_fetch_assoc($rsmngr))
		  {
			$sales_manager.='<option value="'.$rowmngr['sno'].'">'.$rowmngr['name'].'</option>';
		  }
		// sales manager dropdown end
		
		// distributor level define start
	
		// distributor level define end
		
		// Sales Manager Name Select start
		$qry_manager = "SELECT name FROM user WHERE sno='".$row_distributor['sales_manager']."'";
		$rs_manager = mysqli_query($conn,$qry_manager);
		$row_manager = mysqli_fetch_array($rs_manager);
		$manager = $row_manager['name'];
		// Sales Manager Name Select end
      
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
 <style>
 .content-bar{
	display:none;
}

@media screen and (max-width:768px){
	.content-header{
		margin-top:85px;
		
}
}
 </style>
   <!-- Content Wrapper. Contains page content -->
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="distributors.php?p=1"><i class="fa fa-user"></i>Distributor Management</a></li>
            <li class="active">update Task</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Task</h1>
		  <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
        </section>
        <!-- new section starts here-->
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
                
                  <!--add user starts here-->
                  <div>
                    <!--add user contact form starts here-->
                    
		<!--  **************************************** ADD USER FORM***************************************************************** -->

                      <div class="col-md-12">
                        <div class="portlet box yellow">
                          <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-user"></i> Update Task
                            </div>
                          </div>
                          <div class="portlet-body form">
			        <form class="horizontal-form" action="edit_task_new.php?p=1" id="addUser" method="post">
                            <div class="form-body">
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Task ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-users"></i>
                                      </span>
                                      <input type="hidden" name="sno" value="<?php echo $sno ?>">
                                      <input class="form-control" id="task_id" name="task_id" readonly="" placeholder="Enter your Task ID" type="text" value="<?php echo $task_id ?>">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Userid</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
									<input type="text" name="user_id" id="" class="form-control" placeholder="userid" value="<?php echo $row_distributor['user_id']; ?>" <?php echo ($row_distributor['user_id'] !== null && $row_distributor['user_id'] !== '') ? 'readonly' : ''; ?> required>
                                    </div>
                                  </div>
                                </div>
								
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Start Date</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
									<input type="date" name="start_date" id="start_date" class="form-control" placeholder="Start Date" value="<?php echo $row_distributor['start_date']; ?>" required><span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">END Date</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-phone"></i>
                                      </span>
                                      <input type="date" name="end_date" id="end_date" class="form-control" value="<?php echo $row_distributor['end_date']; ?>" placeholder="End Date"  required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Start Time</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>

                                      <script>
                                        function cal(){
                                          var start = $("#start_time").val();
                                          var end = $("#end_time").val();


//                                           var startTime = new Date("2024-05-09T09:00:00"); // Example start time
// var endTime = new Date("2024-05-09T09:30:00"); // Example end time

// Calculate the difference in milliseconds
var timeDiffInSeconds = timeDifferenceInSeconds(start, end);

console.log("Difference in seconds:", timeDiffInSeconds);


  $("#total_second").val(timeDiffInSeconds);

                                        }


                                        function timeToSeconds(timeString) {
    var parts = timeString.split(':');
    return (+parts[0]) * 3600 + (+parts[1]) * 60 + (+parts[2]);
}

// Function to calculate the difference in seconds between two time strings
function timeDifferenceInSeconds(startTime, endTime) {
    var startSeconds = timeToSeconds(startTime);
    var endSeconds = timeToSeconds(endTime);
    var diffInSeconds = endSeconds - startSeconds;
    if (diffInSeconds < 0) {
        // Handle cases where the end time is before the start time (e.g., spanning midnight)
        diffInSeconds += 24 * 3600; // Add 24 hours in seconds
    }
    return diffInSeconds;
}


                                      </script>

                                      <input type="text" name="start_time" id="start_time" class="form-control" onkeyup="cal()"  value="<?php echo $row_distributor['start_time']; ?>" placeholder="Start Time" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_userid"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">END Time</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-envelope-o"></i>
                                      </span>
                                      <input type="text" name="end_time" id="end_time" class="form-control" onkeyup="cal()"  value="<?php echo $row_distributor['end_time']; ?>" placeholder="End Time" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_email"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Total Second</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-watch"></i>
                                      </span>
                                       <input type="text" name="total_second" id="total_second" class="form-control" value="<?php echo $row_distributor['total_second']; ?>" placeholder="Total Second" required>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_newpsw"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
							<div class="col-md-12">
                            <div class="form-actions left">
                              <button class="btn blue" type="submit" name="submit">Update Task</button>
							  <button class="btn default" type="reset">Reset</button>
                            </div>
							</div>
                          </form>
	
                          </div>
                        </div>
                      </div>




                          
                    <!--add user contact form starts here-->
                  </div>
                
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
      <script type="text/javascript">
//    -------------------------get HSN
function get_lic_key(obj)
{
   var pat = $(obj).val();
   var pat2 = '#'+$(obj).data('id');
   var o_status = $("#user_status_od").val();
//    alert(pat2+''+pat); 
    $.post('get_lic_key.php', {id:pat}, function(result){    
//        alert(result);
        if(result.sts=='FALSE')
        {
           $('#span_lic_key').show();   
           $('#span_lic_key').text(result.val);   
           $(pat2).val('');
             $("#user_status").val(o_status);  
         
        }  
        else{
            $(pat2).val(result.sts); 
            $('#span_lic_key').hide();   
             $("#user_status").val('Active');  
        } 
           
//            alert('ee'+result); 
        });
}
 </script>
<!----------------------- End : Your page Content ----------------------->
		<?php include_once("footer.php");
	}
 ?>
 