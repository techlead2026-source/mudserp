<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Asset Management', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         
		 $qrycat="select distinct assets_type from `assets` where company_id='".$_SESSION['company_id']."';";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        $cat.='<option value="'.$rowcat['assets_type'].'">'.$rowcat['assets_type'].'</option>';
      }
		
		
		//======== Update Assets Management ==========
		if(isset($_POST['updateValues'])){
			$query_name="SELECT name FROM employee WHERE eid='".$_POST['name']."' and company = '".$_SESSION['company']."'";
			$rs_name=$conn->query($query_name);
			$row_name=$rs_name->fetch_assoc();
			$name=$row_name['name'];
			
			$qrytrans="UPDATE assets SET `empid`='".$_POST['name']."', `name`='".$name."', `assets_type`='".$_POST['a_type']."', `assets_details`='".$_POST['a_detail']."', `assets_id`='".$_POST['a_id']."', `assets_value`='".$_POST['a_value']."', `assets_status`='".$_POST['a_status']."', `issue_date`='".$_POST['i_date']."', `valid_till`='".$_POST['v_till']."' WHERE sno ='".$_POST['id']."' ";
			
			$restrans = $conn->query($qrytrans); 
			if($restrans){	
				visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource/Updated Asset', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
				echo "<script>alert('Updated is successfully');
				window.location='assets.php?p=1';</script>";				
			}
		}
		
		// Update Assets Management #END ========
		
		if (isset($_POST['upload']))
		{ // employee name query start
	$query_name="SELECT name FROM employee WHERE eid='".$_POST['name']."' and company = '".$_SESSION['company']."'";
	$rs_name=$conn->query($query_name);
	$row_name=$rs_name->fetch_assoc();
	$name=$row_name['name'];
	// employee name query end
		$query1="insert into `assets`(`empid`,`name`,`assets_type`,`assets_details`,`assets_id`,`assets_value`,`assets_status`,`issue_date`,`valid_till`,`company_id`)VALUES('".$_POST['name']."','".$name."','".$_POST['a_type']."','".$_POST['a_detail']."','".$_POST['a_id']."','".$_POST['a_value']."','".$_POST['a_status']."','".$_POST['i_date']."','".$_POST['v_till']."','".$_SESSION['company_id']."')";
		//echo "$query1";
  $rstrans = $conn->query($query1);
  visited($_SERVER['REMOTE_ADDR'], 'Added:Human Resource/Added Asset', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
  print'<script>alert ("Assets successfully added");window.location="assets.php?p=1";</script>';  
	    }
		
			 
			 
			 
			$qrytra = "select name,eid from employee where eid<>'' and company='". $_SESSION['company'] . "' order by name";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $emp_name = '';

    while ($rst = mysql_fetch_assoc($rstr)) 
	{
        $emp_name .='<option value="' . $rst['eid'] . '">' . $rst['name'] .'('.$rst['eid']. ')</option>';
    } 
		
		/*-----------query for Return Book  ------------- */
	
        if (isset($_REQUEST['r']))
         {
			
            $returnDate = date('Y-m-d');
            $qry11 = "update `assets` SET assets_status = 'returned' , return_date = '".$returnDate."'  WHERE sno ='".$_GET['r']."' and company_id='".$_SESSION['company_id']."'";
            $restt11 = mysql_query($qry11);
            if(isset($restt11))
            {

                     echo "<script>alert('Assets is returned successfully !');</script>";

            }
           }
			 
	   //-- Employees & Emp-Code Name Query 
//    $qrytra="select * from employee where company='".$_SESSION['company']."'  and p_type='Permanent' or  p_type='Trainee' or  p_type='Contract'  GROUP BY name ORDER BY name ASC" ;
         $qrytra="select distinct(empid) from assets where assets_status ='Issued' and company_id='".$_SESSION['company_id']."'" ;    
         $rstr = mysql_query($qrytra) or die (mysql_error($db));
         $employee = $ecode = '';
         while($rst = mysql_fetch_assoc($rstr))
         { 
             $ecode.='<option value="'.$rst['empid'].'">'.$rst['empid'].'</option>';

         }   
        $qrytra_name="select distinct(name) from assets where assets_status ='Issued' and company_id='".$_SESSION['company_id']."'" ;
         $rstr_name = mysql_query($qrytra_name) or die (mysql_error($db));
         while($rst_name = mysql_fetch_assoc($rstr_name))
         {
             $employee.='<option value="'.$rst_name['name'].'">'.$rst_name['name'].'</option>'; 

         } 
 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Issued Assets Management</li>
          </ol>
        </section>
        <section class="content-header">
            <h1>Issued Assets Management</h1>
            

            <ul class="nav navbar-nav navbar-right">
            
             <!-- common search -->
         <li>  <form class="form-inline" method='post' action='assets.php?p=1' style="padding-right:100px;">
              <div class="form-group">
                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                <input type="hidden" name="p" value="1">
            </div>
            <div class="form-group">
                <button class="btn blue" type="submit" name="c_search">Search</button>
            </div>
        </form>
        </li>
        <!-- /common search -->     
            
                <!--Add Customer Modal box-->
                <li class="cus-btn"><a data-toggle="modal" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
				<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Assets</h4>
                    </div>
                    <div class="modal-body">
                      <form class="form-horizontal" id="cusRes" action="assets.php?p=1" method="post"><!----------- STARTS : ADD CUSTOMER FORM ----------->
                        <div class="form-body">
						<div class="form-group">
                            <label class="col-md-4 control-lable text-left">NAME/EMP.ID</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-user"></i>
                                </span>
                                <select class="form-control input-circle-right" id="emp_name " name="name" type="text" placeholder="Enter Name/Emp.id" required><option value="%%">NAME/EMP.ID</option><?php echo $emp_name ?></select>
								
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                              
							  </div>
                            </div>
                          </div>
                        <div class="form-group">
                            <label class="col-md-4 control-lable text-left"> ASSET TYPE</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>                                
								  </span>
								 <input list="a_type" name="a_type" class="form-control input-circle-right" required> 
								  <datalist  id="a_type" name="a_type">
							  <!--<option value="Data Card">
							  <option value="Laptop">
							  <option value="Mobile Phone">-->
							  <?php echo $cat; ?>
						      </datalist>
                         
                             </div>
							 </div>
							 
							  <!--<div class="col-md-1">
							 <label class="control-label text-right ">
                              <span title="Add New Assets" id="show_cat">
                                <a class="new-cat green-cat" onclick="sum();"><i class="fa fa-plus"></i></a>
                              </span>
							  <span title="Hide New Assets" id="hide_cat">
                                <a class="new-cat green-cat" onclick="add();"><i class="fa fa-minus"></i></a>
                              </span>
                            </label>
							</div>-->
							</div>
                          
						   <!--<div class="form-group" id="n_cat">
                            <label class="col-md-4 control-lable text-left">NEW ASSET TYPE</label>
                              <div class="col-md-7">
							   <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-building"></i>
                                </span>
							  <input type="text" name="n_asset" id="input_n_cat" class="form-control" placeholder="New Asset Type">
                            
							</div>
							</div>
                          </div>-->
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Issued Assets Management</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right" id="a_detail" name="a_detail" type="text" required>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">ASSET ID</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right" id="a_id" name="a_id" type="text" required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>
                         <div class="form-group">
                            <label class="col-md-4 control-lable text-left">ASSET VALUE</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-envelope-o"></i>
                                </span>
                        <input class="form-control input-circle-right" id="a_value" name="a_value" type="text" placeholder="Enter Asset Value">
						<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_address"></span>
                              </div>
                            </div>
                          </div>
						  <div class="form-group">
						   <label class="col-md-4 control-lable text-left"> ASSET STATUS</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left" >
                                  <i class="fa fa-building"></i></span>
								  <select class="form-control input-circle-right" name="a_status" required>
							  <option value = "">select Asset Status</option>
							  <option>Issued</option>
							 <!-- <option >Returned</option>-->
							  <option > Lost</option>
							 <!--<option > Received</option>-->
							 
							  </select>
							   </div>
                         
                              
							  </div>
                           
							 
							 </div>
							 <div class="form-group">
                            <label class="col-md-4 control-lable text-left">ISSUE DATE</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right" id="i_date" name="i_date" type="text"  required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>
						   <div class="form-group">
                            <label class="col-md-4 control-lable text-left">VALID TILL</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                     <input class="form-control input-circle-right" id="v_till" name="v_till" type="text" required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>
						   <!--<div class="form-group">
                            <label class="col-md-4 control-lable text-left">RETURNED ON</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right" id="r_on" name="r_on" type="date" required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>-->
							 
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="submit" name="upload" class="btn btn-circle blue" value="Add ASSET" onclick="formValidJson()" />
								<input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>
					   </div>
                  </div>
                </div>
              </div>
                </li>
                <!-- Add Customer Modal box-->
                <!--- bulk Modal box-->
                <!--<li class="bul-btn"><a data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
                  <!-- Download Modal 
                  <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header buk-bg">
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">�</span></button>
                          <h4 class="modal-title" id="myModalLabel">Register Customer using Excel file</h4>
                        </div>
                        <div class="modal-body mart15">
                          <form class="form-horizontal" method="post" action="customers.php?p=1" enctype="multipart/form-data">
                            <div class="form-body padlr20">
                              <div class="form-group text-center">
                                <input id="exampleInputFile1" name="file" title="Example : filename.csv " required="" type="file">
                              </div>
                              <div class="form-group mart30">
                                  <div class="form-action">
                                  <div class="">
                                    
                                    <input name="upload" value="Upload File" class="btn btn-circle btn-success" type="submit">
									<input name="reset" value="Reset" class="btn btn-circle btn-info" type="reset">
                                  </div>
                                </div>
                              </div>
                              <div class="form-group mart30">
                                <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                              </div>
                              <div class="form-group">
                                <a class="btn btn-default btn-outline" href="sample customer.csv">Click here to download sample CSV file.</a>
                              </div>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>-->
               
                <!---/ bulk Modal box-->
              </ul>
                
 <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="post" action="assets.php?p=1">
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control" name="empname" id="empname" >
                                    <option value="%%">-Employee Name-</option>
                                    <?php echo $employee ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control" name="empcode" id="empcode" >
                                    <option value="%%">-Employee Code-</option>
                                    <?php echo $ecode ?>
                                </select>
                            </div>
                        </div>
                    
                     
                  
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="s_date" id="s_date_id" class="form-control" autocomplete="off" placeholder="Select Start Date">
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="e_date" id="e_date_id" class="form-control" autocomplete="off" value="" placeholder="Select End Date">
                            </div>
                        </div>
                    
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="submit" name="submit" value="Search" class="btn blue">
                            </div>
                        </div>
                    </form>
                </div>
            </div> 
        </div>              
    </section>                 
    <!--Search Section Ends Here-->

        </section>
        <section class="leave-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>View Issued Assets
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-hover"  >
                         <tr>
						 <th>S.No</th>
						 <th>Emp.Id</th>
						  <th>Name</th>
						  <th>Designation</th>
						  <th>Asset Type</th>
					  <th>Asset Details</th>
                      <th>Asset Id</th>
					  <th>Asset Value</th>
					  <th>Asset Status</th>
					  <th>Issue Dtae</th>
					  <th>Valid Till</th>
					  <th>Return</th>
					  <th>Action</th>
					 
						</tr>
						<?php
					  // --- MAIN QUERY FOR RESULT STARTS HERE

                                if(isset($_POST['submit']))  {
                                    $sDate = date('Y-m-d',strtotime($_POST['s_date']));
                                    $eDate = isset($_POST['e_date']) && $_POST['e_date'] != NULL ? date('Y-m-d',strtotime($_POST['e_date'])) : date('Y-m-d');
                                    $aaa = "issue_date between '" . $sDate . "' and '" . $eDate . "' and (name like '%" . $_POST['empname'] . "%' and empid like '%" . $_POST['empcode'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
                                    $checked = '';
                                }
                                elseif (isset($_POST['c_search'])) {
                                    $aaa = "(name like '%" . $_POST['keyword'] . "%' or empid like '%" . $_POST['keyword'] . "%' or assets_type like '%" . $_POST['keyword'] . "%' or issue_date like '%" . $_POST['keyword'] . "%' or assets_details like '%" . $_POST['keyword'] . "%' or assets_value like '%" . $_POST['keyword'] . "%' or valid_till like '%" . mysql_real_escape_string($_POST['keyword']) . "%') and company_id='" . $_SESSION['company_id'] . "'";
                                }  
                                else{
                                    $aaa="company_id='".$_SESSION['company_id']."'";
                                    $checked = '';
                                }
                                  $qrytrans="select * from assets where assets_status ='Issued'  and  ".$aaa;
//						$qrytrans="select * from `assets` where assets_status ='Issued'  and company_id='".$_SESSION['company_id']."'";
							$result1 = $conn->query($qrytrans);
							$total_cus=  $result1->num_rows;
							
															 
							$a = $total_cus;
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
						
                                                          $qrytrans="select * from assets where assets_status ='Issued'  and  ".$aaa." order by sno limit $s,15";
//						$qrytrans="select * from `assets` where assets_status ='Issued'  and company_id='".$_SESSION['company_id']."' order by sno limit $s,15";
					     //echo $qrytrans;
						 $rstrans = $conn->query($qrytrans);
					$i=1; /// intializing for row generation
							$o=0;
                                                        $i_sno=1;
								  while ($rowtrans = $rstrans->fetch_assoc())
									 
									 {
			$returnBtn   = "<a class='btn btn-success btn-sm' href='assets.php?p=1&r=".$rowtrans['sno']."' style=' margin:2px 0px;padding:1px 4px !important;' title='Return'>Return</a>";
			//$delBtn      = "<a class='btn btn-info btn-sm' href='assets.php?p=1&del=".$rowtrans['sno']."' style=' margin:2px 0px;padding:1px !important;' title='Delete'>Delete</a>";
			//$return_date = $rowtrans['return_date'];
		
		//echo"><td style='text-align:center;'>".$rowtrans['book_id']."</td><td style='text-align:left;'>".$rowtrans['category']."</td><td style='text-align:left;'><b>".$rowtrans['book_name']."</b></td><td style='text-align:left;'>".$rowtrans['student_name']."</td><td style='text-align:left;'>".$rowtrans['issued_by']."</td><td style='text-align:left;'>".$issueType."</td><td style='text-align:left;'>".$rowtrans['issue_date']."</td><td style='text-align:left;'>".$return_date."</td><td style='text-align:left;'><!-- &nbsp;<a class='btn' style='color:rgb(213, 170, 96); font-size:17px;padding:0px 1px;margin:0px 1px;' href=edit_pro.php?id=".$rowtrans['id']." title='View'><i class='fa fa-eye'></i></a>&nbsp;| -->&nbsp;".$returnBtn."&nbsp;</td>";//----removed Delete Botton :|&nbsp;".$delBtn."				
							
							    $qry_desig = "select designation from employee where eid ='".$rowtrans['empid']."'";
								$rs_desig = mysqli_fetch_assoc(mysqli_query($conn,$qry_desig));
								$name = $rowtrans['name'];
								
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$i_sno++.'</td>';
								echo '<td>'.$rowtrans['empid'].'</td>';
								echo '<td>'.$rowtrans['name'].'</td>';
								echo '<td>'.$rs_desig['designation'].'</td>';
								
								//echo '<td><input class="wd50" type="date" readonly="readonly" name="sdate'.$j.'" id="sdate'.$j.'" value ="'.$rowtrans['s_date'].'"></td>';
								echo '<td>'.$rowtrans['assets_type'].'</td>';
								//echo '<td><input class="wd150" type="date" readonly="readonly" name="edate'.$j.'" id="edate'.$j.'" value ="'.$rowtrans['e_date'].'"></td>';
								echo '<td>'.$rowtrans['assets_details'].'</td>';
								echo '<td>'.$rowtrans['assets_id'].'</td>';
								echo '<td>'.$rowtrans['assets_value'].'</td>';
								echo '<td>'.$rowtrans['assets_status'].'</td>';
								echo '<td>'.$rowtrans['issue_date'].'</td>';
								echo '<td>'.$rowtrans['valid_till'].'</td>';
								echo '<td>'.$returnBtn.'</td>';
								//echo '<td>'.$rowtrans['returned_on'].'</td>';
								
								//echo '<td><input class="wd50" type="text" readonly="readonly" name="comment'.$j.'" id="comment'.$j.'" value ="'.$rowtrans['comment'].'"></td>';
							    //echo '<td>'.$no_of_days.'</td>';
								//echo '<td>'.$rowtrans['company_id'].'</td>';
								//echo '<td> <button title="Delete" onclick="leave_del(this,'.$rowtrans["id"].')" id="btn'.$rowtrans['id'].'" class="DTTT_button_small example3 .anc_trend"> <i class="fa fa-trash-o"></i></button></td>';
								
								?>
								
								<td>
								<a class="btn btn-primary btn-sm" data-toggle="modal" data-toggle="modal" data-target="#myModal<?=$rowtrans['sno'];?>" href=""><i class="fa fa-edit"></i></a>
				<div class="modal fade" id="myModal<?=$rowtrans['sno'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Edit Assets</h4>
                    </div>
                    <div class="modal-body">
                      <form class="form-horizontal" id="cusRes" action="assets.php?p=1" method="post">
					  <input type="hidden" name="id" value="<?=$rowtrans['sno'];?>">
					  <!----------- STARTS : ADD CUSTOMER FORM ----------->
                        <div class="form-body">
						<div class="form-group">
                            <label class="col-md-4 control-lable text-left">NAME/EMP.ID</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-user"></i>
                                </span>
                                <select class="form-control input-circle-right" id="emp_name " name="name" type="text" placeholder="Enter Name/Emp.id" required><option value="%%">NAME/EMP.ID</option>
								<?php
								$qrytra1 = "select name,eid from employee where eid<>'' and company='". $_SESSION['company'] . "' order by name";
								$rstr1 = mysql_query($qrytra1) or die(mysql_error($db));
								$emp_name1 = '';
								while ($rst1 = mysql_fetch_assoc($rstr1)) 
								{
									$emp_name1 .='<option value="' . $rst1['eid'] . '" '.(($rst1['eid']==$rowtrans['empid'])?'selected="selected"':"").'>' . $rst1['name'] .'('.$rst1['eid']. ')</option>';
								}
								?>
								
								<?php echo $emp_name1 ?>
								</select>
								
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                              
							  </div>
                            </div>
                          </div>
                        <div class="form-group">
                            <label class="col-md-4 control-lable text-left"> ASSET TYPE</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>                                
								  </span>
								 <input list="a_type" name="a_type" class="form-control input-circle-right" required value="<?=$rowtrans['assets_type'];?>"> 
								  <datalist  id="a_type" name="a_type">
							  <!--<option value="Data Card">
							  <option value="Laptop">
							  <option value="Mobile Phone">-->
							  <?php echo $cat; ?>
						      </datalist>
                         
                             </div>
							 </div>
							</div>
                          
						   
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Issued Assets Management</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right" id="a_detail" name="a_detail" type="text" required value="<?=$rowtrans['assets_details'];?>">
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">ASSET ID</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right" id="a_id" name="a_id" type="text" required value="<?=$rowtrans['assets_id'];?>">
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>
                         <div class="form-group">
                            <label class="col-md-4 control-lable text-left">ASSET VALUE</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-envelope-o"></i>
                                </span>
                        <input class="form-control input-circle-right" id="a_value" name="a_value" type="text" placeholder="Enter Asset Value" value="<?=$rowtrans['assets_value'];?>">
						<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_address"></span>
                              </div>
                            </div>
                          </div>
						  <div class="form-group">
						   <label class="col-md-4 control-lable text-left"> ASSET STATUS</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left" >
                                  <i class="fa fa-building"></i></span>
								  <select class="form-control input-circle-right" name="a_status" required>
							  <option value = "">select Asset Status</option>
							  <option <?php if($rowtrans['assets_status'] == 'Issued'){ echo 'selected'; } ?> >Issued</option>
							 <!-- <option >Returned</option>-->
							  <option <?php if($rowtrans['assets_status'] == 'Lost'){ echo 'selected'; } ?> > Lost</option>
							 <!--<option > Received</option>-->
							 
							  </select>
							   </div>
                         
                              
							  </div>
                           
							 
							 </div>
							 <div class="form-group">
                            <label class="col-md-4 control-lable text-left">ISSUE DATE</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input class="form-control input-circle-right i_date" name="i_date" type="text"  required value="<?=$rowtrans['issue_date'];?>">
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>
						   <div class="form-group">
                            <label class="col-md-4 control-lable text-left">VALID TILL</label>
                            <div class="col-md-7">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                     <input class="form-control input-circle-right v_till"  name="v_till" type="text" required value="<?=$rowtrans['valid_till'];?>">
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>
						   
							 
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="submit" name="updateValues" class="btn btn-circle blue" value="Update ASSET" onclick="formValidJson()" style="width: auto;" />
								<input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>
					   </div>
                  </div>
                </div>
              </div>
                </td>
								
								<?php
								
								

								echo '</tr>';
								$i++;
							}

							
						
						?>
						
						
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
      </div>
<!-- End : Your page Content -->
<script src="js/calenderScript.js"></script>
<?php 
 include_once("footer.php"); 
 
 
 ?>
<script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#i_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#i_date').datepick();
$('#v_till').datepick({dateFormat: 'yyyy-mm-dd'});
$('#v_till').datepick();
$('#e_date_id').datepick();

$('.i_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('.i_date').datepick();
$('.v_till').datepick({dateFormat: 'yyyy-mm-dd'});
$('.v_till').datepick();

});
</script>
 <!--------------------starts : SELET  --------------->
<!--<script src="plugins/ang/select/select2.full.min.js"></script>-->
 <!---------- Ends : SELECT2 LIST LIBRARY ----------------->
 
<!-- cdn for modernizr, if you haven't included it already -->
<!--<script src="http://cdn.jsdelivr.net/webshim/1.12.4/extras/modernizr-custom.js"></script>-->
<!-- polyfiller file to detect and load polyfills -->
<!--<script src="http://cdn.jsdelivr.net/webshim/1.12.4/polyfiller.js"></script>-->
<script>
  webshims.setOptions('waitReady', false);
  webshims.setOptions('forms-ext', {types: 'date'});
  webshims.polyfill('forms forms-ext');
</script>
   <script type="text/javascript" src="js/jquery-confirm.js"></script>
    <script type="text/javascript" >
         function leave_del(el,id)
               {
		        id = id;
			    $.confirm({
				title: 'Confirm!',
				content: 'Are You sure to delete !',
				confirm: function()
				{
						
			$.ajax({
			type: "POST",
			url: "ajaxPages/leave_del.php",
		    async: false,
		    data: {datafor:'xxYzc',id : id,},                     
		   dataType: "text",
		   success: function(mdata)
		   {             
								//alert(mdata.length);
		  $(el).parents("tr").remove() 
		  $.alert('leave deleted !'+id);
								
				}
				}); 
				},
				//cancel: function(){
				//	$.alert('Canceled!')
				//}
			});

		}
		function emp_edit(id)
		{
		  emp_id = id;
		  $.ajax({
		   type: "POST",
		   url: "ajaxPages/emp_edit.php",
		   async: false,
		   data: {datafor:'ccZty',emp_id : emp_id, },                     
		   dataType: "text",
		   success: function(edata){             
				var htmlData = '<form id="sendEmpEditForm" action="'+ edata +'" method="post" ><input name="q" type="text" value="'+ emp_id +'" /></form>';	
				$('body').append(htmlData);
				$('form#sendEmpEditForm').submit();
			}
			}); 

		}

</script>

   
<script type="text/javascript">
    $(document).ready(function(){
		$("#n_cat").hide();
		$("#n_sub_cat").hide();
		$("#hide_cat").hide();
		$("#hide_subcat").hide();
       
    });
	
	function sum() {
		$("#n_cat").show();
		$("#hide_cat").show();
		$("#show_cat").hide();
	}
	function add() {
		$("#n_cat").hide();
		document.getElementById("input_n_cat").value = "";
		$("#hide_cat").hide();
		$("#show_cat").show();
	}
        function divide() {
		$("#n_sub_cat").show();
		$("#hide_subcat").show();
		$("#show_subcat").hide();
	}
	function subtract() {
		$("#n_sub_cat").hide();
		document.getElementById("input_n_sub_cat").value = "";
		$("#hide_subcat").hide();
		$("#show_subcat").show();
	}
</script>
 
<?php 
   //----------- STarts : SELECT  ==============
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
	//----------- Ends : SELECT  ================
}  ///----------- Main Closing of chklgn
?>
 