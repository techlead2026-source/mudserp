<?php
include 'chklogin.php';
if ($val==1)
{

ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);


visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Add Task Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);	 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include "head.php";		/*----------*/
		/*-------------*/   include "header.php"; 	/*----------*/
		/*-------------*/   include "sidebar.php"; 	/*----------*/
		//==============================================================// 
		
		$qry_user= "select sno,name,display_username from user where userid='".$_SESSION['user_id']."'";
	$qry_info_u= mysqli_query($conn,$qry_user);
	$user_name= mysqli_fetch_assoc($qry_info_u);
	

//include "task.php"; 
$user_sno = $_SESSION['user_sno'];
$company_id = $_SESSION['company_id'];

if ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'admin_right') {
    $qry_chklist = "SELECT * FROM checklist_tasks WHERE company_id='$company_id' and user_id='".$_SESSION['user_sno']."'";
} else {
    $qry_chklist = "SELECT * FROM checklist_tasks WHERE company_id='$company_id' and user_id='".$_SESSION['user_sno']."'";
}

$qry_row = mysqli_query($conn, $qry_chklist);

 ?> 
 <style>
 .content-header{
	text-align:center;
	margin-top:-20px !important;
}
@media only screen and (max-width: 900px) {
	.modal {
		top: 120px !important;
	}
	.content-header{
		margin-top:20px !important;
		text-align:left;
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
                <li><a href="#"><i class="fa fa-pencil"></i>Add New Task</a></li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Add New Task</h1>
		   <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
        </section>
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form action="checklist-task_query.php" method="post" enctype="multipart/form-data" name="" id="">
					<input type="hidden" name="task_type" value="Yes" />
					<?php 
if (isset($_GET['task_type']) && $_GET['task_type'] == 'sub_task') {

    ?>
    <input type="hidden" name="sub_task" value="Sub-Task">
    <?php

    if (isset($_GET['task_sn'])) {
        ?>
        <input type="hidden" name="task_sn" value="<?php echo htmlspecialchars($_GET['task_sn']); ?>">
        <?php
    }
}
?>

       <?php
                                    //echo "@@2";
                                    $ticket_id = '';
                                    if(isset($_GET['s_id']) && $_GET['s_id']!=""){
                                        $ticket_id = $_GET['s_id'];
                                        $sql = "SELECT * FROM support_tktdetails where tkt_id={$ticket_id} LIMIT 1";
                                        //$result = mysqli_query($conn,$sql, $link) or die(mysqli_error());
                                        $result = mysqli_query($conn,$sql) or die (mysqli_error($conn));                                                                               
                                        $ticket_row = mysqli_fetch_assoc($result);
										$cust_id= $ticket_row['cust_id'];
										$qry_cst= "select name from customer where email='$cust_id' and company_id='".$_SESSION['company_id']."'";
										$rowre_cst= mysqli_query($conn,$qry_cst);
										$rowcus= mysqli_fetch_assoc($rowre_cst);
										$customer_name= $rowcus['name']; 
                                        ?>
                                        <input type="hidden" name="ticket_id" value="<?php echo $ticket_id; ?>">
                                        <?php                                                                                                   
                                    }
									
									$milestone_start_date = '';
									$milestone_end_date   = '';
							         if(isset($_GET['m_id']) && $_GET['m_id']!=""){
                                        $m_id = $_GET['m_id'];
                                        $sql_milestone = "SELECT * FROM project_milestone where sno={$m_id} LIMIT 1";
                                        $result_milestone = mysqli_query($conn,$sql_milestone) or die (mysqli_error($conn));
										$milestone_row = mysqli_fetch_assoc($result_milestone);
										$milestone_name= $milestone_row['task'];
										$project_id= $milestone_row['project_id'];
										$milestone_start_date = $milestone_row['start_date'];
										$milestone_end_date = $milestone_row['com_data'];
										
                                        ?>
                                        <input type="hidden" name="m_id" value="<?php echo $m_id; ?>">
										 <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
                                        <?php                                                                                                   
                                    }
									
									
									
                                    if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=""){
                                        $ticket_id = $_GET['u_s_id'];
                                        $sql = "SELECT * FROM support_tktdetails where tkt_id={$ticket_id} LIMIT 1";
                                        //$result = mysqli_query($conn,$sql, $link) or die(mysqli_error());
                                        $result = mysqli_query($conn,$sql) or die (mysqli_error($conn));
                                        $ticket_row = mysqli_fetch_assoc($result);
										$cust_id= $ticket_row['cust_id'];
										$qry_cst= "select name from customer where email='$cust_id' and company_id='".$_SESSION['company_id']."'";
										$rowre_cst= mysqli_query($conn,$qry_cst);
										$rowcus= mysqli_fetch_assoc($rowre_cst);
										$customer_name= $rowcus['name']; 
                                        ?>
                                        <input type="hidden" name="ticket_user_id" value="<?php echo $ticket_id; ?>">
                                        <?php                                                                                                         
                                    } 
									
									 if(isset($_GET['l_id']) && $_GET['l_id']!=""){
                                        $sales_id = $_GET['l_id'];
                                        
                                        ?>
                                        <input type="hidden" name="tid" value="<?php echo $sales_id; ?>">
                                        
                                        <?php                                                                                                         
                                    } 
							
									
									if(isset($_GET['o_id']) && $_GET['o_id']!=""){
                                        $order_id = $_GET['o_id'];
                                        
                                        ?>
                                        <input type="hidden" name="ord_id" value="<?php echo $order_id; ?>">
                                        
                                        <?php                                                                                                         
                                    } 
									if(isset($_GET['p_id']) && $_GET['p_id']!=""){
    ?>
    <input type="hidden" name="project_id" value="<?php echo $_GET['p_id']; ?>">
    <?php                                                                                         
}

$project_customer = '';
if(!empty($_GET['p_id'])){
    $qry_proj = "SELECT cust_id FROM task_project WHERE sno='".(int)$_GET['p_id']."' LIMIT 1";
    $rs_proj = mysqli_query($conn, $qry_proj);
    if($rs_proj && mysqli_num_rows($rs_proj) > 0){
        $row_proj = mysqli_fetch_assoc($rs_proj);
        $project_customer = $row_proj['cust_id'];
    }
}

									?>
									


                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                              <h3 class="box-title">Add New Task</h3>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
							
							           <?php                            
                                if(!empty($ticket_id) && !empty($ticket_row)){
                                    ?>
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label required">Task Headline   <span style="color:red">*</span></label>
                                        <input class="form-control no-border-radius" id="input1" placeholder="Task Headline" type="text" name="task" value="Service Task-<?php echo $ticket_row['subject'];?>" readonly>
                                        <input type="hidden" name="ticket_subject" value="Service Task-<?php echo $ticket_row['subject'];?>">
                                      </div>                                           
                                    </div>
                                    <?php                                                                        
                                }
					
								else{                  
                                    ?>             
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Task Headline <span style="color:red">*</span></label>
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" name="task" id="input1" >
                                            <!--<span onclick="startSpeechRecognition('input1')"><i class="fa fa-microphone"></i></span>-->

                                        <?php include '../admin/voice_text/voice_typing.php'; ?>

                                      </div>                    
                                    </div>
                                    <?php                                      
                                }?>
							

							<div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Task details <span style="color:red">*</span></label>
                                      <textarea id="input2" class="form-control editorTextarea" name="task_details" rows="4" cols="200"></textarea> 
                                   <span onclick="startSpeechRecognition('input2')"><i class="fa fa-microphone"></i></span>
								    <?php include '../admin/voice_text/voice_typing.php'; ?>

                                    </div>
                                </div>
                                    
									
									  <div class="col-md-12">
 <label>Add Check List Item <span style="color:red">*</span></label>   
 <div class="button_div" style="float: right; margin-right:5px;">
  <!--<button class="bg-primary" type="button" id="" onclick="openWindow('add_task.php?task_type=sub_task')">Add New Subtask</button>-->
 <?php
	  if ($_SESSION["level"] == "admin" || $_SESSION["level"] =='admin_right'){
		  ?>
	  <!-- <button class="bg-primary" type="button" id="" onclick="openWindow('all_task.php')">Add General Task in List</button>-->
	  <?php } ?>
                 <button class="bg-primary" type="button"  id="addrowss">Add New List</button> 
				 
	  
	  </div>
       

                  <table class="table" id="addedRowss" style="margin-top:10px">
        <tbody id="tableBodys">
    <?php while ($row = mysqli_fetch_assoc($qry_row)) {
        $task_id_subject = $row['task_id_subject'];
        preg_match('/^\d+/', $task_id_subject, $matches);
        $task_id = isset($matches[0]) ? intval($matches[0]) : 0;
        
        if ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'admin_right') {
            $show_task = true;   
        } else {
           
            $qry_task_details = "SELECT * FROM task_content WHERE FIND_IN_SET('$user_sno', emp_id) AND sno='$task_id'";
            $task_details = mysqli_query($conn, $qry_task_details);
            $show_task = mysqli_num_rows($task_details) > 0;
        }
        
        if ($show_task) {
            ?>
            <tr>
               <td style="display: flex; align-items: center; gap: 5px; width: 100%;">
                    <a href="view_task.php?sno=<?php echo base64_encode($task_id); ?>" target="_blank" onclick="openTaskWindow(event, this); return false;" style="flex: 1;">
                        <input type="text" class="form-control" name="content[]" value="<?php echo htmlspecialchars($row['task_id_subject']); ?>" required style="width: 100%;">
                    </a>
					
					<a class="btn btn-default btn-xs fa fa-remove ibtnDel" data-id="<?php echo $row['id']?>"></a>

                </td>
              
            </tr>
            <?php
        }
    } ?>
</tbody>
      </table>
	 
 </div>
 
 
 
 
 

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
								
                           <div class="col-md-12">
    <div class="form-group">
        <label class="control-label"> Task Type <span style="color:red">*</span></label>
        <div class="tasktype-row">

            <label>
                <input type="radio" value="General-Task" name="task_type" checked>
                General Task
            </label>

            <label>
                <input type="radio" value="Ongoing-Task" name="task_type">
                Ongoing Task
            </label>

            <label>
                <input type="radio" value="Recurring-Task" name="task_type">
                Recurring Task
            </label>

        </div>
    </div>
</div>

									
									
	<div id="recurringSection"
     style="margin-top:20px; display:none;">

    <input type="hidden" name="is_recurring" value="1">

    <!-- Repeat Type -->
	<div class="col-md-6">
    <div class="form-group">
        <label>Repeat Type</label>
        <select name="repeat_type" id="repeat_type" class="form-control" onchange="handleRepeatType()">
            <option value="">Select Type</option>
            <option value="daily">Every Day</option>
            <option value="weekly">Weekly</option>
            <option value="custom">Custom</option>
        </select>
    </div>
    </div>

    <!-- Weekly Days -->
    <div id="weekly_days" class="col-md-6" style="display:none; margin-top:12px;"> 
	    <div class="form-group">
        <label>Select Days</label><br>
        <label><input type="checkbox" name="repeat_days[]" value="Mon"> Mon</label>
        <label><input type="checkbox" name="repeat_days[]" value="Tue"> Tue</label>
        <label><input type="checkbox" name="repeat_days[]" value="Wed"> Wed</label>
        <label><input type="checkbox" name="repeat_days[]" value="Thu"> Thu</label>
        <label><input type="checkbox" name="repeat_days[]" value="Fri"> Fri</label>
        <label><input type="checkbox" name="repeat_days[]" value="Sat"> Sat</label>
        <label><input type="checkbox" name="repeat_days[]" value="Sun"> Sun</label>
    </div>
    </div>

    <!-- ✅ Custom Card -->
    <div id="custom_date" 
         style="display:none;">

        

        <!-- Repeat Interval -->
        <div class="form-group row">
            <div class="col-md-6">
                <label>Repeat Every</label>
                <div style="display:flex; gap:10px;">
                    <input type="number" name="repeat_interval" value="1" 
                           min="1" class="form-control" style="width:80px;">

                    <select name="repeat_unit" id="repeat_unit" class="form-control" onchange="handlerepeatunit()">
                        <option value="day">Day</option>
                        <option value="week">Week</option>
                        <option value="month">Month</option>
                        <option value="year">Year</option>
                    </select>
                </div>
            </div>

          
        </div>
		
		
		   <div id="repeat_weekly_days" class="col-md-6" style="display:none; margin-top:10px;"> 
		   <div class="form-group">
        <label>Select Days</label><br>
        <label><input type="checkbox" name="repeat_weekly_days[]" value="Mon" > Mon</label>
        <label><input type="checkbox" name="repeat_weekly_days[]" value="Tue"> Tue</label>
        <label><input type="checkbox" name="repeat_weekly_days[]" value="Wed"> Wed</label>
        <label><input type="checkbox" name="repeat_weekly_days[]" value="Thu"> Thu</label>
        <label><input type="checkbox" name="repeat_weekly_days[]" value="Fri"> Fri</label>
        <label><input type="checkbox" name="repeat_weekly_days[]" value="Sat"> Sat</label>
        <label><input type="checkbox" name="repeat_weekly_days[]" value="Sun"> Sun</label>
    </div>
    </div>
	
	<div id="repeat_month" class="col-md-6" style="display:none;">
			<div class="form-group">
<label>Repeat on date:-</label>			
			<select name="repeat_month" class="form-control">
    <?php for($i=1;$i<=31;$i++){ ?>
        <option value="<?= $i ?>"><?= $i ?></option>
    <?php } ?>
</select>
					</div>
					</div>

        <!-- End Options -->
		<div class="col-md-6">
        <div class="form-group mt-3">
            <label>Ends</label><br>

            <label>
                <input type="radio" name="repeat_end_type" value="never" checked>
                Never
            </label><br>

            <label>
                <input type="radio" name="repeat_end_type" value="on">
                On
                <input type="date" name="repeat_end_on">
            </label><br>

            <label>
                <input type="radio" name="repeat_end_type" value="after">
                After
                <input type="number" name="repeat_count" min="1" style="width:80px;"> occurrences
            </label>
        </div> 
        </div>
    </div>
	
	<!-- ✅ End Date Only for Daily & Weekly -->
<div id="end_date_block" class="col-md-6" style="display:none;">
<div class="form-group">
    <label>Repeat End Date</label>
    <input type="date" name="repeat_end_date" class="form-control" value="<?php echo date('Y-m-d')?>">
</div>
</div>

    <!-- Run Time for Non-Custom -->
    <div class="col-md-6" id="" style="">
	 <div class="form-group">
        <label>Run Time</label>
        <input type="time" name="recurring_time" class="form-control" value="<?php echo date('H:i')?>">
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
                                      <input class="form-control no-border-radius" type="file" accept="image/*" name="task_file" id="fileToUpload1" autocomplete="off">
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
                                          <select  class="form-control no-border-radius selects2" name="Customer" id="customer" required >
										  <?php 
										  if($customer_name!=''){
											  ?>
											  <option value="<?php echo $customer_name?>"><?php echo $customer_name?></option>
											  <?php
										  }
										  
										  ?>  
										 <option value="<?php echo $_SESSION['company']?>"><?php echo $_SESSION['company']?></option>
                                               <!-- <option value="">Select Customer</option>-->
                                            <?php
                                                $qrytra = "select * from customer where company_id='" . $_SESSION['company_id'] . "'  order by name";
                                                $rstr   = mysqli_query($conn,$qrytra) or die(mysqli_error($conn));
                                                while ($rst = mysqli_fetch_assoc($rstr)) {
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
								
                                   <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"> Deadline <span style="color:red">*</span></label>
                                        <div class="deadline-row">
                                             <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" id="today" value="Today" >
                                            Today
                                          </label>

                                          <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" id="asap" value="ASAP" >
                                            ASAP
                                          </label>

                                          <!--<label>
                                              <input type="radio" onclick="cu_date_h()" name="com_date" id="ongoing" value="Ongoing" >
                                            Ongoing
                                          </label>-->
                                          <label>
                                              <input type="radio" onclick="cu_date()" name="com_date" id="custom_dates" value="Custom Date" checked="" >
                                            Custom Date
                                          </label>
                                            <label style="margin-top:10px;" id="cus_date">
                                                <input class="form-control no-border-radius" type="text" name="com_data" id="com_date" autocomplete="off" placeholder="Custom Date">
                                            </label>
                                        </div>

                                    </div>
                                    </div>
                         
					
                                    <div class="<?php if($_SESSION['level'] !='user'){ echo "col-md-6"; } else { echo "col-md-6"; } ?>">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius ">Select Category <span style="color:red">*</span></label>
                                          <select class="form-control no-border-radius selects2" name="category"  id="" required="">
                                                <option value="">Select Category</option>
												
                                            <?php
                                           
                                            $qrytransv="select * from task_category_normalized where company_id='".$_SESSION['company_id']."'";
    $rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
      while($rowre= mysqli_fetch_assoc($rstransv)){
   
        ?>
		<option value="<?php echo $rowre['category_name']?>"><?php echo $rowre['category_name']?></option>
		<?php
    }
   
    ?>
                                          </select>
                                          
                                        </div>
                                    </div>
									
												  <div class="col-md-6">
                                        <label class="control-label no-border-radius">Assignee(Collaborator) <span style="color:red">*</span></label>
                                        <div class="form-group">
                                          <select id="example-single" multiple="multiple" class="form-control no-border-radius" name="Assignee[]">
										  <option value="<?php echo $user_name['sno']; ?>" selected><?= $user_name['display_username']; ?></option>
                                            <?php 
                                                $qrytra="select * from user where company_id='".$_SESSION['company_id']."' and user_status='Active' and userid!='" . $_SESSION['user_id'] . "' order by name";
                                                $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
                                                //$assign='';
                                                $selected_array = explode(", ", $row['emp_id']);
                                                while($rst = mysqli_fetch_assoc($rstr))
                                                {
                                                    $act = '';
                                                    if (in_array($rst['sno'], $selected_array))
                                                    {
                                                        $act = 'selected';
                                                    }
                                                    ?>
                                                    <option value="<?php echo $rst['sno']; ?>" <?php echo $act; ?>><?php echo $rst['display_username']; ?></option>
                                                    <?php
                                                }
                                            ?>
                                            </select>
                                        </div>
                                    </div>
									
									
                                    <!--<?php if($_SESSION['level'] !='user'){ ?>
                                    <div class="col-md-1">
                                        <label class="control-label no-border-radius col-md-12">&nbsp;</label>
                                        <span class="btn btn-primary btn-sm" onclick="a_category();"><i class="fa fa-plus"></i></span>
                                    </div>
                                    <?php } ?>-->
                                    
                                
                                
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-primary pull-right">Submit</button>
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
            function cu_date(){
                $('#cus_date').show();
            }
            function cu_date_h(){
                $('#cus_date').hide();
            }
        function a_category(){
            $('#categoryModal').modal('show');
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

        $(document).ready(function () {
			 var isCustomChecked = $('#custom_dates').is(':checked');
			// alert(isCustomChecked);
			 if (isCustomChecked) {
    $('#com_date').datetimepicker(); 
    var now = new Date();
    now.setHours(0, 0, 0, 0); 
    $('#com_date').data("DateTimePicker").date(now);
			 }
			 
});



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
	
	
	$('#today').on('change', function () {
    var isCustomCheckedtoday = $(this).is(':checked');
   if(isCustomCheckedtoday){
	  $('#com_date').val('');
   }
  });
  $('#asap').on('change', function () {
    var isCustomCheckedasap = $(this).is(':checked');
   if(isCustomCheckedasap){
	  $('#com_date').val('');
   }
  });
  $('#ongoing').on('change', function () {
    var isCustomCheckedongoing = $(this).is(':checked');
   if(isCustomCheckedongoing){
	  $('#com_date').val('');
   }
  });
</script>


 <script>
$(document).ready(function () {
    var counter = $('#addedRowss tr').length + 1;


    $("#addrowss").on("click", function () {
        var newRow = $("<tr>");
        var cols = "";
        cols += '<td style="display: flex; align-items: center; gap: 5px; width: 100%;">';
    cols += '<input class="form-control" type="text" name="content[]" style="flex: 1;" placeholder="Enter Checklist item" />';
    cols += '<a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel"></a>';
    cols += '</td>';
        newRow.append(cols);
        $('#addedRowss').append(newRow);
    });

    $("#addedRowss").on("click", "#ibtnDel", function () {
        $(this).closest("tr").remove();
        
    });
   
});
</script>


<script>
let openedTabs = {}; 
    function openWindow(url) {
  
        const width = window.screen.width * 0.75;
        const height = window.screen.height * 0.75;

       
if (openedTabs[url] && !openedTabs[url].closed) {
        openedTabs[url].focus(); 
    } else {
        openedTabs[url] = window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
    }
    }
</script>

<script>
function openTaskWindow(event, anchor) {
    // Prevent copying the link
    event.preventDefault();

    // Open a new window with 75% screen size
    var url = anchor.href;
    const width = window.screen.width * 0.75;
        const height = window.screen.height * 0.75;

    window.open(url, "_blank", "width=" + width + ",height=" + height);
}
</script>


 <script>
 $(document).on("click", ".ibtnDel", function () {
    var taskId = $(this).data("id"); 
    var row = $(this).closest("tr"); 

    if (confirm("Are you sure you want to remove this task from checklist?")) {
        $.ajax({
            url: "delete_checklisttask.php", 
            type: "POST",
            data: { id: taskId },
            success: function (response) {
                if (response == "success") {
                    row.remove(); 
					alert('Task removed successfully');
                } else {
                    alert('Task removed successfully');
					location.reload();
                }
            }
        });
    }
});

 </script>


<script>
    const milestoneStartDate = "<?php echo $milestone_start_date; ?>";
    const milestoneEndDate   = "<?php echo $milestone_end_date; ?>";
</script>

<script>
$(document).ready(function () {

    // Today with default time 12:00 AM
    var today = moment().startOf('day');

    $('#com_date').datetimepicker({
        format: 'YYYY-MM-DD hh:mm A',   // ✅ show time
        useCurrent: false,
        defaultDate: today,            // ✅ 12:00 AM
		 minDate: today  
    });
	

    var picker = $('#com_date').data("DateTimePicker");

    if (milestoneStartDate && milestoneEndDate) {

        // 🔒 DATE ONLY (ignore time)
        var msStartDate = moment(milestoneStartDate, 'YYYY-MM-DD').startOf('day');
        var msEndDate   = moment(milestoneEndDate, 'YYYY-MM-DD').endOf('day');

        // ✅ compare only by date
        picker.minDate(msStartDate);
        picker.maxDate(msEndDate);

        // ✅ default selection (12:00 AM)
        picker.date(msStartDate);

        if (msStartDate.isAfter(today)) {
            $('#today').prop('disabled', true);
            $('#asap').prop('disabled', true);
            $('#custom_dates').prop('checked', true);
            $('#cus_date').show();
        }
    }

    // 🧠 Radio / input logic
    $('input[name="com_date"]').on('change', function () {

        if (this.value === 'Today' || this.value === 'ASAP') {
            $('#cus_date').hide();

            // Today @ 12:00 AM
            picker.date(moment().startOf('day'));

        } else {
            $('#cus_date').show();

            if (milestoneStartDate) {
                // milestone date @ 12:00 AM
                picker.date(
                    moment(milestoneStartDate, 'YYYY-MM-DD').startOf('day')
                );
            }
        }
    });

});
</script>




<?php
}  
?>