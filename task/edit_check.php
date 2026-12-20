<?php
include 'chklogin.php';
if ($val==1)
{
	


// error_reporting(E_ALL);
// ini_set('display_errors', '1');


//update repeat task 

$qry_task = "SELECT * FROM task_content WHERE task_type_new='Recurring-Task'";
$rowre_task = mysqli_query($db, $qry_task);

while($row = mysqli_fetch_assoc($rowre_task)) {

    $task_id = $row['sno'];
    $reccuring_type = $row['recurring_type'];

    if($reccuring_type == 'daily') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_date         = NULL,
            repeat_interval        = 1,
            repeat_unit            = NULL,
            repeat_count           = NULL,
            repeat_end_type        = NULL,
            repeat_end_on          = NULL,
            repeat_month           = NULL,
            repeat_weekly_days     = NULL
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'daily'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	    if($reccuring_type == 'weekly') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_date         = NULL,
            repeat_interval        = 1,
            repeat_unit            = NULL,
            repeat_count           = NULL,
            repeat_end_type        = NULL,
            repeat_end_on          = NULL,
            repeat_month           = NULL,
            repeat_weekly_days     = NULL
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'weekly'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }

    
		    if($reccuring_type == 'custom' && $row['repeat_unit']=='day' && $row['repeat_end_type']=='never') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_weekly_days     = NULL
            repeat_month           = NULL,
            repeat_end_on          = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
			    if($reccuring_type == 'custom' && $row['repeat_unit']=='day' && $row['repeat_end_type']=='on') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_weekly_days     = NULL
            repeat_month           = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='day' && $row['repeat_end_type']=='after') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_weekly_days     = NULL
            repeat_month           = NULL,
			 repeat_end_on          = NULL         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	
	//week 
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='week' && $row['repeat_end_type']=='never') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_month           = NULL,
            repeat_end_on          = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
			    if($reccuring_type == 'custom' && $row['repeat_unit']=='week' && $row['repeat_end_type']=='on') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_month           = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='week' && $row['repeat_end_type']=='after') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_month           = NULL,
			 repeat_end_on          = NULL         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	
	//month 
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='never') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            repeat_weekly_days         = NULL,
            recurring_end        	= NULL,
            repeat_end_on          = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
			    if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='on') {

        $qry_update = "
        UPDATE task_content 
        SET 
		
            recurring_days         = NULL,
            recurring_end        	= NULL,
			repeat_weekly_days         = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='after') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
			repeat_weekly_days         = NULL,  
			 repeat_end_on          = NULL         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	
	//year
	
	

	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='year' && $row['repeat_end_type']=='never') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            repeat_weekly_days         = NULL,
			repeat_month           = NULL,
            recurring_end        	= NULL,
            repeat_end_on          = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
			    if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='on') {

        $qry_update = "
        UPDATE task_content 
        SET 
		
            recurring_days         = NULL,
            recurring_end        	= NULL,
			repeat_weekly_days         = NULL,
			repeat_month           = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='after') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
			repeat_weekly_days         = NULL, 
			repeat_month           = NULL,			
			 repeat_end_on          = NULL         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
}


visited($_SERVER['REMOTE_ADDR'], 'Visited:Edit Checklist Task/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include "head.php";		/*----------*/
		/*-------------*/   include "header.php"; 	/*----------*/
		/*-------------*/   include "sidebar.php"; 	/*----------*/
		//==============================================================// 

		$task_details_qry= "select * from task_content where sno='".$_GET['task_id']."'";
		$rowre_qry= mysqli_query($db,$task_details_qry);
		$task_info= mysqli_fetch_assoc($rowre_qry);
		
		$contentItems = !empty($task_info['checklist_content']) ? json_decode($task_info['checklist_content'], true) : [];
		$checkeditems = !empty($task_info['checklist_check']) ? json_decode($task_info['checklist_check'], true) : [];
		
		
		
		$company_id = $_SESSION['company_id'];

if ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'admin_right') {
    $qry_chklist = "SELECT * FROM checklist_tasks WHERE company_id='$company_id' and edit_task='Yes' and user_id='".$_SESSION['user_sno']."'";
} else {
    $qry_chklist = "SELECT * FROM checklist_tasks WHERE company_id='$company_id' and edit_task='Yes' and user_id='".$_SESSION['user_sno']."'";
}

$qry_row = mysqli_query($db, $qry_chklist);
 ?> 
 <?php include '../admin/voice_text/voice_typing.php'; ?>
 <style>
@media only screen and (max-width: 900px) {
	.modal {
		top: 120px !important;
	}
}
@media screen and (max-width: 470px) {
       .button_div {
        width: 320px; /* Set the width to 320px for screens smaller than 470px */
        margin: 0 auto; /* Center it horizontally */
        text-align: center; /* Ensure the contents inside the div are centered */
    }
}
</style>

     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="#"><i class="fa fa-pencil"></i>Add New Checklist Task</a></li>
         </ol>
        </section>
		
		<style>
		.navbar-nav .cus-btn > a {
    background-color: #DD4B39;
   
}
			#close_window{
				display:none;
			}
			@media screen and (max-width:700px){
				#close_window{
				display:block;
			}
			.navbar-nav>li{
				position:relative;
				top:25px;
				left:30px;
				
			}
				
			}
			
			.content-header{
	text-align:center;
	margin-top:-20px !important;
}
@media only screen and (max-width: 900px) {
	
	.content-header{
		margin-top:10px !important;
		text-align:left;
	}
}
			</style>
		 <ul class="nav navbar-nav navbar-right">
            
           
              
			
			
			
			 <!-- <li class="" id=""><a id="close_window" style="">CloseX</a></li>-->
			
            <!---/ bulk Modal box-->
        </ul>
        <section class="content-header">
          <h1>Update Task</h1>
		    <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
        </section>
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form action="checklist-task_update_query.php" method="post" enctype="multipart/form-data" name="" id="add_checklist_task">
					<input type="hidden" name="task_id" value="<?php echo $_GET['task_id']?>">
					<input type="hidden" name="old_category" value="<?php echo $task_info['category']?>">
					<input type="hidden" name="old_assignee" value="<?php echo $task_info['emp_id'];?>">  
					<input type="hidden" name="old_image" value="<?php echo $task_info['task_file'];?>">   
                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Update Task (Task ID:<?php  echo $_GET['task_id']?>)</h3>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                              

                                      
                                    
                                   
                               
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Task Headline <span style="color:red">*</span></label>
                                        <input type="hidden" name="old_task" value="<?= $task_info['task']?>">
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" name="task" required value="<?= $task_info['task']?>" id="output">
										
										<?php include_once '../admin/voice_text/voice_typing.php'; ?>
                                      </div>
                                    </div>
									
									
									                   <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Task details <span style="color:red">*</span></label>
                                        <?php
$content = $task_info['content'];
$content = preg_replace('/<\s*\/?(p|div|br)\s*[^>]*>/i', "\n", $content);
$content = strip_tags($content);
$content = trim(preg_replace("/\n+/", "\n", $content));

$readonlyss = ($task_info['add_by'] != $_SESSION['user_sno']);
?>

<textarea id="input2" class="form-control" name="task_details" rows="4" cols="200" <?php echo ($readonlyss ? 'readonly' : ''); ?>>
<?php echo htmlspecialchars($content); ?>
</textarea>
									<?php if($readonlyss!='disabled'){?>
										<span onclick="startSpeechRecognition('input2')"><i class="fa fa-microphone"></i></span>
									<?php } ?>
										
                                       <div style="display:none"> <input type="hidden" name="old_task_details" value="<?php echo htmlspecialchars($row['content']);?>"></div>
                                    </div>
                                </div>
									
									
									
                                    
									<div class="col-md-12">
 <label>Add Check List Item <span style="color:red">*</span></label> 
<div class="button_div"> 

                 <button class="bg-primary" type="button" style="float: right;" id="addrowss">Add New List</button> <?php
	  if ($_SESSION["level"] == "admin" || $_SESSION["level"] =='admin_right'){ 
		  ?>
	<!-- <button class="bg-primary" type="button" 
    style="float: right; margin-right:5px;" 
    onclick="openWindow('all_task.php?p=1&page=edit')">
   Add General Task in List
</button>-->
</div>

	  <?php } ?>
	 <?php $task_id = isset($_GET['task_id']) ? $_GET['task_id'] : ''; ?>
<button class="bg-primary" type="button" style="float: right; margin-right: 5px;" onclick="openWindow('add_task.php?task_type=sub_task&task_sn=<?= $task_id ?>')">Add New Subtask</button>

                  <table class="table" id="addedRowss" style="margin-top:10px">
        <tbody id="tableBodys">
    <?php while ($row = mysqli_fetch_assoc($qry_row)) {
        $task_id_subject = $row['task_id_subject'];
        preg_match('/^\d+/', $task_id_subject, $matches);
        $task_id = isset($matches[0]) ? intval($matches[0]) : 0;
        
        if ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'admin_right') {
            $show_task = true;   
        } else {
			$user_sno=$_SESSION['user_sno'];
           
             $qry_task_details = "SELECT * FROM task_content WHERE FIND_IN_SET('$user_sno', emp_id) AND sno='$task_id'";
            $task_details = mysqli_query($db, $qry_task_details);
            $show_task = mysqli_num_rows($task_details) > 0;
        }
        
        if ($show_task) {
            ?>
            <tr>
               <td style="display: flex; align-items: center; gap: 5px; width: 100%;">
                    <a href="#" onclick="openWindow('view_task.php?sno=<?php echo base64_encode($task_id); ?>'); return false;" style="flex: 1;">
                        <input type="text" class="form-control" name="content[]" value="<?php echo htmlspecialchars($row['task_id_subject']); ?>" required style="width: 100%;">
                    </a>
					
					                        

                </td> 
				 <input class="hidden" type="text" name="newly_task[]" value="0"> 
				
				<td><a class="btn btn-danger btn-xs fa fa-remove ibtnDel" data-id="<?php echo $row['id']?>"></a></td>
             
            </tr>
            <?php
        }
    } ?>
</tbody>
      </table>
	 
 </div>
 
				 <input class="hidden" type="text" name="old_content" value='<?php echo  $task_info['checklist_content']?>'>
 
 

 
 <style>
								.control-label {
    display: inline-block !important;
    margin-right: 10px;
}
.tasktype-row {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

</style>
								<input type="hidden" name="old_task_type" value="<?php echo $task_info['task_type_new']?>">
                                   <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"> Task Type <span style="color:red">*</span></label>
                                        <div class="tasktype-row">
                                             <label>
                                            <input type="radio" value="General-Task" name="task_type" <?php if($task_info['task_type_new']=='General-Task'){echo 'checked';}?>>
                                            General Task
                                          </label>

                                          <label>
                                           <input type="radio" value="Ongoing-Task" name="task_type" <?php if($task_info['task_type_new']=='Ongoing-Task'){echo 'checked';}?>>
                                            Ongoing Task
                                          </label>

                                          <label>
                                              <input type="radio" value="Recurring-Task" name="task_type" <?php if($task_info['task_type_new']=='Recurring-Task'){echo 'checked';}?>>
                                            Recurring Task
                                          </label>
                                          </label>
                                        </div>

                                    </div>
                                    </div>
									
						<?php
$recurring_type  = $task_info['recurring_type'] ?? '';
$recurring_days  = $task_info['recurring_days'] ?? '';
$recurring_date  = $task_info['recurring_date'] ?? '';
$recurring_end   = $task_info['recurring_end'] ?? '';
$recurring_time  = $task_info['recurring_time'] ?? '';
$task_type       = $task_info['task_type_new'] ?? '';
$daysArray = explode(',', $recurring_days);

$repeat_weekly_days  = $task_info['repeat_weekly_days'] ?? '';
$daysArrayrepeat = explode(',', $repeat_weekly_days);
?>
									
	<div id="recurringSection"
    style="margin-top:20px; 
     display:<?php echo ($task_type == 'Recurring-Task') ? 'block' : 'none'; ?>;">

    <input type="hidden" name="is_recurring" value="1">

    <!-- Repeat Type -->
	<div class="col-md-6">
    <div class="form-group">
        <label>Repeat Type</label>
        <select name="repeat_type" id="repeat_type" class="form-control" onchange="handleRepeatType()">
            <option value="">Select Repeat Type</option>
            <option value="daily" <?php if($recurring_type=='daily') echo 'selected'; ?>>Every Day</option>
            <option value="weekly" <?php if($recurring_type=='weekly') echo 'selected'; ?>>Weekly</option>
            <option value="custom" <?php if($recurring_type=='custom') echo 'selected'; ?>>Custom Date</option>
        </select>
    </div>
    </div>

    <!-- Weekly Days -->
    <div id="weekly_days" class="col-md-6" style="margin-top:18px; display:<?php echo ($recurring_type=='weekly')?'block':'none'; ?>;">
        <label>Select Days</label><br>
        <?php
        $days = ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
        foreach($days as $day){
            $checked = in_array($day, $daysArray) ? 'checked' : '';
            echo "<label><input type='checkbox' name='repeat_days[]' value='$day' $checked> $day</label> ";
        }
        ?>
    </div>

    <!-- ✅ Custom Card -->
    <div id="custom_date" 
         style="display:<?php echo ($recurring_type=='custom')?'block':'none'; ?>;">

        

        <!-- Repeat Interval -->
        <div class="form-group row">
            <div class="col-md-6">
                <label>Repeat Every</label>
                <div style="display:flex; gap:10px;">
                    <input type="number" name="repeat_interval" value="<?php echo $task_info['repeat_interval']?>" 
                           min="1" class="form-control" style="width:80px;">

                   <select name="repeat_unit" id="repeat_unit" class="form-control" onchange="handlerepeatunit()">
                        <option value="day" <?php if($task_info['repeat_unit']=='Day'){echo 'selected';}?>>Day</option>
                        <option value="week" <?php if($task_info['repeat_unit']=='week'){echo 'selected';}?>>Week</option>
                        <option value="month" <?php if($task_info['repeat_unit']=='month'){echo 'selected';}?>>Month</option>
                        <option value="year" <?php if($task_info['repeat_unit']=='year'){echo 'selected';}?>>Year</option>
                    </select>
                </div>
            </div>

          
        </div>
		
		
		   <div id="repeat_weekly_days" class="col-md-6" style="display:<?php if($task_info['repeat_unit']=='week'){echo 'selected';}?>;margin-top:10px;"> 
		   <div class="form-group">
        <label>Select Days</label><br>
        <?php
        $days = ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
        foreach($days as $day){
            $checked = in_array($day, $daysArrayrepeat) ? 'checked' : '';
            echo "<label><input type='checkbox' name='repeat_weekly_days[]' value='$day' $checked> $day</label> ";
        }
        ?></label>
    </div>
    </div>
	
	<div id="repeat_month" class="col-md-6" style="display:<?php if($task_info['repeat_unit']=='month'){echo 'selected';}?>;">
			<div class="form-group">	
	  <select name="repeat_month" id="" class="form-control">
	  
               <option><?php echo $task_info['repeat_month']?></option>
               <option>Monthy on day <?php echo date('d')?></option>
               <option>Monthy on fourth <?php echo date('l');?></option>
               <option>Monthy on last <?php echo date('l');?></option>
                 </select>
					</div>
					</div>

        <!-- End Options -->
		<div class="col-md-6">
        <div class="form-group mt-3">
            <label>Ends</label><br>

            <label>
                <input type="radio" name="repeat_end_type" value="never" <?php if($task_info['repeat_end_type']=='never'){echo 'checked';}?> checked>
                Never
            </label><br>

            <label>
                <input type="radio" name="repeat_end_type" value="on" <?php if($task_info['repeat_end_type']=='on'){echo 'checked';}?>>
                On
                <input type="date" name="repeat_end_on" value="<?php echo $task_info['repeat_end_on']?>">
            </label><br>

            <label>
                <input type="radio" name="repeat_end_type" value="after" <?php if($task_info['repeat_end_type']=='after'){echo 'checked';}?>>
                After
                <input type="number" name="repeat_count" min="1" value="<?php echo $task_info['repeat_count'];?>" style="width:80px;"> occurrences
            </label>
        </div> 
        </div>
    </div>
	
<!-- ✅ End Date Only for Daily & Weekly -->
<div id="end_date_block" class="col-md-6" 
     style="display:<?php echo ($task_info['recurring_type'] == 'weekly' || $task_info['recurring_type'] == 'daily') ? 'block' : 'none'; ?>;">
    <div class="form-group">
        <label>Repeat End Date</label>
        <input type="date" name="repeat_end_date" class="form-control" 
               value="<?php echo $task_info['recurring_end']; ?>">
    </div>
</div>


    <!-- Run Time for Non-Custom -->
    <div class="col-md-6" id="" style="">
	 <div class="form-group">
        <label>Run Time</label>
        <input type="time" name="recurring_time" class="form-control" value="<?php echo $task_info['recurring_time']?>">
    </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    let recurringSection = document.getElementById("recurringSection");

    // Check which radio is already selected
    let selectedType = document.querySelector("input[name='task_type']:checked");

    if (selectedType && selectedType.value === "Recurring-Task") {
        recurringSection.style.display = "block";
    } else {
        recurringSection.style.display = "none";
    }
	
	    

    // Change par bhi work kare
    document.querySelectorAll("input[name='task_type']").forEach(function(radio){
        radio.addEventListener("change", function(){
            if (this.value === "Recurring-Task") {
                recurringSection.style.display = "block";
            } else {
                recurringSection.style.display = "none";
            }
        });
    });
});

// Repeat type onchange
function handleRepeatType() {
	    let endDate = document.getElementById("end_date_block");
    let type = document.getElementById("repeat_type").value;

    document.getElementById("weekly_days").style.display =
        (type === "weekly") ? "block" : "none";

    document.getElementById("custom_date").style.display =
        (type === "custom") ? "block" : "none";
		
		
		if (type === "daily") {
        endDate.style.display = "block";
        
    }

    if (type === "weekly") {
        
        endDate.style.display = "block";
       
    }
	
	if (type === "custom") {
        
        endDate.style.display = "none";
       
    }
	
	
}

function handlerepeatunit(){
	let repeat_unit = document.getElementById("repeat_unit").value;
	let repeat_weekly_days = document.getElementById("repeat_weekly_days");
	let repeat_month = document.getElementById("repeat_month");
	if (repeat_unit === "week") {
        repeat_weekly_days.style.display = "block";  
       
    }
	else{
		 repeat_weekly_days.style.display = "none";  
	}
	
	if(repeat_unit === "month"){
		repeat_month.style.display = "block";
	}
	else{
		 repeat_month.style.display = "none";  
	}
}
</script>


                               
                              
                                
                                 <div class="col-md-6">
                                    <div class="form-group">
                                      <label class="control-label"> Attachment</label>                                     
                                      <input class="form-control no-border-radius" type="file" accept="image/*" name="task_file"  autocomplete="off" id="fileToUpload1">
									   <small class="form-text text-muted">
            Only image files are allowed (jpg, jpeg, png, WEBP). Maximum size: 2MB.
        </small>
                                    </div>
                                </div>
								
								<script>
document.getElementById('fileToUpload1').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    const maxSize = 2 * 1024 * 1024;
    if (!allowedTypes.includes(file.type)) {
        alert('Invalid file type. Only jpg, jpeg, png, WEBP are allowed.');
        this.value = '';
        return;
    }
	
    if (file.size > maxSize) {
        alert('File is too large. Maximum allowed size is 2MB.');
        this.value = '';
        return;
    }
});
</script>
								
								              <div class="col-md-6">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Customer <span style="color:red">*</span></label>
                                            <select  class="form-control no-border-radius search_list" name="Customer" required >
										  <!--<option>Select Customer</option>-->
                                            <?php
                                                $qrytra = "select * from customer where company_id='" . $_SESSION['company_id'] . "'  order by name";
                                                $rstr   = mysqli_query($db,$qrytra) or die(mysqli_error($db));
                                                while ($rst = mysqli_fetch_assoc($rstr)) {
                                                    if ($rst['name'] == $task_info['cust_id']) {
                                                        # code...
                                                    ?>
                                                    <option selected value="<?php echo $task_info['cust_id'] ?>"><?php echo  $task_info['cust_id'] ?></option>
                                                    <?php
                                                    }
													else{
														?>
														<option value="<?php echo $task_info['cust_id']?>"><?php echo $task_info['cust_id']?></option>
														<?php
													}
                                                    ?>
                                                    

                                                    <option value="<?php echo $rst['name']; ?>"><?php echo $rst['name']; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                  </div>
								  
								   
								  
<style>
								.control-label {
    display: inline-block !important;
    margin-right: 10px;
}
.deadline-row {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

</style>
          
                                <div class="col-md-12" style="margin-bottom: 10px;">
                                    <label class="control-label"> Deadline <span style="color:red">*</span>:- <label>
                                    <div class="deadline-row">
                                        <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" value="Today"
                                                <?php echo ($task_info['com_date']=='Today')?"checked":"";?> <?php echo $readonly; ?>>
                                            Today
                                        </label>

                                        <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" value="ASAP"
                                                <?php echo ($task_info['com_date']=='ASAP')?"checked":""; ?> <?php echo $readonly; ?>>
                                            ASAP
                                        </label>
                                       <!-- <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date"
                                                value="Ongoing"
                                                <?php echo ($task_info['com_date']=='Ongoing')?"checked":"";?> <?php echo $readonly; ?>>
                                            Ongoing
                                        </label>-->
                                        <label>
                                            <input type="radio" onclick="cu_date()" name="com_date"
                                                value="Custom Date"
                                                <?php echo ($task_info['com_date']=='Custom Date')?"checked":""; ?> <?php echo $readonly; ?>>
                                            Custom Date  
                                        </label>
                                        <?php
                                        $styles = 'display: none';
                                        $com_data = '';
                                        if($task_info['com_date']=='Custom Date'){
                                            $styles = "display: inline-block;margin-top:10px;";
                                            $com_data = $task_info['com_data'];
                                        }
                                        ?>
                                        <label style="<?php echo $styles;?>" id="cus_date">
                                            <input class="form-control no-border-radius" type="text" name="com_data"
                                                id="com_date" autocomplete="off" placeholder="Custom Date"
                                                value="<?php echo $com_data;?>" <?php echo $readonly; ?>>
                                        </label>
                                    </div>
                                    <input type="hidden" name="old_com_date" value="<?php echo $task_info['com_date'];?>">
                                </div>
                   
								  
								                  <div class="col-md-6" style="margin-bottom: 10px;">
                                    <div class="form-group">
                                        <label class="control-label"> Status <span style="color:red">*</span></label>
                                        <input type="hidden" name="old_status" value="<?php echo $task_info['status'];?>">

                                        <select id="status" class="form-control no-border-radius search_list" name="status">
                                            <option value="New Open" <?php if ($task_info['status'] == 'New Open'){echo 'selected';} ?>>New Open</option>
                                            <option value="Outsource Task" <?php if ($task_info['status'] == 'Outsource Task'){echo 'selected';} ?>>Outsource Task</option>
                                            <option value="In Progress" <?php if ($task_info['status'] == 'In Progress'){echo 'selected';} ?>>In Progress</option>
                                            <option value="Completed" <?php if ($task_info['status'] == 'Completed'){echo 'selected';} ?>>Completed</option>
                                            <option value="Hold" <?php if ($task_info['status'] == 'Hold'){echo 'selected';} ?>>Hold</option>
                                            <option value="Vendor Pending" <?php if ($task_info['status'] == 'Vendor Pending'){echo 'selected';} ?>>Vendor Pending</option>
                                            <option value="Approval Pending" <?php if ($task_info['status'] == 'Approval Pending'){echo 'selected';} ?>>Approval Pending</option>
                                            <option value="Outsource Task" <?php if ($task_info['status'] == 'Outsource Task'){echo 'selected';} ?>>Outsource Task</option>
                                            <option value="Terminated" <?php if ($task_info['status'] == 'Terminated'){echo 'selected';} ?>>Terminated</option>
                                            <option value="Still Pending" <?php if ($task_info['status'] == 'Still Pending'){echo 'selected';} ?>>Still Pending</option>
											 <option value="Technically Done" <?php if ($task_info['status'] == 'Technically Done'){echo 'selected';} ?>>Technically Done</option>
                                        </select>
                                    </div>
                                </div>
								
								              <div class="col-md-6">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius ">Select Category <span style="color:red">*</span></label>
                                           <select class="form-control no-border-radius search_list" name="category" required="">
                                            <option value="<?php echo $task_info['category'];?>"><?php echo $task_info['category'];?></option> 
                                            <?php
                                            $qrytransv="select * from task_category_normalized where company_id='".$_SESSION['company_id']."'";
    $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
      while($rowre= mysqli_fetch_assoc($rstransv)){
   
        ?>
		<option value="<?php echo $rowre['category_name']?>"><?php echo $rowre['category_name']?></option>
		<?php
    }
   
    ?>
    
	
                                            <!-- <optgroup  id="category" label="Unselected Category"> 
                                            </optgroup> -->
                                      </select>
                                        </div>
                                    </div>
								
								
								  <div class="col-md-12">
                                        <label class="control-label no-border-radius">Assignee(Collaborator) <span style="color:red">*</span></label>
                                        <div class="form-group">
                                    <select id="example-single" multiple="multiple"
                                        class="form-control no-border-radius" name="Assignee[]">
                                        <?php 
                                            $qrytra="select * from user where company_id='".$_SESSION['company_id']."' and user_status='Active' order by name";
                                            $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
                                            //$assign='';
                                            $selected_array = explode(",", $task_info['emp_id']);
                                            while($rst = mysqli_fetch_assoc($rstr))
                                            {
                                                $act = '';
                                                if (in_array($rst['sno'], $selected_array))
                                                {
                                                    $act = 'selected';
                                                }
                                                ?>
                                                <option value="<?php echo $rst['sno']; ?>" <?php echo $act; ?>>
                                                    <?php echo $rst['display_username']; ?></option>
                                                <?php
                                            }
                                        ?>
                                    </select>
                                        </div>
                                    </div>
                      
                                    <?php if($_SESSION['level'] !='user'){ ?>
                                    <!--<div class="col-md-1">
                                        <label class="control-label no-border-radius col-md-12">&nbsp;</label>
                                        <span class="btn btn-primary btn-sm" onclick="a_category();"><i class="fa fa-plus"></i></span>
                                    </div>-->
                                    <?php } ?>
                                    
                                
								     <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Comments <span style="color:red">*</span></label>
                                        <textarea class="form-control editorTextarea" id="input2" name="comment" rows="5"></textarea>
										<span onclick="startSpeechRecognition('input2')"><i class="fa fa-microphone"></i></span>
                                    </div>
                                </div>
                                
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-primary pull-right">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </section>
        <!--END TAB INFO-->
      </div>
    <!-- End : Your page Content -->
    <!--- Category ----------->
    <div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document" >
            <div class="modal-content">
                <div class="modal-body col-md-12">
                    <?php include_once("add_category.php"); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--- Category ----------->
     
     <?php include_once("footer.php"); ?>
   <!----------------------- Start : Your page Content ----------------------->
     <script type="text/javascript">
	 
	 $(document).ready(function(){
    $("#add_checklist_task").submit(function(e){
        var isValid = true; 
        var errorMessage = ""; 

       
       // var comment = $.trim($("#editor100").val());
        var assignee = $("#example-single").val();

      
       

        
        // if(comment === "") {
            // errorMessage += "❌ Please fill Task Comment.\n";
            // isValid = false;
        // }

       

        
        if(assignee === null || assignee.length === 0) {
            errorMessage += "❌ Please select at least one Assignee.\n";
            isValid = false;
        }

       
        if(!isValid) {
            alert(errorMessage);
            e.preventDefault();
        }
    });
});



            function cu_date(){
                $('#cus_date').show();
            }
            function cu_date_h(){
                $('#cus_date').hide();
            }
        function a_category(){
            $('#categoryModal').modal('show');
        }
        function add_category(){
            var t_category =$('#ad_category').val();
            if(t_category ==''){
               $('#ad_category').focus();
               $('#categoryModal').modal('show');
            }else{
                 var dt="category="+t_category+"&c_type=add";
                $.ajax({
                   url: 'list_category.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   processData: false,
                   data: dt, 
                  success: function(result){ 
                       $('#category').html(result.cat_msg);
                        $('#categoryModal').modal('hide');
                        $('#ad_category').val('');
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });
            }
            
        }
        list_category();
        function list_category(){
        //        var t_category =$('#category').val();
         var dt="c_type=list";
         $.ajax({
            url: 'list_category.php',
            type: 'GET',
            cache: false,
            contentType: false,
            processData: false,
            data: dt, 
           success: function(result){ 
                $('#category').html(result.cat_msg);
            },
            error: function (e){
                alert(JSON.stringify(e));
            }
        });
    }
 
 </script> 
<script>
/*$(function() {
$('#com_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#com_date').datepick();
});*/
</script>
<script type="text/javascript">
//    function GetDynamicTextBox(value){
//    return ' <div class="col-md-12"><label class="control-label">&nbsp;</label><div class="row"><div class="form-group"><div class="form-group col-md-9"><input class="form-control no-border-radius" placeholder="Task" type="text" name="task[]" > </div>' +
//    ' ' + 
//    '<div class="form-group col-md-3"><input class="btn btn-sm btn-danger" type="button" value="Remove" onclick = "RemoveTextBox(this)" /></div></div></div></div>'
//    }
    function GetDynamicTextBox(value){
      return '<div class="col-md-11"><div class="form-group"> ' + 
      '<input class="form-control no-border-radius" placeholder="" type="text" name="content[]" ></div></div> ' + 
      '<div class="form-group col-md-1"><span class="btn btn-sm btn-danger" type="button"  onclick = "RemoveTextBox(this)" ><i class="fa fa-trash"></i></span></div>'
    }
    function AddTextBox() {
       var div = document.createElement('DIV');
       div.innerHTML = GetDynamicTextBox("");
       document.getElementById("TextBoxContainer[]").appendChild(div);
    }

    function RemoveTextBox(div) {
        var dd=div.parentNode;
        document.getElementById("TextBoxContainer[]").removeChild(dd.parentNode);
    }

    function RecreateDynamicTextboxes() {
       var values = eval('<%=Values%>');
       if (values != null) {
           var html = "";
           for (var i = 0; i < values.length; i++) {
               html += "<div>" + GetDynamicTextBox(values[i]) + "</div>";
           }
           document.getElementById("TextBoxContainer[]").innerHTML = html;
       }
    }
    window.onload = RecreateDynamicTextboxes;
</script>
<script type="text/javascript" src="<?php echo SITE_URL;?>js/jquery.validate.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-multiselect.css">
<script src="<?php echo SITE_URL;?>js/bootstrap-multiselect.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-wysihtml5.css">
<script src="<?php echo SITE_URL;?>js/wysihtml5-0.3.0.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-wysihtml5.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL;?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#check_list_task').validate({ 
            ignore: "input[type=hidden]",
            rules: {
                task: {
                    required: true,
                },
                "content[]": {
                    required: true,
                },
                com_date: {
                    required: true,
                },
                "Assignee[]": {
                    required: true,
                },
            },
            messages :{
                task : {
                    required : 'Please enter task headline'
                },
                "content[]": {
                    required: 'Please enter checklist item',
                },
                com_date: {
                    required: 'Please enter task deadline date'
                },
                "Assignee[]": {
                    required: 'Please select atlease one assignee'
                },
            },
            errorElement: "em",
            errorPlacement: function(error, element) {
                console.log(element.prop("type"))
                error.addClass("help-block");
                if (element.prop("type") === "checkbox") {
                    error.insertAfter(element.parent("label")); 
                }else if(element.prop("type") == "select-multiple"){
                    error.insertAfter(element.parent("div"));
                }else if(element.prop("type") == "textarea"){
                    error.insertAfter(element.parent("div"));
                }else {
                    error.insertAfter(element);
                }
            },
        });

       $('#example-single').multiselect({
    includeSelectAllOption: true,
    enableFiltering: true,
    enableCaseInsensitiveFiltering: true,
    filterPlaceholder: 'Search...',
    buttonWidth: '100%',
    maxHeight: 260,
    dropUp: true
});

var date_select = '<?php echo $com_data;?>';
    $("#com_date").datetimepicker();
    $('#com_date').val(date_select);

        $('.checklist_task_content').on('keypress', function (e) {
          var ingnore_key_codes = [34, 39];
          if ($.inArray(e.which, ingnore_key_codes) >= 0) {
              e.preventDefault();
              $(".error").html("only valid characters are allowed").show();
          } else {
              $(".error").hide();
          }
        });

        $('.checklist_task_content').on('paste', function () {
            var element=$(this);
            setTimeout(function () {
              element.val(element.val().replace(/['"]/g, ""));
            }, 1);
        });
    });
</script>

<script>
$(document).ready(function () {   
    var contentItems = <?php echo json_encode($contentItems); ?>;
    var checkeditems = <?php echo json_encode($checkeditems); ?>;
    contentItems.forEach(function (item, index) {
        addRow(item, index); 
    });

    $("#addrowss").on("click", function () {
        addRow("", contentItems.length); 
    });

    $("#addedRowss").on("click", "#ibtnDel", function () {
        $(this).closest("tr").remove();  
    });

    function addRow(value, index) {
        var newRow = $("<tr>");
        var cols = "";
		
		var taskIdMatch = value.match(/^(\d+)-/);
    var taskId = taskIdMatch ? taskIdMatch[1] : "";
    var encodedTaskId = taskId ? btoa(taskId) : "";

    cols += '<td style="width:800px">';

if (taskId) {
        // Agar task ID hai to clickable banayenge (new window me open)
        cols += '<a href="#" onclick="openTaskWindow(\'' + encodedTaskId + '\'); return false;" class="task-link" style="display: block; width: 100%;">';
        cols += '<input class="form-control task-content" type="text" name="content[]" placeholder="Enter Checklist item" value="' + value + '" readonly />';
        cols += '</a>';
    }  else {
        // Agar task ID nahi hai to normal input rahega
        cols += '<input class="form-control task-content" type="text" name="content[]" placeholder="Enter Checklist item" value="' + value + '" />';
    }

    cols += '</td>';
        var checked = checkeditems[index] == 1 ? 'checked' : ''; 
        cols += '<td><input class="" type="checkbox" name="completed_task[' + index + ']" value="' + index + '" ' + checked + '></td>'; 
        cols += '<td><button class="btn btn-danger btn-xs fa fa-remove" type="button" id="ibtnDel"></button></td>';
        newRow.append(cols);
        $("#addedRowss").append(newRow); 
if (checkeditems[index] == 1) {
            newRow.find(".task-content").css("text-decoration", "line-through");
        }        
    }
});

	
	$(document).ready(function() {
    $('#editor100').summernote({
        height: 200
    });
});


function openTaskWindow(taskId) {
    var url = "view_task.php?sno=" + taskId;
    window.open(url, "TaskWindow", "width=1200,height=600,resizable=yes,scrollbars=yes");
}

</script>
<script>
let openedTabs = {}; 
function openWindow(url) {      
    var screenWidth = window.screen.availWidth;
    var screenHeight = window.screen.availHeight;

    var width = screenWidth * 0.8;  // 80% width
    var height = screenHeight * 0.8; // 80% height

    var left = 0;
    var top = 0;

   if (openedTabs[url] && !openedTabs[url].closed) {
        openedTabs[url].focus(); 
    } else {
        openedTabs[url] = window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
    }
}
</script>


 <script>
 $(document).on("click", ".ibtnDel", function () {
    var taskId = $(this).data("id"); 
    var row = $(this).closest("tr"); 

    if (confirm("Are you sure you want to delete this task permanently?")) {
        $.ajax({
            url: "delete_checklisttask.php", 
            type: "POST",
            data: { id: taskId },
            success: function (response) {
                if (response == "success") {
                    row.remove(); 
					alert('Task deleted successfully');
                } else {
                    alert('Task deleted successfully');
					location.reload();
                }
            }
        });
    }
});

 </script>
 <script>
	 document.getElementById("close_window").addEventListener("click", function() {
    window.close();
});
	</script> 
	
	<script>
	$(document).ready(function() {
			$('.search_list').select2();
			
		}); 
</script>	

<?php
}  
?>