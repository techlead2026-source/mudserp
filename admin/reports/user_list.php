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
	
	 if(!empty($_GET['month'])){
        $val = mysqli_real_escape_string($conn, $_GET['month']);
        $conditions[] = "month = '$val'";
    }

  

    if(!empty($_GET['year'])){
        $val = mysqli_real_escape_string($conn, $_GET['year']);
        $conditions[] = "year = '$val'";
    }
    
    if(!empty($_GET['user_no'])){
        $user_no = mysqli_real_escape_string($conn, $_GET['user_no']);
        $conditions[] = "user_sno = '$user_no'";
    }

   if(!empty($_GET['manager_level'])){
    $manager_level = mysqli_real_escape_string($conn, $_GET['manager_level']);
	$conditions[] = "reporting_level = '$manager_level'";


}

    if(!empty($_GET['user_level'])){
        $user_level = mysqli_real_escape_string($conn, $_GET['user_level']);
        $conditions[] = "user_level = '$user_level'";
    }

    if(!empty($_GET['reporting_manager'])){
        $reporting_manager = mysqli_real_escape_string($conn, $_GET['reporting_manager']);
        $conditions[] = "reporting_manager = '$reporting_manager'";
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
				   <input type ="hidden" value="1" name="p">
				   
				   <div class="col-md-2">
						<div class="form-group">
							 <select class="form-control select2" name="month"
                                       id="month">
                                                                
																
                                         <option value="">Select Month</option>
											<option value="1">January</option>
											<option value="2">February</option>
											<option value="3">March</option>
											<option value="4">April</option>
											<option value="5">May</option>
											<option value="6">June</option>
											<option value="7">July</option>
											<option value="8">August</option>
											<option value="9">September</option>
											<option value="10">October</option>
											<option value="11">November</option>
											<option value="12">December</option>
															 
                                                            </select>
						</div>
					</div>
					
					
							<div class="col-md-2">
						<div class="form-group">
							 
                             <select class="form-control select2" name="year" id="year">
   <option value="">Select Year</option>

					<?php
					$startYear = 2020;
					$currentYear = date("Y"); 

					for($year = $currentYear; $year >= $startYear; $year--) {
						echo '<option value="'.$year.'">'.$year.'</option>';
					}
					?>
</select>
						</div>
					</div>
					
					
					<div class="col-md-2">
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
					
					
							<div class="col-md-2">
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
					
					
						<div class="col-md-2">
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
					
						<div class="col-md-2">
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
													<a href="team_hierarchy.php?
user_sno=<?php echo $rowtrans['reporting_manager']; ?>
&month=<?php echo $rowtrans['month']; ?>
&year=<?php echo $rowtrans['year']; ?>"
class="btn btn-xs btn-info" target="_blank" title = "View Team">

<i class="fa fa-eye"></i>

</a>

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
                           
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!--ends section here---->
</div>
<?php include_once("footer.php");?>
<script>
$(document).ready(function() {
  $('.select2').select2();
});
</script>

<?php 
}
?>