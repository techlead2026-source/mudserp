<?php
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		$qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$cat='<option value="" > Select any category</option>';
		while($rowcat = mysql_fetch_assoc($rscat))
		{
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
		}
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
 <script type="text/javascript">
function selectManager(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("manager").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","select_manager.php?q="+str,true);
        xmlhttp.send();
    }
	
}
</script>
   <!-- Content Wrapper. Contains page content -->
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">User Management</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>User Management</h1>
        </section>
        <!-- new section starts here-->
          <section class="user-tab">
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#list">List User</a></li>
                    <li><a data-toggle="tab" href="#adduser">Add User</a></li>
                  </ul>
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
                            <i class="fa fa-cogs"></i>List User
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
                                  <th>Employee/Username</th>
                                  <th>Rights</th>
                                  <th>Reporting Managers</th>
                                  <th>User ID</th>
                                  <th>Password</th>
                                  <th>Contact No</th>
                                  <th>Email</th>
                                  <th>Department</th>
                                  <th>Status</th>
                                  <th>Delete</th>
                                </tr>
                              </thead>
                              <tbody class="bg-same">
								  <?php
					
									$qrytrans="select * from user where (level='user' or level='admin_right') and company='".$_SESSION['company']."'";
									$result1=  mysql_query($qrytrans);   
									$total_cus=  mysql_num_rows($result1); // $result1->num_rows;mysql_num_rows
										 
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
									$qrytrans="select * from user where (level='user' or level='admin_right') and company='".$_SESSION['company']."' order by sno limit $s,15";
									$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
										 
									$i=1; /// intializing for row generation
									$o=0;
										  while ($rowtrans = mysql_fetch_array($rstrans))
									{
										if($rowtrans['level']=='user')    //---if right is user => showing "User"
										{
											$rights='User';
										}
										elseif ($rowtrans['level']=='admin_right')  //---if right is admin_right => showing "Admin"
										{
											$rights='Admin';
										}
										
										$j=(($_REQUEST['p']-1)*15)+$i;
										echo '<tr id="row'.$j.'">';   //---Row Started for 1. // S No. // username // right** //  reporting manger** // userid // password** // contact** // email** // depart // status // delete 
										echo '<td>'.$j.'<span id="usersno'.$j.'" style="height:0;width:0;display:none;">'.$rowtrans['sno'].' </span></td>';		 //--- serial Number with user sno
										echo '<td id="username'.$j.'" class="wd200">'.$rowtrans['name'].'</td>';		 //--- username
										echo '<td ><input class="wd150" type="text" readonly="readonly" id="rights'.$j.'" value ="'.$rights.'"></td>';		 //--- rights
										echo '<td ><input class="wd150" type="text" readonly="readonly" id="manager'.$j.'" value ="'.$rowtrans['manager'].'"></td>';		 //--- reporting managers
										echo '<td id="userid'.$j.'">'.$rowtrans['userid'].'</td>'; 		 //--- userid
										echo '<td ><input class="wd150" type="text" readonly="readonly" id="password'.$j.'" value ="'.$rowtrans['password'].'"></td>';  //--- password
										echo '<td ><input class="wd150" type="text" readonly="readonly" id="mobile'.$j.'" value ="'.$rowtrans['mobile'].'"></td>';  //--- mobile no
										echo '<td ><input class="wd150" type="text" readonly="readonly" id="email'.$j.'" value ="'.$rowtrans['email'].'"></td>';  //--- email
										echo '<td id="department'.$j.'">'.$rowtrans['department'].'</td>';  //--- department
										echo '<td ><button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i></button></td>'; //--- edit button
										echo '<td><button id="delbtn'.$j.'" onclick=delbtn('.$j.',\'delbtn'.$j.'\')  type="button" class="btn btn-primary btn-sm"><i class="fa fa-trash"></i></button>
												  <button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-primary btn-sm"><i class="fa fa-close"></i></button>
											  </td>';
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
									$change = "https://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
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
                  <!--/ list ends here-->
                  <!--add user starts here-->
                  <div id="adduser" class="tab-pane fade">
                    <!--add user contact form starts here-->
                    
		<!--  **************************************** ADD USER FORM***************************************************************** -->

                      <div class="col-md-12">
                        <div class="portlet box yellow">
                          <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-user"></i> Add New User/Employee 
                            </div>
                          </div>
                          <div class="portlet-body form">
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
	 
			$qrytransv1="select * from user where (level='user' or level='admin_right') and company='".$_SESSION['company']."'";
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
                                    <label class="control-label">User/Employee Name</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                      <input class="form-control" id="username" placeholder="Enter your employee name" type="text">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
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
                                      <input class="form-control" id="contact" placeholder="Enter your contact no" type="tel">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">User ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                      <input class="form-control" id="userid" placeholder="Enter your user id" type="text">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_userid"></span><!---Alredy exists  ! -->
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
                                      <input class="form-control" id="useremail" placeholder="Enter your email address" type="email">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_email"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Reporting Level</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-edit"></i>
                                      </span>
                                      <select class="form-control" id="manager_level" onchange="selectManager(this.value);" >
                                        <option value="">Select Reporting level</option>
                                        <option value="4">Level-4</option>
										<option value="3">Level-3</option>
										<option value="2">Level-2</option>
                                      </select>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_level"></span><!---Alredy exists  ! -->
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
                                      <select class="form-control" id="manager">
                                        <option value="">Select Reporting Manager</option>
                                        
                                      </select>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_manager"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Password</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                       <input class="form-control" placeholder="Enter your password" id="newpsw" type="password" >
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_newpsw"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="form-actions left">
                              
                              <button class="btn blue" type="button" onclick="formValidJson();">Add User</button>
							  <button class="btn default" type="button">Reset</button>
                            </div>
                          </form>
	<?php
			}
			?>
                          </div>
                        </div>
                      </div>




                          
                    <!--add user contact form starts here-->
                  </div>
                </div>
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
      
<!----------------------- End : Your page Content ----------------------->
<script src="js/usersScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}
 ?>
 <script type="text/javascript">
 

 $(document).ready(function(){		
	
	
 
  
});


 </script>