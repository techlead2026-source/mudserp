<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         
		if (isset($_POST['upload']))
		{ 
		$query1="insert into `leave`(`type`,`comment`,`s_date`,`e_date`,`company_id`)VALUES('".$_POST['emp_lev']."','".$_POST['lev_com']."','".$_POST['s_date']."','".$_POST['e_date']."','".$_SESSION['company_id']."')";
		//echo "$query1";
		$rstrans = $conn->query($query1);
		print'<script>alert ("leave successfully added");window.location="calender.php?p=1";</script>';  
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
            <li class="active">Leave Calendar</li>
          </ol>
        </section>
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="calender.php?p=1">
					<input type="hidden" name="p" value="1">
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
           
                </div>
            </div> 
        </div>              
    </section>
          <section class="leave-list">
		   <div class="container-fluid">
            <div class="row">
              <div class="col-md-6 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Leave Calendar
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
         <!-- <div class="container-fluid">
            <div class="row">
              <div class="col-md-6 col-sm-12 col-xs-12">
                
				 <div class="portlet box yellow">
                <div class="box box-primary no-border-radius">
                  <div class="portlet-title">
                    <div class="caption pull-left">
					<i class="fa fa-cogs"></i>Leave Calendar
                     
                    </div>
                    
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">-->
                        <table class="table table-bordered "  >
                         <tr>
						 <th>SNO</th>
						 <th>FROM DATE</th>
						 <th>TO DATE</th>
                      <th>NO. OF DAYS</th>
					  <th>LEAVE REMARKS</th>
					  
					  
						</tr>
						<?php
					
						$qrytrans="select * from `leave` where company_id='".$_SESSION['company_id']."'";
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
						
						$qrytrans="select * from `leave` where company_id='".$_SESSION['company_id']."' order by id limit $s,15";
					     //echo $qrytrans;
						 $rstrans = $conn->query($qrytrans);
					$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = $rstrans->fetch_assoc())
							{
							   $startdate=strtotime($rowtrans['s_date']);
							   $enddate=strtotime($rowtrans['e_date']);
							   $no_of_days=($enddate-$startdate)/(60*60*24)+1;
								$name = $rowtrans['name'];
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
								echo '<td>'.$rowtrans['s_date'].'</td>';
								echo '<td>'.$rowtrans['e_date'].'</td>';
							    echo '<td>'.$no_of_days.'</td>';
								echo '<td>'.$rowtrans['comment'].'</td>';
								
								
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
                    <div class="row">
                      <div class="col-md-5 col-sm-12">
                       
                      </div>
                      
                  </div>
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
				
				 </div>
                 
			 
			    <div class="col-md-6 col-sm-12 col-xs-12">
				<div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Leave Record 
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
				
				<!--<div class="portlet box yellow">
				 <div class="box box-primary no-border-radius">
			
				 <div class="portlet-title">
				 <i class="fa fa-cogs"></i>Leave Type
				 
				 </div> 
                <div class="portlet-body" style="display: block;">-->
				 <table class="table table-bordered table-hover"  >
                         <tr>
						 <th>EMP. ID</th>
                      <th>CL</th>
					  <th>PL</th>
					  <th>SL</th>
					  <th>LWP</th>
					   <th>PAL</th>
					   <th>MAL</th>
					   </tr>
					  <?php
//                                         
                                          $condition="eid='".$_SESSION['user_id']."'";	
//					  
					   $qrytrans="select * from `employee` where $condition";
$rstrans = $conn->query($qrytrans);
                $i=1;  
$o=0;
               $rowtrans = $rstrans->fetch_assoc();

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
// $qrytran_2="select * from `leave_details` where `company_id` = '".$_SESSION['company_id']."' 
// AND emp_id ='$emp_id' and (leave_months >= '$stat_date_year' AND 
// leave_months <= '$last_date_prv_month'  )";


// $qrytran_2 = "
// SELECT 
    // DATE_FORMAT(leave_months,'%Y-%m') as leave_month,

    // SUM(cl_cr) as cl_cr,
    // SUM(cl_dr) as cl_dr,

    // SUM(pl_cr) as pl_cr,
    // SUM(pl_dr) as pl_dr,
	
	 // SUM(sl_cr) as sl_cr,
    // SUM(sl_dr) as sl_dr,
	
	 // SUM(lwp_cr) as lwp_cr,
    // SUM(lwp_dr) as lwp_dr,
	
	// SUM(pal_cr) as pal_cr,
    // SUM(pal_dr) as pal_dr,
	
	// SUM(mal_cr) as mal_cr,
    // SUM(mal_dr) as mal_dr

// FROM leave_details

// WHERE company_id = '".$_SESSION['company_id']."'
// AND emp_id = '$emp_id'
// AND leave_months >= '$stat_date_year'
// AND leave_months <= '$last_date_prv_month'

// GROUP BY DATE_FORMAT(leave_months,'%Y-%m')
// ORDER BY leave_month ASC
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
$cl_cr_dr = $cl;
if($cl_cr_dr <= 0){
    $cl_cr_dr = 0;
} else {
    $cl_cr_dr = $cl_cr_dr;
}
$opening_cl = ($cl_cr_dr + $cl1);
//==


$pl_cr_dr = $pl;
if($pl_cr_dr <= 0){
    $pl_cr_dr = 0;
} else {
    $pl_cr_dr = $pl_cr_dr;
}
$opening_pl = ($pl_cr_dr + $pl1 + $nxt_year_fwd);
//==
$sl_cr_dr = $sl;
if($sl_cr_dr <= 0){
    $sl_cr_dr = 0;
} else {
    $sl_cr_dr = $sl_cr_dr;
}
$opening_sl = ($sl_cr_dr + $sl1);
//==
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
							?>
							
							<tr>
							<td><?php echo $rowtrans['eid']?></td>
							<td><?php echo $opening_cl-$cl_dr1?></td>
							<td><?php echo $opening_pl-$pl_dr1?></td>
							<td><?php echo $opening_sl-$sl_dr1?></td>
							<td><?php echo $opening_lwp-$lwp_dr1?></td>
							<td><?php echo $opening_pal-$pal_dr1?></td>
							<td><?php echo $opening_mal-$mal_dr1?></td>
							</tr>
						
                        </table>
						</div>
				 </div>
				 </div>
				</div> 
            </div>
          </div>
	
		
				 
        </section>
      </div>
<!-- End : Your page Content -->

<?php 
 include_once("footer.php"); 
 ?>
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
 