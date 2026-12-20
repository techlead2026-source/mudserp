<?php 
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Manage Employee Target', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");   
		$yday=date("Y-m-d",strtotime("-1 days"));
		
		//=================================================================================// 
		/*--------------  Start: code for register customer using excel/csv file ----------*/
		/*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
		//=================================================================================// 

		

		//=================================================================================// 
		/*--------------  End: code for register customer using excel/csv file ----------*/
		/*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
		//=================================================================================// 
		

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 


include_once('target_sync_function.php');

    function startsWith ($string, $startString) { 
        $len = strlen($startString); 
        return (substr($string, 0, $len) === $startString); 
    }
            // ========== Add New Vendor =========     
            if (isset($_POST['new_vendor'])){
                  $queryckW="";
                  if(startsWith($_POST['emp_list'],"P")){
                    $emp_list = substr($_POST['emp_list'], 2);
                    $emp_type = 'p';
                    $queryckW = " AND emp_id = '".mysql_real_escape_string($emp_list)."' AND emp_type = 'p' AND target_type = '".$_POST['target_type']."'";
                  } else if( startsWith($_POST['emp_list'], 'S') ){
                    $emp_list = substr($_POST['emp_list'], 2);
                    $emp_type = 's';
                    $queryckW = " AND emp_id = '".mysql_real_escape_string($emp_list)."' AND emp_type = 's' AND target_type = '".$_POST['target_type']."'";
                  } else {
                    $emp_list = $_POST['emp_list'];
                    $emp_type = '';
                    $queryckW = " AND emp_id = '".mysql_real_escape_string($_POST['emp_list'])."' AND target_type = '".$_POST['target_type']."'";
                  }

                  $lead = "";
                  if( $_POST['target_type'] == '4' ){
                    $emp_list = "";
                    $emp_type = '';
                    $lead = $_POST['emp_list'];
                    $queryckW = " AND lead = '".mysql_real_escape_string($_POST['emp_list'])."' AND target_type = '".$_POST['target_type']."'";
                  }

                $queryck="select * from emp_target where 1 ".$queryckW." and month='".$_POST['month_name']."' and Year='".$_POST['yesrs']."' and company_id='".$_SESSION['company_id']."'";
                $rstrans = $conn->query($queryck);
                 $num=  $rstrans->num_rows;

                 

                if ($num==0 && $_POST['emp_list']!='' && $_POST['month_name']!='')
                {	
//                    echo "KKR";

						$fixed_target_amt = (float)$_POST['fixed_target_amt'];
						$variable_target_amt = (float)$_POST['variable_target_amt'];
						$total_target = $fixed_target_amt + $variable_target_amt;
                     $query1="insert into emp_target (emp_id,month,Year,target_amt,l_trg_report,l_trg_convert,s_conv_ratio,company_id, target_type, emp_type, lead,fixed_target_amt,variable_target_amt) 
                        values ('".mysql_real_escape_string($emp_list)."','".mysql_real_escape_string($_POST['month_name'])."',
                                '".mysql_real_escape_string($_POST['yesrs'])."' ,'".mysql_real_escape_string($total_target)."' ,'".mysql_real_escape_string($_POST['l_trg_report'])."' ,'".mysql_real_escape_string($_POST['l_trg_convert'])."' ,'".mysql_real_escape_string($_POST['s_conv_ratio'])."' ,"
                                . "'".$_SESSION['company_id']."', '".$_POST['target_type']."', '".mysql_real_escape_string($emp_type)."', '".mysql_real_escape_string($lead)."','$fixed_target_amt','$variable_target_amt')";

                    $conn->query($query1);
					
					$source_target_id = $conn->insert_id;
					sync_target_to_ns9($source_target_id);
					
                    visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add Vendor/Vendor Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
//                                print "Vendor successfully added"; 
					visited($_SERVER['REMOTE_ADDR'], 'Added:Human Resource/Added Employee Target', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
                    print'<script>alert ("Target Added successfully");window.location="emp_target.php?p=1";</script>';  
                        	
                }
                else
                {
                        print'<script>alert ("Target already exists");window.location="emp_target.php?p=1";</script>'; 
                }    
            }
            // ========== #Add New Vendor END =========
                $emp_list='';
                 $qrydist2="select * from user where company_id='".$_SESSION['company_id']."' and user_status='Active'";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        $emp_list.='<option value="'.$rowdist2['sno'].'">'.$rowdist2['name'].'-('.$rowdist2['userid'].')</option>';
      }
 ?>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Employee Target</li>
          </ol>
        </section>
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Employee Target</h1>
          <ul class="nav navbar-nav navbar-right">
              <li>
                             
                        </li>
            <!--Add Customer Modal box-->
            <li class="cus-btn"><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Set Employee Target</h4>
                    </div>
                    <div class="modal-body mart15">
                       <form class="form-horizontal" action="emp_target.php?p=1" method="post"><!----------- STARTS : ADD VENDOR FORM ----------->
                        <div class="form-body">
                          <div class="form-group">

                              <div class="col-md-6">
                                  <label class=" text-left">Target Type</label>
                                  <select required name="target_type" onchange="changeTargetType(this.value)" class="select2 form-control" required="" >
                                      <option value="">Please Select Type</option> 
                                      <option value="1">Sales Person</option>
                                      <option value="2">Product/Service</option>
                                      <option value="3">Product Category</option>
                                      <option value="4">Lead Source</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                  <label id="type_list">Select</label>
                                  <select name="emp_list" id="type1" class="form-control " required>
                                    <option value="">Please Select</option>
                                  </select>
                                </div>

                                <!--
                                <div class="col-md-6">
                                  <label class=" text-left">Employee Name</label>
                                          <select name="emp_list" class="form-control" required="" >
                                              <option value="">Please Select Employee</option>
                                              <?php echo $emp_list; ?>
                                          </select>
                                </div>
                                -->
                                
                                <div class="col-md-6">
                                    <label class="text-left">Lead Target(Reported)</label>
                                    <input type="number" name="l_trg_report" id="l_trg_report" value="" class="form-control" placeholder="Lead Target(Reported)" required="" />
                                </div>
                                <div class="col-md-6">
                                    <label class="text-left">Lead Target(Converted)</label>
                                    <input type="number" name="l_trg_convert" id="l_trg_convert" value="" class="form-control" onkeyup="checkLaeadTarget(this.value)" required="" placeholder="Lead Target(Converted)" />
                                </div>
                                <div class="col-md-6">
                                    <label class="text-left">Set Conversion(Ratio)%</label>
                                    <input type="number" id="s_conv_ratio" readonly name="s_conv_ratio" value="" class="form-control" required="" placeholder="Set Conversion(Ratio) in %" />
                                </div>
                                <div class="col-md-6">
                                    <label class="text-left">Month Name</label>
                                    <select name="month_name" class="form-control" required="" >
                                         <option value="">Please Select Month Name</option>
                                        <?php
                                        for($ii=1;$ii<13;$ii++){
                                            echo "<option value='$ii'>".date('F', mktime(0, 0, 0, $ii, 10))."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-left">Years</label>
                                    <select name="yesrs" class="form-control" required="" >
                                         <option value="">Please Select Years</option>
                                        <?php
                                        for($ik=0;$ik<5;$ik++){
                                             $year=date('Y');
                                            $year=$year+$ik;
                                            echo "<option value='$year'>".$year."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
								
                                <div class="col-md-6">
                                    <label class="text-left">Fixed Target Amount</label>
                                    <input type="text" name="fixed_target_amt" value="0" class="form-control"  required="" />
                                </div>
								
								   <div class="col-md-6">
                                    <label class="text-left">Variable Target Amount</label>
                                    <input type="number" name="variable_target_amt" value="0" class="form-control" required="" />
                                </div>
                            
                          </div>
                          
                        
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                  <input type="submit" class="btn btn-circle blue"  name="new_vendor" value="Submit" />
                                <!--<input type="button" class="btn btn-circle blue" value="Register" onclick="formValidJson()" />-->
								                  <input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form><!----------- ENDS : ADD VENDOR FORM ----------->
                    </div>
                  </div>
                </div>
              </div>
            </li>
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
			    <form action="download_target.php" method="get">
					<!--<input type="hidden" name="userid" value="'.$_GET['userid'].'">-->
					<!--<input type="hidden" name="mobile" value="'.$_GET['mobile'].'">-->
					<button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
				</form>
			</li>
                        
            <!---/ bulk Modal box-->
          </ul>
        </section>

<!---============---->

<div class="col-md-12 col-sm-12 col-xs-12">

  <form class="mart15" method='post' action='emp_target.php?p=1'>
    <div class="col-md-2 no-padding">
                              <div class="form-group">
                                <select class="form-control" name="target" onchange="changeTargetType1(this.value)">
                                      <option value="">Please Select Type</option> 
                                      <option value="1">Sales Person</option>
                                      <option value="2">Product/Service</option>
                                      <option value="3">Product Category</option>
                                      <option value="4">Lead Source</option>
                                </select>
                              </div>
        </div>
        <div class="col-md-2 no-padding">
                              <div class="form-group" id="t_type">
                                  <select name="emp" id="type2" class="form-control select2">
                                    <option value="">Please Select</option>
                                  </select>
                              </div>
                              <input type="hidden" name="p" value="1">
        </div>
        <div class="col-md-1">
                              <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                              </div>
        </div>
            </form>
			


                        
                    </div>
              <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- common search -->
            <form class="form-inline" method='post' action='emp_target.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width: 260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                              </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
            </form>
                        <!-- /common search -->
            
      <!---     <form class="form-inline" method='post' action='quotation_pro_ck.php'>
                            <div class="form-group">
                                <select name="q_type" id="q_type" class="form-control" required>
                                    <option value="">Select Quote Type</option>
                                    <option value="1">Product Quote</option>
                                    <option value="2">Service Quote</option>
                                    <option value="3">Custom Quote</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="select">Generate Quote</button>
                            </div>   ---->

                    </div>

                    <!---============---->



        <!--CONTENT HEADER ENDS-->
        <!--BEGINS VENDOR LISTS-->
        <section class="ven-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Employee Target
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
                          <tr id="">
                            <th>S.No</th>
                            <th>Target Type</th>
                            <th>Target For</th>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Fixed Target</th>
                            <th>Variable Target</th>
                            <th>Total Target</th>
                            <th>Lead Target(Reported)</th>
                            <th>Lead Target(Converted)</th>
                            <th>Set Conversion(Ratio)</th>
                            <th>Action</th>
                         
                          </tr>
                        </thead>
                        <tbody class="bg-same">
						<?php
                            if (isset($_POST['dlt_trans']))
                            {
								$source_target_id = (int)$_POST['dlt_id'];
								  $sync_delete = delete_target_from_ns9($source_target_id);
								  
                                $qry_dlt="delete from emp_target where sno='".$_POST['dlt_id']."'";
                                $rs_dlt=mysql_query($qry_dlt, $db) or die (mysql_error($db));
								visited($_SERVER['REMOTE_ADDR'], 'Deleted:Human Resource/Deleted Employee Target', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
                                 print'<script>alert ("Target Deleted Successfuly");window.location="emp_target.php?p=1";</script>'; 
                            }
                                                
                function get_emp_name($user_id,$db){
                   $qry_emp="select name from user  where sno='".$user_id."' and company='".$_SESSION['company']."'";
                    $rs_emp = mysql_query($qry_emp,$db);
                    $row_emp=mysql_fetch_array($rs_emp);
                    $emp_name=$row_emp['name'];
                    return $emp_name;
                }
        if (isset($_POST['c_search'])) {
          if( !empty($_POST['target']) ){

            $agg= " where target_type = ".$_POST['target'];

            if( !empty($_POST['emp'])){

              if(startsWith($_POST['emp'],"P")){
                $emp_list = substr($_POST['emp'], 2);
                $agg= $agg. " AND emp_id = '".$emp_list."' AND emp_type = 'p'";
              } else if( startsWith($_POST['emp'], 'S') ){
                $emp_list = substr($_POST['emp'], 2);
                $agg= $agg. " AND emp_id = '".$emp_list."' AND emp_type = 's'";
              } else {
                if( $_POST['target'] == '4' ){
                  $agg= $agg. " AND lead = '".$_POST['emp']."'";
                } else {
                  $agg= $agg. " AND emp_id = '".$_POST['emp']."'";
                }
                
              }
            }
             $agg=$agg . " AND (emp_id like '%".$_POST['keyword']."%' or month like '%". $_POST['keyword']."%' or Year like '%".$_POST['keyword']."%' or target_amt like '%".$_POST['keyword']."%') and company_id='".$_SESSION['company_id'];
          } else {
            $agg="where (emp_id like '%".$_POST['keyword']."%' or month like '%". $_POST['keyword']."%' or Year like '%".$_POST['keyword']."%' or target_amt like '%".$_POST['keyword']."%') and company_id='".$_SESSION['company_id'];
          }
                } 
                else{
                   $agg = "where company_id='".$_SESSION['company_id'];
                }
		  $qrytrans = "select * from emp_target ".$agg."'";
//                $qrytrans="select * from vendor where company='".$_SESSION['company']."'";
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
                $qrytrans = "select * from emp_target ".$agg."' order by sno DESC limit $s,15";
                //echo $qrytrans;
//							$qrytrans="select * from vendor where company='".$_SESSION['company']."' order by sno limit $s,15";
							$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
							
							$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = mysql_fetch_array($rstrans))
							{
								
//								$name =get_emp_name($rowtrans['emp_id']);
							$qry_emp="select name from user  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
                    $rs_emp = mysql_query($qry_emp,$db);
                    $row_emp=mysql_fetch_array($rs_emp);
                     $emp_name=$row_emp['name'];
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
                echo "<td>";
                if($rowtrans['target_type'] == '2'){
                  echo "Product/Service";
                } else if($rowtrans['target_type'] == '3'){
                  echo "Product Category";
                } else if($rowtrans['target_type'] == '4'){
                  echo "Lead Source";
                } else {
                  echo "Sales Person";
                }
                echo "</td>";
								echo '<td>';
                if($rowtrans['target_type'] == '2'){
                  if($rowtrans['emp_type'] == 's'){
                      $qry_emp="select sno, service from services  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
                      $rs_emp = mysql_query($qry_emp,$db);
                      $row_emp=mysql_fetch_array($rs_emp);
                      echo $row_emp['service'];
                  } else {
                      $qry_emp="select sno, product from products  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
                      $rs_emp = mysql_query($qry_emp,$db);
                      $row_emp=mysql_fetch_array($rs_emp);
                      echo $row_emp['product'];
                  }
                } else if($rowtrans['target_type'] == '3'){
                  if($rowtrans['emp_type'] == 's'){
                      $qry_emp="select category from services  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
                      $rs_emp = mysql_query($qry_emp,$db);
                      $row_emp=mysql_fetch_array($rs_emp);
                      echo $row_emp['category'];
                  } else {
                      $qry_emp="select category from products  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
                      $rs_emp = mysql_query($qry_emp,$db);
                      $row_emp=mysql_fetch_array($rs_emp);
                      echo $row_emp['category'];
                  }
                } else if($rowtrans['target_type'] == '4'){
                  echo $rowtrans['lead'];
                } else {
                  echo display_usernamebyuserid($emp_name);
                }
                echo '</td>';
								echo '<td>'.date('F', mktime(0, 0, 0, $rowtrans['month'], 10)).'</td>';
								echo '<td>'.$rowtrans['Year'].'</td>';
								?>
								
								
										<td>
									<input 
										type="number"
										step="0.01"
										class="form-control fixed_target_amt"
										data-id="<?php echo $rowtrans['sno']; ?>"
										value="<?php echo $rowtrans['fixed_target_amt']; ?>"
									>
								</td>

								<td>
									<input 
										type="number"
										step="0.01"
										class="form-control variable_target_amt"
										data-id="<?php echo $rowtrans['sno']; ?>"
										value="<?php echo $rowtrans['variable_target_amt']; ?>"
									>
								</td>
										<td>
						<input 
							type="text"
							class="form-control target_amt"
							value="<?php echo $rowtrans['target_amt']; ?>"
							readonly
						>
					</td>
								
								
								<?php
							
                echo '<td>'.$rowtrans['l_trg_report'].'</td>';
                echo '<td>'.$rowtrans['l_trg_convert'].'</td>';
                echo '<td>'.$rowtrans['s_conv_ratio'].'</td>';
                                                                echo "<td>";
                                                                echo "<form method='post' action='emp_target.php?id=".$rowtrans['sno']."&p=1'>";
        echo  "<input type='hidden' name='dlt_id' value=".$rowtrans['sno']." />" 
        . "<input type='submit' name='dlt_trans' value='Delete' />"
        . "</td>"
        . "</form>";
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
                         <?php 
                          $start=$s+1; 
                          if($a>$start+15){
                            $end=$start+14; 
                          } else{
                            $end=$a;
                          } 
                          if($a=='0'){
                            $start1 = '0';
                          } else {
                            $start1 = $start;
                          }
                          echo "Showing $start1 to $end of $a entries"; 
                         ?>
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
        <!--ENDS VENDOR LISTS-->
      </div>
 
<!----------------------- End : Your page Content ----------------------->
<script src="js/vendorsScript.js"></script>  <!------------Vendors Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>

 <script type="text/javascript">

  function changeTargetType(tragetType){
    var tragetType = tragetType;
    if( tragetType == '1'){
      $('#type_list').text('Employee Name');
    } else if( tragetType == '2'){
      $('#type_list').text('Product Service');
    } else if( tragetType == '3'){
      $('#type_list').text('Product Category');
    } else if( tragetType == '4'){
      $('#type_list').text('Lead Source');
    } 
    
    $.ajax({
        url: '../lead/ajax_target_type.php',
        type: 'post',
        dataType: 'html',
        data:{tragetType:tragetType},
        success: function(response) {
          $("#type1").html(response);
        }
    });
  }

  function changeTargetType1(tragetType){
    var tragetType = tragetType;
    $.ajax({
        url: '../lead/ajax_target_type.php',
        type: 'post',
        dataType: 'html',
        data:{tragetType:tragetType},
        success: function(response) {
          $("#type2").html(response);
        }
    });
    
  }

   function checkLaeadTarget(lead){
      var lead = lead;
      var l_trg_report1 = $('#l_trg_report').val();
      var l_trg_report = parseFloat($('#l_trg_report').val());
      var l_trg_convert = parseFloat($('#l_trg_convert').val());

      var percRatio = (l_trg_convert / l_trg_report)*100;
      var percRatio = round(percRatio, 2);
      $('#s_conv_ratio').val(percRatio);
      
      if( l_trg_report1 == '' ){
        alert("Please Fill Lead Target(Reported) First!!");
        $('#l_trg_convert').val('');
      } else {
        if( l_trg_convert > l_trg_report){
          alert("Lead Target(Converted) can not greater than Lead Target(Reported)!!");
          $('#l_trg_convert').val('');
          $('#s_conv_ratio').val('');
        }
      }
   }

   function round(value, decimals) {
     return Number(Math.round(value+'e'+decimals)+'e-'+decimals);
    }  
	
	

// $(document).on('keyup change', '.fixed_target_amt, .variable_target_amt', function () {

    // var row = $(this).closest('tr');

    // var fixed_amt = parseFloat(row.find('.fixed_target_amt').val()) || 0;
    // var variable_amt = parseFloat(row.find('.variable_target_amt').val()) || 0;

    // var total = fixed_amt + variable_amt;

    // row.find('.target_amt').val(total.toFixed(2));

    // var sno = $(this).data('id');

    // $.ajax({
        // url:'../lead/update_target_amt.php',
        // type:'POST',
        // data:{
            // sno:sno,
            // fixed_target_amt:fixed_amt,
            // variable_target_amt:variable_amt,
            // target_amt:total
        // },
        // success:function(response){
            // console.log(response);
        // }
    // });

// });


 </script>
    