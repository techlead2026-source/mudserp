<?php
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Distributor Management Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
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
            <li><a href="index.php?p=1"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Distributor Management</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Distributor Management</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li>
                <form class="form-inline" method='post' action='distributors.php?p=1' style="float:right; padding-right:30px;">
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
          <section class="user-tab">
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#list">List Distributor</a></li>
                    <li><a data-toggle="tab" href="#adduser">Add Distributor</a></li>
<!--                    <li>
                        <form class="form-inline" method='post' action='distributors.php?p=1' style="float:right; padding-right:30px;">
                         <div class="form-group">
                           <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                           <input type="hidden" name="p" value="1">
                       </div>
                       <div class="form-group">
                           <button class="btn blue" type="submit" name="c_search">Search</button>
                       </div>
                                           </form>
                   </li>-->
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
                            <i class="fa fa-cogs"></i>List Distributor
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
                                  <th>Enterprise</th>
                                  <th>Contact Person</th>
                                  <th>Login ID</th>
                                  <th>Password</th>
                                  <th>Contact No</th>
                                  <th>Email</th>
                                  <th>Status</th>
                                  <th>Action</th>
                                  <!--<th>Delete</th>-->
                                </tr>
                              </thead>
                              <tbody class="bg-same">
								  <?php
					
		if (isset($_POST['c_search'])) {
 
                     $agg="where (a.name like '%".$_POST['keyword']."%' or a.email like '%". $_POST['keyword']."%' or a.userid like '%".$_POST['keyword']."%' or a.mobile like '%".$_POST['keyword']."%') and a.company='".$_SESSION['company'];
                } 
                else{
                   $agg = "where a.company='".$_SESSION['company'];
                }
		    $qrytrans = "select a.* from user a ".$agg."' and (a.level='distributor')";  
//                  $qrytrans="select * from user where (level='distributor') and company='".$_SESSION['company']."'";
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
                  $qrytrans = "select a.*, b.enterprise_name from user a, distributors b ".$agg."' AND a.sno = b.id  and (a.level='distributor') order by b.enterprise_name ASC limit $s,15";  
//                $qrytrans = "select * from user where (level='distributor') ".$agg."' order by sno limit $s,15";
//								$qrytrans="select * from user where (level='distributor') and company='".$_SESSION['company']."' order by sno limit $s,15";
									$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
										 
									$i=1; /// intializing for row generation
									$o=0;
									while ($rowtrans = mysql_fetch_array($rstrans)){
									
									// query to select distributor enterprise name start
                  /* ###$ent_name="";
									$query_enterprise = "SELECT * From  distributors  WHERE id='".$rowtrans['sno']."'";
//                echo "<pre>";
                  $rstrans22 = mysql_query($query_enterprise, $db) or die (mysql_error($db)) ;
//                             
                  while ($rowtrans2 = mysql_fetch_array($rstrans22)){
                      $ent_name = $rowtrans2['enterprise_name']; 
                  } 
                  ####*/
                                                                        
									// query to select distributor enterprise name end
//                                                                        print_r($row_enterprise);
									
										$j=(($_REQUEST['p']-1)*15)+$i;
										echo '<tr id="row'.$j.'">';   //---Row Started for 1. // S No. // username // right** //  reporting manger** // userid // password** // contact** // email** // depart // status // delete 
										echo '<td>'.$j.'<span id="usersno'.$j.'" style="height:0;width:0;display:none;">'.$rowtrans['sno'].' </span></td>';		 //--- serial Number with user sno
										echo '<td ><input class="wd150" type="text" readonly="readonly"  value ="'.$rowtrans['enterprise_name'].'"></td>';		 //--- reporting managers
										echo '<td id="username'.$j.'" class="wd200">'.$rowtrans['name'].'</td>';		 //--- username
										echo '<td id="userid'.$j.'">'.$rowtrans['userid'].'</td>'; 		 //--- userid
										echo '<td id="password'.$j.'">'.$rowtrans['password'].'</td>'; 		 //--- userid
										echo '<td ><input class="" type="text" readonly="readonly" id="mobile'.$j.'" value ="'.$rowtrans['mobile'].'"></td>';  //--- mobile no
										echo '<td ><input class="" type="text" readonly="readonly" id="email'.$j.'" value ="'.$rowtrans['email'].'"></td>';  //--- email
										echo '<td id="userstatus'.$j.'">'.$rowtrans['user_status'].'</td>'; 
										echo "<td ><a class='btn btn-default btn-xs' href='edit_distributor.php?id=".$rowtrans['sno']."&p=".$p."' title='Edit'><i class='fa fa-pencil'></i></a></td>"; //--- edit button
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
                  <!--/ list ends here-->
                  <!--add user starts here-->
                  <div id="adduser" class="tab-pane fade">
                    <!--add user contact form starts here-->
                    
		<!--  **************************************** ADD USER FORM***************************************************************** -->

                      <div class="col-md-12">
                        <div class="portlet box yellow">
                          <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-user"></i> Add New Distributor
                            </div>
                          </div>
                          <div class="portlet-body form">
			<?php 				  
			visited($_SERVER['REMOTE_ADDR'], 'Visited: Distributor Management/Add Distributor Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 		 
			$qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
			$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
			$rowre = mysql_fetch_assoc($rstransv);
			//echo $rowre['user_no'];
		  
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
						
			$qrymngr="select * from user where level='user' and company='".$_SESSION['company']."' order by name";
			$rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
			$sales_manager='';
			while($rowmngr = mysql_fetch_assoc($rsmngr))
			  {
				$sales_manager.='<option value="'.$rowmngr['sno'].'">'.$rowmngr['name'].'</option>';
			  }
	         ?>
		<!------------------------------------New Code------------------------------------------------>
                <?php
                if (isset($_POST['newuser']))
         {
	$qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
        $rowre = mysql_fetch_assoc($rstransv);
        //echo $rowre['user_no'];
        $phonenumber='';
        //-------------- FINDING USERID DUPLICACY -----------------------------
       $queryck="select * from user where userid= '".$_POST['userid']."'";
        $rsck = mysql_query($queryck, $db) or die (mysql_error($db));
        $num=  mysql_num_rows($rsck);
	if($num==0)
	{
             $phonenumber = $_POST['contact'];
            $s_date = date('Y-m-d');
//            $e_date = date('Y-m-d', strtotime('+1 year', strtotime($s_date)));	 
            $e_date = $_POST['expired_date'];	
             $qrytrans="select * from user_license_info where lic_key='".$_POST['lic_key']."' and expired_date='".$e_date."' and status='Unused' and company='".$_SESSION['company']."'";
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            $num=  mysql_num_rows($rstrans);
            if ($num==1)
            {
              $query1="insert into user (name,userid,lic_key,department, password,level,company,company_id,mobile,email,manager,account,lead,support,work,hr,s_date,e_date,acc_exp) 
               values ('".mysql_real_escape_string($_POST['username'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['lic_key'])."','".mysql_real_escape_string($_POST['department'])."','".mysql_real_escape_string($_POST['newpsw'])."','distributor' ,'".mysql_real_escape_string($_SESSION['company'])."','".$rowre['company_id']."','".$_POST['contact']."','".$_POST['useremail']."','".$_POST['manager']."','".$rowre['account']."','".$rowre['lead']."','".$rowre['support']."','".$rowre['work']."','".$rowre['hr']."','".$s_date."','".$e_date."','".$e_date."')";
               $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
               
                 $qry1 = "update user_license_info set status='Used'  where company='".$_SESSION['company']."' and lic_key='".$_POST['lic_key']."'";
                $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
			
               
//               if($phonenumber!='')
//                    {
//                        $qryuser="select * from user where level='admin' and company='".$_SESSION['company']."'";
//                        $rsuser = mysql_query($qryuser, $db) or die (mysql_error($db));
//                        $rowuser = mysql_fetch_assoc($rsuser);
//                              $senderid = $rowuser['ivr_sndr'];
//                              $qry_api="SELECT partners.sms_api as api,partners.sms_userid as userid,partners.sms_password as password FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
//                  //echo $qry_api;
//
//                     $rs_api=mysql_query($qry_api,$db);
//                     $row_api=mysql_fetch_assoc($rs_api);
//                     $sms_api=$row_api['api'];
//                  //                                echo $sms_api;
//                     $userid=$row_api['userid'];
//                     $pswd=$row_api['password'];
//                    echo  $message = "Hey, Welcome to Goodpick BORG, Your User ".$_POST['userid']." & Passwprd-".$_POST['psw'].". Do not share your pwd to anyone to avoid misuse of your account. Thanks"; 
//                  //   sendsms($number,$msg,$userid,$pswd,$sms_api,$senderid);   
//                     sendsms($phonenumber,$message);
//                     $error35="doneww";
//                } 
                if($rstrans)
                {
                    $select_id="SELECT sno FROM user WHERE userid='".mysql_real_escape_string($_POST['userid'])."'";
                    $rs_id = mysql_query($select_id, $db);
                    $row_id = mysql_fetch_array($rs_id);
                    $id = $row_id['sno'];
//                    -----------------------------------
                    $insert_distributor="INSERT INTO distributors(id,enterprise_name,distributor_level,sales_manager,vat,tin,s_tax,address,company_id) values ('".$id."','".mysql_real_escape_string($_POST['enterprise_name'])."','".mysql_real_escape_string($_POST['distributor_level'])."','".mysql_real_escape_string($_POST['sales_manager'])."','".mysql_real_escape_string($_POST['vat'])."','".mysql_real_escape_string($_POST['tin'])."','".mysql_real_escape_string($_POST['s_tax'])."','".mysql_real_escape_string($_POST['address'])."','".$_SESSION['company_id']."')";
                    $exe_insert=mysql_query($insert_distributor);  
                        visited($_SERVER['REMOTE_ADDR'], 'Visited:Distributors Management/Add distributors Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 
//                        $error = 2 ;
                        print'<script>alert ("This distributors added successfully");</script>'; 
                         echo "<script language=javascript>window.location = 'distributors.php?p=1'</script>";

                } 
                else{
                     print'<script>alert ("distributors id Not Add Some Error");</script>'; 
                      echo "<script language=javascript>window.location = 'distributors.php?p=1'</script>";
                }
            }
            
            else
            { 
                print'<script>alert ("License Key already distributors/Expired");</script>';   
                 echo "<script language=javascript>window.location = 'distributors.php?p=1'</script>";
            }
         
        }
            else{
                    echo "<script>alert('distributors id already exists');</script>";
                     echo "<script language=javascript>window.location = 'distributors.php?p=1'</script>";
            }
	}
                ?>
		<!------------------------------------New Code------------------------------------------------>				  
                          <!--<form class="horizontal-form" action="distributors.php?p=1" id="addUser" method="post">-->
                          <!--<form class="horizontal-form" action="distributors.php?p=1"  method="post">-->
                        <form class="horizontal-form" action="distributors.php?p=1" id="addUser" method="post">
                            <div class="form-body">
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Enterprise Name</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-users"></i>
                                      </span>
                                        <input class="form-control" name="enterprise_name" id="enterprise_name" placeholder="Enter your distributor" type="text" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Contact Person</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                        <input class="form-control" id="username" name="username" placeholder="Contact Person" type="tel">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
							  
							  <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Contact No</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-phone"></i>
                                      </span>
                                        <input class="form-control" name="contact" id="contact" placeholder="Enter your contact no" type="tel" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Login ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                        <input class="form-control" name="userid" id="userid" placeholder="Enter Login id" type="text">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_userid"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
							  
                              <div class="row">
                                
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Email ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-envelope-o"></i>
                                      </span>
                                        <input class="form-control" id="useremail" name="useremail" placeholder="Enter your email address" type="email">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_email"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Password</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                        <input class="form-control" placeholder="Enter your password" id="newpsw" name="newpsw" type="text" >
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_newpsw"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Distributor Level</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-sitemap"></i>
                                      </span>
                                        <select class="form-control" name="distributor_level" id="distributor_level">
									  <option value="">Select Distributor Level</option>
									  <option value="3">Level-3</option>
									  <option value="2">Level-2</option>
									  <option value="1">Level-1</option>
									  </select>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_distributor_level"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Sales Manager</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                        <select class="form-control" name="sales_manager" id="sales_manager">
									   <option value="">Select Sales Manager</option>
									   <?php echo $sales_manager; ?>
									   </select>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_sales_manager"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">GSTIN</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                        <input class="form-control" placeholder="GSTIN" name="s_tax" id="s_tax" type="text" >
									</div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">State Code</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                        <input class="form-control" placeholder="State Code" name="tin" id="tin" type="text" >
									</div>
                                  </div>
                                </div>
					<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label"> License Key</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                        <input class="form-control" id="lic_key" name="lic_key" required onkeyup="get_lic_key(this)" data-id="expired_date" placeholder="Enter your License Key" type="text">
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_lic_key"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Expired Date</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                      </span>
                                        <input class="form-control" name="expired_date" id="expired_date" readonly="" required="" placeholder="Enter your Expired Date" type="text">
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_expired_date"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>		 
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Address</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-map-marker"></i>
                                      </span>
                                        <textarea class="form-control" placeholder="Address" name="address" id="address"></textarea>
									</div>
                                  </div>
                                </div>
                                  
							</div>
							  
                            </div>
                            <div class="form-actions left" style="text-align:right;">
                                 <input type="submit" name="newuser" value="Submit" class="btn blue">
                              <!--<button class="btn blue" type="button" onclick="formValidJson();">Add Distributor</button>-->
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
     <script type="text/javascript">
//    -------------------------get HSN
function get_lic_key(obj)
{
   var pat = $(obj).val();
   var pat2 = '#'+$(obj).data('id');
//    alert(pat2+''+pat);
    $.post('get_lic_key.php', {id:pat}, function(result){    
        if(result.sts=='FALSE')
        {
           $('#span_lic_key').show();   
           $('#span_lic_key').text(result.val);   
           $(pat2).val('');  
        }  
        else{
            $(pat2).val(result.sts); 
            $('#span_lic_key').hide();   
        } 
           
//            alert('ee'+result); 
        });
}
 </script> 
<!----------------------- End : Your page Content ----------------------->
<script src="js/distributorsScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}
 ?>
