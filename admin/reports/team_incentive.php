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
        $conditions[] = "month LIKE '%$val%'";
    }

  

    if(!empty($_GET['year'])){
        $val = mysqli_real_escape_string($conn, $_GET['year']);
        $conditions[] = "year LIKE '%$val%'";
    }

    if(!empty($_GET['reporting_manager'])){
        $val = mysqli_real_escape_string($conn, $_GET['reporting_manager']);
        $conditions[] = "reporting_manager LIKE '%$val%'";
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
            <li class="active">Team Incentive Management</li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Team Incentive Management</h1>
        <a href= "add_team_incentive.php"><button class="btn btn-primary" style="float:right;"><i class = "fa fa-plus"></i></button></a>
    </section>
    <!-- new section starts here-->
    <section class="user-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="get" action="team_incentive.php?p=1" style="float:right; width:100%">
				   
				   
					<div class="col-md-3">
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
					
					
							<div class="col-md-3">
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
					
					
														<div class="col-md-3">
														<div class="form-group">
							 <select class="form-control select2" name="reporting_manager"
                                                                id="reporting_manager" 
                                                                >
																<option value="">--Select Reporting Manager--</option>
                                                               <?php 
															   $qry_tl = "select DISTINCT(reporting_manager) from team_management";
															  $rs_tl =  mysqli_query($conn,$qry_tl);
															  while($row_tl = mysqli_fetch_assoc($rs_tl)){
																  
																  $qry_name = "select sno,display_username from user where sno='".$row_tl['reporting_manager']."'";
														$rs_name = mysqli_query($conn,$qry_name);
														$row_name = mysqli_fetch_assoc($rs_name);
																  
																  ?>
																<option value="<?php echo $row_name['sno']?>"><?php echo $row_name['display_username']?>(<?php echo $row_name['userid']?>)</option>  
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
                                        <i class="fa fa-cogs"></i>Manage Incentive Details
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
                                                    <th>Reporting Manager</th>
                                                    <!--<th>Incentive Percentage (Above Target Sales)</th>
                                                    <th>Incentive Percentage (Below or Equal to Target Sales)</th>-->
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-same">
                                                <?php
                                                 
                                                  $agg = "where company_id='".$_SESSION['company_id'];
                                                    $qrytrans = "select * from team_incentive ".$agg."' $whereclause";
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
                                                     $qrytrans = "select * from team_incentive ".$agg."' $whereclause limit $s,15";  
                                                    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                                         
                                                    $i=1; 
                                                    $o=0;
                                                          while ($rowtrans = mysql_fetch_array($rstrans))
                                                    {
														
														$month = $rowtrans['month'];
												$month_name = date("F", mktime(0, 0, 0, $month, 1));
														
														
														$qry_name = "select display_username from user where sno='".$rowtrans['reporting_manager']."'";
														$rs_name = mysqli_query($conn,$qry_name);
														$row_name = mysqli_fetch_assoc($rs_name);
														
														// $qry_name1 = "select display_username from user where sno='".$rowtrans['atl']."'";
														// $rs_name1 = mysqli_query($conn,$qry_name1);
														// $row_name1 = mysqli_fetch_assoc($rs_name1);
														
                                                        
                                                        $j=(($_REQUEST['p']-1)*15)+$i;

													 ?>
													 
													 <td><?php echo $i++;?></td>
													  <td><?php echo $month_name?></td>
													   <td><?php echo $rowtrans['year']?></td>
													   <td><?php echo $row_name['display_username']?></td>
													  
													   <!--<td>
													   <input type="number" 
												   class="form-control percentage"  step="0.01"
												   data-id="<?php echo $rowtrans['id']?>"
												   value="<?php echo $rowtrans['incentive_percentage']?>">
													</td>
													-->
													<!-- <td>
													   <input type="number" 
												   class="form-control percentage_below" step="0.01" 
												   data-id="<?php echo $rowtrans['id']?>"
												   value="<?php echo $rowtrans['incentive_percentage_below']?>">
													</td>-->
													
													 <td>
													 <a href ="edit_team_incentive.php?id=<?php echo $rowtrans['id']?>"><i class ="fa fa-edit"></i></a>
													 <a href ="delete_team_incentive.php?id=<?php echo $rowtrans['id']?>" onclick ="return confirm('Are you sure to delete this row?')"><i class ="fa fa-trash"></i></a>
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

<script>
$(document).on('change', '.percentage', function(){
    var percentage = $(this).val();
    var id = $(this).data('id');

    $.ajax({
        url: 'update_percentage.php',
        type: 'POST',
        data: {
            id: id,
            percentage: percentage
        },
        success: function(response){
            // optional success message
            alert("Updated successfully");
			location.reload();
        }
    });
});

$(document).on('change', '.percentage_below', function(){
    var percentage_below = $(this).val();
    var id = $(this).data('id');

    $.ajax({
        url: 'update_percentage_below.php',
        type: 'POST',
        data: {
            id: id,
            percentage_below: percentage_below
        },
        success: function(response){
            // optional success message
            alert("Updated successfully");
			location.reload();
        }
    });
});



</script>