<?php
include_once('chklogin.php');
     if ($val==1)
     {	
 
 
		$tday=date("Y-m-d");	$yday=date("Y-m-d",strtotime("-1 days"));
 
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource / Employee On roll list', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
            /*     * ********************************
   
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
   //-- Employees & Emp-Code Name Query 
//    $qrytra="select * from employee where company='".$_SESSION['company']."'  and p_type='Permanent' or  p_type='Trainee' or  p_type='Contract'  GROUP BY name ORDER BY name ASC" ;
   $qrytra2="select distinct(status) from employee where p_type='Permanent' and  company='".$_SESSION['company']."'" ;    
    $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
    $status = '';
    while($rst2 = mysql_fetch_assoc($rstr2))
    { 
        $status.='<option value="'.$rst2['status'].'">'.$rst2['status'].'</option>';
        
    }   
   $qrytra="select distinct(eid) from employee where p_type='Permanent'  and  company='".$_SESSION['company']."' order by eid DESC" ;    
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $employee = $ecode = '';
    while($rst = mysql_fetch_assoc($rstr))
    { 
        $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
        
    }   
    $qrytra_name="select distinct(name) from employee where p_type='Permanent' and  company='".$_SESSION['company']."' ORDER BY name ASC" ;
//    $qrytra_name="select distinct(name) from employee where p_type !='Contract' and  company='".$_SESSION['company']."'" ;
    $rstr_name = mysql_query($qrytra_name) or die (mysql_error($db));
    while($rst_name = mysql_fetch_assoc($rstr_name))
    {
        $employee.='<option value="'.$rst_name['name'].'">'.$rst_name['name'].'</option>'; 
        
    }
      
   //--- Date Updation
    $s_date = date('Y-m-d',strtotime($_POST['s_date']));
    if(isset($_POST['e_date'])) {
        $e_date = date('Y-m-d',strtotime($_POST['e_date']));
    }else {
        $e_date = date('Y-m-d');
    }    
      
      
	/**********************************
     * BEGIN Data form excel 
	 form
     * ******************************** */
    if (isset($_GET['L_id'])) {
        $excel_l_id = $_GET['L_id'];
    } else {
        $excel_l_id = '';
    }

    if (isset($_GET['lead_company'])) {
        $excel_lead_company = $_GET['lead_company'];
    } else {
        $excel_lead_company = '%%';
    }

    if (isset($_GET['product'])) {
        $excel_product = $_GET['product'];
    } else {
        $excel_product = '%%';
    }

    if (isset($_GET['s_date'])) {
        $excel_s_date = $_GET['s_date'];
    } else {
        $excel_s_date = '';
    }

    if (isset($_GET['e_date'])) {
        $excel_e_date = $_GET['e_date'];
    } else {
        $excel_e_date = date("Y-m-d");
    }

    /*     * ********************************
     * END Data form excel download form
    * ******************************** */
	
	
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Human Resource</a></li>
            <li class="active">Manage Employee on Roll</li>
          </ol>        
        
        
        </section>
      
            
      
        <section class="content-header">        
       
          <h1>Manage Employee on Roll</h1> 
          <ul class="nav navbar-nav navbar-right">
          
             <!-- common search -->
         <li>  <form class="form-inline" method='post' action='emp_list.php?p=1' style="padding-right:100px;">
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
      <?php 
       if(isset($_POST['submit']))  {
           $ak ="";
           if($_POST['s_date']=='') {           
                if($_POST['s_date'] =='')
                {
                 $ak.=''; 
                }
           }
           if(($_POST['s_date']!='') && ($_POST['e_date']!=''))
           {
               $sDate = date('Y-m-d',strtotime($_POST['s_date']));
               $eDate = date('Y-m-d',strtotime($_POST['e_date'])); 
                $ak.=" join_date between '" . $sDate . "' and '" . $eDate . "' and"; 
           }
//                $eDate = isset($_POST['e_date']) && $_POST['e_date'] != NULL ? date('Y-m-d',strtotime($_POST['e_date'])) : date('Y-m-d');
//                                    $aaa = "join_date between '" . $sDate . "' and '" . $eDate . "' and (name like '%" . $_POST['name'] . "%' and eid like '%" . $_POST['eid'] . "%' and p_type like '%" . $_POST['p_type'] . "%') and company='" . $_SESSION['company'] . "'";
                
                if($_POST['empname'] !='') { 
                    $ak .="  name='" . $_POST['empname'] . "' and";                     
//                    $ak .="  name like '%" . $_POST['empname'] . "%' and";                     
                }
                if($_POST['empcode'] !='') {
                    $ak .="  eid='" . $_POST['empcode'] . "' and";  
//                    $ak .="  eid like '%" . $_POST['empcode'] . "%' and";                     
                }
                if($_POST['status'] !='') { 
                     $ak .="  status='" . $_POST['status'] . "' and"; 
//                    $ak .="  status like '%" . $_POST['status'] . "%' and";                     
                }
				
				 if($_POST['company_name'] !='') { 
                     $ak .="  company_name='" . $_POST['company_name'] . "' and"; 
//                    $ak .="  status like '%" . $_POST['status'] . "%' and";                     
                }
				
                $aaa = " $ak  company='" . $_SESSION['company'] . "'";
//                $aaa = "join_date between '" . $sDate . "' and '" . $eDate . "' $ak and (name  and eid like '%" . $_POST['empcode'] ."%')and status like '%".$_POST['status']."%' and company='" . $_SESSION['company'] . "'";
                $checked = '';
            }
            elseif (isset($_POST['c_search'])) {
//                                    $aaa = "(name like '%" . $_POST['keyword'] . "%' or eid like '%" . $_POST['keyword'] . "%' or p_type like '%" . $_POST['keyword'] . "%' or cp_name like '%" . $_POST['keyword'] . "%' or dob like '%" . $_POST['keyword'] . "%' or join_date like '%" . $_POST['keyword'] . "%' or cpconfirmation_date like '%" . $_POST['keyword'] . "%' or contact like '%" . $_POST['keyword'] . "%' or e_contact like '%" . $_POST['keyword'] . "%' or address like '%" . mysql_real_escape_string($_POST['keyword']) . "%') and company='" . $_SESSION['company'] . "'";
                $aaa = "(name like '%" . $_POST['keyword'] . "%' or status like '%" . $_POST['keyword'] . "%' or eid like '%" . $_POST['keyword'] . "%' or designation like '%" . $_POST['keyword'] . "%' or p_type like '%" . $_POST['keyword'] . "%' or join_date like '%" . $_POST['keyword'] . "%' or contact like '%" . $_POST['keyword'] . "%' or e_contact like '%" . $_POST['keyword'] . "%' or address like '%" . mysql_real_escape_string($_POST['keyword']) . "%') and company='" . $_SESSION['company'] . "'";
            }  
            else{
                $aaa=" p_type='Permanent' and company='".$_SESSION['company']."'";
                $checked = '';
            }
            $aaa.=" and p_type='Permanent'";
//            echo $aaa;
      ?>
         <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Add Employee using Excel file</h4>
                                </div>
                                <div class="modal-body mart15">
                                    <form class="form-horizontal" method="post" action="import_employee.php?p=1" enctype="multipart/form-data">
                                        <div class="form-body padlr20">
                                            <div class="form-group text-left pull-left">
                                                <input id="exampleInputFile1" type="file" name="file" title="Example : filename.csv " required>
                                                <input type="hidden" name="job_type" value="Permanent"> 
                                            </div>
                                            <div class="form-group text-right"> 
                                                <select class="select2" name="status" style="width: 150px;">
                                                    <option value="Confirmed">Confirmed</option>
                                                    <option value="Probation">Probation</option>
                                                     <option value="Terminated">Terminate</option>
                                                    <option value="Resigned">Resigned</option>
                                                </select>
                                            </div>
                                            <div class="form-group mart30">
                                                <div class="form-action">
                                                    <div class="">
                                                        <input type="reset" name="reset" value="Reset" class="btn btn-circle btn-info">
                                                        <input type="submit" name="upload" value="Upload File" class="btn btn-circle btn-success">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mart30">
                                                <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                                            </div>
                                            <div class="form-group">
                                                <a class="btn btn-default btn-outline" href="sample_employee.csv" target="_blank">Click here to download sample CSV file.</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
          
            <!--Add Customer Modal box-->
            <li class="cus-btn"><a href="add_emp.php"><i class="fa fa-plus"></i></a><li>
            <!--- bulk Modal box-->
<!--            <li class="bul-btn"><a data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
              <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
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
            <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                <form action="download_emp.php" method="post">
                    <input name="down_data" value="<?php echo $aaa; ?>" type="hidden"> 
                    <button type="submit" class="dow-btn" value="Export Employee Details"><i class="fa fa-download"></i></button>
					
                </form>
            </li>
            <!---/ bulk Modal box-->
          </ul>     
        
        
        </section>
      
      <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="post" action="emp_list.php?p=1">
                        
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control select2" name="empcode" id="empcode" >
                                    <option value="">-Employee Code-</option>
                                    <?php echo $ecode ?>
                                </select>
                            </div>
                        </div>
                    
                        <div class="col-md-2  no-padd-rht">
                            <div class="form-group">
                                <select class="form-control select2" name="empname" id="empname" >
                                    <option value="">-Employee Name-</option>
                                    <?php echo $employee ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2  no-padd-rht">
                            <div class="form-group">
                                <select class="form-control select2" name="status" >
                                    <option value="">-Status-</option>
                                    <option value="Confirmed">Confirmed</option>
                                    <option value="Probation">Probation</option>
                                    <option value="Terminated">Terminated</option>
                                    <option value="Resigned">Resigned</option>
                                    <?php // echo $status ?>
                                </select>
                            </div>
                        </div>
						
						<div class="col-md-2  no-padd-rht">
                            <div class="form-group">
                                <select class="form-control select2" name="company_name">
									<?php echo fetchCompanyDropdown(); ?>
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
      
      
      
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Manage Employee on Roll
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-hover">
                            <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Employee Code/ID</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Joining Date</th>
                            <th>Mobile</th>
                            <th>Status</th>
							<th>Company Name</th>
                            <th>Action</th>
                          </tr>
                            </thead>
                            <tbody>
		<?php 	
    
    
                                // --- MAIN QUERY FOR RESULT STARTS HERE

                               
    
    
		//~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~=
		//		Employe Listing Code begins 		=
		//__________________________________________=
			
     
      
//            $qrytrans="select * from employee where company='".$_SESSION['company']."' ";
              $qrytrans="select * from employee where ".$aaa;
				$result1=  mysql_query($qrytrans);  
				// echo '<div class="col-md-12" style="overflow-x:scroll; padding:0px;">';        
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
                                
//               echo                $qrytrans ="select * from employee where ".$aaa."' order by sno limit $s,15";
               
					$qrytrans="select * from employee where ".$aaa." order by sno desc limit $s,15";  //	
//					$qrytrans="select * from employee where company='".$_SESSION['company']."' and p_type='Trainee' or p_type='Permanent' order by sno limit $s,15";  //	
					$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
					// echo "<table cellspacing=0px cellpadding=4px width=160% align=center style='border:1px solid lightgrey; margin:15px 0; text-align:center;'><tr style='color:white; background-color:#007ca6; height:30px;'><b><th style='text-align:center'>Employee ID</th><th style='text-align:left'>Employee Name</th><th style='text-align:left'>Employee Code</th><th style='text-align:left'>Designation</th><th style='text-align:left'>Contact</th><th style='text-align:left'>Basic Salary(".$currency.")</th><th style='text-align:left'>HRA %</th><th style='text-align:left'>Edu. Allow.%</th><th style='text-align:left'>Travel Allow.(".$currency.")</th><th>Email</th><th>Update</th></b></tr>";
				$i=1;
				$o=0;
					  while ($rowtrans = mysql_fetch_array($rstrans))
				{
				$j=(($_REQUEST['p']-1)*15)+$i; 
					$statuCls = "";
					if($rowtrans['status'] == "Confirmed"){$statuCls = 'class="active"';}
					elseif($rowtrans['status'] == "Probation"){$statuCls = 'class="pending"';}
					elseif($rowtrans['status'] == "Contract"){$statuCls = 'class="contract"';}
					elseif($rowtrans['status'] == "Trainee"){$statuCls = 'class="trainee"';}
            elseif($rowtrans['status'] == "Terminated"){$statuCls = 'class="terminated"';}
          elseif($rowtrans['status'] == "Resigned"){$statuCls = 'class="resigned"';}
                                        
                                        $emp_sno = base64_encode($rowtrans['sno']);
                                        $company = base64_encode($_SESSION['company']);
                                        $print='offer_letter.php?sno='.$emp_sno.'&company='.$company;
                                        $print_2='appointment_letter.php?sno='.$emp_sno.'&company='.$company;
//                                        $print =$rowtrans['sno'];

?>

					<tr>
					<td><?php echo $j;?></td>
					<td><?php echo $rowtrans['eid'];?></td>
					<td><?php echo $rowtrans['full_name'];?></td>
					<td><?php echo $rowtrans['designation'];?></td>
					<td><?php echo $rowtrans['join_date'];?></td>
					<td><?php echo $rowtrans['contact'];?></td>
					<td><span <?php echo $statuCls;?>><?php echo $rowtrans['status'];?></span></td>
					<td>
						<select class="form-control" name="company_name" onchange="updatecomp(this.value,<?php echo $rowtrans['sno']?>)">
						<?php echo fetchCompanyDropdown($rowtrans['company_name']); ?>
						<!-- 
						<option selected disabled>--Select Company--</option>
						<option value="MMPL" <?php if($rowtrans['company_name'] == 'MMPL'){echo 'selected';}?>>MMPL</option>
						<option value="MCALLP" <?php if($rowtrans['company_name'] == 'MCALLP'){echo 'selected';}?>>MCALLP</option>
						<option value="MCMSLLP" <?php if($rowtrans['company_name'] == 'MCMSLLP'){echo 'selected';}?>>MCMSLLP</option>
						<option value="MMBPL" <?php if($rowtrans['company_name'] == 'MMBPL'){echo 'selected';}?>>MMBPL</option> -->
						</select>
						</td>
					<td>
					<button onclick="emp_edit(<?php echo $rowtrans["sno"];?>)" class="btn btn-default btn-xs" title="Edit"> <i class="fa fa-pencil"></i></button>
					 
					 <button 
						title="Delete"
						onclick="emp_del(this, <?php echo $rowtrans['sno']; ?>)"
						id="btn<?php echo $rowtrans['sno']; ?>"
						class="btn btn-default btn-xs example3 anc_trend">
						<i class="fa fa-trash"></i>
					</button>
					</td>
					</tr>
							<?php
								$i++;
							}
									 
						  ?>             
		<!-- Code for Paging -->                              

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
				 <!----------------------------Angular------------------------------
					<div ng-app="sampleApp">
						<div class="container">
							<div class="row">
							<div class="col-md-3">
							   <ul class="nav">
									<li><a href="#AddNewOrder"> Add New Order </a></li>
									<li><a href="#ShowOrders"> Show Order </a></li>
								</ul>
							</div>
							<div class="col-md-9">
								<div ng-view></div>
							</div>

							</div>

						</div>
					</div>--->
				 <!-------------------------------------------------------------------->
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
    
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <!-- jquery-confirm files -->

        <!--<script type="text/javascript" src="js/jquery-confirm.js"></script>-->
<!--END jquery-confirm files-->
<script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
});
</script>
 <script type="text/javascript" >

		function emp_del(el,id){
		  emp_id = id;
			    $.confirm({
				title: 'Confirm!',
				content: 'Are You sure to delete !',
				confirm: function(){
						
						$.ajax({
						   type: "POST",
						   url: "ajaxPages/emp_del.php",
						   async: false,
						   data: {datafor:'xxYzc',emp_id : emp_id, },                     
						   dataType: "text",
						   success: function(mdata){             
								//alert(mdata.length);
								$(el).parents("tr").remove() 
								$.alert('Employee deleted !');
								
							}
						}); 
				},
				//cancel: function(){
				//	$.alert('Canceled!')
				//}
			});

		}
		function emp_edit(id){
			//alert(id);
		  emp_id = id;
		  $.ajax({
		   type: "POST",
		   url: "ajaxPages/emp_edit.php",
		   async: false,
		   data: {datafor:'ccZty',emp_id : emp_id, },                     
		   dataType: "text",
		   success: function(edata){             
				var htmlData = '<form id="sendEmpEditForm" action="'+ edata +'" method="post" ><input name="q" type="text" value="'+ emp_id +'" /></form>';	
           // alert('form data'+htmlData);
				$('body').append(htmlData);
				$('form#sendEmpEditForm').submit();
			}
			}); 

		}
		
		function updatecomp(company, rowid)
{
    $.ajax({
        url: "update_company.php",
        type: "POST",
        data: {
            company: company,
            rowid: rowid
        },
        success: function(response)
        {
            if(response == "1")
            {
                alert("Company Updated Successfully");
            }
            else
            {
                alert("Update Failed");
            }
        },
        error: function()
        {
            alert("Something went wrong.");
        }
    });
}

</script>

<!-----------------------------------------//------------------------------//----------------------------------------->
<!----------------------------------------// STARTS : Angular attachments //------------------------------------------>
<!--
<script type="text/ng-template" id="add_order.html">
		<h2> Add Order </h2>
		{{message}}
</script>

<script type="text/ng-template" id="show_orders.html">

		<h2> Show Orders </h2>
		{{message}}
</script>

	<script src="http://ajax.googleapis.com/ajax/libs/angularjs/1.0.7/angular.min.js"></script>
	<script src="plugins/ang/project.js"></script>-->
<!------------------------------------------// ENDS : Angular attachments //------------------------------------------>
<!-----------------------------------------//----------------------------//------------------------------------------->

<?php
}

	 ?>
	 
	 
	 