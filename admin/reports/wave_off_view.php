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
        $month = mysqli_real_escape_string($conn, $_GET['month']);
        $conditions[] = "month LIKE '%$month%'";
    }

   if(!empty($_GET['year'])){
    $year = mysqli_real_escape_string($conn, $_GET['year']);
	$conditions[] = "year LIKE '%$year%'";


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
            <li class="active">Conversion Wave off Management</li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Conversion Wave off Management</h1>
        <a href= "conversion_wave_off.php"><button class="btn btn-primary" style="float:right;"><i class = "fa fa-plus"></i></button></a>
    </section>
    <!-- new section starts here-->
    <section class="user-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                   <form class="mart15" method="get" action="wave_off_view.php?p=1" style="float:right; width:100%">
				   
				   
					<div class="col-md-3">
						<div class="form-group">
							 <select class="form-control select2" name="month"
                                       id="month" required="">
                                                                
																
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
							 
                              <select class="form-control select2" name="year" id="year" required="">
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
                                        <i class="fa fa-cogs"></i>Conversion Wave off Management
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
                                                    <th>Individual Amount</th>
                                                    <th>Team Amount</th>
                                                    <th>Floor Amount</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-same">
                                                <?php
                                                 
                                                  $agg = "where company_id='".$_SESSION['company_id'];
                                                     $qrytrans = "select * from tbl_wave_off ".$agg."' $whereclause";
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
                                                     $qrytrans = "select * from tbl_wave_off ".$agg."' $whereclause  limit $s,15";  
                                                    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                                         
                                                    $i=1; 
                                                    $o=0;
                                                          while ($rowtrans = mysql_fetch_array($rstrans))
                                                    {
														
														
														
                                                        
                                                        $j=(($_REQUEST['p']-1)*15)+$i;

													 ?>
													 
													 <td><?php echo $i++;?></td>
													 <td><?php echo date("F", mktime(0, 0, 0, $rowtrans['month'], 1)); ?></td>
													 <td><?php echo $rowtrans['year']?></td>
													 
													 <td>
													   <input type="number" 
												   class="form-control individual_amount"  step="0.01"
												   data-id="<?php echo $rowtrans['id']?>"
												   value="<?php echo $rowtrans['individual_amount']?>">
													</td>
													
													 <td>
													   <input type="number" 
												   class="form-control team_amount"  step="0.01"
												   data-id="<?php echo $rowtrans['id']?>"
												   value="<?php echo $rowtrans['team_amount']?>">
													</td>
													
													<td>
													   <input type="number" 
												   class="form-control floor_amount"  step="0.01"
												   data-id="<?php echo $rowtrans['id']?>"
												   value="<?php echo $rowtrans['floor_amount']?>">
													</td>
													
													
													
													
													
													 <td>
													
													 <a href ="delete_waveoff.php?id=<?php echo $rowtrans['id']?>" onclick ="return confirm('Are you sure to delete this row?')"><i class ="fa fa-trash"></i></a>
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
                    </div>
                    </div>
                    </div>
                    <!--/ list ends here-->
                    <!--add user starts here-->
                    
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



$(document).on('change', '.individual_amount, .team_amount, .floor_amount', function () {

    var row = $(this).closest('tr');

    var id = $(this).data('id');

    var individual_amount = row.find('.individual_amount').val();
    var team_amount = row.find('.team_amount').val();
    var floor_amount = row.find('.floor_amount').val();

    $.ajax({
        url: '../hr/update_amt.php',
        type: 'POST',
        data: {
            id: id,
            individual_amount: individual_amount,
            team_amount: team_amount,
            floor_amount: floor_amount
        },
        success: function(response){
            alert("Updated successfully");
            location.reload();
        }
    });

});

</script>
<script type="text/javascript">
$(document).ready(function() {
});
</script>