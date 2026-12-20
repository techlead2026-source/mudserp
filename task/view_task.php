  <!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
	
	ini_set('display_errors', '1');
ini_set('display_startup_errors', '1'); 
error_reporting(E_ALL);

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/view task Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
    $emp_array=[];
    $qrytra="select * from user where company='".$_SESSION['company']."' order by name";
    $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
    $assign='';
    while($rst = mysqli_fetch_assoc($rstr))
    {
        $rst1 =$rst['name'];
        $rst2 =$rst['sno'];
        $emp_array[$rst1]=$rst2;
    } 

      $task_sno = base64_decode($_REQUEST['sno']);
      
 ?> 
 <style>

@media screen and (min-width:800px){
	.main_content_header {
	margin-top:-25px;
}
}
 .main_content_header {
    display: flex;
    align-items: center;
    justify-content: space-between;
	flex-wrap:wrap;
	
}

.content-header {
    padding: 15px 15px 15px 15px;
}
.dow-btn {
	margin-left:5px;
	height:33.5px;
}
.task-detail-box-mob{
		display:none;
	}
	#close_window{
		display:none;
	}
@media only screen and (max-width: 768px) {
	.main_content_header {
		padding-top: 30px;
	}
	.task-detail-box-lg{
		display:none;
	}
	.task-detail-box-mob{
		display:block;
			padding-left: 0;
			padding-right: 0;
	}
	#close_window{
		display:block;
	}
	
}	


 </style>

       <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Task Tracking Log</li>
          </ol>
        </section>
        <section class="content-header main_content_header">
				<h1  style="margin:0;padding:5px;">Task Tracking Log</h1>
			  <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
				<input type="hidden" name="task_id" id="task_id" value="<?php echo $task_sno; ?>">
                <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>

	<!-- Screnshot capture  -->
	<script>

 function capture(){
      var task_id = $("#task_id").val();

            html2canvas(document.body).then(function(canvas) {
                var imageData = canvas.toDataURL('image/png');
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'save_screnshot.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.send('task_id'+task_id+'&imageData=' + encodeURIComponent(imageData));
            });
        };



  function randomInterval(min, max) {
  console.log(min)
  console.log(max)
  return Math.floor(Math.random() * (max - min + 1) + min);
}

function myFunction() {
  console.log("Function called at " + new Date());
}

function startRandomInterval() {
  function runFunctionWithRandomInterval() {

    capture();
    // Schedule the next execution with a random interval
    var interval = randomInterval(20000, 50000); // Random interval between 1 and 5 seconds
    setTimeout(runFunctionWithRandomInterval, interval);
  }

  // Initial call to start the process
  runFunctionWithRandomInterval();
}

// Start the random interval
startRandomInterval();


</script>

          <script>
  let timerInterval;
  let seconds = 0;

  function startTimer() {
    timerInterval = setInterval(function () {
      seconds++;
      updateTimerDisplay(seconds);
    }, 1000);

    var task_id = $("#task_id").val();
    $.ajax({
  url: "task_timer_log.php",
  data:{task_id:task_id, type:1},
  
});


    // Disable start button and enable stop button
    $('#startBtn').prop('disabled', true);
    $('#stopBtn').prop('disabled', false);
  }

  function stopTimer() {
    clearInterval(timerInterval);

    // Enable start button and disable stop button
    $('#startBtn').prop('disabled', false);
    $('#stopBtn').prop('disabled', true);

        var task_id = $("#task_id").val();
        $.ajax({
      url: "task_timer_log.php",
      data:{task_id:task_id,type:3},
        success: function(seconds){

       location.reload();
        } 
      
    });




  }
  var cc= 1;
  function updateTimerDisplay(seconds) {

    // if (remainingSeconds != "" && cc == 1) {

    //   var hours = hours;
    // var minutes = minutes;
    // var remainingSeconds = remainingSeconds;

    // }else{


        var hours = Math.floor(seconds / 3600);
        var minutes = Math.floor((seconds % 3600) / 60);
        var remainingSeconds = seconds % 60;
        
    // }

    // var hours = Math.floor(seconds / 3600);
    // var minutes = Math.floor((seconds % 3600) / 60);
    // var remainingSeconds = seconds % 60;

    // console.log(hours)
    // console.log(minutes)
    // console.log(seconds)
    
    const formattedTime = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(remainingSeconds).padStart(2, '0')}`;
    cc++;
    $('#timer').text(formattedTime);
  }

  $(document).ready(function () {
    $('#startBtn').click(startTimer);
    $('#stopBtn').click(stopTimer);

    var task_id = $("#task_id").val();
    $.ajax({
  url: "task_timer_log.php",
  data:{task_id:task_id,type:2},
  success: function(seconds){
	 seconds = seconds.trim();    
    console.log(seconds.length)
    if (seconds > 2) {
      $('#startBtn').prop('disabled', true);
    $('#stopBtn').prop('disabled', false);
    // console.log(html)
    //    var res = $.parseJSON(html);
    //     hours = res['h'];
    //     minutes = res['i'];
    //     remainingSeconds = res['s'];
          timerInterval = setInterval(function () {
              seconds++;
      updateTimerDisplay(seconds);
    }, 1000);

        }
    //     // updateTimerDisplay()
    // const formattedTime = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(remainingSeconds).padStart(2, '0')}`;
    
    // $('#timer').text(formattedTime);
    // $("#results").append(html);
  }
});

  });
</script>

					
      
		
            <div class="pull-right" style="padding:5px;">
			
                     <form action="download_view_task.php" method="get" style="float:right; margin-right:5px margin-left:0px; margin-bottom:10px">
				<input type="hidden" name="task_id" id="task_id" value="<?php echo $task_sno; ?>">
                    <button type="submit" class="dow-btn" value="Export Task Details"><i
                            class="fa fa-download"></i></button>
							
                </form>
				
                <span id="timer" class="display-4">00:00:00</span>
                <button id="startBtn" class="btn btn-primary">Start</button>
				<button id="stopBtn" class="btn btn-danger" disabled>Stop</button>
				
			</div>
        </section>
		
		
		
		
		
		
       <!--  <p>&nbsp;</p>-->
         <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-3 task-detail-box-lg">
                  <div class="box box-primary task_log_area_max_575">

                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Task Details</h3>
                        </div>
                            <!-- /.box-header -->
                        <div class="box-body">
                           <?php
                            //print_r($_SESSION);
                            $agg = "where sno='$task_sno' and company_id='".$_SESSION['company_id'];
                            $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 1";   
                            $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
                            while ($rowtrans = mysqli_fetch_array($rstrans))
                            {
                            
                                $a_down_link='';
                                if($rowtrans['task_file']) { 
                                  $link_file= "//".$_SERVER['HTTP_HOST']."/task_manage/".$rowtrans['task_file'];
                                  $a_down_link ="<a href='$link_file' download>Download</a>"; 
                                  
                                } 
                                $emp_name1 =$rowtrans['emp_id'];   
                                $user_id_arr = explode(",", $emp_name1);     

                                $emp_name =array_search($emp_name1,$emp_array);
                                $da_c =$rowtrans['com_date'];
                                if($rowtrans['com_date'] =='Custom Date'){
                                    $da_c =$rowtrans['com_data'];
                                }
                                ?>
                            <strong><i class="fa fa-book margin-r-5"></i> Task Id</strong>
                            <p class="text-muted"> <?php echo $rowtrans['sno'];?> </p><hr> 
							
							<?php 
							if($rowtrans['ticket_id']!='' && $rowtrans['ticket_id']!='0'){
								
							
							?>
							 <strong><i class="fa fa-book margin-r-5"></i> Ticket Id</strong>
                            <p class="text-muted"> <?php echo $rowtrans['ticket_id'];?> </p><hr> 
							<?php } ?>
                            
                            <strong><i class="fa fa-book margin-r-5"></i> Task Headline</strong>
                            <p class="text-muted"> <?php echo $rowtrans['task'];?> </p><hr> 

                            <!----Here to cut------>
                            <?php if($a_down_link) {?>
                           <!-- <strong><i class="fa fa-book margin-r-5"></i> Attachment</strong>
                            <p class="text-muted"> <?php echo $a_down_link;?> </p><hr>   -->
                            <?php }?>
                            <strong><i class="fa fa-clock-o margin-r-5"></i> Created On</strong>
                            <p class="text-muted"> <?php $c_day= $rowtrans['add_date']; if($c_day ==date('d-m-Y')) { echo "Today"; }else{ echo $c_day;}?> </p><hr>  
							
							<strong><i class="fa fa-user margin-r-5"></i>Task Created By</strong> 
							<p class="text-muted"> <?php 
							
							$qry_usss = "select name, display_username 
             from user 
             where sno = '".$rowtrans['add_by']."' 
             and company_id = '".$_SESSION['company_id']."'";
$rs_uss = mysqli_query($conn,$qry_usss);
$rowre_uss = mysqli_fetch_assoc($rs_uss);
$created_by = !empty($rowre_uss['display_username']) 
              ? $rowre_uss['display_username'] 
              : $rowre_uss['name'];
			echo $created_by;
							?> 
							</p>
							<hr>
							
                            <strong><i class="fa fa-clock-o margin-r-5"></i> 
							Deadline 
							<?php
							 if (
                                        $rowtrans["com_date"] == "Custom Date"
                                    ) {
                                        
										
										$da_c = $rowtrans["com_data"];
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}

                                    }
									else if($rowtrans["com_date"] == "Today"){
									 $da_c = $rowtrans["com_data"];
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}
									}
									else if($rowtrans["com_date"] == "ASAP"){
									$da_c = $rowtrans["com_data"];
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}
									}
									else{
									 $da_c = $rowtrans["com_date"];	
									}
									?>
							
							</strong>
                            <p class="text-muted"> <?php echo $da_c;?> </p><hr>  
							
							
                            <strong><i class="fa fa-list margin-r-5"></i> Status</strong>
                            <p class="text-muted"> <?php if(!$rowtrans['status']) { echo "In Progress"; }else{ echo $rowtrans['status'];};?> </p><hr>  
                            <strong><i class="fa fa-leaf margin-r-5"></i> Category</strong>
                            <p class="text-muted"> <?php echo $rowtrans['category'];?> </p><hr>  
                            <strong><i class="fa fa-user margin-r-5"></i> Assignee</strong>
                            <p class="text-muted"> 
                             <?php
$emp_name1 = $rowtrans['emp_id'];   
$user_id_arr = explode(",", $emp_name1);

$user_list = "<ul class=''>";

if (is_array($user_id_arr)) {
    foreach ($user_id_arr as $user_ids) {
        $display_name = get_display_username_by_id($user_ids);
        $display_name = mb_substr($display_name, 0, 30);
        $user_list .= "<li>" . $display_name . "</li>";
    }
}

$user_list .= "</ul>";
?>

<?= $user_list ?>

                            </p>
                              <?php } ?>
                        </div>
                  </div>
              </div>
			  
			  <style>
			  .task_log_area_max {
    max-height: 250px !important;
    overflow-y: scroll;
}
			  </style>
			  
			  
              <div class="col-md-9">
                  <!--- Activity Log -------->
              <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Task Details/History</h3>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body task_log_area_max">

                           <b>Working Timer Log</b>
						  <div class="box-body table-scrollable">
								<table class="table table-bordered table-hover">
									<thead>
										<tr>
											<th>Task ID</th>
											<th>Started By</th>
											<th>Start Time</th>
											<th>End By</th>
											<th>End Time</th>
											<th>Total Time</th>
										</tr>
									</thead>
									<tbody class="bg-same">
									
								

                              <?php
							
                            $timer_query  = "Select * from task_timer_history where task_id =  '".$task_sno."' order by sno desc ";
                               $timer_re = mysqli_query($conn,$timer_query) or die(mysqli_error($conn));
							   $total_second='00:.00:00';    
                                while ($value = mysqli_fetch_assoc($timer_re)) {
									
									$stopped_by= $value['stopped_by'];

                                  $total_second += $value['total_second'];
								  if($value['end_time']!=''){
                                  $formattedTime = gmdate("H:i:s", $value['total_second']);
								  }
								  else{
									  $formattedTime='00:00:00';
								  }
								  
								  $user_query = "select display_username,name, userid, department from user where userid = '".$value['user_id']."' AND company_id = '".logged_userdata('company_id')."'";
								  $cstrU = mysqli_query($conn,$user_query) or die(mysqli_error($conn));
								  $vals = mysqli_fetch_assoc($cstrU);
								  
								  $user_query1 = "select display_username,name, userid, department from user where userid = '$stopped_by' AND company_id = '".logged_userdata('company_id')."'";
								  $cstrU1 = mysqli_query($conn,$user_query1) or die(mysqli_error($conn));
								  $vals1 = mysqli_fetch_assoc($cstrU1);
								  
                             ?>  
                      
							<tr>
								<th><?php echo $value['task_id'] ?> </th>
								<th><?php echo $vals['display_username'] ?> </th>
								<td><?php echo $value['start_date'].'  '.$value['start_time'] ?></td>
								<th><?php echo $vals1['display_username'] ?></th>
								<td><?php echo   $value['end_date'].'  '.$value['end_time'] ?></td>
								<th><?php echo $formattedTime;  ?></th>
							</tr>
                     <?php  }?>
						
									
					<?php
					if($total_second!='00:.00:00'){
                        $total_second1 = gmdate("H:i:s", $total_second);
                        $total_secondd = gmdate("d", $total_second);
					}
					else{
						$total_second1='00:00:00';
						$total_secondd='00:00:00';
					}

                      ?> 
						<tr ><th colspan="5">Total time tracked for Task Id- 
						
						<?php 
$total_seconds = $total_second;

$days = floor($total_seconds / 86400); 
$remaining_seconds = $total_seconds % 86400;
$hours = str_pad(floor($remaining_seconds / 3600), 2, "0", STR_PAD_LEFT);
$minutes = str_pad(floor(($remaining_seconds % 3600) / 60), 2, "0", STR_PAD_LEFT);
$seconds = str_pad($remaining_seconds % 60, 2, "0", STR_PAD_LEFT);
echo $task_sno . " Time " . $days . " days " . $hours . ":" . $minutes . ":" . $seconds;
?>
</th></tr>
							</tbody>
						</table>
						<div class="clearfix">
						</div>
								
					</div>        
                   

                          <hr>

                        <?php
                            $comment_query = "(select log_date, task_comment, update_by from task_log WHERE task_id='".$task_sno. "')
                            union
                            (select created_at, comments, comment_user_id from task_comment_details WHERE task_id='".$task_sno. "')
                            order by log_date DESC";
                            //echo $comment_query = "select a.log_date, a.task_comment, b.created_at, b.comments from task_log a, task_comment_details b  where a.task_id = b.task_id AND a.task_id='".$task_sno. "' order by a.sno ASC";
                            $cstr = mysqli_query($conn,$comment_query) or die(mysqli_error($conn));
                            $i=0;
                            while ($value = mysqli_fetch_assoc($cstr)) {
								
								$log_date = $value['log_date'];
		$hasTime = (date('H:i:s', strtotime($value['log_date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $log_date)) {
    $log_date .= ' ' . date('H:i:s', strtotime($value['log_date']));
}

                              $user_query = "select display_username,name, userid, department from user where sno = '".$value['update_by']."'";
                              $cstrU = mysqli_query($conn,$user_query) or die(mysqli_error($conn));
                              while ($vals = mysqli_fetch_assoc($cstrU)) {
                                $userName = $vals['display_username'];
                                $userIds = $vals['userid'];
                                $userDepartments = $vals['department'];
                              }
                                ?>
                                <div class="feed-item">
                                    <p class="pull-right"><small><?php echo $log_date; ?></small></p>
                                    <?php if($value['update_by'] != '0'){ ?>
                                    <h4 class="media-heading user_name"><i class="fa fa-user" aria-hidden="true"></i> <?php echo $userName;?> ( <?php echo $userIds;?> ) ( <?php echo $userDepartments;?> )</h4>
                                    <?php } ?>
<p class="m-r-10">
<?php
$comment = $value['task_comment'];
$comment = str_replace("\\r\\n", "\n", $comment);
$comment = stripslashes($comment);
echo nl2br($comment);
?>
</p>




                                </div>
                                <hr>
                                <?php
                                $i++;
                            }
                        ?>

                        
                        </div>
                    </div>
                </div>
              </div>
                  <!---- Activity Log #END -->
                  <!--- Chat ------>
         
		<?php
			// Fetch company settings once
			$qry_info = "SELECT task_wttsup, email_alert_sup, email_alert_user, sender_email_name, sender_email 
						 FROM user_task 
						 WHERE company_id = '" . $_SESSION['company_id'] . "' 
						 LIMIT 1";
			$rs_info = mysqli_query($conn, $qry_info) or die(mysqli_error($conn));
			$row_info = mysqli_fetch_assoc($rs_info);
 
			if (isset($_POST['update_comments'])) {
				$task_company_id = $_POST['task_company_id'];
	if($_SESSION['company_id']!=$task_company_id){
		echo "<script>alert('Invalid access! This task does not belong to your account.'); window.location.href='task_calender.php';</script>";
		exit;
	}
				
				$user_sno = $_SESSION['user_sno'];
$user_details_query = "SELECT name, display_username FROM user WHERE sno='$user_sno' LIMIT 1";
$user_details_result = mysqli_query($conn, $user_details_query);
$user_row = mysqli_fetch_assoc($user_details_result);
$username = !empty($user_row['display_username']) ? $user_row['display_username'] : $user_row['name'];

$qry_assine= "select emp_id from task_content where sno='".$_POST['task_id']."'";
$rs_assignee_Qry= mysqli_query($conn,$qry_assine);
$rowre_assignee= mysqli_fetch_assoc($rs_assignee_Qry);

$old_status   = $_POST['old_status'];
$n_status     = $_POST['status'];
$old_deadline = $_POST['old_deadline'];
$new_deadline = $_POST['new_deadline'];

$final_log = ""; 
$update_done = false;

/* ---------------- STATUS CHANGE ---------------- */
if($n_status != $old_status){

    if($n_status=='Completed'){
        $qry_update = "update task_content set status='$n_status', Completed_date='".date('Y-m-d H:i:s')."' where sno='".$_POST['task_id']."'";
    } else {
        $qry_update = "update task_content set status='$n_status' where sno='".$_POST['task_id']."'";
    }
    mysqli_query($conn,$qry_update);

    $final_log .= "<strong>Status change:</strong> $old_status <b>To</b> $n_status&nbsp|&nbsp";
    $update_done = true;
}


/* ---------------- DEADLINE CHANGE ---------------- */
if($old_deadline != $new_deadline){

    $qry_update1 = "update task_content set com_data='$new_deadline' where sno='".$_POST['task_id']."'";
    mysqli_query($conn,$qry_update1);

    $final_log .= "<strong>Deadline change:</strong> $old_deadline <b>To</b> $new_deadline&nbsp|&nbsp";
    $update_done = true;
}



if($update_done){
    $final_log .= "<strong>Updated By Name:</strong> $username<br>";

    $insert = "INSERT INTO task_log (task_id, assignee_id, task_comment, company_id, update_by)
               VALUES (
                    '".$_POST['task_id']."',
                    '".$rowre_assignee['emp_id']."',
                    '".mysqli_real_escape_string($conn, $final_log)."',
                    '".$_SESSION['company_id']."',
                    '".$user_sno."'
               )";

    mysqli_query($conn, $insert);
}




				

				$comments = trim($_POST['comments']);
				if (!empty($comments)) {
					
				// Insert the comment
				$qrytrans = "INSERT INTO task_comment_details (task_id, comment_user_id, comments, created_at)
							 VALUES ('" . $_POST['task_id'] . "', '" . $_POST['userid'] . "', '" . addslashes($comments) . "', NOW())";
				mysqli_query($conn, $qrytrans) or die(mysqli_error($conn));

				// Update last updated timestamp
				$sqlUpd = "UPDATE task_content SET task_update_at = NOW() WHERE sno = '" . $_POST['task_id'] . "'";
				mysqli_query($conn, $sqlUpd) or die(mysqli_error($conn));

				// Get task details + creator + assigned employees in fewer queries
				$qry_taskdet = "SELECT tc.sno, tc.task, tc.status, tc.emp_id, tc.add_by, tc.add_date, tc.com_data, 
									   u.name AS creator_name, u.mobile AS creator_mobile, u.email AS creator_email
								FROM task_content tc
								LEFT JOIN user u ON tc.add_by = u.sno
								WHERE tc.sno = '" . $_POST['task_id'] . "'
								LIMIT 1";
				$task_result = mysqli_query($conn, $qry_taskdet) or die(mysqli_error($conn));
				$task = mysqli_fetch_assoc($task_result);

				$emp_ids = array_filter(array_map('trim', explode(',', $task['emp_id'])));

				//	print_r($emp_ids); die;
				// Fetch all assignees at once
				if (!empty($emp_ids)) {
					$in_clause = "'" . implode("','", $emp_ids) . "'";
					
					$qry_users = "SELECT sno, name, mobile, email FROM user WHERE sno IN ($in_clause)";
					$rs_users = mysqli_query($conn, $qry_users) or die(mysqli_error($conn));
					$assignees = [];
					while ($row = mysqli_fetch_assoc($rs_users)) {
						$assignees[] = $row;
					}
				} else {
					$assignees = [];
				}

				// --- WhatsApp Template Fetch Once ---
				if ($row_info['task_wttsup'] == 'Yes') {
					$qry_template = "SELECT * FROM whatsapp_template 
									 WHERE type='tasklog_alert' AND company_id='" . $_SESSION['company_id'] . "' 
									 LIMIT 1";
					$rs_template = mysqli_query($conn, $qry_template) or die(mysqli_error($conn));
					$wh_template = mysqli_fetch_assoc($rs_template);
				}

				// --- Email Template Fetch Once ---
				if ($row_info['email_alert_sup'] == 1 && $row_info['email_alert_user'] == 1) {
					$qry_email_temp = "
						SELECT * 
						FROM email_template 
						WHERE (company_id='" . $_SESSION['company_id'] . "' OR company_id=0)
						  AND type='Tasklog Alert'
						ORDER BY (company_id='" . $_SESSION['company_id'] . "') DESC, id DESC
						LIMIT 1";
					$rs_email_temp = mysqli_query($conn, $qry_email_temp) or die(mysqli_error($conn));
					$email_temp = mysqli_fetch_assoc($rs_email_temp);
				}

				// --- Loop over assignees ---
				
				$sent_whatsapp_numbers = [];
				
				//print_r($assignees); die;
				
				
				foreach ($assignees as $emp) {
					$name = $emp['name'];
					 $mobile = trim($emp['mobile']);
					$emp_email = $emp['email'];
					
					//echo $emp_email; die;
					if (!empty($wh_template) && !empty($mobile)) {
						
						 if (!empty($mobile) && in_array($mobile, $sent_whatsapp_numbers)) {
            continue;
        }
		
						$msg = str_replace(
							['#assignee_name', '#creator_name', '#create_date', '#task_id', '#task_headline', '#update_by', '#status', '#deadline', '#message'],
							[$name, $task['creator_name'], $task['add_date'], $_POST['task_id'], $task['task'], $_SESSION['user_name'], $task['status'], $task['com_data'], trim(strip_tags($comments))],
							$wh_template['content']
						);
						
						//echo $msg; die;
						send_whatsapp_msg_queqe($mobile, $wh_template['template_name'], $wh_template['type'], trim($msg));
						
						 $sent_whatsapp_numbers[] = $mobile;
					}

					if (!empty($email_temp)) {
						
						$email_messages = $email_temp['content'];
            $email_messages = str_replace('#mail_data', $a_temp_message, $email_messages);
						$email_messages = str_replace('#assignee_name', $name, $email_messages);
            $email_messages = str_replace('#task_id', $_POST['task_id'], $email_messages);
            $email_messages = str_replace('#status', $_POST['status'], $email_messages);
            $email_messages = str_replace('#update_by', $_SESSION['user_name'], $email_messages);
            $email_messages = str_replace('#message', trim($comments), $email_messages);
           // $email_messages = str_replace('#deadline', $deadline_formatted, $email_messages);
			
			//echo $email_messages; die;
			
						task_leadofy_mail_api(
							  'ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=',
							$email_temp['subject'],
							$emp_email,
							"1",
							$email_messages,
							"#",
							$row_info['sender_email_name'],
							$row_info['sender_email']
						);
					}
				 }
				}
    visited($_SERVER['REMOTE_ADDR'], 'Updated:Task Management/Updated Task ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

				echo "<script>alert('updated successfully!');window.location.assign('view_task.php?sno=" . $_REQUEST['sno'] . "');</script>";
			}
			?>



		<?php include '../admin/voice_text/voice_typing.php'; 
		
		
		$qry_task_content= "select status,com_data,add_by,m_id,company_id from task_content where sno='".base64_decode($_REQUEST['sno'])."'";
		$rs_task_sumr= mysqli_query($conn,$qry_task_content);
		$rowre_tasksummer= mysqli_fetch_assoc($rs_task_sumr);
		
		$m_id = $rowre_tasksummer['m_id'];
						   
						   if(!empty($m_id)){
						   $qry_pro = "select start_date,com_data from project_milestone where sno='$m_id'";
						   $rs_pro = mysqli_query($conn,$qry_pro);
						   $rowre_pro = mysqli_fetch_assoc($rs_pro);
						  $start_date = date('Y-m-d', strtotime($rowre_pro['start_date']));
					$end_date   = date('Y-m-d', strtotime($rowre_pro['com_data'])); 
						   }   
		
		
		?>

<style>
.mention-list {
    position: absolute;
    background: #fff;
    border: 1px solid #ddd;
    width: 250px;
    max-height: 200px;
    overflow-y: auto;
    z-index: 9999;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.mention-item {
    padding: 8px 10px;
    cursor: pointer;
    font-size: 14px;
}

.mention-item:hover {
    background-color: #e9f3ff;
    color: #1877f2;
}


</style>
              <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Comments</h3>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body task_log_area_max" style="overflow:auto;">
                          <form method="post" action="">
                            <input type="hidden" name="task_id" value="<?=base64_decode($_REQUEST['sno']);?>">
                            <input type="hidden" name="task_company_id" value="<?=$rowre_tasksummer['company_id'];?>">
                            <input type="hidden" name="userid" value="<?=$_SESSION['user_sno'];?>">
                            <textarea class="form-control editorTextarea" id="commentBox" name="comments" rows="4" required> </textarea>
							<div id="mentionBox" class="mention-list"></div>
							 <span onclick="startSpeechRecognition('commentBox')"><i class="fa fa-microphone"></i></span>
							 
							 
							 <?php

$permanent_statuses = [
    "New Open",
    "In Progress",
    "Completed"
];

$company_id = $_SESSION['company_id'];
$custom_list = [];

$q = mysqli_query($conn, "SELECT status_data FROM custom_task_status WHERE company_id='$company_id'");
if(mysqli_num_rows($q) > 0){
    $row = mysqli_fetch_assoc($q);
    $custom_list = json_decode($row['status_data'], true);
}
?>



							          <div class="col-md-4" style="margin-top: 10px;">
                                    <div class="form-group">
                                        <label class="control-label"> Status</label>
                                        <input type="hidden" name="old_status" value="<?php echo $rowre_tasksummer['status'];?>">
                                        <select id="status" class="form-control no-border-radius search_list" name="status">
                                             <?php
   
    foreach($permanent_statuses as $status){
        $selected = ($rowre_tasksummer['status'] == $status) ? 'selected' : '';
        echo "<option value='{$status}' {$selected}>{$status}</option>";
    }

   
    if(!empty($custom_list)){
        foreach($custom_list as $status){
            $selected = ($rowre_tasksummer['status'] == $status) ? 'selected' : '';
            echo "<option value='{$status}' {$selected}>{$status}</option>";
        }
    }
    ?>  
                                        </select>
                                    </div>
                                </div>
								
								
								<?php 
								$readonly = ($rowre_tasksummer['add_by'] != $_SESSION['user_sno']);
								?>
								
								         <div class="col-md-4" style="margin-top: 10px;">
                                    <div class="form-group">
                                        <label class="control-label">Task Deadline</label>
                                        <input type="hidden" name="old_deadline" value="<?php echo date('Y-m-d', strtotime($rowre_tasksummer['com_data'])); ?>">
										
										<?php 
										if(empty($m_id)){
										?>
										<input type="date" name="new_deadline" 
value="<?php echo date('Y-m-d', strtotime($rowre_tasksummer['com_data'])); ?>" 
class="form-control" <?php echo ($readonly ? 'readonly' : ''); ?>>

										<?php } else{?>
			<input type="date" name="new_deadline" 
value="<?php echo date('Y-m-d', strtotime($rowre_tasksummer['com_data'])); ?>" min="<?php echo $start_date; ?>" max="<?php echo $end_date; ?>" 
class="form-control" <?php echo ($readonly ? 'readonly' : ''); ?>>
										<?php } ?>
										
										
										

                                        
                                    </div>
                                </div>
							
                            <br>
                            <br>
                            <input type="submit" class="btn btn-primary pull-right" name="update_comments" value="Update">

                          </form>
                        </div>
                    </div>
                </div>
				
              </div>

                  <!--- Chat #END --->
				  
				 


              </div>
              
</div>
              <div class="col-md-12">
                <div class="box box-primary">
                  <div class="box-header">
                      <i class="ion ion-clipboard"></i>
                      <h3 class="box-title">Task Description</h3>
                  </div>
                  <div class="box-body">
                    <?php
                      $agg = "where sno='$task_sno' and  company_id='".$_SESSION['company_id'];
                      $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 1";   
                      $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
                      $row = mysqli_fetch_assoc($rstrans);
                      if($_SESSION['user_sno']!=$row['add_by']){
                          $readonly = 'disabled';
                          $readonly_check = 'readonly="true"';
                          $wysihtml5_readonly = true;
                      }else{
                          $readonly = '';
                          $readonly_check = '';
                          $wysihtml5_readonly = false;
                      }
                      ?>

                      <?php if($row['task_type'] !='Yes') { ?>
                        <div class="col-md-12">

                          <img src=""><?php

                            $firstFive = substr($row['content'], 0, 4);  // Get first 5 characters
                              if($firstFive == "data"){
								  
                                ?>
                                  <img src="<?php echo $row['content']; ?>">

                                <?php
                              }else{
                                $content = $row['content'];


if (is_string($content) && is_array(json_decode($content, true)) && (json_last_error() == JSON_ERROR_NONE)) {
    $contentArray = json_decode($content, true);
    echo implode('<br>', $contentArray);
} else {
    echo nl2br($content); 
}
                              }



                         ?></div>
                      <?php }else { ?>
                          <div class="col-md-12">
						  
						  
                              
                             <?php
							 if($row['task_type_new']!='Checklist-Task'){
							 echo nl2br($row['content']); 
							 }
							 
$d_st = json_decode($row['check_list_s'], true); 
$df = json_decode($row['checklist_content'], true); 
     $checklist_checks = json_decode($row['checklist_check'], true); 
		   //print_r($checklist_checks);

$_SESSION['old_content'] = $df;
$io = 0;

foreach ($df as $re) {
    $io++;
    $er = '';
    $checke = '';
    $text_st = '';

    
    if (is_array($d_st) && in_array($io, $d_st)) {
        $er = 'k_Tes';
        $text_st = 'Disabled';
        $checke = 'checked';
    }

    // Extracting task_id and task_text from content
    $parts = explode('-', $re, 2); // Splitting at the first "-"
	
      $task_id = isset($parts[0]) && is_numeric($parts[0]) ? trim($parts[0]) : ''; // Task ID (only numeric)
    $task_text = isset($parts[1]) ? trim($parts[1]) : $re; // Task Name (if no "-", use full string)
	
	//print_R($task_id);

    echo '<div class="row">
            <div class="form-group">
                <div class="col-md-12 pull-left">';

    if ($er == 'k_Tes') { 
	//echo "string";
        // Strike-through text if in check_list_s
        echo '<del><a href="view_task.php?sno=' . htmlspecialchars($task_id) . '" target="_blank">'
              . htmlspecialchars($task_id) . ' - ' . htmlspecialchars($task_text) .
             '</a></del>';
    } else { 
	$check_value = isset($checklist_checks[$io - 1]) ? $checklist_checks[$io - 1] : 0;
        if (!empty($task_id)) {
			if ($check_value == 1) {
            // Plain text with clickable link
            echo '<del><a href="#" target="_blank" onclick="openWindow(\'view_task.php?sno=' . base64_encode($task_id) . '\'); return false;">'
                  . htmlspecialchars($task_id) . ' - ' . htmlspecialchars($task_text) .
                 '</a></del>';
			}
			else{
			 echo '<a href="#" target="_blank" onclick="openWindow(\'view_task.php?sno=' . base64_encode($task_id) . '\'); return false;">'
                  . htmlspecialchars($task_id) . ' - ' . htmlspecialchars($task_text) .
                 '</a>';
			}	
			
        } else {
      
            $check_value = isset($checklist_checks[$io - 1]) ? $checklist_checks[$io - 1] : 0;

if ($check_value == 1) {
    echo '<del>' . htmlspecialchars($task_text) . '</del>';
} else {
    echo htmlspecialchars($task_text);
}

        }
    }

    echo '  </div>
            </div>
        </div>
        <div class="clearfix"></div>';
}


?>


                          </div>
                          </div>
                          
                          
                          <?php
                      }
                      ?>
                  </div>
                </div>
				<div class="col-md-4 task-detail-box-mob">
                  <div class="box box-primary task_log_area_max_575">

                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Task Details</h3>
                        </div>
                            <!-- /.box-header -->
                        <div class="box-body">
                           <?php
                            //print_r($_SESSION);
                            $agg = "where sno='$task_sno' and $user_id  company_id='".$_SESSION['company_id'];
                            $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 1";   
                            $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
                            while ($rowtrans = mysqli_fetch_array($rstrans))
                            {
                            
                                $a_down_link='';
                                if($rowtrans['task_file']) { 
                                  $link_file= "//".$_SERVER['HTTP_HOST']."/task_manage/".$rowtrans['task_file'];
                                  $a_down_link ="<a href='$link_file' download>Download</a>"; 
                                  
                                } 
                                $emp_name1 =$rowtrans['emp_id'];   
                                $user_id_arr = explode(",", $emp_name1);     

                                $emp_name =array_search($emp_name1,$emp_array);
                                $da_c =$rowtrans['com_date'];
                                if($rowtrans['com_date'] =='Custom Date'){
                                    $da_c =$rowtrans['com_data'];
                                }
                                ?>
                            <strong><i class="fa fa-book margin-r-5"></i> Task Id</strong>
                            <p class="text-muted"> <?php echo $rowtrans['sno'];?> </p><hr> 
							
							<?php 
							if($rowtrans['ticket_id']!=''){
								
							
							?>
							 <strong><i class="fa fa-book margin-r-5"></i> Ticket Id</strong>
                            <p class="text-muted"> <?php echo $rowtrans['ticket_id'];?> </p><hr> 
							<?php } ?>
                            
                            <strong><i class="fa fa-book margin-r-5"></i> Task Headline</strong>
                            <p class="text-muted"> <?php echo $rowtrans['task'];?> </p><hr> 

                            <!----Here to cut------>
                            <?php if($a_down_link) {?>
                            <strong><i class="fa fa-book margin-r-5"></i> Attachment</strong>
                            <p class="text-muted"> <?php echo $a_down_link;?> </p><hr>   
                            <?php }?>
                            <strong><i class="fa fa-clock-o margin-r-5"></i> Created On</strong>
                            <p class="text-muted"> <?php $c_day= date('d-m-Y',  strtotime($rowtrans['add_date'])); if($c_day ==date('d-m-Y')) { echo "Today"; }else{ echo $c_day;}?> </p><hr>  
                            <strong><i class="fa fa-clock-o margin-r-5"></i> Deadline <?php if($rowtrans['com_data'] ==date('d-m-Y')){ $da_c="Today"; }?></strong>
                            <p class="text-muted"> <?php echo $da_c;?> </p><hr>  
                            <strong><i class="fa fa-list margin-r-5"></i> Status</strong>
                            <p class="text-muted"> <?php if(!$rowtrans['status']) { echo "In Progress"; }else{ echo $rowtrans['status'];};?> </p><hr>  
                            <strong><i class="fa fa-leaf margin-r-5"></i> Category</strong>
                            <p class="text-muted"> <?php echo $rowtrans['category'];?> </p><hr>  
                            <strong><i class="fa fa-user margin-r-5"></i> Assignee</strong>
                            <p class="text-muted"> 
                              <ul>
                                <?php 
                                    foreach ($user_id_arr as $value) {
                                        $emp_name  = array_search($value, $emp_array);
                                        echo "<li>".$emp_name."</li>";
                                    }
                                    ?>
                              </ul> 
                            </p>
                              <?php } ?>
                        </div>
                  </div>
              </div>
                  
              </div>


            </div>
          </div>
        </section>
      </div>
 <?php include_once("footer.php"); ?>
 
    <script type="text/javascript">
            $(document).ready(function() {
                $('.editor112').summernote({
                    height: 140
                });
                  $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
                        checkboxClass: 'icheckbox_minimal-blue',
                        radioClass   : 'iradio_minimal-blue'
                      })
                
            });
			
			   function openWindow(url) {
    window.open(url, "_blank", "width=1400,height=600");
}

			
         </script>
		 <script>
	 document.getElementById("close_window").addEventListener("click", function() {
    window.close();
});
	</script> 
	
	 <script>
				  
				  document.addEventListener("DOMContentLoaded", function(){
				   let taskId = "<?= base64_decode($_REQUEST['sno']); ?>";
let assignees = [];

fetch("get_task_assignees.php?task_id=" + taskId)
.then(res => res.json())
.then(data => {
   assignees = data;
});

let textarea = document.getElementById("commentBox");
let mentionBox = document.getElementById("mentionBox");

textarea.addEventListener("keyup", function(e){
    let text = textarea.value;
    let cursorPos = textarea.selectionStart;

    let lastWord = text.substring(0, cursorPos).split(/\s+/).pop();

    if(lastWord.startsWith("@")){
        let keyword = lastWord.substring(1).toLowerCase();
        let filtered = assignees.filter(u => 
            u.name.toLowerCase().includes(keyword)
        );

        showMentions(filtered);
    } else {
        mentionBox.style.display = "none";
    }
});

function showMentions(list){
    if(list.length == 0){
        mentionBox.style.display = "none";
        return;
    }

    mentionBox.innerHTML = "";

    list.forEach(user => {
        let div = document.createElement("div");
        div.classList.add("mention-item");

        // display_username fallback logic
        let displayName = user.display_username && user.display_username.trim() !== ""
            ? user.display_username
            : user.name;

        div.innerText = displayName;
        div.onclick = () => insertMention(displayName);

        mentionBox.appendChild(div);
    });

    mentionBox.style.display = "block";
}


function insertMention(name){
    let text = textarea.value;
    let cursor = textarea.selectionStart;

    let before = text.substring(0, cursor).replace(/@\w*$/, '@' + name + ' ');
    let after = text.substring(cursor);

    textarea.value = before + after;
    mentionBox.style.display = "none";
}

 });

				  </script>
<?php
}  
?>