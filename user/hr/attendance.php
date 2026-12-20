<?PHP  
include_once('chklogin.php');

        if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
if (isset($_REQUEST['upload']))
{ 




    // employee name query start
    $query_name="SELECT name FROM employee 
    WHERE eid='".$_REQUEST['name']."' 
    and company='". $_SESSION['company'] . "'";

    $rs_name=$conn->query($query_name);
    $row_name=$rs_name->fetch_assoc();
    $name=$row_name['name'];

    // attendance date
    $attendance_date = date('Y-m-d', strtotime($_REQUEST['date']));

    // check already exists
    $check_query = "
    SELECT id 
    FROM attendance 
    WHERE empid = '".$_REQUEST['name']."' 
    AND date = '".$attendance_date."'
    AND company_id = '".$_SESSION['company_id']."'
    LIMIT 1
    ";

    $check_rs = $conn->query($check_query);

    if($check_rs->num_rows > 0){

        print '<script>
        alert("Attendance already exists for this date");
        window.location="attendance.php?p=1";
        </script>';

        exit;
    }
	
	
	
	$current_time = date('H:i');
$user_punch_in = $_REQUEST['in'];

if($user_punch_in != $current_time){

    print '<script>
    alert("Punch in time must be current time");
    window.location="attendance.php?p=1";
    </script>';

    exit;
}

    // default values
    $punch_out = '00:00';
    $work_hour = '0:0';

    // insert attendance
    $query1="INSERT INTO `attendance`
    (`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)
    VALUES
    (
        '".$_REQUEST['name']."',
        '".$name."',
        '".$attendance_date."',
        '".$_REQUEST['in']."',
        '".$punch_out."',
        '".$work_hour."',
        '".$_SESSION['company_id']."'
    )";

    $rstrans = $conn->query($query1);

    print '<script>
    alert("Attendance successfully added");
    window.location="attendance.php?p=1";
    </script>';  
}

// $qrytra = "select name,eid from attendance where eid<>'' and company='". $_SESSION['company'] . "' order by name";
 $qrytra = "select name,eid from employee where eid<>'' and company='". $_SESSION['company'] . "' order by name";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $emp_name = '';

    while ($rst = mysql_fetch_assoc($rstr)) 
	{
        $emp_name .='<option value="' . $rst['eid'] . '">' . $rst['name'] .'('.$rst['eid']. ')</option>';
    }
       //-- Employees & Emp-Code Name Query 
//         $qrytra="select distinct(eid) from employee where company='".$_SESSION['company']."'" ;    
         $qrytra="select distinct(empid) from attendance where company_id='".$_SESSION['company_id']."'" ;    
         $rstr = mysql_query($qrytra) or die (mysql_error($db));
         $employee = $ecode = '';
         while($rst = mysql_fetch_assoc($rstr))
         { 
             $ecode.='<option value="'.$rst['empid'].'" '.(($rst['empid']==$_GET['empcode'])?'selected="selected"':"").'>'.$rst['empid'].'</option>';

         }   
        $qrytra_name="select distinct(name) from attendance where company_id='".$_SESSION['company_id']."'" ;
//        $qrytra_name="select distinct(name) from employee where company='".$_SESSION['company']."'" ;
         $rstr_name = mysql_query($qrytra_name) or die (mysql_error($db));
         while($rst_name = mysql_fetch_assoc($rstr_name))
         {
             $employee.='<option value="'.$rst_name['name'].'" '.(($rst_name['name']==$_GET['empname'])?'selected="selected"':"").'>'.$rst_name['name'].'</option>';

         } 
 
       

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>

<!----------------------- Start : Your page Content ----------------------->
   

<style>
    .mar_btm{
	margin-bottom:0px;
     }
     </style>
<html>
<head>

</head>

<body>


</body>
</html>
      <!-- Content Wrapper. Contains page content -->
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Attendance Management</li>
          </ol>
        </section>
		         
        <section class="content-header">
            <h1>Attendance Management   </h1>
			
			
			<ul class="nav navbar-nav navbar-right">

		<?php 
		 $qry_e = "select mannual_attendance from employee where eid = '".$_SESSION['user_id']."' and company ='".$_SESSION['company']."'";
		$rs_e = mysqli_query($conn,$qry_e);
		$row_e = mysqli_fetch_assoc($rs_e);
		$mannual_attendance = $row_e['mannual_attendance'];
		?>
		
		<?php 
		if($mannual_attendance == 'Yes'){
		?>
               
                <li class="cus-btn"><a data-toggle="modal" title="Attendance Punch-In" data-target="#myModal" href="">
				<i class="fa fa-plus"></i></a>
                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header cus-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Attendance Punch-In</h4>
                                </div>
                                <div class="modal-body">
                                     <form class="form-horizontal" id="cusRes" action="attendance.php?p=1" method="post">
					 <!----------- STARTS : ADD CUSTOMER FORM ----------->  					 			  
					  <div class="form-body">
                      
                      <div class="form-group">
					   <label class="col-md-4 control-lable text-left">NAME/EMP.ID</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-user"></i>
                                </span>
								<input type="hidden" value="<?php echo $_SESSION['user_id']; ?>" name="userid">
                                 <input type="text" class="form-control input-circle-right" id="emp_name" name="name" value="<?php echo $_SESSION['user_name']; ?>" readonly>
								
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                              
							  </div>
                            </div>
                          </div>
						  
					<div class="form-group">
                            <label class="col-md-4 control-lable text-left">DATE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                    <input class="form-control input-circle-right" id="" readonly name="date" type="date" value="<?php echo date('Y-m-d');?>" required>
									<input type="hidden" value="<?php echo date('Y-m-d')?>" name="dattees">
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                              </div>
                            </div>
                          </div>	  
						  
					 <div class="form-group">
                            <label class="col-md-4 control-lable text-left">PUNCH-IN</label>
                            <div class="col-md-4">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-clock-o"></i>
                                </span>
                                  <input class="form-control input-circle-right" id="punch-in" name="in"  type="time" value="<?= date('H:i') ?>" required> 
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                            <div class="col-md-4" style="color:#333">
                                <label>HH:MM AM/PM</label>
                            </div>
                          </div>
                       <!--  <div class="form-group">
                            <label class="col-md-4 control-lable text-left">PUNCH-OUT</label>
                            <div class="col-md-4">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-clock-o"></i>
                                </span>
                                <input class="form-control input-circle-right" id="punch-out" name="out" type="time" >
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_address"></span>
                              </div>
                            </div>
                           <div class="col-md-4" style="color:#333">
                                <label>HH:MM AM/PM</label>
                            </div>
                          </div>-->

                            <div class="form-group mart30">
                            <div class="form-action text-right">
                              <div class="col-md-offset-2 col-md-9">
                                <input type="submit" name="upload" class="btn btn-circle blue" value="Submit" onclick="formValidJson()" />
								<input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>

						</form>
                            </div>
                        </div>
                    </div>
    </div>
    </li>
	
	 <?php } ?>


    </ul>
	
            </section>
      
       <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="attendance.php?p=1">
                        <!---
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control" name="empcode" id="empcode" >
                                    <option value="">-Employee Code-</option>
                                    <?php echo $ecode ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control" name="empname" id="empname" >
                                    <option value="">-Employee Name-</option>
                                    <?php echo $employee ?>
                                </select>
                            </div>
                        </div>
                        -->
                                           
                  
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="s_date" id="s_date_id" class="form-control" autocomplete="off" placeholder="Select Start Date" value="<?php if($_GET['s_date']){ echo $_GET['s_date']; } ?>">
                                <input type="hidden" name="p" value="1">
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="e_date" id="e_date_id" class="form-control" autocomplete="off" value="<?php if($_GET['e_date']){ echo $_GET['e_date']; } ?>" placeholder="Select End Date">
                            </div>
                        </div>
                    
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="submit" name="submit" value="Search" class="btn blue">
                            </div>
                        </div>
                    </form>
                </div>
            </div> 
        </div>              
    </section>                 
    <!--Search Section Ends Here-->
      
      
      
      
      
      
      
			
		<!--------Table Section Start----->	
			 <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Attendance Management 
                        </div>
						<div class="tools pull-right">

                                        <!---------------------Total Attendance Hrs---------------------------->
                                        <?php
										
										if (isset($_REQUEST['submit'])) {
											$sDate = date('Y-m-d',strtotime($_REQUEST['s_date']));  
											$eDate = isset($_REQUEST['e_date']) && $_REQUEST['e_date'] != NULL ? date('Y-m-d',strtotime($_REQUEST['e_date'])) : date('Y-m-d');                                        

											$aaa="";
											if($sDate){
												$aaa .= "(date between '" . $sDate . "' and '" . $eDate . "') and ";
											}
											if($_REQUEST['empname']){
												$aaa .= "name ='" . $_REQUEST['empname'] . "' and ";
											}
											if($_REQUEST['empcode']){
												$aaa .= "empid ='" . $_REQUEST['empcode'] . "' and ";
											} 
											$aaa .= "company_id='" . $_SESSION['company_id'] . "'  AND empid = '".$_SESSION['user_id']."'";
										}else{
											$to_day =date('Y-m-d');
											$aaa = "company_id='" . $_SESSION['company_id'] . "' and date='".$to_day."' AND empid = '".$_SESSION['user_id']."'";
										}
			
			
										$total_seconds = 0;
										$total_working_days = 0;
										$total_punching_days = 0;
										
										$total_hrs_query = "SELECT punch_in, punch_out FROM attendance WHERE $aaa";
										$rs_total_hrs_query = mysqli_query($conn, $total_hrs_query);
										while ($row = mysqli_fetch_assoc($rs_total_hrs_query)) { 
											if (!empty($row['punch_in']) && !empty($row['punch_out'])) { 
												$in = strtotime($row['punch_in']); 
												$out = strtotime($row['punch_out']); 
												if ($out > $in) { 
													$worked_seconds = ($out - $in); 
													$worked_hours = $worked_seconds / 3600;  

													$total_seconds += $worked_seconds;
													
													if ($worked_hours >= 4 && $worked_hours < 8) {
														$total_punching_days += 0.5;
													}elseif ($worked_hours >= 8) {
														$total_punching_days += 1;
													}else{
													}
													
													if ($worked_hours >= 8) { 
														$total_working_days += 1; 
													} elseif ($worked_hours >= 4) { 
														$total_working_days += 0.5; 
													} 
												} 
											} 
										}
										
										
										
											
											
											$emp_work_hours = round($total_seconds/3600,2);
											
											$total_working_seconds = $total_working_days* $company_work_seconds;
											$short_seconds = $total_working_seconds - $total_seconds;
											$short_hours = $short_seconds/3600; 
											
											// Derived attendance from hours
											$calculatedAttendance = $emp_work_hours / 9;

											// HARD CAP by punching days
											
											$finalAttendance = min($calculatedAttendance, $total_punching_days);
											 round($finalAttendance,2);
                                        ?>
                                        <!---------------------- Total Attance Hrs #END---------------------------->
                                    <span > Total Working Days: 
									 <?php // echo  round($total_working_days,2); ?>
									 <?=  round($finalAttendance,2);?>
                                    </span>
									<?php 
$total_working_mins = "SELECT SUM(work_minute) as total_mins FROM attendance WHERE $aaa";
$rs_total_working_mins = mysqli_query($conn, $total_working_mins);
$row = mysqli_fetch_assoc($rs_total_working_mins);
$total_minutes = $row['total_mins'] ? $row['total_mins'] : 0;
$total_hours = floor($total_minutes / 60);
$remaining_minutes = $total_minutes % 60;
$total_working_time = sprintf("%02d:%02d", $total_hours, $remaining_minutes);
?>
                                   |
									 <span > Total Working Hrs: 
									 <?php echo $total_working_time; ?>
                                    </span>
									<?php if($short_hours > 0){?>
									|
									 <span > Short Working Hrs: 
									 <?=   round($short_hours,2)?>
                                    </span>
									<?php } ?>
									
									
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>

                                </div>
					</div>  <!----Close Portlet Title--->    
    
   
   
   
                          
			<div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" style="overflow-x:scroll;">
                        <table class="table table-hover">
                           <thead>
                                   <tr>
						                <th>sno</th>
						                <th>Emp Id</th>
						                <th>Name</th>
					                    <th>Date</th>                                               
                                        <th>Punch-in</th>
					                    <th>Punch-out</th>
					                    <th>Work Hour</th>
					                    <th>Action</th>
                                                        
                                     </tr>
                             </thead>
                        </tbody>
			
			<?php
                        
            if (isset($_REQUEST['submit'])) {
//                if($_POST['s_date']!='')
//                {
//                  $sDate = date('Y-m-d',strtotime($_POST['s_date']));  
//                }
//                else{
//                    $sDate = date('Y-m'); 
//                    $sDate= $sDate."- 01";
//                }
             $sDate = date('Y-m-d',strtotime($_REQUEST['s_date']));  
            $eDate = isset($_REQUEST['e_date']) && $_REQUEST['e_date'] != NULL ? date('Y-m-d',strtotime($_REQUEST['e_date'])) : date('Y-m-d');                                        
//        $aaa = "(date between '" . $sDate . "' and '" . $eDate . "') and (name like '%" . $_REQUEST['empname'] . "%' and empid like '%" . $_REQUEST['empcode'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
       $aaa="";
            if($sDate){
            $aaa .= "(date between '" . $sDate . "' and '" . $eDate . "') and ";
        }
        if($_REQUEST['empname']){
            $aaa .= "name ='" . $_REQUEST['empname'] . "' and ";
        }
        if($_REQUEST['empcode']){
            $aaa .= "empid ='" . $_REQUEST['empcode'] . "' and ";
        } 
            $aaa .= "company_id='" . $_SESSION['company_id'] . "'  AND empid = '".$_SESSION['user_id']."'";
        } 
            elseif (isset($_REQUEST['c_search'])) {
                $aaa = "(empid like '%" . $_REQUEST['keyword'] . "%' or name like '%" . $_REQUEST['keyword'] . "%' or date like '%" . $_REQUEST['keyword'] . "%' or punch_in like '%" . $_REQUEST['keyword'] . "%' or punch_out like '%" . $_REQUEST['keyword'] . "%'  or work_hour like '%" . $_REQUEST['keyword'] . "%') and company_id='" . $_SESSION['company_id'] . "' AND empid = '".$_SESSION['user_id']."'";
            } 
           else {
               $to_day =date('Y-m-d');
        $aaa = "company_id='" . $_SESSION['company_id'] . "' and date='".$to_day."' AND empid = '".$_SESSION['user_id']."'";
            }
					
						   $qrytrans="select * from `attendance` where $aaa";
							$result1 = $conn->query($qrytrans);
							$total_cus=  $result1->num_rows;
							
															 
							$a = $total_cus;
							$max= ceil($a/15);
							if (isset($_GET['p']))
							   { 
								if ($_GET['p']<1)
									{ $p=1; }
									else{
								$p= $_REQUEST['p']; }}
							else
							   { $p=1; }

							if ($p>=$max)
							   { if ($p==1)
									{ $q=$r=1; }
									
								 else
									{ $q= $p-1;
									  $r= $p;
									}
							   }
							elseif ($p=="1") 
								   { $q= $p;
									 $r= $p;
								   } 
							else 
							   { $q= $p-1;
								 $r= $p;
							   }

							$s=($p-1)*15;
							$t=($r*15);
						
						 $qrytrans="select * from `attendance` where $aaa order by date, name ASC limit $s,15";
				            //echo $qrytrans;
						    $rstrans = $conn->query($qrytrans);
					        $i=1;      /// intializing for row generation
							$o=0;
								  while ($rowtrans = $rstrans->fetch_assoc())
							{
							   
                              

								//$name = $rowtrans['name'];
								
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i;
                                                               $in_time = $rowtrans['punch_in'];
                                                               $out_time = $rowtrans['punch_out'];
                                                                $from_time = strtotime($in_time);
                                                                $to_time = strtotime($out_time);
                                                                $work_min = round(abs($to_time - $from_time) / 60,2);
                                                                $work_hour = $work_min / 60;
                                                                $work_min = $work_min % 60;
                                                                $work_hour = (int)$work_hour;
                                                                $work_min = (int)$work_min;
                                                                $work_hour = $work_hour.':'.$work_min;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
								echo'<td>'.$rowtrans['empid'].'<input type="hidden" value="'.$rowtrans['id'].'" id="id'.$j.'"></td>';
								//echo '<td><input class="wd100" type="text" readonly="readonly" name="name'.$j.'" id="name'.$j.'" value ="'.$rowtrans['name'].'"></td>';
								echo '<td>'.$rowtrans['name'].'</td>';
								echo '<td><input class="wd120" type="date" readonly="readonly" name="date'.$j.'" id="date'.$j.'" value ="'.$rowtrans['date'].'"></td>';
								//echo '<td>'.$rowtrans['date'].'</td>';
								echo '<td><input class="wd15" type="time" readonly="readonly" name="punch_in'.$j.'" id="punch_in'.$j.'" value ="'.date('H:i',strtotime($rowtrans['punch_in'])).'"></td>';
								//echo '<td>'.$rowtrans['punch_in'].'</td>';
								?>
								
								<?php
								if($rowtrans['punch_out'] == '00:00'){
								?>
								<td>
   <input 
    class="wd15 punch_out" 
    type="time" 
    name="punch_out" 
    data-id="<?php echo $rowtrans['id']; ?>"
    value ="<?php echo ($rowtrans['punch_out'] == '00:00') ? '' : $rowtrans['punch_out']; ?>"
>
</td>
								<?php } else{?>
						<td><?php echo $rowtrans['punch_out']?></td>		
								
								<?php } ?>
								<?php 
								echo '<td><span class="wd20" type="text" readonly="readonly" name="work_hour'.$j.'" id="work_hour'.$j.'">'.$rowtrans['work_hour'].'</span></td>';
								//echo '<td>'.$rowtrans['punch_out'].'</td>';
								//echo '<td>'.$rowtrans['work_hour'].'</td>';
                                $query_name="SELECT sno FROM employee WHERE eid='".$rowtrans['empid']."' and company='". $_SESSION['company'] . "'";
                                $rs_name=$conn->query($query_name);
                                $row_name=$rs_name->fetch_assoc();
                                $emp_sno=$row_name['sno'];
								
								$page_view_logs = "aten_logs.php?s_date=" . $rowtrans['date'] . "&emp_code=" . $rowtrans['empid'];
								 $page_view_logs = "attendance.php?s_date=" . $rowtrans['date'] . "&emp_code=" . $rowtrans['empid'];
								 $page_view_url ="emp_calendar.php?s_date=".date('Y-m',strtotime($rowtrans['date']))."-01&emp=".$emp_sno."&emp_code=".$rowtrans['empid'];      
								?>
								<td>
								<a href="#" 
class="btn btn-default btn-xs open-modal"
data-emp="<?php echo $rowtrans['empid']; ?>"
data-date="<?php echo $rowtrans['date']; ?>"
data-toggle="modal" 
data-target="#viewlogs">
<i class="fa fa-file-text"></i>
</a>
<a href="<?php echo $page_view_url;?>" class="btn btn-default btn-xs" title="View"><i class="fa fa-eye"></i></a>
</td>
								<?php

								echo '</tr>';
								
								$i++;
							}

							
						
						?>

				  </table>
				  
				</div>		<!----Portlet Table --->
				
			<div class="modal fade" id="viewlogs" tabindex="-1">
  <div class="modal-dialog" style="width:900px;">
    <div class="modal-content">

      <div class="modal-header buk-bg">
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
        <h4 class="modal-title">
          Emp Code - <span id="emp_code_show"></span>
        </h4>
      </div>

      <div class="modal-body">

        <table class="table table-hover">
          <thead>
            <tr>
              <th>Sno.</th>
              <th>Employee Code</th>
              <th>Employee Name</th>
              <th>Log Date</th>
              <th>Attendance Time</th>
              <th>Direction</th>
            </tr>
          </thead>
          <tbody id="log_table_data">
            <tr>
              <td colspan="6" align="center">Click to load data</td>
            </tr>
          </tbody>
        </table>

      </div>

    </div>
  </div>
</div>

<script>
$(document).on("click", ".open-modal", function(e){
    e.preventDefault();

    var emp = $(this).data("emp");
    var date = $(this).data("date");

    $("#emp_code_show").text(emp);
    $("#log_table_data").html("<tr><td colspan='6'>Loading...</td></tr>");

    $.ajax({
        url: "aten_logs.php",
        type: "POST",
        data: { empid: emp, date: date },
        success: function(response){
            $("#log_table_data").html(response);
        }
    });
});

$(document).on('change', '.punch_out', function(){

    var punch_out = $(this).val();
    var id = $(this).data('id');

    $.ajax({
        url : 'update_punch_out.php',
        type : 'POST',
        data : {
            id : id,
            punch_out : punch_out
        },
        success:function(response){

            alert('Punch out updated successfully');
			location.reload();

        }
    });

});

</script>

                    <div class="row">
					<div class="col-md-5 col-sm-12">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                           <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>               
						</div>
                      </div>
					<div class="col-md-7 col-sm-12">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                          <ul style="visibility: visible;" class="pagination">
                             <?php
							$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
							$pag='p='.$_REQUEST['p'];
							$lop=$_REQUEST['p']-1;
							$pop=$_REQUEST['p']+1;
							$amla='p='.$lop;
							$amlp='p='.$pop;
							$frt ='p=1';
							$lst='p='.$max;

							echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
							if ($_REQUEST['p']>1)
							{ 

							echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
							}
							for($i=1; $i<=$max; $i++)
							{ 
								 if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
								  {
								$pag='p='.$_REQUEST['p'];
								  $aml='p='.$i;
								  if($i==$_REQUEST['p'])
								  {
								  $active='active';
								  }
								  else{$active='';}
								 echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
								  echo $i;
								  
								  echo "</a></li>";
								}
							}

							if ($_REQUEST['p']<$max)
							{ 
							echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
							}

							 echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

							?>
                        </div>
                      </div>
					
					</div>


				
				</div>    <!-----Close Portletbody---->
			
		
   </div>
   </div>
   </div>
   </div>
   </div>
   </section>

		
		
		
			
			
</div>    <!----Close Main Height----->
<?php include_once("footer.php"); ?>
   <script>
   
 
// });
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#startdate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#startdate').datepick();
$('#a_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#a_date').datepick();
$('#e_date_id').datepick();
});
</script>
<!--------------------starts : SELECT  --------------->
    <script src="plugins/ang/select/select2.full.min.js"></script>
 <!---------- Ends : SELECT2 LIST LIBRARY ----------------->
 
   <script type="text/javascript">
   //----------- STarts : SELECT  ==============
	$(".select2").select2();
	$(function() {
    var data = [
        [{id:0,text:'black'},{id:1,text:'blue'}],
        [{id:0,text:'9'},{id:1,text:'10'}]
    ];

    $('.select2').select2().on('change', function() {
        $('#value').select2({data:data[$(this).val()]});
    }).trigger('change');
	
   });
   //----------- Ends : SELECT  ================
   //----------- Starts : PF/ESI  ==============

   //----------- Ends : PF/ESI  ==============
  

  </script>


   
  <script src="js/attendanceScript.js"></script><!------------attendance Page Script ------------>  
    <script type="text/javascript" src="js/jquery-confirm.js"></script>
    <script type="text/javascript" >
        function atten_del(el,id) {
		    emp_id = id;
			$.confirm({
				title: 'Confirm!',
				content: 'Are You sure to delete !',
				confirm: function(){
					$.ajax({
						type: "POST",
						url: "ajaxPages/atten_del.php",
						//async: false,
						data: {datafor:'xxYzc',emp_id : emp_id,},                     
						dataType: "html",
						success: function(mdata) {             
							console.log(mdata); 
							//alert(mdata.length);
							$(el).parents("tr").remove() 
							$.alert('Employee deleted !');
									
						}
					}); 
				},
				//cancel: function(){
				//	$.alert('Canceled!')
				//}
			});
		}
		function emp_edit(id){
		  emp_id = id;
		  $.ajax({
		   type: "POST",
		   url: "ajaxPages/emp_edit.php",
		   async: false,
		   data: {datafor:'ccZty',emp_id : emp_id, },                     
		   dataType: "text",
		   success: function(edata){             
				var htmlData = '<form id="sendEmpEditForm" action="'+ edata +'" method="post" ><input name="q" type="text" value="'+ emp_id +'" /></form>';	
				$('body').append(htmlData);
				$('form#sendEmpEditForm').submit();
			}
			}); 

		}

</script>

   
   
	 <?php
	//----------- STarts : SELECT  ==============
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
	//----------- Ends : SELECT  ================
  ///----------- Main Closing of chklgn
	 }
	 ?>  
      
        