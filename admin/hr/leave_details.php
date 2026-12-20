<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Manage Leave Details', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
        function sendsms_inventory($user_phone,$cu_msg,$user_api)
        {
           $number = urlencode($user_phone);
           $msg = urlencode($cu_msg); 
           $api = str_replace("[@number]",$number,$user_api);
           $api = str_replace("[@msg]",$msg,$api);

           $url2=$api;
           $aa=file_get_contents($url2);
        }
		
			 
        //-- Employees & Emp-Code Name Query 
         $qrytra="select distinct(user_id) from request_leave where company_id='".$_SESSION['company_id']."'" ;    
         $rstr = mysql_query($qrytra) or die (mysql_error($db));
         $employee = $ecode = '';
         while($rst = mysql_fetch_assoc($rstr))
         { 
             $ecode.='<option value="'.$rst['user_id'].'">'.$rst['user_id'].'</option>';

         }   
         $qrytra1="select distinct(eid),name from employee where company='".$_SESSION['company']."' AND (p_type != 'Resigned' OR p_type != 'Terminated' OR p_type != '') ORDER BY name ASC" ;    
         $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
        $ecode1 = '';
         while($rst1 = mysql_fetch_assoc($rstr1))
         { 
             $ecode1.='<option value="'.$rst1['eid'].'">'.$rst1['eid'].' [ '.$rst1['name'].' ]</option>';
           
         }   
      
        $qrytra_type="select distinct(type) from request_leave where company_id='".$_SESSION['company_id']."'" ;
         $rstr_type = mysql_query($qrytra_type) or die (mysql_error($db));
         while($rst_type = mysql_fetch_assoc($rstr_type))
         {
             $leave_type.='<option value="'.$rst_type['type'].'">'.$rst_type['type'].'</option>'; 

         } 


$qryClLimit="select cl_limit from public_settings where company='".$_SESSION['company']."'";  //	
$qryClLimit = mysql_query($qryClLimit, $db) or die (mysql_error($db));
while ($qryClLimit = mysql_fetch_array($qryClLimit)){
    $cl_limit=$qryClLimit['cl_limit'];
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
            <li class="active">Leave Details</li>
          </ol>
        </section>
           <section class="content-header">
            <h1>Leave Details</h1>
               <ul class="nav navbar-nav navbar-right">
            
               <!-- common search -->
         <li>  <form class="form-inline" method='get' action='leave_details.php?p=1' >
              <div class="form-group col-md-8">
                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                <input type="hidden" name="p" value="1">
            </div>
            <div class="form-group col-md-4">
                <button class="btn blue" type="submit" name="c_search">Search</button>
            </div>
        </form>
        </li>
        <!-- /common search -->       

		
    </section>
    
    <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="leave_details.php?p=1">
                       
                        <div class="col-md-3 no-padd-rht">
                            <div class="form-group">
                                <input type="hidden" name="p" value="1" />
                               <select class="form-control select2" name="empcode" id="empcode">
    <option value="">-Employee Code-</option>

    <?php
    $selected_empcode = isset($_GET['empcode']) ? $_GET['empcode'] : '';

    $query = "SELECT eid, name,sno 
				FROM employee 
				WHERE company = '".$_SESSION['company']."' 
				ORDER BY name ASC";
    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)) {

        $empcode = $row['eid'];
        $empname = $row['name'];
        $sno = $row['sno'];

        $selected = ($selected_empcode == $empcode) ? 'selected' : '';

        echo '<option value="'.$empcode.'" '.$selected.'>'.$empname.'('.$empcode.')'.'('.$sno.')</option>';
    }
    ?>
</select>
                            </div>
                        </div>
                    
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control select2" name="month" >
                                    <!--<option value="%%">-Months Name-</option>-->
                                    <?php
                                    if($_GET['month']){
                                       $cr_m = $_GET['month'];  
                                    }else{  $cr_m = date('m'); }                                    
                                    for($io=1;$io<13;$io++){
                                        $mon_name = date('F', mktime(0, 0, 0, $io, 10));                                        
                                        $sl_se=''; if($io ==$cr_m) { $sl_se='selected'; }
                                        $m_val =sprintf("%02d", $io);
                                        echo "<option $sl_se value='$m_val'>$mon_name</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>  
                        <div class="col-md-2">
                            <div class="form-group">
                                <select class="form-control select2" name="year" >
                                    <!--<option value="%%">-Years-</option>-->
                                    
                                    <?php 
                                     if($_GET['year']){
                                       $cr_y = $_GET['year'];  
                                    }else{  $cr_y = date('Y'); } 
                                    for($io=0;$io<13;$io++){
                                        $year_n = date('Y');
                                        $year_n1 =$year_n-$io;
                                         $sl_se=''; if($year_n1 ==$cr_y) { $sl_se='selected'; }
                                        echo "<option  $sl_se value='$year_n1'>$year_n1</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>  
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="submit" name="submit" value="Search" class="btn blue">
                            </div>
                        </div>
                    </form>
                    <div class="col-md-3">
                        <ul class="nav navbar-nav navbar-right">
                            
                       
                            <li>  <form action="download_leave_details.php" target="_blank" method="get">
                    <input name="empcode" value="<?php echo $_GET['empcode']; ?>" type="hidden">
                    <!--<input name="month" value="<?php echo sprintf("%02d", $cr_m); ?>" type="hidden">
                    <input name="year" value="<?php echo $cr_y; ?>" type="hidden">-->
					 <input name="month" value="<?php echo $_GET['month']; ?>" type="hidden">
					 <input name="year" value="<?php echo $_GET['year']; ?>" type="hidden">
                    <button type="submit" class="dow-btn" value="Export Customer Leave Details"><i class="fa fa-download"></i></button>
					
                </form></li>
                          <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Add Employee Opening Balance using Excel file</h4>
                                </div>
                                <div class="modal-body mart15">
                                    <form class="form-horizontal" method="post" action="import_opening_balance.php?p=1" enctype="multipart/form-data">
                                        <div class="form-body padlr20">
                                            <div class="form-group text-center">
                                                <input id="exampleInputFile1" type="file" name="file" title="Example : filename.csv " required>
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
                                                <a class="btn btn-default btn-outline" href="sample_opening_balance.php" target="_blank">Click here to download sample CSV file.</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </li> </ul>
                    </div>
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
                      <i class="fa fa-cogs"></i>Leave Details
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <style>
                           .te th{
                                text-transform: uppercase;
                            }
                        .table>thead>tr>th, .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td {
                                border: 1px solid #ddd;
                           }
                        </style>
                        <table class="table table-border"  >
                         <tr>
                             <th rowspan="2">sno</th>
                            <th rowspan="2">Emp.Id</th>
                            <th rowspan="2">Employee Name</th>
                            <th rowspan="2">Designation</th>
                            <th colspan="6">Opening Balance</th>
                            <th colspan="6">Leave Availed</th>
                            <th colspan="6">Closing Balance</th> 
                        </tr>
                        <tr class="te"> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                        </tr>
						<?php
//                                                 function current_leave($emp_id,$date_c,$l_type){
//                                                    $re_days=0;
//                                                    $aaa="emp_id ='$emp_id' and add_date like '%$date_c%'";
//                                                    echo $qrytran_1="select sum($l_type) as total_d from `leave_details` where ".$aaa;
//                                                    $rstran_s1 = $conn->query($qrytran_1);
//                                                    while ($row1 = $rstran_s1->fetch_assoc())
//                                                    {
//                                                        $re_days =$row1['total_d'];
//                                                    }
//                                                     if(!$re_days){$re_days=0;} 
//                                                     return  $re_days; 
//                                                }
                                                $date_c = date('Y-m');
                                                $date_c2 = date('Y-m-d');
					 if(isset($_GET['submit']))  {
                                             $aaa='';
                                             if($_GET['empcode']){
                                                 $aaa .= "eid ='" . $_GET['empcode'] . "' and ";
                                             }
                                            $aaa .= "company='" . $_SESSION['company'] . "'";
                                            $checked = '';
                                            $date_c = $_GET['year']."-".$_GET['month']; //date('Y-m');
                                             $a_date = $_GET['year']."-".$_GET['month']."-".date('d');
                                            $date_c2 =date("Y-m-t", strtotime($a_date));
                                           //date('Y-m-d');
                                        }
                                        elseif (isset($_GET['c_search'])) {
                                            $aaa = " 1 AND (eid like '%" . $_GET['keyword'] . "%' OR name like '%" . $_GET['keyword'] . "%') and company='" . $_SESSION['company'] . "'";
                                        }  
                                        else{
//                                            $aaa="company_id='".$_SESSION['company_id']."'";
                                            $aaa="company='".$_SESSION['company']."'";
                                            $checked = '';
                                        }
                                        function old_leave(){
                                            
                                        }
                                       
//                                        $aaa="company='".$_SESSION['company']."'";
                                          $qrytrans="select * from `employee` where ".$aaa." AND (p_type != 'Resigned' AND p_type != 'Terminated' AND p_type != '') ";
//						$qrytrans="select * from `request_leave` where company_id='".$_SESSION['company_id']."'";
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
                    $qrytrans="select * from `employee` where ".$aaa."  AND (p_type != 'Resigned' AND p_type != 'Terminated' AND p_type != '') order by sno desc limit $s,15";
$rstrans = $conn->query($qrytrans);
                $i=1;  
$o=0;
                while ($rowtrans = $rstrans->fetch_assoc())
{ 
                            $re_days=0; 
                            $emp_id = $rowtrans['sno'];

                            


            
// Opening Balannce  
$opening_cl = $opening_pl = $opening_sl = $opening_lwp = $opening_pal = $opening_mal = 0; 

$cl = $pl = $sl = $lwp = $pal = $mal = $pl_last_year =0;
$cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = $pl_last_year_dr =0;

if(!empty($_GET['month'])){
    $mnts = ($_GET['month']-1);
    $curr_mnts = $_GET['month'];
    if($mnts < 10){
        $mnts = '0'.$mnts;
    } else {
        $mnts = $mnts;
    }
    $yrs = $_GET['year'];
    $prev_yrs = ($_GET['year']-1);
    $stat_date_year = date("$yrs-01-01");
	
    $last_date_prv_month = date("$yrs-$mnts-d", strtotime("last day of this month"));
    $curr_month_one = date("$yrs-$curr_mnts-01");
    // $curr_month_last = date("$yrs-$curr_mnts-d", strtotime("last day of this month"));
	$curr_month_last = date('Y-m-d', strtotime("last day of $yrs-$curr_mnts"));
	
    $prev_yrs_frst = date("$prev_yrs-01-01");
    $prev_yrs_last = date("$prev_yrs-12-31");
} else {
    $prev_yrs = date("Y",strtotime("-1 year"));
    $stat_date_year = date('Y-01-01');
    $last_date_prv_month = date('Y-m-d', strtotime('last day of previous month'));
    $curr_month_one = date("Y-m-01");
    $curr_month_last = date("Y-m-d");
    $prev_yrs_frst = date("$prev_yrs-01-01");
    $prev_yrs_last = date("$prev_yrs-12-31");
}

// Last Year pl get
$qrytran_2="select pl_cr, pl_dr from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$prev_yrs_frst' AND leave_months <= '$prev_yrs_last'  )";
$rstran_s2 = $conn->query($qrytran_2);
while ($row2 = $rstran_s2->fetch_assoc()) {
    $pl_last_year +=$row2['pl_cr'];  
    $pl_last_year_dr +=$row2['pl_dr'];
}

$last_year_pl_remain = ($pl_last_year - $pl_last_year_dr);
if($cl_limit < $last_year_pl_remain){
    $nxt_year_fwd = $cl_limit;
} else {
    $nxt_year_fwd = $last_year_pl_remain;
}
// Last Month Credit - debit
  //$qrytran_2="select * from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$stat_date_year' AND leave_months <= '$last_date_prv_month'  )";
  // $qrytran_2 = "
// SELECT 

    // DATE_FORMAT(leave_months,'%Y-%m') as leave_month,

    // IF((SUM(cl_cr) - SUM(cl_dr)) < 0,0,(SUM(cl_cr) - SUM(cl_dr))) as cl_balance,

    // IF((SUM(pl_cr) - SUM(pl_dr)) < 0,0,(SUM(pl_cr) - SUM(pl_dr))) as pl_balance,

    // IF((SUM(sl_cr) - SUM(sl_dr)) < 0,0,(SUM(sl_cr) - SUM(sl_dr))) as sl_balance,

    // IF((SUM(lwp_cr) - SUM(lwp_dr)) < 0,0,(SUM(lwp_cr) - SUM(lwp_dr))) as lwp_balance,

    // IF((SUM(pal_cr) - SUM(pal_dr)) < 0,0,(SUM(pal_cr) - SUM(pal_dr))) as pal_balance,

    // IF((SUM(mal_cr) - SUM(mal_dr)) < 0,0,(SUM(mal_cr) - SUM(mal_dr))) as mal_balance

// FROM leave_details

// WHERE company_id = '".$_SESSION['company_id']."'
// AND emp_id = '$emp_id'
// AND leave_months >= '$stat_date_year'
// AND leave_months <= '$last_date_prv_month'

// GROUP BY DATE_FORMAT(leave_months,'%Y-%m')
// ";
$qrytran_2 = "
SELECT 
    DATE_FORMAT(leave_months,'%Y-%m') as leave_month,

    SUM(cl_cr) as cl_cr,
    SUM(cl_dr) as cl_dr,

    SUM(pl_cr) as pl_cr,
    SUM(pl_dr) as pl_dr,
    
    SUM(sl_cr) as sl_cr,
    SUM(sl_dr) as sl_dr,
    
    SUM(lwp_cr) as lwp_cr,
    SUM(lwp_dr) as lwp_dr,
    
    SUM(pal_cr) as pal_cr,
    SUM(pal_dr) as pal_dr,
    
    SUM(mal_cr) as mal_cr,
    SUM(mal_dr) as mal_dr

FROM leave_details

WHERE company_id = '".$_SESSION['company_id']."'
AND emp_id = '$emp_id'
AND leave_months >= '$stat_date_year'
AND leave_months <= '$last_date_prv_month'

GROUP BY DATE_FORMAT(leave_months,'%Y-%m')
ORDER BY leave_month ASC
";

$rstran_s2 = $conn->query($qrytran_2);

/* Opening balances */
$cl  = 0;
$pl  = 0;
$sl  = 0;
$lwp = 0;
$pal = 0;
$mal = 0;

while ($row2 = $rstran_s2->fetch_assoc()) { 

    // Monthly balance calculation
    $cl  = $cl + $row2['cl_cr']  - $row2['cl_dr'];
    $pl  = $pl + $row2['pl_cr']  - $row2['pl_dr'];
    $sl  = $sl + $row2['sl_cr']  - $row2['sl_dr'];
    $lwp = $lwp + $row2['lwp_cr'] - $row2['lwp_dr'];
    $pal = $pal + $row2['pal_cr'] - $row2['pal_dr'];
    $mal = $mal + $row2['mal_cr'] - $row2['mal_dr'];

    /*
      If balance becomes negative,
      deduct from salary and reset to 0
    */
    if($cl < 0){
        $cl = 0;
    }

    if($pl < 0){
        $pl = 0;
    }

    if($sl < 0){
        $sl = 0;
    }

    if($lwp < 0){
        $lwp = 0;
    }

    if($pal < 0){
        $pal = 0;
    }

    if($mal < 0){
        $mal = 0;
    }
}

/*
$cl  = Opening CL balance of current month
$pl  = Opening PL balance of current month
etc.
*/
// echo '$cl'.$cl;
// Current month leave
$cl1 = $pl1 = $sl1 = $lwp1 = $pal1 = $mal1 = "0";
$cl_dr1 = $pl_dr1 = $sl_dr1 = $lwp_dr1 = $pal_dr1 = $mal_dr1 = "0";
   $qrytran_21="select * from `leave_details` where 1 AND `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$curr_month_one' AND leave_months <= '$curr_month_last' ) ";
$rstran_s21 = $conn->query($qrytran_21);
while ($row21 = $rstran_s21->fetch_assoc()) { 
    $cl1 +=$row21['cl_cr']; 
    $pl1 +=$row21['pl_cr']; 
    $sl1 +=$row21['sl_cr']; 
    $lwp1 +=$row21['lwp_cr']; 
    $pal1 +=$row21['pal_cr']; 
    $mal1 +=$row21['mal_cr'];
    $cl_dr1 +=$row21['cl_dr']; 
    $pl_dr1 +=$row21['pl_dr']; 
    $sl_dr1 +=$row21['sl_dr']; 
    $lwp_dr1 +=$row21['lwp_dr']; 
    $pal_dr1 +=$row21['pal_dr']; 
    $mal_dr1 +=$row21['mal_dr']; 
}
//====
//$cl_cr_dr = ($cl - $cl_dr);
 $cl_cr_dr = $cl;
if($cl_cr_dr <= 0){
    $cl_cr_dr = 0;
} else {
    $cl_cr_dr = $cl_cr_dr;
}
//echo $cl1;
 //echo $cl_cr_dr;
$opening_cl = ($cl_cr_dr + $cl1);
//==


//$pl_cr_dr = ($pl - $pl_dr);
$pl_cr_dr = $pl;
if($pl_cr_dr <= 0){
    $pl_cr_dr = 0;
} else {
    $pl_cr_dr = $pl_cr_dr;
}
$opening_pl = ($pl_cr_dr + $pl1 + $nxt_year_fwd);
//==
//$sl_cr_dr = ($sl - $sl_dr);
$sl_cr_dr = $sl;
if($sl_cr_dr <= 0){
    $sl_cr_dr = 0;
} else {
    $sl_cr_dr = $sl_cr_dr;
}
$opening_sl = ($sl_cr_dr + $sl1);
//==
//$lwp_cr_dr = ($lwp - $lwp_dr);
$lwp_cr_dr = $lwp;
if($lwp_cr_dr <= 0){
    $lwp_cr_dr = 0;
} else {
    $lwp_cr_dr = $lwp_cr_dr;
}
$opening_lwp = ($lwp_cr_dr + $lwp1);
//==
$pal_cr_dr = $pal;
if($pal_cr_dr <= 0){
    $pal_cr_dr = 0;
} else {
    $pal_cr_dr = $pal_cr_dr;
}
$opening_pal = ($pal_cr_dr + $pal1);
//==
$mal_cr_dr = $mal;
if($mal_cr_dr <= 0){
    $mal_cr_dr = 0;
} else {
    $mal_cr_dr = $mal_cr_dr;
}
$opening_mal = ($mal_cr_dr + $mal1);

                                                                 
                                                                
                                                            
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i; 
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';								
							    echo '<td>'.$rowtrans['eid'].'</td>';
							    echo '<td>'.$rowtrans['name'].'</td>'; 
							    echo '<td>'.$rowtrans['designation'].'</td>'; 
							    echo '<td>'.$opening_cl.'</td>'; 
							    echo '<td>'.$opening_pl.'</td>'; 
							    echo '<td>'.$opening_sl.'</td>'; 
							    echo '<td>'.$opening_lwp.'</td>'; 
							    echo '<td>'.$opening_pal.'</td>'; 
							    echo '<td>'.$opening_mal.'</td>';  
							    echo '<td>'; ?>

                               
                                
                                <?php echo $cl_dr1.'</td>'; 
							    echo '<td>'.$pl_dr1.'</td>'; 
							    echo '<td>'.$sl_dr1.'</td>'; 
							    echo '<td>'.$lwp_dr1.'</td>'; 
							    echo '<td>'.$pal_dr1.'</td>'; 
							    echo '<td>'.$mal_dr1.'</td>';                                                           
                                echo '<td>'.($opening_cl-$cl_dr1).'</td>'; 
							    echo '<td>'.($opening_pl-$pl_dr1).'</td>'; 
							    echo '<td>'.($opening_sl-$sl_dr1).'</td>'; 
							    echo '<td>'.($opening_lwp-$lwp_dr1).'</td>'; 
							    echo '<td>'.($opening_pal-$pal_dr1).'</td>'; 
							    echo '<td>'.($opening_mal-$mal_dr1).'</td>'; 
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
<?php 
 include_once("footer.php"); 
 ?>
  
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
 