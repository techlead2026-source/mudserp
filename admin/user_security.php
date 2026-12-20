<?php
include_once('chklogin.php');
if ($val==1)
    {
		 $user_id = $_SESSION['user_id'];
  
if (!in_array($user_id, array('mmpl', 'demo', 'Akansha Goyal', 'techteam2','K P SINGH'))) {

    if (!empty($_SERVER['HTTP_REFERER'])) {
        header("Location: ".$_SERVER['HTTP_REFERER']);
    } else {
        header("Location: index.php");
    }
    exit();
}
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
		        if (isset($_POST['submit_department']))
         {
         	
	$qry_chk="select name from department where company_id='".$_SESSION['company_id']."' and name='".$_POST['new_department']."'";
	$rs_chk=mysql_query($qry_chk, $db) or die (mysql_error($db));
	$row_chk=mysql_num_rows($rs_chk);
	if($row_chk==0)
	{
	$query_dpt="insert into department (name,company_id) values ('".mysql_real_escape_string($_POST['new_department'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
	$rs_dpt = mysql_query($query_dpt, $db) or die (mysql_error($db)); 
	}
	else{
		echo "
<script>alert('This Department is already added');</script>";
	}
	}
		
 ?>
<!----------------------- Start : Your page Content ----------------------->
<div style="min-height: 903px;" class="content-wrapper">
  <section class="content-bar">
    <ol class="breadcrumb">
      <li>
        <a href="index.php">
          <i class="fa fa-home"></i>Dashboard </a>
      </li>
      <li class="active">User Privilege</li>
    </ol>
  </section>
  <section class="content-header">
    <h1>User Privilege</h1>
    <ul class="nav navbar-nav navbar-right">
      <!--Add Customer Modal box-->
      <li>
        <form class="form-inline" method='post' action='user_security.php?p=1' style="float:right; padding-right:30px;">
          <div class="form-group">
            <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
            <input type="hidden" name="p" value="1">
          </div>
          <div class="form-group">
            <button class="btn blue" type="submit" name="c_search">Search</button>
          </div>
        </form>
      </li>
      <!---/ bulk Modal box-->
    </ul>
  </section>
  <!-- new section starts here-->
  <section class="tab-sec">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
        	<script>
        		function showw(id){
        			if (id == 1) {
        			$("#support_penel").hide();
        			$("#lead").hide();
        					$("#module").show();
        			}else if(id == 2){
        			$("#module").hide();
        			$("#lead").hide();
        			$("#support_penel").show();
        			}else if (id == 3) {
        			$("#module").hide();
        			$("#support_penel").hide();
        				$("#lead").show();
        			}
        			
        		}
        	</script>
         <?php 
				    if($_SESSION['product_type']!='DESK'){
				    	?> <ul class="nav nav-tabs">
            <li class="active">
              <a data-toggle="tab" href="#module" onclick="showw(1)">Modules Access</a>
            </li>
            <li>
              <a data-toggle="tab" href="#support_penel" onclick="showw(2)" id="supportmanagerTab">Service Desk</a>
            </li>
            <li>
              <a data-toggle="tab" id="leadmanagerTab" onclick="showw(3)" href="#lead">Marketing & Sales</a>
            </li>
            <li>
              <a data-toggle="tab" id="leadmanagerTab" href="user_data_encript.php?p=1">Data Encrypt</a>
            </li>
          </ul> <?php
				    }else{
				    	?> <ul class="nav nav-tabs">
            <li>
              <a data-toggle="tab" href="#support" id="supportmanagerTab">Service Desk</a>
            </li>
          </ul> <?php
				    }
				    ?> </div>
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
                    <i class="fa fa-bricks"></i> Modules Access Privilege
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
                          <th>M. & S.</th>
                          <th>A. & F.</th>
                          <th>S. D.</th>
                          <th>I. & S.</th>
                          <th>H. R.</th>
                          <th>Research</th>
                          <th>MIS Reports</th>
                          <th>Task</th>
                          <th>Stage Master</th>
                          <th>Push Alert</th>
                          <th>Update</th>
                        </tr>
                      </thead>
                      <tbody>
                        <input type="hidden" value="
															<?php echo $_GET['p']; ?>" id="pagenation" name="pagenation"> <?php
                            
                               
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
										if($row['task_m']=='yes')
										{ 
											$task_m1 = '';
										}
										else{ 
											$task_m1 = 'disabled';
										}		
										if($row['research']=='yes')
										{ 
											$research1 = '';
										}
										else{ 
											$research1 = 'disabled';
										}		
										if($row['mis_report']=='yes')
										{ 
											$mis_report1 = '';
										}
										else{ 
											$mis_report1 = 'disabled';
										}
										if($row['stage_master_p']=='yes')
										{ 
											$stage_master_p = '';
										}
										else{ 
											$stage_master_p = '';
										}	
										
										if($row['push_alert']=='yes')
										{ 
											$push_alert_p = '';
										}
										else{ 
											$push_alert_p = '';
										}	

										
									}
									if (isset($_POST['c_search'])) {
 
                                                                                $agg="where (display_username like '%".$_POST['keyword']."%' or name like '%".$_POST['keyword']."%' or userid like '%".$_POST['keyword']."%') and company='".$_SESSION['company'];
                                                                           } 
                                                                           else{
                                                                              $agg = "where company='".$_SESSION['company'];
                                                                           }
                                                                        $qrytrans = "select * from user ".$agg."' and (level='user' or level='admin_right') ORDER BY name ASC";
//									$qrytrans="select * from user  where (level='user' or level='admin_right') and company='".$_SESSION['company']."'";
									$result1=  mysql_query($qrytrans);   
										 
									$a = mysql_num_rows($result1);
									$max= ceil($a/15);
									if (isset($_GET['p']))
									   { 
										if ($_GET['p']
															<1)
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
                                                                        $qrytrans = "select * from user ".$agg."' and ((level='user' or level='admin_right')) order by name ASC limit $s,15";  
//									    $qrytrans="select * from user  where (level='user' or level='admin_right') and company='".$_SESSION['company']."' order by sno limit $s,15";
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
										if($rowtrans['task_m']=='yes'){	$status6='checked';	$check6='yes';}else{	$status6=''; $check6='';}
										if($rowtrans['research']=='yes'){	$status7='checked';	$check7='yes';}else{	$status7=''; $check7='';}
										if($rowtrans['mis_report']=='yes'){	$status10='checked';	$check10='yes';}else{	$status10=''; $check7='';}
										
										
										if($rowtrans['stage_master_p']=='yes'){	$status8='checked';	$check8='yes';}else{	$status8=''; $check8='';}
										
										if($rowtrans['push_alert']=='yes'){	$status9='checked';	$check9='yes';}else{	$status9=''; $check9='';}
										
										//Sr No 	//Username 	///User ID 	//Account 	//Lead 	//Support 	//Task  //HR  //Update
										
										$j=(($_REQUEST['p']-1)*15)+$i;
										echo '<tr id="row'.$j.'">';   
										echo '
																	<td>'.$j.'
																		<span id="usersno'.$j.'" style="height:0;width:0;display:none;">'.$rowtrans['sno'].' </span>
																	</td>';		 //--- serial Number with user sno
										echo '
																	<td id="username'.$j.'" class="wd200">'.$rowtrans['name'].'('.$rowtrans['display_username'].')</td>';		 //--- username
										echo '
																	<td id="userid'.$j.'" class="wd200">'.$rowtrans['userid'].'</td>';		 //--- User ID
										echo '
																	<td >
																		<input type="checkbox" id="lead'.$j.'" value="'.$check2.'" '.$status2.' '.$lead1.' >
																		</td>';		 //--- Lead 
										echo '
																		<td >
																			<input type="checkbox" id="account'.$j.'" value="'.$check1.'" '.$status1.' '.$acc.' >
																			</td>';		 //--- Account 
										echo '
																			<td >
																				<input type="checkbox" id="support'.$j.'" value="'.$check3.'" '.$status3.' '.$sup.' >
																				</td>';		 //--- Support 
										echo '
																				<td >
																					<input type="checkbox" id="task'.$j.'" value="'.$check4.'" '.$status4.' '.$work1.' >
																					</td>';		 //--- Task
												 //--- Task
										echo '
																					<td >
																						<input type="checkbox" id="hr'.$j.'" value="'.$check5.'" '.$status5.' '.$hr1.' >
																						</td>';
										echo '
																						<td >
																							<input type="checkbox" id="research'.$j.'" value="'.$check7.'" '.$status7.' '.$research1.' >
																							</td>';
																							
										echo '
																						<td >
																							<input type="checkbox" id="mis_report'.$j.'" value="'.$check10.'" '.$status10.' '.$mis_report1.' >
																							</td>';
																							
																							
                                       echo '
																							<td >
																								<input type="checkbox" id="task_m'.$j.'" value="'.$check6.'" '.$status6.' '.$task_m1.' >
																								</td>';//--- HR
                                       echo '
																								<td >
																									<input type="checkbox" id="stage_master_p'.$j.'" value="'.$check8.'" '.$status8.' '.$stage_master_p.' >
																									</td>';
																									
																									
																									 echo '
																								<td >
																									<input type="checkbox" id="push_alert_p'.$j.'" value="'.$check9.'" '.$status9.' '.$push_alert_p.' >
																									</td>';
																									
                                                                                
										echo '
																									<td >
																										<button id="ubtn'.$j.'" onclick=securityUp2('.$j.',\'ubtn'.$j.'\')  type="button" value="Update" class="btn btn-primary btn-sm">Update</button>
																									</td>'; //--- Update button
										echo '
																								</tr>';
										$i++;
									}
								  ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="row">
                    <div class="col-md-5 col-sm-12">
                      <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info"> <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?> </div>
                    </div>
                    <div class="col-md-7 col-sm-12">
                      <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                        <ul style="visibility: visible;" class="pagination"> <?php
									$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
									$pag='p='.$_REQUEST['p'];
									$lop=$_REQUEST['p']-1;
									$pop=$_REQUEST['p']+1;
									$amla='p='.$lop;
									$amlp='p='.$pop;
									$frt ='p=1';
									$lst='p='.$max;

									echo "
																									<li class='prev'>
																										<a href='".str_replace($pag, $frt, $change)."' title='First'>
																											<i class='fa fa-angle-double-left'></i>
																										</a></li>";
									if ($_REQUEST['p']>1)
									{ 

									echo"
																										<li class='prev'>
																											<a href='".str_replace($pag, $amla, $change)."' title='Prev'>
																												<i class='fa fa-angle-left'></i>
																											</a>
																										</li>"; 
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
										 echo"
																										<li class=$active>
																											<a href='".str_replace($pag, $aml, $change)."'>";
										  echo $i;
										  
										  echo "</a>
																										</li>";
										}
										}

									if ($_REQUEST['p']<$max)
									{ 
										echo "
																										<li class='next'>
																											<a href='".str_replace($pag, $amlp, $change)."' title='Next'>
																												<i class='fa fa-angle-right'></i>
																											</a>
																										</li>"; 
									}

									 echo "
																										<li class='next'>
																											<a href='".str_replace($pag, $lst, $change)."' title='Last'>
																												<i class='fa fa-angle-double-right'></i>
																											</a>
																										</li>"; 

									?> </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Important Note about page -->
              <div class="row">
                <div class="col-md-12">
                  <div class="box box-default no-border-radius">
                    <div style="cursor: move;" class="box-header ui-sortable-handle">
                      <h3 class="box-title">User Guidelines:</h3>
                    </div>
                    <div class="box-body"> 1. M. & S. - Marketing & Sales <br>2. A. & F. - Accounting & Finance <br>3. S. D. - Support Desk <br>4. I. & S. - Inventory & SCM <br>5. H. R. - Human Resource </div>
                  </div>
                </div>
              </div>
              <!-- /Important Note about page -->
            </div>
          </div>
          <div id="lead" class="tab-pane  padd-15">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <form class="form-inline">
                <div class="form-group">
                  <select class="form-control" name="select" id="selectLeadLevel" style="padding:3px;min-width:250px;">
                    <option value="">Lead Manager Security Level</option>
                    <option value="1">Lead-Sales</option>
                    <option value="2">Lead-Service</option>
                    <option value="3">Both</option>
                  </select>
                  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  left: 188px; top: 5px;" id="span_leadlevel"> Required !</span>
                  <!---Alredy exists  ! -->
                </div>
                <div class="form-group">
                  <button class="btn blue" type="button" id="levetbtn" onClick="validateLevel('selectLeadLevel');">Update</button>
                </div>
                <span style="display:none;font-weight:bold;color:white; position:absolute;color: white;position: absolute;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 25px; top: 5px;" id="span_leadcheck"> Please select at least one checkbox !</span>
                <!---Alredy exists  ! -->
              </form>
            </div>
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                  <div class="caption pull-left">
                    <i class="fa fa-bricks"></i> Marketing & Sales User Privilege
                  </div>
                </div>
                <div class="portlet-body">
                  <div class="table-scrollable">
                    <table class="table table-bordered table-hover" id="leveltable">
                      <thead>
                        <tr>
                          <th>
                            <i class="padr10">
                              <input type="checkbox" value="checkall" id="setall">
                            </i>All
                          </th>
                          <th>UserName</th>
                          <th>User ID</th>
                          <th>Level</th>
                          <th>Lead Manager Security Level</th>
                        </tr>
                      </thead>
                      <tbody> <?php
                             $qrytrans = "select * from user ".$agg."' and (level='user' or level='admin_right')  and lead='yes'";
//                            $qrytrans="select * from user  where (level='user' or level='admin_right') and lead='yes' and company='".$_SESSION['company']."' order by name";
								$result1=  mysql_query($qrytrans);     
								
								$a = mysql_num_rows($result1);
								$max= ceil($a/15);
								if (isset($_GET['p']))
								   { 
									if ($_GET['p']
																														<1)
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
                                                                $qrytrans = "select * from user ".$agg."' and (level='user' or level='admin_right')  and lead='yes' order by name limit $s,15";
//									$qrytrans="select * from user  where (level='user' or level='admin_right') and lead='yes' and company='".$_SESSION['company']."' order by name limit $s,15";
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
									echo '
																															<tr id="row'.$j.'">';   
									echo '
																																<td class="wd50">
																																	<input name="leadlevel" class=" leadset"  type="checkbox" value="'.$rowtrans['sno'].'" >
																																	</td>';		 //--- serial Number with user sno
									echo '
																																	<td id="username'.$j.'"     class="wd200">'.$rowtrans['name'].'</td>';								 //--- username
									echo '
																																	<td id="userid'.$j.'"       class="wd200">'.$rowtrans['userid'].'</td>';		 //--- User ID
									echo '
																																	<td id="userid'.$j.'"       class="wd200">'.$user_lvl.'</td>';		 //--- Level
									echo '
																																	<td id="userid'.$j.'"       class="wd200">'.$lead_user_type.'</td>';		 //--- Lead Manager Security Level
									
									$lead_user_type=''; 
									$i++;
								}
								
								
							?> </tbody>
                    </table>
                  </div>
                  <div class="row">
                    <div class="col-md-5 col-sm-12">
                      <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info"> <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?> </div>
                    </div>
                    <div class="col-md-7 col-sm-12">
                      <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                        <ul style="visibility: visible;" class="pagination"> <?php
									$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
									$pag='p='.$_REQUEST['p'];
									$lop=$_REQUEST['p']-1;
									$pop=$_REQUEST['p']+1;
									$amla='p='.$lop;
									$amlp='p='.$pop;
									$frt ='p=1';
									$lst='p='.$max;

									echo "
																																		<li class='prev'>
																																			<a href='".str_replace($pag, $frt, $change)."' title='First'>
																																				<i class='fa fa-angle-double-left'></i>
																																			</a></li>";
									if ($_REQUEST['p']>1)
									{ 

									echo"
																																			<li class='prev'>
																																				<a href='".str_replace($pag, $amla, $change)."' title='Prev'>
																																					<i class='fa fa-angle-left'></i>
																																				</a>
																																			</li>"; 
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
										 echo"
																																			<li class=$active>
																																				<a href='".str_replace($pag, $aml, $change)."'>";
										  echo $i;
										  
										  echo "</a>
																																			</li>";
										}
									}

									if ($_REQUEST['p']<$max)
									{ 
										echo "
																																			<li class='next'>
																																				<a href='".str_replace($pag, $amlp, $change)."' title='Next'>
																																					<i class='fa fa-angle-right'></i>
																																				</a>
																																			</li>"; 
									}

									 echo "
																																			<li class='next'>
																																				<a href='".str_replace($pag, $lst, $change)."' title='Last'>
																																					<i class='fa fa-angle-double-right'></i>
																																				</a>
																																			</li>"; 

									?> </ul>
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
					$department .= "
																											<option value='".$row_department['name']."'>".$row_department['name']."</option>";
					}
					
					?> 

			<div id="support_penel" class="tab-pane padd-15">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <form class="form-inline">
                <div class="form-group">
                  <select class="form-control " style="padding:3px;min-width:250px;" name="select" id="supprt_depart">
                    <!--<option value="">Select Department</option>--> <?php echo department_list($db,$_SESSION['company_id']); ?>
                  </select>
                  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  left: 188px; top: 5px;" id="span_departlevel"> Required !</span>
                  <!---Alredy exists  ! -->
                </div>
                <div class="form-group">
                  <select class="form-control " style="padding:3px;min-width:250px;" name="select" id="supprt_escLevel">
                    <option value="">Escalation Level</option>
                    <option value="5">Help Desk Co-ordinator</option>
                    <option value="4">Level-4</option>
                    <option value="3">Level-3</option>
                    <option value="2">Level-2</option>
                    <option value="1">Level-1</option>
                  </select>
                  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  left: 442px; top: 5px;" id="span_esclevel"> Required !</span>
                  <!---Alredy exists  ! -->
                </div>
                <div class="form-group">
                  <button class="btn blue" type="button" onclick="validateSupportLevel('supprt_depart','supprt_escLevel');">Update</button>
                  <!--<button class="btn blue" type="button">Add New Department</button>-->
                  <!--<a href="" class="btn blue" data-toggle="modal" data-target="#myModal">Add New Department</a>-->
                </div>
                <span style="display:none;font-weight:bold;color:white; position:absolute;color: white;position: absolute;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 25px; top: 5px;" id="span_countcheck"> Please select at least one checkbox !</span>
                <!---Alredy exists  ! -->
              </form>
            </div>
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                  <div class="caption pull-left">
                    <i class="fa fa-bricks"></i> Service Desk User Privilege
                  </div>
                </div>
                <div class="portlet-body">
                  <div class="table-scrollable">
                    <table class="table table-bordered table-hover" id="tableforsupport">
                      <thead>
                        <tr>
                          <th>
                            <i class="padr10">
                              <input type="checkbox" value="checkall" id="setallforsupport">
                            </i>All
                          </th>
                          <th>UserName</th>
                          <th>User ID</th>
                          <th>Escalation</th>
                          <th>Department</th>
                        </tr>
                      </thead>
                      <tbody> <?php
 $qrytrans = "select * from user ".$agg."' and (level='user' or level='admin_right')  and support='yes' order by name";
//									$qrytrans="select * from user  where (level='user' or level='admin_right') and support='yes' and company='".$_SESSION['company']."' order by name";
									$result1=  mysql_query($qrytrans);
									$a = mysql_num_rows($result1);
									$max= ceil($a/15);
									if (isset($_GET['p']))
									   { 
										if ($_GET['p']
																																			<1)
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
                                                                         $qrytrans = "select * from user ".$agg."' and (level='user' or level='admin_right')  and support='yes' order by name limit $s,15";
//										$qrytrans="select * from user  where (level='user' or level='admin_right') and support='yes' and company='".$_SESSION['company']."' order by name limit $s,15";
										$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
										  
									$i=1;
									$o=0;
                                                                        $level='';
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
                                                                                else{
                                                                                  $level='Level Not Set';  
                                                                                }
																		
										$j=(($_REQUEST['p']-1)*15)+$i;
										echo '
																																				<tr id="row'.$j.'">';   
										echo '
																																					<td class="wd50">
																																						<input name="supportlevel" type="checkbox" value="'.$rowtrans['sno'].'" $checked>
																																						</td>';		 //--- serial Number with user sno
										echo '
																																						<td id="username'.$j.'"  class="wd200">'.$rowtrans['name'].'</td>';		 //--- username
										echo '
																																						<td id="userid'.$j.'"    class="wd200">'.$rowtrans['userid'].'</td>';		 //--- User ID
										echo '
																																						<td id="esclevel'.$j.'"    class="wd200">'.$level.'</td>';		 		//--- Escalation Level
										echo '
																																						<td id="department'.$j.'"    class="wd200">'.$rowtrans['department'].'</td>';		   //--- Department
											
										$i++;
									}
									
								?> </tbody>
                    </table>
                  </div>
                  <div class="row">
                    <div class="col-md-5 col-sm-12">
                      <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info"> <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?> </div>
                    </div>
                    <div class="col-md-7 col-sm-12">
                      <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                        <ul style="visibility: visible;" class="pagination"> <?php
									$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
									$pag='p='.$_REQUEST['p'];
									$lop=$_REQUEST['p']-1;
									$pop=$_REQUEST['p']+1;
									$amla='p='.$lop;
									$amlp='p='.$pop;
									$frt ='p=1';
									$lst='p='.$max;

									echo "
																																							<li class='prev'>
																																								<a href='".str_replace($pag, $frt, $change)."' title='First'>
																																									<i class='fa fa-angle-double-left'></i>
																																								</a></li>";
									if ($_REQUEST['p']>1)
									{ 

									echo"
																																								<li class='prev'>
																																									<a href='".str_replace($pag, $amla, $change)."' title='Prev'>
																																										<i class='fa fa-angle-left'></i>
																																									</a>
																																								</li>"; 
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
										 echo"
																																								<li class=$active>
																																									<a href='".str_replace($pag, $aml, $change)."'>";
										  echo $i;
										  
										  echo "</a>
																																								</li>";
										}
									}

									if ($_REQUEST['p']<$max)
									{ 
										echo "
																																								<li class='next'>
																																									<a href='".str_replace($pag, $amlp, $change)."' title='Next'>
																																										<i class='fa fa-angle-right'></i>
																																									</a>
																																								</li>"; 
									}

									 echo "
																																								<li class='next'>
																																									<a href='".str_replace($pag, $lst, $change)."' title='Last'>
																																										<i class='fa fa-angle-double-right'></i>
																																									</a>
																																								</li>"; 

									?> </ul>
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
        <div class="tab-content"></div>
      </div>
      <div class="row">
        <div class="tab-content"></div>
      </div>
    </div>
  </section>
  <!--ends section here---->
</div>
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
          <span class="sr-only">Close</span>
        </button>
        <h4 class="modal-title" id="myModalLabel">Add New Department</h4>
      </div>
      <div class="modal-body">
        <!-- form code starts -->
        <div class="panel-body">
          <form role="form" method="post" action="user_security.php?p=1">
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
                  <input type="submit" name="submit_department" value="Submit" class="btn btn-primary btn-block">
                </div>
              </div>
          </form>
        </div>
        <!--form code ends-->
      </div>
      <div class="modal-footer"></div>
    </div>
  </div>
</div>
</div>
<script>
  function securityUp2(rowid, btnName) { //-------------- for cancel Button
    console.log("okkk");
    colid = rowid;
    rowid = "row" + rowid; //----- proper row id
    row = $("#" + rowid);
    //alert("row No "+colid+" is to deleted ");
    //cancelBtn = "#cancel"+ colid ;  //----- cancel button name
    deleteBtn = "#delbtn" + colid; //----- delete button name
    proper_colname1 = "#usersno" + colid; //----- user sno  --
    proper_colname2 = "td#userid" + colid; //----- user userid --
    proper_colname3 = "#" + "account" + colid; //----- Account Security status --
    proper_colname4 = "#" + "lead" + colid; //----- Lead Security status --
    proper_colname5 = "#" + "support" + colid; //----- Support Security status --
    proper_colname6 = "#" + "task" + colid; //----- Task Security status --
    proper_colname7 = "#" + "hr" + colid; //----- HR Security status --
    proper_colname8 = "#" + "task_m" + colid; //----- HR Security status --
    proper_colname9 = "#" + "research" + colid; //----- HR Security status --
    proper_colname12 = "#" + "mis_report" + colid; //----- HR Security status --
    proper_colname10 = "#" + "stage_master_p" + colid; //----- HR Security status --
    proper_colname11 = "#" + "push_alert_p" + colid; //----- HR Security status --
    //alert(" You Choosed to delete : " + yesnoRes);
    //**************** saving Data in to variables *****************
    usersno = $(proper_colname1).html(); //---- user usersno not to be edited
    userid = row.children(proper_colname2).text(); //---- user userid not to be edited  
    account = $(proper_colname3).is(":checked"); //---- user rights** not to be edited  **
    if (account == true) {
      account = 'yes';
    } else {
      account = 'no';
    }
    lead = $(proper_colname4).is(":checked"); //---- user manager** not to be edited  **
    if (lead == true) {
      lead = 'yes';
    } else {
      lead = 'no';
    }
    support = $(proper_colname5).is(":checked"); //---- user password** not to be edited **
    if (support == true) {
      support = 'yes';
    } else {
      support = 'no';
    }
    task = $(proper_colname6).is(":checked"); //---- user mobile** not to be edited  **
    if (task == true) {
      task = 'yes';
    } else {
      task = 'no';
    }
    hr = $(proper_colname7).is(":checked"); //---- user email** not to be edited  **
    if (hr == true) {
      hr = 'yes';
    } else {
      hr = 'no';
    }
    task_m = $(proper_colname8).is(":checked"); //---- user email** not to be edited  **
    if (task_m == true) {
      task_m = 'yes';
    } else {
      task_m = 'no';
    }
    research = $(proper_colname9).is(":checked"); //---- user email** not to be edited  **
    if (research == true) {
      research = 'yes';
    } else {
      research = 'no';
    }
	
    mis_report = $(proper_colname12).is(":checked"); //---- user email** not to be edited  **
    if (mis_report == true) {
      mis_report = 'yes';
    } else {
      mis_report = 'no';
    }

     stage_master_p = $(proper_colname10).is(":checked"); //---- user email** not to be edited  **
    if (stage_master_p == true) {
      stage_master_p = 'yes';
    } else {
      stage_master_p = 'no';
    }
	
	     push_alert_p = $(proper_colname11).is(":checked"); //---- user email** not to be edited  **
    if (push_alert_p == true) {
      push_alert_p = 'yes';
    } else {
      push_alert_p = 'No';
    }
	
	
    console.log(account, "okk");
    var pagenation = $("#pagenation").val();
    console.log(pagenation)
    //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
    //usersno // userid // account // lead // support // task // hr
    $.ajax({
      type: "POST",
      url: url,
      async: false,
      data: {
        datafor: 'user_security',
        usersno: usersno,
        userid: userid,
        account: account,
        lead: lead,
        support: support,
        task: task,
        hr: hr,
        task_m: task_m,
        research: research,
        stage_master_p: stage_master_p,
        push_alert_p: push_alert_p,
        mis_report: mis_report
      },
      dataType: "json",
      success: function(usdata) {
        //alert(mdata.length);
        // form userid validation---------------------
        if (usdata[0] == 1) {
          alert("Please try later .");
        }
        //---- FORM SUBMISSION----------------					
        if (usdata[0] == 2) {
          alert("User (" + userid + ") security access updated.");
          window.location = "user_security.php?p=" + pagenation;
        }
      }
    });
    //----------------End -------------------------------
  }
</script>
<!-- Modal Ends -->
<!----------------------- End : Your page Content ----------------------->
<script src="js/user_securityScript.js"></script>
<!------------Customers Page Script ------------> <?php 
		// include_once("footer.php");
		if($_GET['tab'] == "2"){
		echo "<script>$('a#leadmanagerTab').click();</script>";
		}
		else if($_GET['tab'] == "3"){
		echo "<script>$('a#supportmanagerTab').click();</script>";
		}
		
	}
 ?> <script type="text/javascript">
  $(document).ready(function() {
    //================== user_security page =================
    $('table#securtytable tbody tr').find('td input[type="checkbox"]').bind('click', $.proxy(function(event) {
      var boxid = $(event.currentTarget).attr('id');
      boxid = "input#" + boxid;
      if ($(boxid).prop("checked") == true) {
        $(boxid).val("yes");
      } else {
        $(boxid).val("");
      }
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