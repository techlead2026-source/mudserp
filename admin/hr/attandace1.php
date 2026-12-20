<?PHP  
include_once('chklogin.php');

        if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
if (isset($_REQUEST['upload']))
		{ 
	// employee name query start
	$query_name="SELECT name FROM employee WHERE eid='".$_REQUEST['name']."' and company='". $_SESSION['company'] . "'";
	$rs_name=$conn->query($query_name);
	$row_name=$rs_name->fetch_assoc();
	$name=$row_name['name'];
	// employee name query end
if(isset($_REQUEST['out']))
{	
	$out_time = date("Y-m-d").' '.$_REQUEST['out'].':00';
	$in_time = date("Y-m-d").' '.$_REQUEST['in'].':00';
	
	
	$to_time = strtotime($out_time);
	
$from_time = strtotime($in_time);
//echo round(abs($to_time - $from_time) / 60,2). " minute";
$work_min = round(abs($to_time - $from_time) / 60,2);
$work_hour = $work_min / 60;
$work_min = $work_min % 60;
$work_hour = (int)$work_hour;
$work_min = (int)$work_min;
$work_hour = $work_hour.':'.$work_min;
 if((!$_REQUEST['out']) || (!$_REQUEST['in'])){
    
        $work_hour="0:0";
    }
}
else{
	$work_hour = 'NaN:NaN';
}
	
   $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$_REQUEST['name']."','".$name."','".date('Y-m-d',strtotime($_REQUEST['date']))."','".$_REQUEST['in']."','".$_REQUEST['out']."','".$work_hour."','".$_SESSION['company_id']."')";
		//echo "$query1";
		$rstrans = $conn->query($query1);
		//print'<script>alert ("Attendance successfully added");window.location="attendance.php?p=1";</script>';  
	    }

// $qrytra = "select name,eid from attendance where eid<>'' and company='". $_SESSION['company'] . "' order by name";
 $qrytra = "select name,eid from employee where eid<>'' and company='". $_SESSION['company'] . "' order by name";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $emp_name = '';

    while ($rst = mysql_fetch_assoc($rstr)) 
	{
        $emp_name .='<option value="' . $rst['eid'] . '">' . $rst['name'] .'('.$rst['eid']. ')</option>';
    }
       //-- Employees & Emp-Code Name Query 
//         $qrytra="select distinct(eid) from employee where company='".$_SESSION['company']."'" ;    
         $qrytra="select distinct(empid) from attendance where company_id='".$_SESSION['company_id']."'" ;    
         $rstr = mysql_query($qrytra) or die (mysql_error($db));
         $employee = $ecode = '';
         while($rst = mysql_fetch_assoc($rstr))
         { 
             $ecode.='<option value="'.$rst['empid'].'">'.$rst['empid'].'</option>';

         }   
        $qrytra_name="select distinct(name) from attendance where company_id='".$_SESSION['company_id']."'" ;
//        $qrytra_name="select distinct(name) from employee where company='".$_SESSION['company']."'" ;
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
   

<style>
    .mar_btm{
	margin-bottom:0px;
     }
     </style>
<html>
<head>

</head>

<body>


</body>
</html>
      <!-- Content Wrapper. Contains page content -->
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Attendance Management</li>
          </ol>
        </section>
		         
        <section class="content-header">
            <h1>Attendance Management</h1>
			
			<ul class="nav navbar-nav navbar-right">
            
                   <!-- common search -->
         <li>  <form class="form-inline" method='post' action='attendance.php?p=1' style="padding-right:100px;">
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
         <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Add Employee Attendance using Excel file</h4>
                                </div>
                                <div class="modal-body mart15">
                                     <div class="form-body padlr20">
                                         <form class="form-horizontal" method="post" action="import_attendance.php?p=1" enctype="multipart/form-data">
                                       
                                            <div class="col-md-6">
                                                <div class="form-group text-center">
                                                    <select class="form-control" name="s_months"  required="">
                                            <option value="%%">-Months Name-</option>
                                            <?php 
                                             
                                            for($i=1;$i<=12;$i++) {
                                                $monthName = date('F', mktime(0, 0, 0, $i, 10));
                                                if($i == date('m')) { $a='selected';} else { $a=''; }
                                                 $m_val =sprintf("%02d", $i);
                                                echo "<option $a value='$m_val'>$monthName</option>";
                                            } ?>
                                        </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group text-center">
                                                     <select class="form-control" name="s_year" required="">
                                            <option value="%%">-Years-</option>
                                            <?php 
                                            $cr_yr = date('Y'); 
                                            $pr_yr = $cr_yr-7;
                                            for($ii=$pr_yr;$ii<=$cr_yr;$ii++) { 
                                                if($ii == date('Y')) { $a1='selected';} else { $a1=''; }
                                                echo "<option $a1 value='$ii'>$ii</option>";
                                            } ?>
                                        </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group text-center">
                                                    <input id="exampleInputFile1"  class="form-control" type="file" name="file" title="Example : filename.csv " required>
                                                </div>
                                            </div>
                                            <div class="form-group mart30">
                                                <div class="form-action">
                                                    <div class="">
                                                        <input type="reset" name="reset" value="Reset" class="btn btn-circle btn-info">
                                                        <input type="submit" name="upload" value="Upload File" class="btn btn-circle btn-success">
                                                    </div>
                                                </div>
                                            </div>
                                             </form>
                                            <div class="form-group mart30">
                                                <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                                            </div>
                                         <form class="form-horizontal" method="post" action="sample_employee_attendance.php" target="_blank">
                                       
                                             <div class="col-md-6">
                                                <div class="form-group text-center">
                                                    <select class="form-control" name="s_months"  required="">
                                            <option value="%%">-Months Name-</option>
                                            <?php 
                                             
                                            for($i=1;$i<=12;$i++) {
                                                $monthName = date('F', mktime(0, 0, 0, $i, 10));
                                                if($i == date('m')) { $a='selected';} else { $a=''; }
                                                 $m_val =sprintf("%02d", $i);
                                                echo "<option $a value='$m_val'>$monthName</option>";
                                            } ?>
                                        </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group text-center">
                                                     <select class="form-control" name="s_year" required="">
                                            <option value="%%">-Years-</option>
                                            <?php 
                                            $cr_yr = date('Y'); 
                                            $pr_yr = $cr_yr-7;
                                            for($ii=$pr_yr;$ii<=$cr_yr;$ii++) { 
                                                if($ii == date('Y')) { $a1='selected';} else { $a1=''; }
                                                echo "<option $a1 value='$ii'>$ii</option>";
                                            } ?>
                                        </select>
                                                </div>
                                            </div>
                                              <div class="form-group mart30">
                                                <div class="form-action">
                                                    <div class="">
                                                        <input type="submit" name="submit" value="Click here to download sample CSV file." class="btn btn-default btn-outline">
                                                    </div>
                                                </div>
                                            </div>
                                             </form>
<!--                                            <div class="form-group">
                                                <a class="btn btn-default btn-outline" href="sample_employee_attendance.php" target="_blank">Click here to download sample CSV file.</a>
                                            </div>-->
                                        </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </li> 
        <!-- /common search -->
            
                <!--Add Customer Modal box-->
                <li class="cus-btn"><a data-toggle="modal" title="Attendance Punch-In" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
				<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Attendance Punch-In</h4>
                    </div>
                    <div class="modal-body">
                      <form class="form-horizontal" id="cusRes" action="attendance.php?p=1" method="post">
					 <!----------- STARTS : ADD CUSTOMER FORM ----------->  					 			  
					  <div class="form-body">
                      
                      <div class="form-group">
					   <label class="col-md-4 control-lable text-left">NAME/EMP.ID</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-user"></i>
                                </span>
                                <select class="form-control input-circle-right" id="emp_name " name="name" type="text" placeholder="Select Name/Emp.id" required>
                                    <option value="">NAME/EMP.ID</option><?php echo $emp_name ?></select>
								
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                              
							  </div>
                            </div>
                          </div>
						  
					<div class="form-group">
                            <label class="col-md-4 control-lable text-left">DATE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                    <input class="form-control input-circle-right" id="startdate" name="date" type="text"  required>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                              </div>
                            </div>
                          </div>	  
						  
					 <div class="form-group">
                            <label class="col-md-4 control-lable text-left">PUNCH-IN</label>
                            <div class="col-md-4">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-clock-o"></i>
                                </span>
                                  <input class="form-control input-circle-right" id="punch_in" name="in"  type="time"  required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                            <div class="col-md-4" style="color:#333">
                                <label>HH:MM AM/PM</label>
                            </div>
                          </div>
                         <div class="form-group">
                            <label class="col-md-4 control-lable text-left">PUNCH-OUT</label>
                            <div class="col-md-4">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-clock-o"></i>
                                </span>
                                <input class="form-control input-circle-right" id="punch_out" name="out" type="time" >
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_address"></span>
                              </div>
                            </div>
                           <div class="col-md-4" style="color:#333">
                                <label>HH:MM AM/PM</label>
                            </div>
                          </div>

                            <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                <input type="submit" name="upload" class="btn btn-circle blue" value="Submit" onclick="formValidJson()" />
								<input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>

						</form>
                      </div>
						</div>
					  </div>
					  </div>
					  </div>
					  </li>
					  
				 <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
			    <form action="download_aten.php" method="get">
					<input type="hidden" name="empcode" value="<?php if(isset($_REQUEST['empcode'])){echo $_REQUEST['empcode'];}else{echo '';} ?>">
					<input type="hidden" name="empname" value="<?php if(isset($_REQUEST['empname'])){echo $_REQUEST['empname'];}else{echo '';} ?>">
					<input type="hidden" name="s_date" value="<?php if(isset($_REQUEST['s_date'])){echo $_REQUEST['s_date'];}else{echo '';} ?>">
					<input type="hidden" name="e_date" value="<?php if(isset($_REQUEST['e_date'])){echo $_REQUEST['e_date'];}else{echo date('Y-m-d');} ?>">
					<button type="submit" title="Download Attendance" class="dow-btn"  value="Export attendance Details"><i class="fa fa-download"></i></button>
				</form>
			</li>     					  
					  
	      </ul>  
	
            </section>
      
       <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="attendance.php?p=1">
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control" name="empcode" id="empcode" >
                                    <option value="">-Employee Code-</option>
                                    <?php echo $ecode ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control" name="empname" id="empname" >
                                    <option value="">-Employee Name-</option>
                                    <?php echo $employee ?>
                                </select>
                            </div>
                        </div>
                        
                                           
                  
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="s_date" id="s_date_id" class="form-control" autocomplete="off" placeholder="Select Start Date">
                                <input type="hidden" name="p" value="1">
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
      
      
      
      
      
      
      
			
		<!--------Table Section Start----->	
			 <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Attendance Management
                        </div>
						 <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
					</div>  <!----Close Portlet Title--->    
    
   
   
   
                          
			<div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" style="overflow-x:scroll;">
                        <table class="table table-hover">
                           <thead>
                                   <tr>
						                <th>sno</th>
						                <th>Emp Id</th>
						                <th>Name</th>
					                    <th>Date</th>                                               
                                        <th>Punch-in</th>
					                    <th>Punch-out</th>
					                    <th>Work Hour</th>
					                    <th>Action</th>
                                                        
                                     </tr>
                             </thead>
                        </tbody>
			
			<?php
                        
            if (isset($_REQUEST['submit'])) {
//                if($_POST['s_date']!='')
//                {
//                  $sDate = date('Y-m-d',strtotime($_POST['s_date']));  
//                }
//                else{
//                    $sDate = date('Y-m'); 
//                    $sDate= $sDate."- 01";
//                }
             $sDate = date('Y-m-d',strtotime($_REQUEST['s_date']));  
            $eDate = isset($_REQUEST['e_date']) && $_REQUEST['e_date'] != NULL ? date('Y-m-d',strtotime($_REQUEST['e_date'])) : date('Y-m-d');                                        
//        $aaa = "(date between '" . $sDate . "' and '" . $eDate . "') and (name like '%" . $_REQUEST['empname'] . "%' and empid like '%" . $_REQUEST['empcode'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
       $aaa="";
            if($sDate){
            $aaa .= "(date between '" . $sDate . "' and '" . $eDate . "') and ";
        }
        if($_REQUEST['empname']){
            $aaa .= "name ='" . $_REQUEST['empname'] . "' and ";
        }
        if($_REQUEST['empcode']){
            $aaa .= "empid ='" . $_REQUEST['empcode'] . "' and ";
        } 
            $aaa .= "company_id='" . $_SESSION['company_id'] . "'";
        } 
            elseif (isset($_REQUEST['c_search'])) {
                $aaa = "(empid like '%" . $_REQUEST['keyword'] . "%' or name like '%" . $_REQUEST['keyword'] . "%' or date like '%" . $_REQUEST['keyword'] . "%' or punch_in like '%" . $_REQUEST['keyword'] . "%' or punch_out like '%" . $_REQUEST['keyword'] . "%'  or work_hour like '%" . $_REQUEST['keyword'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
            } 
           else {
               $to_day =date('Y-m-d');
        $aaa = "company_id='" . $_SESSION['company_id'] . "' and date='".$to_day."'";
            }
					
						   $qrytrans="select * from `attendance` where $aaa";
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
						
						$qrytrans="select * from `attendance` where $aaa order by id DESC limit $s,15";
//					     echo $qrytrans;
						    $rstrans = $conn->query($qrytrans);
					        $i=1;      /// intializing for row generation
							$o=0;
								  while ($rowtrans = $rstrans->fetch_assoc())
							{
							   
                              

								//$name = $rowtrans['name'];
								
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i;
                                                               $in_time = $rowtrans['punch_in'];
                                                               $out_time = $rowtrans['punch_out'];
                                                                $from_time = strtotime($in_time);
                                                                $to_time = strtotime($out_time);
                                                                $work_min = round(abs($to_time - $from_time) / 60,2);
                                                                $work_hour = $work_min / 60;
                                                                $work_min = $work_min % 60;
                                                                $work_hour = (int)$work_hour;
                                                                $work_min = (int)$work_min;
                                                                $work_hour = $work_hour.':'.$work_min;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
								echo'<td>'.$rowtrans['empid'].'<input type="hidden" value="'.$rowtrans['id'].'" id="id'.$j.'"></td>';
								//echo '<td><input class="wd100" type="text" readonly="readonly" name="name'.$j.'" id="name'.$j.'" value ="'.$rowtrans['name'].'"></td>';
								echo '<td>'.$rowtrans['name'].'</td>';
								echo '<td><input class="wd120" type="date" readonly="readonly" name="date'.$j.'" id="date'.$j.'" value ="'.$rowtrans['date'].'"></td>';
								//echo '<td>'.$rowtrans['date'].'</td>';
								echo '<td><input class="wd15" type="time" readonly="readonly" name="punch_in'.$j.'" id="punch_in'.$j.'" value ="'.date('H:i',strtotime($rowtrans['punch_in'])).'"></td>';
								//echo '<td>'.$rowtrans['punch_in'].'</td>';
								echo '<td><input class="wd15" type="time" readonly="readonly" name="punch_out'.$j.'" id="punch_out'.$j.'" value ="'.$rowtrans['punch_out'].'"></td>';
								echo '<td><span class="wd20" type="text" readonly="readonly" name="work_hour'.$j.'" id="work_hour'.$j.'">'.$work_hour.'</span></td>';
								//echo '<td>'.$rowtrans['punch_out'].'</td>';
								//echo '<td>'.$rowtrans['work_hour'].'</td>';
                                                                $query_name="SELECT sno FROM employee WHERE eid='".$rowtrans['empid']."' and company='". $_SESSION['company'] . "'";
                                                            $rs_name=$conn->query($query_name);
                                                            $row_name=$rs_name->fetch_assoc();
                                                            $emp_sno=$row_name['sno'];
								     $page_view_url ="emp_calendar.php?s_date=".date('Y-m')."-01&emp=".$emp_sno."&emp_code=".$rowtrans['empid'];      
								echo '<td style="width:120px;"><button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></button>
							    <button title="Delete" onclick="atten_del(this,'.$rowtrans["id"].')" id="btn'.$rowtrans['id'].'" class="btn btn-default btn-xs example3 .anc_trend" > <i class="fa fa-trash"></i></button>
								<button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-default btn-xs"><i class="fa fa-close"></i></button>
								<a href="'.$page_view_url.'" class="btn btn-default btn-xs" title="View"><i class="fa fa-eye"></i></a>'
                                                                        . '</td>';
								//echo '<td>'.$rowtrans['comment'].'</td>';
				
								echo '</tr>';
								
								$i++;
							}

							
						
						?>

				  </table>
				  
				</div>		<!----Portlet Table --->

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


				
				</div>    <!-----Close Portletbody---->
			
		
   </div>
   </div>
   </div>
   </div>
   </div>
   </section>

		
		
		
			
			
</div>    <!----Close Main Height----->
<?php include_once("footer.php"); ?>
   <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#startdate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#startdate').datepick();
$('#a_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#a_date').datepick();
$('#e_date_id').datepick();
});
</script>
<!--------------------starts : SELECT  --------------->
    <script src="plugins/ang/select/select2.full.min.js"></script>
 <!---------- Ends : SELECT2 LIST LIBRARY ----------------->
 
   <script type="text/javascript">
   //----------- STarts : SELECT  ==============
	$(".select2").select2();
	$(function() {
    var data = [
        [{id:0,text:'black'},{id:1,text:'blue'}],
        [{id:0,text:'9'},{id:1,text:'10'}]
    ];

    $('.select2').select2().on('change', function() {
        $('#value').select2({data:data[$(this).val()]});
    }).trigger('change');
	
   });
   //----------- Ends : SELECT  ================
   //----------- Starts : PF/ESI  ==============

   //----------- Ends : PF/ESI  ==============
  

  </script>


   
  <script src="js/attendanceScript.js"></script><!------------attendance Page Script ------------>  
    <script type="text/javascript" src="js/jquery-confirm.js"></script>
    <script type="text/javascript" >
         function atten_del(el,id)
               {
		        emp_id = id;
			    $.confirm({
				title: 'Confirm!',
				content: 'Are You sure to delete !',
				confirm: function()
				{
						
			$.ajax({
			type: "POST",
			url: "ajaxPages/atten_del.php",
		    async: false,
		    data: {datafor:'xxYzc',emp_id : emp_id,},                     
		   dataType: "text",
		   success: function(mdata)
		   {             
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

   
   
	 <?php
	//----------- STarts : SELECT  ==============
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
	//----------- Ends : SELECT  ================
  ///----------- Main Closing of chklgn
	 }
	 ?>        
      