<?php
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Admin Dashboard /user security page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//**************  ******************//  
		//-------------------------------------------------------// 
		
		//===========================Close===============================// 
		
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->

 <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Customer Lists</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>User Security</h1>
        </section>
        <!-- new section starts here-->
          <section class="tab-sec">
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#module">Modules security</a></li>
                    <li><a data-toggle="tab" id="leadmanagerTab" href="#lead">Lead Manager Security</a></li>
                    <li><a data-toggle="tab" href="#support" id="supportmanagerTab">Support Manager Security</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </section>
          <section class="tab-info">
            <div class="container-fluid">
              <div class="row">
                <div class="tab-content">
                  <div id="module" class="tab-pane fade in active ">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <!--BEGIN SAMPLE TABLE PORTLET-->
                      <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                            Modules Security
                          </div>
                        </div>
                        <div class="portlet-body">
                          <div class="table-scrollable">
                            <table class="table table-bordered table-hover" id="securtytable">
                              <thead>
                                <tr>
                                  <th>Sr No</th>
                                  <th>Username</th>
                                  <th>User ID</th>
                                  <th>Account</th>
                                  <th>Lead</th>
                                  <th>Support</th>
                                  <th>Task</th>
                                  <th>HR</th>
                                  <th>Update</th>
                                </tr>
                              </thead>
                              <tbody>
								 <?php
					
									$access="select * from user  where level='admin' and company='".$_SESSION['company']."'";
									$result2=  mysql_query($access);
									while ($row = mysql_fetch_array($result2))
									{
										if($row['account']=='yes')
										{ 
											$acc = '';
										}
										else{ 
											$acc = 'disabled';
										}

										if($row['lead']=='yes')
										{ 
											$lead1 = '';
										}
										else{ 
											$lead1 = 'disabled';
										}

										if($row['support']=='yes')
										{ 
											$sup = '';
										}
										else{ 
											$sup = 'disabled';
										}

										if($row['work']=='yes')
										{ 
											$work1 = '';
										}
										else{ 
											$work1 = 'disabled';
										}

										if($row['hr']=='yes')
										{ 
											$hr1 = '';
										}
										else{ 
											$hr1 = 'disabled';
										}											
									}
									
									$qrytrans="select * from user  where (level='user' or level='admin_right') and company='".$_SESSION['company']."'";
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
									    $qrytrans="select * from user  where (level='user' or level='admin_right') and company='".$_SESSION['company']."' order by sno limit $s,15";
										$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
																				 
									$i=1; /// intializing for row generation
									$o=0;
										  while ($rowtrans = mysql_fetch_array($rstrans))
									{
										if($rowtrans['account']=='yes'){$status1='checked'; $check1='yes';	}else{$status1='';$check1='';}
										
										if($rowtrans['lead']=='yes'){$status2='checked';  $check2='yes';}else{$status2='';  $check2='';}
										
										if($rowtrans['support']=='yes'){$status3='checked'; $check3='yes';}else{$status3=''; $check3='';}
										
										if($rowtrans['work']=='yes'){$status4='checked'; $check4='yes';}else{	$status4=''; $check4='';}
										
										if($rowtrans['hr']=='yes'){	$status5='checked';	$check5='yes';}else{	$status5=''; $check5='';}
										
										//Sr No 	//Username 	///User ID 	//Account 	//Lead 	//Support 	//Task  //HR  //Update
										
										$j=(($_REQUEST['p']-1)*15)+$i;
										echo '<tr id="row'.$j.'">';   
										echo '<td>'.$j.'<span id="usersno'.$j.'" style="height:0;width:0;display:none;">'.$rowtrans['sno'].' </span></td>';		 //--- serial Number with user sno
										echo '<td id="username'.$j.'" class="wd200">'.$rowtrans['name'].'</td>';		 //--- username
										echo '<td id="userid'.$j.'" class="wd200">'.$rowtrans['userid'].'</td>';		 //--- User ID
										echo '<td ><input type="checkbox" id="account'.$j.'" value="'.$check1.'" '.$status1.' '.$acc.' ></td>';		 //--- Account 
										echo '<td ><input type="checkbox" id="lead'.$j.'" value="'.$check2.'" '.$status2.' '.$lead1.' ></td>';		 //--- Lead 
										echo '<td ><input type="checkbox" id="support'.$j.'" value="'.$check3.'" '.$status3.' '.$sup.' ></td>';		 //--- Support 
										echo '<td ><input type="checkbox" id="task'.$j.'" value="'.$check4.'" '.$status4.' '.$work1.' ></td>';		 //--- Task
										echo '<td ><input type="checkbox" id="hr'.$j.'" value="'.$check5.'" '.$status5.' '.$hr1.' ></td>';		 //--- HR
										echo '<td ><button id="ubtn'.$j.'" onclick=securityUpdate('.$j.',\'ubtn'.$j.'\')  type="button" value="Update" class="btn btn-primary btn-sm">Update</button></td>'; //--- Update button
										echo '</tr>';
										$i++;
									}
								  ?>
                              </tbody>
                            </table>
                          </div>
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
								  </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div id="lead" class="tab-pane fade padd-15">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <form class="form-inline">
                        <div class="form-group">
                            <select class="form-control" name="select" id="selectLeadLevel" style="padding:3px;min-width:250px;">
								<option value="">Lead Manager Security Level</option>
								<option value="1">Lead-Sales</option>
								<option value="2">Lead-Service</option>
								<option value="3">Both</option>
                            </select>
							<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  left: 188px; top: 5px;" id="span_leadlevel"> Required !</span><!---Alredy exists  ! -->
                        </div>
                        <div class="form-group">
                          <button class="btn blue" type="button" id="levetbtn" onClick="validateLevel('selectLeadLevel');" >Update</button>
                        </div>
						<span style="display:none;font-weight:bold;color:white; position:absolute;color: white;position: absolute;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 25px; top: 5px;" id="span_leadcheck"> Please select at least one checkbox !</span><!---Alredy exists  ! -->
                      </form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                            Modules Security
                          </div>
                        </div>
                        <div class="portlet-body">
                          <div class="table-scrollable">
                            <table class="table table-bordered table-hover" id="leveltable">
                              <thead>
                                <tr>
                                  <th><i class="padr10"><input type="checkbox" value="checkall" id="setall"></i>All</th>
                                  <th>UserName</th>
                                  <th>User ID</th>
                                  <th>Level</th>
                                  <th>Lead Manager Security Level</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php
								$qrytrans="select * from user  where (level='user' or level='admin_right') and lead='yes' and company='".$_SESSION['company']."' order by name";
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
									$qrytrans="select * from user  where (level='user' or level='admin_right') and lead='yes' and company='".$_SESSION['company']."' order by name limit $s,15";
									$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
									  
								$i=1;
								$o=0;
								while ($rowtrans = mysql_fetch_array($rstrans))
								{
									if($rowtrans['lead_user_type']=='1')
									{
										$lead_user_type='Lead-Sales';
									}
									else if($rowtrans['lead_user_type']=='2'){
										$lead_user_type='Lead-Service';
									}
									elseif ($rowtrans['lead_user_type']=='3') {
										$lead_user_type='Both';
									}	

									/*************************
									* Begin Lead Level Define
									**************************/

									$qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
									$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
									$rowre = mysql_fetch_assoc($rstransv);
									$level4 = $rowre['name'];
									
									$qrymngr="select * from user where (manager='".$rowre['name']."') and company='".$_SESSION['company']."' order by name";
									$rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
									$n=0;
									while($rowmngr = mysql_fetch_assoc($rsmngr))
									{
										$level3[$n]=$rowmngr['name'];
										$n++;
									}
								 
									if($rowtrans['manager']==$level4)
									{
									  $user_lvl='Level-3';
									}
									elseif(in_array($rowtrans['manager'], $level3))
									{
									  $user_lvl='Level-2';
									}
									else
									{
									  $user_lvl='Level-1';
									}
									/*************************
									* End Lead Level Define
									**************************///	Select 	// UserName //  User ID //	Level //  Lead Manager Security Level
									$j=(($_REQUEST['p']-1)*15)+$i;
									echo '<tr id="row'.$j.'">';   
									echo '<td class="wd50"><input name="leadlevel" class=" leadset"  type="checkbox" value="'.$rowtrans['sno'].'" ></td>';		 //--- serial Number with user sno
									echo '<td id="username'.$j.'"     class="wd200">'.$rowtrans['name'].'</td>';								 //--- username
									echo '<td id="userid'.$j.'"       class="wd200">'.$rowtrans['userid'].'</td>';		 //--- User ID
									echo '<td id="userid'.$j.'"       class="wd200">'.$user_lvl.'</td>';		 //--- Level
									echo '<td id="userid'.$j.'"       class="wd200">'.$lead_user_type.'</td>';		 //--- Lead Manager Security Level
									
									$lead_user_type=''; 
									$i++;
								}
								
								
							?>
                              </tbody>
                            </table>
                          </div>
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
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
				  
				  
<!------------------------------------------- TAB-3 -------------------------------------------------------------->		
					<?php
					
					$qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";	 
					$rs_department=  mysql_query($qry_department,$db);
					$department="";
					while ($row_department = mysql_fetch_array($rs_department)) {
					$department .= "<option value='".$row_department['name']."'>".$row_department['name']."</option>";
					}
					
					?>
                  <div id="support" class="tab-pane fade padd-15">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <form class="form-inline">
                        <div class="form-group">
							<select class="form-control " style="padding:3px;min-width:250px;" name="select" id="supprt_depart">
                              <option value="">Select Department</option>
							  <?php echo $department; ?>
                            </select>
							<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  left: 188px; top: 5px;" id="span_departlevel"> Required !</span><!---Alredy exists  ! -->                            
                        </div>
                        <div class="form-group">
                            <select class="form-control " style="padding:3px;min-width:250px;" name="select"  id="supprt_escLevel">
                              <option value="">Escalation Level</option>
							  <option value="5">Help Desk Co-ordinator</option>
							  <option value="4">Level-4</option>
							  <option value="3">Level-3</option>
							  <option value="2">Level-2</option>
							  <option value="1">Level-1</option>
                            </select> 
							<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  left: 442px; top: 5px;" id="span_esclevel"> Required !</span><!---Alredy exists  ! -->
                        </div>
                        <div class="form-group">
                          <button class="btn blue" type="button" onclick="validateSupportLevel('supprt_depart','supprt_escLevel');">Update</button>
                          <button class="btn blue" type="button">Add New Department</button>
                        </div>
						<span style="display:none;font-weight:bold;color:white; position:absolute;color: white;position: absolute;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 25px; top: 5px;" id="span_countcheck"> Please select at least one checkbox !</span><!---Alredy exists  ! -->
                      </form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                            Modules Security
                          </div>
                        </div>
                        <div class="portlet-body">
                          <div class="table-scrollable">
                            <table class="table table-bordered table-hover" id="tableforsupport">
                              <thead>
                                <tr>
                                  <th><i class="padr10"><input type="checkbox" value="checkall" id="setallforsupport" ></i>All</th>
                                  <th>UserName</th>
                                  <th>User ID</th>
                                  <th>Escalation</th>
                                  <th>Department</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

									$qrytrans="select * from user  where (level='user' or level='admin_right') and support='yes' and company='".$_SESSION['company']."' order by name";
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
										$qrytrans="select * from user  where (level='user' or level='admin_right') and support='yes' and company='".$_SESSION['company']."' order by name limit $s,15";
										$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
										  
									$i=1;
									$o=0;
										  while ($rowtrans = mysql_fetch_array($rstrans))
									{
										
										if($rowtrans['esc_lvl']==5)
										{
										$level='Help Desk Co-ordinator';
										}
										elseif($rowtrans['esc_lvl']==4)
										{
										$level='Level-4';
										}
										elseif($rowtrans['esc_lvl']==3)
										{
										$level='Level-3';
										}
										elseif($rowtrans['esc_lvl']==2)
										{
										$level='Level-2';
										}
										elseif($rowtrans['esc_lvl']==1)
										{
										$level='Level-1';
										}
																		
										$j=(($_REQUEST['p']-1)*15)+$i;
										echo '<tr id="row'.$j.'">';   
										echo '<td class="wd50"><input name="supportlevel" type="checkbox" value="'.$rowtrans['sno'].'" $checked></td>';		 //--- serial Number with user sno
										echo '<td id="username'.$j.'"  class="wd200">'.$rowtrans['name'].'</td>';		 //--- username
										echo '<td id="userid'.$j.'"    class="wd200">'.$rowtrans['userid'].'</td>';		 //--- User ID
										echo '<td id="esclevel'.$j.'"    class="wd200">'.$level.'</td>';		 		//--- Escalation Level
										echo '<td id="department'.$j.'"    class="wd200">'.$rowtrans['department'].'</td>';		   //--- Department
											
										$i++;
									}
									
								?>
                              </tbody>
                            </table>
                          </div>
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
              <div class="row">
                <div class="tab-content">
                </div>
              </div>
              <div class="row">
                <div class="tab-content">
                </div>
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
      
      
<!----------------------- End : Your page Content ----------------------->
<script src="js/user_securityScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
		if($_GET['tab'] == "2"){
		echo "<script>$('a#leadmanagerTab').click();</script>";
		}
		else if($_GET['tab'] == "3"){
		echo "<script>$('a#supportmanagerTab').click();</script>";
		}
		
	}
 ?>
 <script type="text/javascript">
		
 $(document).ready(function(){		
	
//================== user_security page =================
	$('table#securtytable tbody tr').find('td input[type="checkbox"]').bind('click', $.proxy(function(event) {
    var boxid = $(event.currentTarget).attr('id');
		boxid = "input#"+boxid;
		if($(boxid).prop("checked") == true)
		{ 	$(boxid).val("yes");}
		else{ $(boxid).val("");	}
		//alert($(boxid).val());
	}, this));  
//================== Lead Level page =================
	$('#setall').click(function() {
		var checkedStatus = this.checked;
		$('#leveltable tbody tr').find('td input[name="leadlevel"]').each(function() {
			$(this).prop('checked', checkedStatus);
		});
	});
	
	$('#setallforsupport').click(function() {
		var checkedStatus = this.checked;
		$('#tableforsupport tbody tr').find('td input[name="supportlevel"]').each(function() {
			$(this).prop('checked', checkedStatus);
		});
	});
	
	
	
	/*
	$('#levetbtn').click(function() {
		var tableId = "table#tableName tr td ";
            var favorite = [];
            $.each($("input[name='leadlevel']:checked"), function(){            
                favorite.push($(this).val());
            });
            alert("Selected sno are : " + favorite.join(", "));
           //alert("My favourite sports are: ");
	});
	*/
 
});

	

 </script>
 
 
 
 
 
 
 
 
 
 
 
 