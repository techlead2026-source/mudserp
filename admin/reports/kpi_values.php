<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once($_SERVER['DOCUMENT_ROOT']."/admin/chklogin.php");
	if ($val==1){
		
function selectData($table, $where = array())
{
    global $conn;

    // Start SQL
    $sql = "SELECT * FROM `$table`";

    // WHERE clause
    if (!empty($where)) {
        $conditions = array();

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
        }

        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    // Bind parameters
    if (!empty($where)) {

        $types = str_repeat("s", php8_count($where));
        $params = array_values($where);

        $bindNames = array();
        $bindNames[] = $types;

        foreach ($params as $key => $value) {
            $bindNames[] = &$params[$key];
        }

        call_user_func_array(array($stmt, "bind_param"), $bindNames);
    }

    // Execute
    $stmt->execute();

    $result = $stmt->get_result();

    $data = array();

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    $stmt->close();

    return $data;
}



function updateData($table, $data, $where)
{
    global $conn;

    $setClause = array();

    foreach ($data as $key => $value) {
        $setClause[] = "`$key` = ?";
    }

    $whereClause = array();

    foreach ($where as $key => $value) {
        $whereClause[] = "`$key` = ?";
    }

    $sql = "UPDATE `$table` SET "
         . implode(", ", $setClause)
         . " WHERE "
         . implode(" AND ", $whereClause);

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo "SQL Error: " . $conn->error;
        return false;
    }

    $params = array_merge(array_values($data), array_values($where));

    $types = str_repeat("s", php8_count($params));

    $bindNames = array();
    $bindNames[] = $types;

    foreach ($params as $key => $value) {
        $bindNames[] = &$params[$key];
    }

    call_user_func_array(array($stmt, "bind_param"), $bindNames);

    if ($stmt->execute()) {

        $affectedRows = $stmt->affected_rows;

        $stmt->close();

        return $affectedRows;

    } else {

        echo "Execution failed: " . $stmt->error;

        $stmt->close();

        return false;
    }
}

	 visited($_SERVER['REMOTE_ADDR'], 'Visited:MIS Report Management/Set KPI Values Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		// ini_set('display_errors', '1');
		// ini_set('display_startup_errors', '1');
		// error_reporting(E_ALL);
		
		if (isset($_POST['submit'])){
			
			for ($i = 0; $i < php8_count($_POST['from_per']); $i++) {
				if(isset($_POST['id'][$i]) && $_POST['id'][$i] != ''){
					$post = [
						'kpi_id'     => $_POST['kpi_id'],
						'from_per'   => $_POST['from_per'][$i],
						'to_per'     => $_POST['to_per'][$i],
						'marks'      => $_POST['marks'][$i],
						'company_id' => $_SESSION['company_id']
					];
					$where = ['id'=>$_POST['id'][$i]];
					$update = updateData('kpi_employee_score',$post,$where);
				
				}else{
						$post = [
							'kpi_id'     => $_POST['kpi_id'],
							'from_per'   => $_POST['from_per'][$i],
							'to_per'     => $_POST['to_per'][$i],
							'marks'      => $_POST['marks'][$i],
							'company_id' => $_SESSION['company_id']
						];
						
						$insert = insertData('kpi_employee_score', $post);
				}
			}
		 

			print'<script>alert ("KPI Values updated successfully");window.location.href="kpi_values.php?p=1";</script>';  
		
		visited($_SERVER['REMOTE_ADDR'], 'Visited:MIS Report Management/Updated KPI values', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
		}
		//visited($_SERVER['REMOTE_ADDR'], 'Visited:Set KPI values page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
		
		$tasks = selectData('kpi_employee_score',['company_id'=>$_SESSION['company_id'],'kpi_id'=>1]);
		if(empty($tasks)){
			$tasks = selectData('kpi_employee_score',['company_id'=>0,'kpi_id'=>1]);	
		}
		
		$attendances = selectData('kpi_employee_score',['company_id'=>$_SESSION['company_id'],'kpi_id'=>2]);
		if(empty($attendances)){
			$attendances = selectData('kpi_employee_score',['company_id'=>0,'kpi_id'=>2]);
		}
		
		$services = selectData('kpi_employee_score',['company_id'=>$_SESSION['company_id'],'kpi_id'=>3]);
		if(empty($services)){
			$services = selectData('kpi_employee_score',['company_id'=>0,'kpi_id'=>3]);
		}
		
		$sales = selectData('kpi_employee_score',['company_id'=>$_SESSION['company_id'],'kpi_id'=>4]);
		if(empty($sales)){
			$sales = selectData('kpi_employee_score',['company_id'=>0,'kpi_id'=>4]);
		}


 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/head.php");/*---------*/
		/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/header.php");/*-------*/
		/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/sidebar.php");/*------*/

 ?>
 
 
<style>
	  @media screen and (max-width:700px){
		
	  .content-header{
		  margin-top:10px;
	  }
	  }
	 
	  </style>
	  
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
       
        <section class="content-header">
          <h1>Set KPI Values </h1>
		  
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-6 col-sm-12 col-xs-12">
            
              </div>
            </div>
          </div>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-6 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Task KPI Values 
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="kpi_values.php" class="horizontal-form" method="post">
						<input type="hidden" value="1" name="kpi_id">
                          <div class="form-body">
                            <div class="row">
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">From %</label>
                                    </div>
                                </div>
								 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">To %</label>
                                    </div>
                                </div>
								 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Marks</label>
                                    </div>
                                </div>
                            </div>
			<div id="kpiRows">
<?php foreach($tasks as $task){ ?>
    <div class="row kpi-row">

        <div class="col-md-4">
            <div class="form-group">
                <input type="hidden"
                       name="id[]"
                       value="<?php echo ($task['company_id'] != 0) ? $task['id'] : ''; ?>">

                <input type="number"
                       name="from_per[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['from_per']) ? $task['from_per'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <input type="number"
                       name="to_per[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['to_per']) ? $task['to_per'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <input type="number"
                       name="marks[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['marks']) ? $task['marks'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-1">
            <button type="button"
                    class="btn btn-danger removeRow"
                    onclick="deleteEntry(<?php echo ($task['company_id'] != 0) ? $task['id'] : ''; ?>)"
                    style="margin-top:2px;">-</button>
        </div>

    </div>
<?php } ?>
</div>
							
							<button type="button" id="addRowBtn" class="btn btn-primary mt-3" >+ Add More</button>
							 
                            <div class="row">
                              <div class="col-md-12">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius">Update</button>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
                              </div>
                              </div>
                              </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
				
				<div class="col-md-6 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption"> 
                          <i class="fa fa-gift"></i>Attendance KPI Values 
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="kpi_values.php" class="horizontal-form" method="post">
						<input type="hidden" value="2" name="kpi_id">
                          <div class="form-body">
                            <div class="row">                             
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">From %</label>
                                    </div>
                                </div>
								 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">To %</label>
                                    </div>
                                </div>
								 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Marks</label>
                                    </div>
                                </div>
                            </div>
						<div id="kpiRows1">
<?php foreach($attendances as $task){ ?>
    <div class="row kpi-row1">

        <div class="col-md-4">
            <div class="form-group">
                <input type="hidden"
                       name="id[]"
                       value="<?php echo ($task['company_id'] != 0) ? $task['id'] : ''; ?>">

                <input type="number"
                       name="from_per[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['from_per']) ? $task['from_per'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <input type="number"
                       name="to_per[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['to_per']) ? $task['to_per'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <input type="number"
                       name="marks[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['marks']) ? $task['marks'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-1">
            <button type="button"
                    class="btn btn-danger removeRow1"
                    style="margin-top:2px;"
                    onclick="deleteEntry(<?php echo ($task['company_id'] != 0) ? $task['id'] : ''; ?>)">
                -
            </button>
        </div>

    </div>
<?php } ?>
</div>
							
							<button type="button" id="addRowBtn1" class="btn btn-primary mt-3">+ Add More</button>
							 
                            <div class="row">
                              <div class="col-md-12">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius">Update</button>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
                              </div>
                              </div>
                              </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
              
            </div>
			
			<div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-6 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Service KPI Values 
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="kpi_values.php" class="horizontal-form" method="post">
						<input type="hidden" value="3" name="kpi_id">
                          <div class="form-body">
                            <div class="row">
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">From %</label>
                                    </div>
                                </div>
								 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">To %</label>
                                    </div>
                                </div>
								 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Marks</label>
                                    </div>
                                </div>
                            </div>
					<div id="kpiRows2">
<?php foreach($services as $task){ ?>
    <div class="row kpi-row2">

        <div class="col-md-4">
            <div class="form-group">
                <input type="hidden"
                       name="id[]"
                       value="<?php echo ($task['company_id'] != 0) ? $task['id'] : ''; ?>">

                <input type="number"
                       name="from_per[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['from_per']) ? $task['from_per'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <input type="number"
                       name="to_per[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['to_per']) ? $task['to_per'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <input type="number"
                       name="marks[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['marks']) ? $task['marks'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-1">
            <button type="button"
                    class="btn btn-danger removeRow2"
                    style="margin-top:2px;"
                    onclick="deleteEntry(<?php echo ($task['company_id'] != 0) ? $task['id'] : ''; ?>)">
                -
            </button>
        </div>

    </div>
<?php } ?>
</div>
							
							<button type="button" id="addRowBtn2" class="btn btn-primary mt-3">+ Add More</button>
							 
                            <div class="row">
                              <div class="col-md-12">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius">Update</button>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
                              </div>
                              </div>
                              </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
				
				<div class="col-md-6 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Sales CRM KPI Values 
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="kpi_values.php" class="horizontal-form" method="post">
						<input type="hidden" value="4" name="kpi_id">
                          <div class="form-body">
                            <div class="row">
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">From %</label>
                                    </div>
                                </div>
								 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">To %</label>
                                    </div>
                                </div>
								 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Marks</label>
                                    </div>
                                </div>
                            </div>
				<div id="kpiRows3">
<?php foreach($sales as $task){ ?>
    <div class="row kpi-row3">

        <div class="col-md-4">
            <div class="form-group">
                <input type="hidden"
                       name="id[]"
                       value="<?php echo ($task['company_id'] != 0) ? $task['id'] : ''; ?>">

                <input type="number"
                       name="from_per[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['from_per']) ? $task['from_per'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <input type="number"
                       name="to_per[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['to_per']) ? $task['to_per'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <input type="number"
                       name="marks[]"
                       class="form-control no-border-radius"
                       value="<?php echo isset($task['marks']) ? $task['marks'] : ''; ?>"
                       required />
            </div>
        </div>

        <div class="col-md-1">
            <button type="button"
                    class="btn btn-danger removeRow3"
                    style="margin-top:2px;"
                    onclick="deleteEntry(<?php echo ($task['company_id'] != 0) ? $task['id'] : ''; ?>)">
                -
            </button>
        </div>

    </div>
<?php } ?>
</div>
							
							<button type="button" id="addRowBtn3" class="btn btn-primary mt-3">+ Add More</button>
							 
                            <div class="row">
                              <div class="col-md-12">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius">Update</button>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
                              </div>
                              </div>
                              </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
              
			  
			  			  <style>
.note-section {
  margin-bottom: 20px;
  border-bottom: 1px solid #ddd;
  padding-bottom: 15px;
}
.note-section h4 {
  font-weight: 600;
  color: #b38a00;
  margin-bottom: 8px;
}
#toggleGuidelinesBtn {
    background: #28a745;
    color: white;
    padding: 8px 18px;
    border: none;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
}
#toggleGuidelinesBtn:hover {
    background: #218838;
}
  
</style>
            
             <!-- Important Note about page -->

		<!-- /Important Note about page -->
		<div class="container-fluid">
		<div class="row">
    <div class="col-md-12">          
        <div class="box box-default no-border-radius">
            <div style="cursor: move;" class="box-header ui-sortable-handle">
                <h3 class="box-title">User Guidelines For (Default) KPI Values</h3> 
            </div>
            <div class="box-body">
                 <button id="toggleGuidelinesBtn" class="read-more-btn mb-3" onclick="toggleAllGuidelines()">Show Guidelines</button>
			 <div id="guidelinesWrapper" style="display:none;">
                <b>Task Delivery:</b><br>
                <b>1. Calculate Total Tasks for the Current Month:</b> Count all tasks assigned to the user in the current month that are marked as completed.<br>
                <b>2. Identify On-Time Completed Tasks:</b> From the total completed tasks, count how many were completed on or before their respective deadline dates.<br>
                <b>3. Calculate Completion Percentage:</b> Divide the number of on-time completed tasks by the total completed tasks, then multiply by 100.<br>
                <b>4. Assign Marks Based on Completion Percentage:</b>
                <ul>
				
				

                    <li>T>=95% → 25 marks</li>
                    <li>T>=85% & T<95% → 15 marks</li>
                    <li>T>=75% & T<85% → 5 marks</li>
                    <li>T<75% → 0 marks</li>
                </ul>
				
				
				<b>Attendance Evaluation Process:</b><br><br>

<b>1. Total Days in Current Month:</b><br>
Count the total number of calendar days in the current month.<br>

<b>2. Total Working Days (Full Month):</b><br>
Total Working Days (Month) = Total Days − Weekly Offs − Company Declared Holidays<br>

<b>3. Total Working Days Till Date:</b><br>
Count working days from <b>1st of this month up to today</b> including weekly offs and company holidays.
This is used to evaluate attendance realistically till the current date.<br>

<b>4. Attendance Punch-in Count:</b><br>
Count the number of days the user has marked attendance till today.<br>

Full day present = <b>1</b><br>

Half-day leave = <b>0.5</b>

<b>5. Attendance Percentage Calculation:</b><br>
<code>Attendance % = (Total Attendance Punch-in Till Date / Total Working Days Till Date) × 100</code><br>

<b>6. Marks Allocation Based on Attendance %:</b>

<ul> <li>A ≥ 99% → <b>25 marks</b></li> <li>A ≥ 95% & A < 99% → <b>15 marks</b></li> <li>A ≥ 90% & A < 95% → <b>5 marks</b></li> <li>A < 90% → <b>0 marks</b></li> </ul>
				
				
				
				<b>Service:</b><br>
<b>1. Calculate Ticket Performance:</b><br>

Step 1: Count the Total Tickets Assigned to the user in the current month.<br>

Step 2: Count the Total Tickets Closed by the user in the current month.<br>

Step 3: Calculate the Ticket Closure % using the formula:
<br><code>Ticket Closure % = (Total Tickets Closed / Total Tickets Assigned) × 100</code><br>

Step 4: If there are no tickets assigned, the percentage will be considered as 0%.<br>

<b>2. Marks Allocation Based on Ticket Closure %:</b><br>

					<ul> 
					<li>Ticket Solved>=99% → 25 marks</li>
                    <li>Ticket Solved>=95% & Ticket Solved<99% → 15 marks</li>
                    <li>Ticket Solved>=90% & Ticket Solved<95% → 5 marks</li>
                    <li>Ticket Solved<90% → 0 marks</li> 
					</ul>
				
	
<b>Sales (Target Achievement):</b><br>

<b>1. Calculate Target Performance:</b><br>

Step 1: Count the Total Target Given to the user for the current month.<br>

Step 2: Calculate the Total Target Achieved by summing up all the sales amounts done by that user in the current month.<br>

Step 3: Calculate the Target Achievement % using the formula:<br>
<br><code>Target Achievement % = (Total Target Achieved / Total Target Given) × 100</code><br>

Step 4: If no target is assigned, the percentage will be considered 0%.<br>

Step 5: If the user achieves more than the given target (i.e., Target Achieved > Target Given), then it will still be treated as 100%.<br><br>

<b>2. Marks Allocation Based on Target Achievement %:</b><br>

					<ul> 
					<li>Target>=99% → 25 marks</li>
                    <li>Target>=89% & Target<99% → 15 marks</li>
                    <li>Target>=79% & Target<89% → 5 marks</li>
                    <li>Target<79% → 0 marks</li> 
					</ul>	
                
                  
				   
				

                <b>CSAT Score (Assessment by Manager):</b><br>
                This score is directly given by the manager based on individual performance. The manager may award between 0 to 25 marks. <br><br>
				
				
				Color Indication (Performance Status):

<b>Performance Color Meaning:</b><br>

<span style="color:green;font-weight:bold;">Green (70% – 100%)</span> → Excellent Performance<br>

<span style="color:#FFBF00;font-weight:bold;">Yellow/Orange (50% – 69%)</span> → Average Performance<br>

<span style="color:red;font-weight:bold;">Red (25% – 49%)</span> → Poor Performance<br>

<span style="color:gray;font-weight:bold;">Gray (0% – 24%)</span> → Very Low / No Performance
				
				
				
            </div>
            </div>
			</div>
            </div>
			</div>
			</div>
            </div>
		  </div>
        </section>
      </div>
	  
	
</script>
<?php include_once($_SERVER['DOCUMENT_ROOT']."/admin/footer.php"); ?>

 <?php
}

	 ?>
	 
<script>
	document.getElementById("addRowBtn").addEventListener("click", function () {
    var container = document.getElementById("kpiRows");

    var html = `
        <div class="row kpi-row">
            <div class="col-md-4">
                <div class="form-group">
                    <input type="number" name="from_per[]" class="form-control no-border-radius" required>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <input type="number" name="to_per[]" class="form-control no-border-radius">
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <input type="number" name="marks[]" class="form-control no-border-radius">
                </div>
            </div>

            <div class="col-md-1">
                <button type="button" class="btn btn-danger removeRow" style="margin-top:2px;">–</button>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
});

// Remove row
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("removeRow")) {
        e.target.closest(".kpi-row").remove();
    }
});
</script>

	
	
	 
<script>
	document.getElementById("addRowBtn1").addEventListener("click", function () {
    var container = document.getElementById("kpiRows1");

    var html = `
        <div class="row kpi-row1">
            <div class="col-md-4">
                <div class="form-group">
                    <input type="number" name="from_per[]" class="form-control no-border-radius" required>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <input type="number" name="to_per[]" class="form-control no-border-radius">
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <input type="number" name="marks[]" class="form-control no-border-radius">
                </div>
            </div>

            <div class="col-md-1">
                <button type="button" class="btn btn-danger removeRow1" style="margin-top:2px;">–</button>
            </div>
        </div>
    `;
 
    container.insertAdjacentHTML('beforeend', html);
});

// Remove row
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("removeRow1")) {
        e.target.closest(".kpi-row1").remove();
    }
});
</script>

	
	
		 
<script>
	document.getElementById("addRowBtn2").addEventListener("click", function () {
    var container = document.getElementById("kpiRows2");

    var html = `
        <div class="row kpi-row2">
            <div class="col-md-4">
                <div class="form-group">
                    <input type="number" name="from_per[]" class="form-control no-border-radius" required>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <input type="number" name="to_per[]" class="form-control no-border-radius">
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <input type="number" name="marks[]" class="form-control no-border-radius">
                </div>
            </div>

            <div class="col-md-1">
                <button type="button" class="btn btn-danger removeRow2" style="margin-top:2px;">–</button>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
});

// Remove row
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("removeRow2")) {
        e.target.closest(".kpi-row2").remove();
    }
});
</script>

	
	
		 
<script>
	document.getElementById("addRowBtn3").addEventListener("click", function () {
    var container = document.getElementById("kpiRows3");

    var html = `
        <div class="row kpi-row3">
            <div class="col-md-4">
                <div class="form-group">
                    <input type="number" name="from_per[]" class="form-control no-border-radius" required>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <input type="number" name="to_per[]" class="form-control no-border-radius">
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <input type="number" name="marks[]" class="form-control no-border-radius">
                </div>
            </div>

            <div class="col-md-1">
                <button type="button" class="btn btn-danger removeRow3" style="margin-top:2px;">–</button>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
});

// Remove row
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("removeRow3")) {
        e.target.closest(".kpi-row3").remove();
    }
});

function deleteEntry(id) {
    if(id !== '') {
        if(!confirm("Are you sure you want to delete this entry?")) {
            return;
        } 

        $.ajax({
            url: "kpi_values_delete.php",     // your delete API/file
            type: "POST",
            data: { id: id },
            success: function(response) {
                // You can check response from delete.php
                if(response == "success"){
                    // alert("Entry deleted successfully!");
                    // location.reload(); // reload page OR remove row
                } else {
                    // alert("Failed to delete entry.");
                }
            },
            error: function() {
                alert("Error connecting to server!");
            }
        });
    }
}

</script>

<script>
function toggleAllGuidelines() {
    const wrapper = document.getElementById("guidelinesWrapper");
    const btn = document.getElementById("toggleGuidelinesBtn");

    if (wrapper.style.display === "none") {
        wrapper.style.display = "block";
        btn.textContent = "Hide Guidelines";
    } else {
        wrapper.style.display = "none";
        btn.textContent = "Show Guidelines";
    }
}

</script>
	
	
	