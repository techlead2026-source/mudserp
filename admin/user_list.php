<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
        
    $tday=date("Y-m-d");
    $yday=date("Y-m-d",strtotime("-1 days"));

    
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");       /*----------*/
    /*-------------*/   include_once("header.php");     /*----------*/
    /*-------------*/   include_once("sidebar.php");    /*----------*/
    //============================Close===============================// 


		$whereclause = "";
$conditions = [];

if(isset($_GET['submit'])){
    
    if(!empty($_GET['user_no'])){
        $user_no = mysqli_real_escape_string($conn, $_GET['user_no']);
        $conditions[] = "user_sno LIKE '%$user_no%'";
    }

   if(!empty($_GET['manager_level'])){
    $manager_level = mysqli_real_escape_string($conn, $_GET['manager_level']);
	$conditions[] = "reporting_level LIKE '%$manager_level%'";


}

    if(!empty($_GET['user_level'])){
        $user_level = mysqli_real_escape_string($conn, $_GET['user_level']);
        $conditions[] = "user_level LIKE '%$user_level%'";
    }

    if(!empty($_GET['reporting_manager'])){
        $reporting_manager = mysqli_real_escape_string($conn, $_GET['reporting_manager']);
        $conditions[] = "reporting_manager LIKE '%$reporting_manager%'";
    }

    // build where clause
    if(!empty($conditions)){
        $whereclause = "AND " . implode(" AND ", $conditions);
    }
}


 ?>


<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Team Group Management</li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Team Group Management</h1>
        <a href= "add_team.php"><button class="btn btn-primary" style="float:right;"><i class = "fa fa-plus"></i></button></a>
    </section>
    <!-- new section starts here-->
    <section class="user-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                   <form class="mart15" method="get" action="user_list.php?p=1" style="float:right; width:100%">
				   
				   
					<div class="col-md-3">
						<div class="form-group">
							 <select class="form-control select2" name="user_no"
                                       id="user_no">
                                                                
																
                                         <option value="">Select User</option>
																
                                              <?php 
											$qry_user = "SELECT sno, display_username,userid 
												FROM user 
												WHERE company_id = '".$_SESSION['company_id']."' 
												AND LOWER(user_status) = 'active'";
											$rs_user = mysqli_query($conn,$qry_user);
											while($row_user = mysqli_fetch_assoc($rs_user)){
												?>
												<option value = "<?php echo $row_user['sno']?>"><?php echo $row_user['display_username']?>(<?php echo $row_user['userid']?>)</option>
												
												<?php
											
											}			   
											?>
															 
                                                            </select>
						</div>
					</div>
					
					
							<div class="col-md-3">
						<div class="form-group">
							 
                              <select class="form-control select2" name="manager_level"
                                                                id="manager_level" >
                                                                <option value="">Select Reporting level</option>
                                                                <option value="6">L6</option>
                                                                <option value="5">L5</option>
                                                                <option value="4">L4</option>
                                                                <option value="3">L3</option>
                                                                <option value="2">L2</option>
                                                               
                                                            </select>
						</div>
					</div>
					
					
						<div class="col-md-3">
						<div class="form-group">
							 <select class="form-control select2" name="reporting_manager"
                                       id="reporting_manager">
                                                                
																
                                         <option value="">Select Reporting Manager</option>
																
                                              <?php 
											$qry_user = "SELECT sno, display_username,userid 
             FROM user 
             WHERE company_id = '".$_SESSION['company_id']."' 
             AND LOWER(user_status) = 'active'";
											$rs_user = mysqli_query($conn,$qry_user);
											while($row_user = mysqli_fetch_assoc($rs_user)){
												?>
												<option value = "<?php echo $row_user['sno']?>"><?php echo $row_user['display_username']?>(<?php echo $row_user['userid']?>)</option>
												
												<?php
											
											}			   
											?>
															 
                                                            </select>
						</div>
					</div>
					
						<div class="col-md-3">
						<div class="form-group">
							 <select class="form-control select2" name="user_level"
                                       id="user_level">
                                                                
																
                                         <option value="">Select User Level</option>
																
                                              <option value="6">L6</option>
                                                                <option value="5">L5</option>
                                                                <option value="4">L4</option>
                                                                <option value="3">L3</option>
                                                                <option value="2">L2</option>
															 
                                                            </select>
						</div>
					</div>
					
					
					
					<div class="col-md-3">
					<button class="btn btn-primary" name="submit" type="submit">Submit</button>
					</div>
		</form>
                </div>
            </div>
        </div>
    </section>
    <section class="user-info">
        <div class="container-fluid">
            <div class="row">
                <div class="tab-content">
                    <!-- list starts here-->
                    <div id="list" class="tab-pane fade in active">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <!--BEGIN SAMPLE TABLE PORTLET-->
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption pull-left">
                                        <i class="fa fa-cogs"></i>Manage Team Group
                                    </div>
                                    <div class="tools pull-right">
                                        <a title="" data-original-title="" href="javascript:;" class="reload">
                                            <i class="fa fa-refresh"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="portlet-body" style="display: block;">
                                    <div class="table-scrollable">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Month</th>
                                                    <th>Year</th>
                                                    <th>Username/Userid</th>
													 <th>User Level</th>
                                                    <th>Reporting Level</th>
                                                    <th>Reporting Manager</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-same">
                                                <?php
                                                 
                                                  $agg = "where company_id='".$_SESSION['company_id'];
                                                     $qrytrans = "select * from team_management ".$agg."' $whereclause";
                                                    $result1=  mysql_query($qrytrans);   
                                                    $total_cus=  mysql_num_rows($result1);
                                                         
                                                    $a = mysql_num_rows($result1);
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
                                                     $qrytrans = "select * from team_management ".$agg."' $whereclause  limit $s,15";  
                                                    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                                         
                                                    $i=1; 
                                                    $o=0;
                                                          while ($rowtrans = mysql_fetch_array($rstrans))
                                                    {
														
														$qry_name = "select display_username from user where sno='".$rowtrans['reporting_manager']."'";
														$rs_name = mysqli_query($conn,$qry_name);
														$row_name = mysqli_fetch_assoc($rs_name);
														
                                                        
                                                        $j=(($_REQUEST['p']-1)*15)+$i;

													 ?>
													 
													 <td><?php echo $i++;?></td>
													 <td><?php echo date("F", mktime(0, 0, 0, $rowtrans['month'], 1)); ?></td>
													 <td><?php echo $rowtrans['year']?></td>
													 <td><?php echo display_usernamebyuserid($rowtrans['userid'])?>(<?php echo $rowtrans['userid']?>)</td>
													 <td>
													<?php 
													$user_level = $rowtrans['user_level'];

													if($user_level == 6){
														echo "L6";
													}
													else if ($user_level == 5) {
														echo "L5";
													}
													else if ($user_level == 4) {
														echo "L4";
													} elseif ($user_level == 3) {
														echo "L3";
													} elseif ($user_level == 2) {
														echo "L2";
													} else {
														echo "L1"; 
													}
													?>
													</td>
													<td>
													<?php 
													$level = $rowtrans['reporting_level'];

													if($level == 6){
														echo "L6";
													}
													else if ($level == 5) {
														echo "L5";
													}
													else if ($level == 4) {
														echo "L4";
													} elseif ($level == 3) {
														echo "L3";
													} elseif ($level == 2) {
														echo "L2";
													} else {
														echo "L1"; 
													}
													?>
													</td>
													
													 <td><?php echo $row_name['display_username']?></td>
													 <td>
													 <a href ="edit_team.php?id=<?php echo $rowtrans['id']?>"><i class ="fa fa-edit"></i></a>
													 <a href ="delete_team.php?id=<?php echo $rowtrans['id']?>" onclick ="return confirm('Are you sure to delete this row?')"><i class ="fa fa-trash"></i></a>
													 </td>
													 </tr>
													
													<?php
                                                        $i++;
                                                    }
                                                  ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5 col-sm-6">
                                            <div aria-live="polite" role="status" id="sample_1_info"
                                                class="dataTables_info">
                                                <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-7 col-sm-6">
                                            <div id="sample_1_paginate"
                                                class="dataTables_paginate paging_bootstrap_full_number">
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
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--END SAMPLE TABLE PORTLET-->

                            <!-- Important Note about page -->
                           
                            <!-- /Important Note about page -->

                        </div>
                    </div>
                    <!--/ list ends here-->
                    <!--add user starts here-->
                    <div id="adduser" class="tab-pane fade">
                        <!--add user contact form starts here-->

                        <!--  **************************************** ADD USER FORM***************************************************************** -->

                        <div class="col-md-12">
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-user"></i> Add New User/add
                                    </div>
                                </div>
                                <div class="portlet-body form">
                                    <?php
                    
                                $qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";     
                                $rs_department=  mysql_query($qry_department,$db);
                                $department="";
                                while ($row_department = mysql_fetch_array($rs_department)) {
                                    $department .= "<option value='".$row_department['name']."'>".$row_department['name']."</option>";
                                }
                                
                                ?>
                                    <?php                 
                                    visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Add User Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);           
                                    $qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
                                    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                                    $rowre = mysql_fetch_assoc($rstransv);
                                    //echo $rowre['user_no'];
                                            

                                    $qrymngr="select * from user where (manager='".$rowre['name']."' or userid='".$_SESSION['user_id']."') and company='".$_SESSION['company']."' order by name";
                                    $rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
                                    $mngr='';
                                    while($rowmngr = mysql_fetch_assoc($rsmngr))
                                    {
                                        $mngr.='<option value="'.$rowmngr['name'].'">'.$rowmngr['name'].'</option>';
                                    }
                 
                                    $qrytransv1="select * from user where (level='distributor' or level='user' or level='admin_right') and user_status!='Disabled' and company='".$_SESSION['company']."'";
                                    $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
                                    $rowre1 = mysql_num_rows($rstransv1);
                                    //echo $rowre1;
                                  
                                  
                                    $qry_no="select user_no from user where level='admin' and company='".$_SESSION['company']."'";
                                    $rs_no = mysql_query($qry_no, $db) or die (mysql_error($db));
                                    $row_no = mysql_fetch_assoc($rs_no);
                                  
                                    if($row_no['user_no']<=$rowre1)
                                    {
                                          echo '<h1 class="alert alert-info" role="alert">Sorry!! Plz buy license for this service.<h1>';         
                                    }
                                    else
                                    {
                                    ?>

                                    <form class="horizontal-form" action="users.php?p=1" id="addUser" method="post">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">User/Employee Name <span style="font-size:12px;color:red">(This field becomes non-editable after saving)</span></label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-user"></i>
                                                            </span>
                                                            <input class="form-control" name="username" id="username"
                                                                placeholder="Enter your employee name" type="text"
                                                                required="">
                                                                <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_username"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">Employee Type</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control" name="p_type"
                                                                id="p_type" required="">
                                                                <option value="">Select Employee Type</option>
                                                                <option value="Permanent">Permanent</option>
                                                                <option value="Contract">Contract</option>
                                                                <option value="Trainee">Trainee</option>
                                                                <option value="DailyWages">Daily Wages</option>
                                                            </select>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="row">
                                                        <div class="col-md-10">
                                                            <div class="form-group">
                                                                <label class="control-label">Department </label>
                                                                <div class="input-group">
                                                                    <span class="input-group-addon">
                                                                        <i class="fa fa-edit"></i>
                                                                    </span>
                                                                    <select class="form-control" name="department"
                                                                        id="department">
                                                                        <!--<option value="">Select Department</option>-->
                                                                        <?php echo department_list($db,$_SESSION['company_id']); ?>
                                                                    </select>
                                                                    <!--<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_department"></span>-Alredy exists  ! -->
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="control-label">&nbsp;</label>
                                                            <a href="department_setting.php">
                                                                <span class="input-group-addon form-control ">
                                                                    <i class="fa fa-plus"></i>
                                                                </span>
                                                            </a>
                                                            <!--                                            <div class="input-group " data-toggle="modal" data-target="#myModal">
                                                              <span class="input-group-addon form-control ">
                                                                <i class="fa fa-plus" ></i>
                                                              </span>
                                                        </div>-->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Contact No</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-phone"></i>
                                                            </span>
                                                            <input class="form-control" id="contact" name="contact"
                                                                placeholder="Enter your contact no" type="tel"
                                                                required="">
                                                                <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_contact"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--                              </div>
                                                <div class="row">-->
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">Employee Code (User ID)</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-user"></i>
                                                            </span>
                                                            <input class="form-control" name="userid" id="userid"
                                                                onkeyup="check_user();" placeholder="Enter your user id"
                                                                type="text" required="">
                                                            <span style="font-weight: bold;
                                                                color: red;
                                                                position: absolute;
                                                                color: white;
                                                                border-radius: 13px;
                                                                position: absolute;
                                                                padding: 4px;
                                                                font-size: 11px;
                                                                background-color: grey;
                                                                z-index: 17;
                                                                right: -1px;
                                                                top: 35px;" id="username_msg"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">Designation</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-user"></i>
                                                            </span>
                                                            <input type="text" name="emp_post" class="form-control"
                                                                value="" placeholder="Post" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Email Address</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-envelope-o"></i>
                                                            </span>
                                                            <input class="form-control" name="useremail" id="useremail"
                                                                placeholder="Enter your email address" type="email"
                                                                required="">
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_email"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--                              </div>
                                                            <div class="row">-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Reporting Level</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control" name="manager_level"
                                                                id="manager_level" required=""
                                                                onchange="selectManager(this.value);">
                                                                <option value="">Select Reporting level</option>
                                                                <option value="4">Level-4</option>
                                                                <option value="3">Level-3</option>
                                                                <option value="2">Level-2</option>
                                                            </select>
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_level"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Reporting Manager Name</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control" name="manager" id="manager">
                                                                <option value="">Select Reporting Manager</option>

                                                            </select>
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_manager"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--                              </div>
                                                        <div class="row">-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Password</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-key"></i>
                                                            </span>
                                                            <input class="form-control"
                                                                placeholder="Enter your password" autocomplete="off"
                                                                name="newpsw" id="newpsw" type="password" required="">
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_newpsw"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label"> License Key</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control" name="lic_key" id="lic_key"
                                                                data-id="expired_date" required=""
                                                                onchange="get_lic_key(this.value);">
                                                                <?php echo licenses_list($db,$_SESSION['company']);?>
                                                            </select>
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_lic_key"></span>
                                                        </div>
                                                        <!--                                    <div class="input-group">
                                                          <span class="input-group-addon">
                                                            <i class="fa fa-key"></i>
                                                          </span>
                                                            <input class="form-control" id="lic_key" name="lic_key" required onkeyup="get_lic_key(this)" data-id="expired_date" placeholder="Enter your License Key" type="text">
                                                            <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_lic_key"></span>-Alredy exists  ! 
                                                        </div>-->
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Expired Date</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-calendar"></i>
                                                            </span>
                                                            <input class="form-control" name="expired_date"
                                                                id="expired_date" readonly="" required=""
                                                                placeholder="Enter your Expired Date" type="text">
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_expired_date"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-actions" style="text-align:right;">
                                            <input type="submit" name="newuser" value="Submit" class="btn blue">
                                            <!--<button class="btn blue" type="submit" name="newuser">Add User</button>-->
                                            <!--<button class="btn blue" type="button" onclick="formValidJson();">Add User</button>-->
                                            <button class="btn default" type="button">Reset</button>
                                        </div>
                                    </form>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>

                            <!-- Important Note about page -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="box box-default no-border-radius">
                                        <div style="cursor: move;" class="box-header ui-sortable-handle">
                                            <h3 class="box-title">User Guidelines:</h3>
                                        </div>
                                        <div class="box-body">
                                            1. “Add User” Tab facilitates you to add user accounts for all team members
                                            followed by License credit is available.
                                            <br>2. Enterprise has to buy license credit to create number of users.
                                            <br>3. Make sure while providing Employee Name &amp; User ID as it would not
                                            be editable once submitted.
                                            <br>4. Must have plan to deploy user registration as user account can’t be
                                            deleted once addition done.
                                            <br>5. User License can be taken any-time &amp; would be valid for 1 Year by
                                            paying appropriate user license fee.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Important Note about page -->

                        </div>
                        <!--add user contact form starts here-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--ends section here---->
</div>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                        class="sr-only">Close</span></button>
                <h4 class="modal-title" id="myModalLabel">Add New Department</h4>
            </div>
            <div class="modal-body">
                <!-- form code starts -->

                <div class="panel-body">
                    <form role="form" method="post" action="users.php?p=1">

                        <div class="row">
                            <div class="form-group col-xs-10 col-md-offset-1">
                                <label>Department Name</label>
                                <input type="text" name="new_department" class="form-control input-sm">
                            </div>


                            <div class="row">
                                <div class="form-group col-xs-3 col-md-offset-3">
                                    <input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
                                </div>

                                <div class="form-group col-xs-3">
                                    <input type="submit" name="submit_department" value="Submit"
                                        class="btn btn-primary btn-block">
                                </div>
                            </div>
                    </form>
                </div>

                <!--form code ends-->


            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>
</div>
<!----------------------- End : Your page Content ----------------------->
<script src="js/usersScript.js"></script>
<!------------Customers Page Script ------------>
<?php include_once("footer.php");
    }
 ?>
<script type="text/javascript">
function check_user() {
    var check_priority = $('#userid').val();
    var dt = "username=" + check_priority;
    $.ajax({
        url: 'check_username.php',
        type: 'GET',
        cache: false,
        contentType: false,
        crossDomain: true,
        processData: false,
        data: dt,
        success: function(result) {
            if (result.priority == 'FALSE') {
                $('#username_msg').html(result.priority_msg);
                $('#userid').val('');
            } else {
                $('#username_msg').html(result.priority_msg);
            }
        },
        error: function(e) {
            alert(JSON.stringify(e));
        }
    });
}
//    -------------------------get HSN
function get_lic_key(obj) {
    //   var pat = $(obj).val();
    var pat = document.getElementById("lic_key").value;
    //   var pat2 = '#'+$(obj).data('id');
    var pat2 = 'expired_date'; //.data('id');
    //    alert(pat2+''+pat);
    $.post('get_lic_key.php', {
        id: pat
    }, function(result) {
        if (result.sts == 'FALSE') {
            $('#span_lic_key').show();
            $('#span_lic_key').text(result.val);
            //           $(pat2).val('');  
            $('#expired_date').val('');
        } else {
            //            $(pat2).val(result.sts); 
            $('#expired_date').val(result.sts);
            $('#span_lic_key').hide();
        }

        //            alert('ee'+result); 
    });
}
</script>
<script type="text/javascript">
$(document).ready(function() {
});
</script>