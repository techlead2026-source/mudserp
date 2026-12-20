<?php 

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

include_once('chklogin.php');
if ($val==1){
		
		if(isset($_GET['del'])){
			$id = $_GET['del'];
			$company_id = $_SESSION['company_id'];

			$query6 = "DELETE FROM tbl_incentive_earned 
					   WHERE id = '$id' 
					   AND company_id = '$company_id'";

			$result6 = mysqli_query($conn, $query6) or die(mysqli_error($conn));

			if($result6){
				echo '<script>alert("Incentive Record Deleted"); window.location.href = "incentive_earned.php?p=1"</script>';
				exit;
			}
		}
		
		if(isset($_POST['submit'])){
			$company = $_SESSION['company'];
			$company_id = $_SESSION['company_id'];
			$user_sno = $_POST['user_id'];
			$month = $_POST['month'];
			$year = $_POST['year'];
			$incentive_percent = $_POST['incentive_percent'];
			
			$query3 = "select sno,userid,name from user where sno = '$user_sno' AND company_id='".$_SESSION['company_id']."'; ";
			$result3 = mysqli_query($conn,$query3) or die (mysqli_error($conn));
			$row3 = mysqli_fetch_assoc($result3);
			// print_r($row3);
			
			$user_id = $row3['userid'];
			$user_name = $row3['name'];
			
			$query4 = "select * from tbl_incentive_earned where user_sno = '$user_sno' AND month = '$month' AND year = '$year' AND company_id='".$_SESSION['company_id']."'; ";
			$result4 = mysqli_query($conn,$query4) or die (mysqli_error($conn));
			$row4 = mysqli_num_rows($result4);
			
			if($row4 > 0){
				echo '<script>alert("Incentive Already Added for this Employee"); window.location.href = "incentive_earned.php?p=1"</script>';
				exit;
			}
			// INSERT query
			$insert = "INSERT INTO tbl_incentive_earned 
					   (company, company_id, user_sno, user_id, user_name, month, year, incentive_percent) 
					   VALUES 
					   ('$company', '$company_id', '$user_sno', '$user_id', '$user_name', '$month', '$year', '$incentive_percent')";
			// die;
			$result = mysqli_query($conn, $insert) or die(mysqli_error($conn));
			if($result){
				visited($_SERVER['REMOTE_ADDR'], 'Added Incentive Earned', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
				echo '<script>alert("Incentive Added successfully"); window.location.href = "incentive_earned.php?p=1"</script>';
				
			}
		}


		visited($_SERVER['REMOTE_ADDR'], 'Visited List Incentive Earned Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
		
		//-------------------------------------------------------//
		//************** USER List ******************//  
		//-------------------------------------------------------// 
		$qrycat="select sno,userid,display_username from user where user_status = 'Active' AND company_id='".$_SESSION['company_id']."'; ";
		$rscat = mysqli_query($conn,$qrycat) or die (mysqli_error($conn));
		$cat='<option value="" > Select Employee</option>';
		while($rowcat = mysqli_fetch_assoc($rscat))
		{
          $cat.='<option value="'.$rowcat['sno'].'">'.$rowcat['display_username'].' ('.$rowcat['userid'].')</option>';
		}
		//===========================Close===============================// 
		
		//-------------------------------------------------------//
		//************** Employee List ******************//  
		//-------------------------------------------------------// 
		$query5="select distinct(user_id) from tbl_incentive_earned where company_id='".$_SESSION['company_id']."';";
		$result5 = mysqli_query($conn,$query5) or die (mysqli_error($conn));
		$emp = '<option value="" > Select Employee</option>';
		while($row5 = mysqli_fetch_assoc($result5))
		{
          $emp.='<option value="'.$row5['user_id'].'">'.display_usernamebyuserid($row5['user_id']).'</option>';
		}
		//===========================Close===============================//
		
		
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
		$aaa = "AND company='".$_SESSION['company']."'";
		if(isset($_GET['search'])){
			if(isset($_GET['user_id']) && $_GET['user_id'] != ''){
				$aaa .= " AND user_id = '".$_GET['user_id']."'";
			}
			if(isset($_GET['month']) && $_GET['month'] != ''){
				$aaa .= " AND month = '".$_GET['month']."'";
			}
			if(isset($_GET['year']) && $_GET['year'] != ''){
				$aaa .= " AND year = '".$_GET['year']."'";
			}
		}
 ?>
<style>
.select2-container{
	width:100% !important;
}
</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Incentive List</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box--> 
            <li>
			<form class="form-inline" method='get' action='incentive_earned.php?p=1' style="float:right; padding-right:30px;">
				
			   <div class="col-md-3">
			   <div class="form-group">
					<input type="hidden" name="p" value="1">
                   <select class="form-control select3" name="user_id" id="f_user_id">
					<?= $emp?>
				   </select>
               </div>
               </div>
			   <div class="col-md-3">
			   <div class="form-group">
                   <select class="form-control select3" name="month" id="f_month">
						<option value="">-- Select Month --</option>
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
                   <select class="form-control select3" name="year" id="f_year">
						<option value="">-- Select Year --</option>
						<?php
						$startYear = 2010;
						$currentYear = date("Y");

						for($y = $currentYear; $y >= $startYear; $y--){
							echo "<option value='$y'>$y</option>";
						}
						?>
				   </select>
               </div>
               </div>
			   <div class="col-md-2">
               <div class="form-group">
                   <button class="btn blue" type="submit" name="search">Search</button>
               </div>
               </div>
		   </form>
           </li>   
            <li class="cus-btn"><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add Incentive</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal"  action="incentive_earned.php?p=1" method="post">
                        <div class="form-body">
							<div class="form-group">
								<label class="col-md-4 control-lable text-left">Employee</label>
								<div class="col-md-8">
									<div class="">
										<select name="user_id" id="user_id" class="form-control input-circle-right select2"  required>
											<?php echo $cat; ?> 
										</select>
									</div>
								</div>
                            </div>
						
						  
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Month</label>
                            <div class="col-md-8">
                                <select class="form-control select2" name="month" required>
									<option value="">-- Select Month --</option>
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
						  
						   <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Year</label>
                            <div class="col-md-8">
                                <select name="year" class="form-control select2" required>
									<option value="">-- Select Year --</option>
									<?php
									$startYear = 2010;
									$currentYear = date("Y");

									for($y = $currentYear; $y >= $startYear; $y--){
										echo "<option value='$y'>$y</option>";
									}
									?>
								</select>
                            </div>
                          </div> 
						  
						  <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Incentive %</label>
                            <div class="col-md-8">
							<input type="number" class="form-control" name="incentive_percent" min="0.1" step="0.1" required />
							</div>
                          </div>
						  
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="submit" name="submit" class="btn btn-circle blue" value="Add" />
								<input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>				<!----------- Form Ends here ----------------->
                    </div>
                  </div>
                </div>
              </div>
            </li>
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <!--CONTENT HEADER ENDS-->

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Incentive Lists
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Employee Code</th>
                            <th>Employee Name</th>
							<th>Month</th>
                            <th>Year</th>
                            <th>Incentive %</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                          <?php
            
							
							$qrytrans = "select * from tbl_incentive_earned WHERE 1 $aaa";
                                                        
							$result1=  mysql_query($qrytrans);          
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
							$qrytrans = "select * from tbl_incentive_earned WHERE 1 $aaa order by month,year DESC limit $s,15";
							$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								 
							$i=1; 
							$o=0;
						  while ($rowtrans = mysql_fetch_array($rstrans))
							{
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr>'; 
								echo '<td>'.$j.'</td>';
								echo "<td>".$rowtrans['user_id']."</td>";
								echo "<td>".display_usernamebyuserid($rowtrans['user_name'])."</td>";
								$month = $rowtrans['month'];
								$month_name = date("F", mktime(0, 0, 0, $month, 10)); 
								echo "<td>".$month_name."</td>";
								echo "<td>".$rowtrans['year']."</td>";
								echo "<td>".$rowtrans['incentive_percent']."</td>";
								echo "<td>";
								echo '<a href="incentive_earned.php?del='.$rowtrans['id'].'" 
									 onclick="return confirm(\'Sure! You want to delete Incentive Record\');" 
									 class="btn btn-default btn-xs">
									<i class="fa fa-trash"></i>
									</a>';
								echo"</td>";
								echo '</tr>';
								$i++;
							}
						?>
                        </tbody>
                      </table>
                    </div>
                      <div class="row">
                      <div class="col-md-5 col-sm-6">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                         <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-6">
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
                          </ul>
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
        <!--ENDS SERVICES LISTS-->
		
		
		
      </div>
      
<!----------------------- End : Your page Content ----------------------->
 <!--- <script src="js/servicesScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
 <script type="text/javascript">
 $(document).ready(function(){			//------- To show New Catgory Box 
    $(".new-cat").click(function(){
        $(".add-new").show();
		
    });
	
	$(".new-uom").click(function(){  //------- To show New UOM Box 
        $(".add-new_uom").show();
		
    });
	
	
	
	$('#n_cat').keyup( function() {		//------- To reset Cataegory List on choosing new category
		$("select#category > option:first").prop( 'selected', 'selected' );
		

	});
	
	$("#category").on('change',function(){//------- To hide New Catgory Box after selecting category
        category_value = $(this).val();
		if(category_value != ""){
			$('#n_cat').val("");
			$(".add-new").hide();
		}
    });
	
	
	
	$('#n_uom').keyup( function() {		//------- To reset Cataegory List on choosing new category
		$("select#uom > option:first").prop( 'selected', 'selected' );
		

	});
	
	
	$("#uom").on('change',function(){ //------- To hide New UOM Box after selecting category
        uom_value = $(this).val();
		if(uom_value != ""){
			$('#n_uom').val("");
			$(".add-new_uom").hide();
		}
    });
	
});

 </script>
 
<script>
$(document).ready(function () {

    // Outside modal
    $('.select3').select2({
        width: '100%',
        placeholder: '--Select--'
    });

    // Inside modal
    $('#myModal').on('shown.bs.modal', function () {
        $('.select2').select2({
            dropdownParent: $('#myModal'),
            width: '100%',
            placeholder: '--Select--'
        });
    });

});
</script>