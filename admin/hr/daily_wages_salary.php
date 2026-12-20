<?PHP  
include_once('chklogin.php');

        if ($val==1){
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Payroll Management/Daily Wages Salary', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);


// ===== HR Setting For Flat/Percentage ---
$hr_sett_info="select hra_type, edu_all_type from hr_setting where company_id='".$_SESSION['company_id']."' limit 1";
$hr_info = mysql_query($hr_sett_info, $db) or die (mysql_error($db));
$row_hr_info = mysql_fetch_assoc($hr_info);
$row_hr_num = mysql_num_rows($hr_info);
if($row_hr_num > 0){
    $hra_type = $row_hr_info['hra_type'];
    $edu_all_type = $row_hr_info['edu_all_type'];
} else {
    $hra_type = '0';
    $edu_all_type = '0';
}

$qrytrans="select gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'"; 
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)){    
   $gross_sal_cal=$rowtrans['gross_sal_cal'];
}
$gross_sal_cal = explode(",",$gross_sal_cal);

$qrytrans="select * from public_settings where company='".$_SESSION['company']."'"; 
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)){ 
   // Attendance Setting
   $weekly_off = $rowtrans['weekly_off'];
   $atten_set=$rowtrans['atten_set'];
   $basic_in_time = $rowtrans['Punch_in'];
   $basic_out_time = $rowtrans['Punch_out'];
   $basic_late_inc = $rowtrans['Punch_limit'];
   $late_early_count = $rowtrans['late_early_count'];
   $late_early_amt = $rowtrans['late_early_amt'];
   $late_early_amt1 = $rowtrans['late_early_amt1'];
   $overtime_appl = $rowtrans['overtime_appl'];
}
$to_time1 = strtotime($basic_in_time);
$from_time1 = strtotime($basic_out_time);
$per_day_working = round(abs($to_time1 - $from_time1) / 60,2);

// For Exta Income
$dayStartBefore1 = strtotime("-$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime1 = date('H:i:s', $dayStartBefore1);
$dayEndBefore1 = strtotime("+$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime1 = date('H:i:s', $dayEndBefore1);

// For Late Deduct
$dayStartBefore = strtotime("+$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime = date('H:i:s', $dayStartBefore);
$dayEndBefore = strtotime("-$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime = date('H:i:s', $dayEndBefore);


// $qrytra = "select name,eid from attendance where eid<>'' and company='". $_SESSION['company'] . "' order by name";
    $qrytra = "select name,eid from employee where eid<>'' and company='". $_SESSION['company'] . "' order by name";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $emp_name = '';
    $emp_code = '';
    while ($rst = mysql_fetch_assoc($rstr)) 
	{
        $emp_name .='<option value="' . $rst['name'] . '">' . $rst['name']. '</option>';
        $emp_code .='<option value="' . $rst['eid'] . '">' . $rst['eid'] . '</option>';
    }
       //-- Employees & Emp-Code Name Query 
//         $qrytra="select distinct(eid) from employee where company='".$_SESSION['company']."'" ;    
         $qrytra="select distinct(empid) from attendance where company_id='".$_SESSION['company_id']."' ORDER BY empid DESC" ;    
         $rstr = mysql_query($qrytra) or die (mysql_error($db));
         $employee = $ecode = '';
         while($rst = mysql_fetch_assoc($rstr))
         { 
             $ecode.='<option value="'.$rst['empid'].'" '.(($rst['empid']==$_GET['empcode'])?'selected="selected"':"").'>'.$rst['empid'].'</option>';
         }   
        $qrytra_name="select distinct(name) from attendance where company_id='".$_SESSION['company_id']."' ORDER BY name ASC" ;
//        $qrytra_name="select distinct(name) from employee where company='".$_SESSION['company']."'" ;
         $rstr_name = mysql_query($qrytra_name) or die (mysql_error($db));
         while($rst_name = mysql_fetch_assoc($rstr_name))
         {
             $employee.='<option value="'.$rst_name['name'].'" '.(($rst_name['name']==$_GET['empname'])?'selected="selected"':"").'>'.$rst_name['name'].'</option>';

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
            <li class="active">Daily Wages Salary</li>
          </ol>
        </section>
		         
        <section class="content-header">
            <h1> Daily Wages Salary </h1>
			
			<ul class="nav navbar-nav navbar-right">
            
                <li class="">
                    <form action="download_aten_extra.php" method="get">
                        <input type="hidden" name="empcode" value="<?php if(isset($_REQUEST['empcode'])){echo $_REQUEST['empcode'];}else{echo '';} ?>">
                        <input type="hidden" name="empname" value="<?php if(isset($_REQUEST['empname'])){echo $_REQUEST['empname'];}else{echo '';} ?>">
                        <input type="hidden" name="month" value="<?php if(isset($_REQUEST['month'])){echo $_REQUEST['month'];}else{echo date('m');} ?>">
                        <input type="hidden" name="year" value="<?php if(isset($_REQUEST['year'])){echo $_REQUEST['year'];}else{echo date('Y');} ?>">
                        <button type="submit" title="Download Extra Hour Attendance" class="dow-btn" name="submit" value="Export attendance Details"><i class="fa fa-download"></i></button>
                    </form>
                </li>  
                        
            </ul>  
	
            </section>
      
       <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="daily_wages_salary.php?p=1">
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control" name="empcode" id="empcode" >
                                    <option value="">-Employee Code-</option>
                                    <?php echo $emp_code ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control" name="empname" id="empname" >
                                    <option value="">-Employee Name-</option>
                                    <?php echo $emp_name ?>
                                </select>
                            </div>
                        </div>
                  
                        <input type="hidden" name="p" value="1">
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                          <select class="form-control form-control-sm select2" name="month">
                                <option value="">--Select Month--</option>
                                <option <?php if($_GET['month'] == '01'){ echo "selected"; } ?> value="01">January</option>
                                <option <?php if($_GET['month'] == '02'){ echo "selected"; } ?> value="02">February</option>
                                <option <?php if($_GET['month'] == '03'){ echo "selected"; } ?> value="03">March</option>
                                <option <?php if($_GET['month'] == '04'){ echo "selected"; } ?> value="04">April</option>
                                <option <?php if($_GET['month'] == '05'){ echo "selected"; } ?> value="05">May</option>
                                <option <?php if($_GET['month'] == '06'){ echo "selected"; } ?> value="06">June</option>
                                <option <?php if($_GET['month'] == '07'){ echo "selected"; } ?> value="07">July</option>
                                <option <?php if($_GET['month'] == '08'){ echo "selected"; } ?> value="08">August</option>
                                <option <?php if($_GET['month'] == '09'){ echo "selected"; } ?> value="09">September</option>
                                <option <?php if($_GET['month'] == '10'){ echo "selected"; } ?> value="10">October</option>
                                <option <?php if($_GET['month'] == '11'){ echo "selected"; } ?> value="11">November</option>
                                <option <?php if($_GET['month'] == '12'){ echo "selected"; } ?> value="12">December</option>
                              </select>
                            <!-- <input type="text" name="s_date" id="s_date_id" class="form-control" placeholder="Select Start Date"> -->
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                              <select class="form-control form-control-sm select2" name="year">
                              <option value="">--Select Year--</option>
                              <?php
                                $year = date('Y');
                                for ($x = $year; $x > ($year-10); $x--) { ?>
                                  <option <?php if($_GET['year'] == $x){ echo "selected"; } ?> value="<?=$x;?>"><?=$x;?></option>
                                <?php }
                              ?>
                            </select>
                            <!-- <input type="text" name="e_date" id="e_date_id" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date"> -->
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
                          <i class="fa fa-gift"></i> Daily Wages Salary 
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
                                        <th>Basic/Hour</th>
                                        <th>Working Hours</th>
                                        <th>Total Salary</th>           
                                     </tr>
                             </thead>
                        </tbody>
			
			<?php

if( !empty($_GET['month'])){
	$month = $_GET['month'];
} else {
    $month = date('m');
}
if( !empty($_GET['year'])){
	$year = $_GET['year'];
} else {
    $year = date('Y');
}  
$firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
$lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));

            if (isset($_REQUEST['submit'])) {

                $aaa="";
                if($_REQUEST['empname']){
                    $aaa .= "name ='" . $_REQUEST['empname'] . "' and ";
                }
                if($_REQUEST['empcode']){
                   $aaa .= "empid ='" . $_REQUEST['empcode'] . "' and ";
                } 
                $aaa .= "company ='" . $_SESSION['company'] . "'";
            } else {
                $aaa .= "company ='" . $_SESSION['company'] . "'";
            }
					
			$qrytrans="select * from `employee` where $aaa AND p_type = 'DailyWages'";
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
						
			$qrytrans="select * from `employee` where $aaa AND p_type = 'DailyWages' order by name ASC limit $s,15";
                         //echo $qrytrans;
						    $rstrans = $conn->query($qrytrans);
					        $i=1;      /// intializing for row generation
							$o=0;
							while ($rowtrans = $rstrans->fetch_assoc()){
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
								echo'<td>'.$rowtrans['eid'].'</td>';
								echo '<td>'.$rowtrans['name'].'</td>';
                                ?>
                                <td>
                                    <?php
                                    $monthNum = sprintf("%02s", $month);
                                     $monthName = date("F", strtotime(date($year-$month-01)));
                                    ?>
                                    <?=$month;?> <?=$year;?>
                                </td>
                                <td><?=$rowtrans['b_salary'];?></td>
                                <td>
                                    <?php
                                    $working_hour = 0;
                                    $current_date =date('Y-m-d');
                                    $search_twr = " 1";
                                    $search_twr = $search_twr . " AND date BETWEEN '".date("$year-$month-01")."' AND '".date("$year-$month-31")."' ";
                                    $search_twr = $search_twr . " AND company_id='" . $_SESSION['company_id'] . "'";
                                    $qry="SELECT SUM(work_hour) AS TotalWorkHours, SUM(work_minute) AS TotalWorkMinutes FROM attendance WHERE $search_twr AND empid = '".$rowtrans['eid']."'";
                                    $qry1 = $conn->query($qry);
                                    while ($row = $qry1->fetch_assoc()){
                                        echo $working_hour = $row['TotalWorkHours'];
                                        $TotalWorkMinutes = $row['TotalWorkMinutes'];
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $per_min_sal = ($rowtrans['b_salary']/60);
                                        echo ($TotalWorkMinutes*$per_min_sal);
                                    ?>
                                </td>
                                <?php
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



   
	 <?php
	//----------- STarts : SELECT  ==============
	
	//----------- Ends : SELECT  ================
  ///----------- Main Closing of chklgn
	 }
	 ?>  
      
        