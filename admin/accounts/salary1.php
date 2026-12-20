<?php 
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payroll Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

	 $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
	 
	 $qrytra="select * from employee where p_type='Internal' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
	  $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	 
	
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		
		if(isset($_GET['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}
if(isset($_GET['search']))
  {
	  $aaa="where date between '".$s_date."' and '".$e_date."' and name like '%".$_GET['userid']."%' and sno like '%".$_GET['sid']."%' and company='".$_SESSION['company']."' and b_id=0";
	  
  }
  else {
	  $aaa="where company='".$_SESSION['company']."' and b_id=0";
	
  }
		
 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
			<li class="active">Prepared Salaries</li>
          </ol>
        </section>
		
        <section class="content-header">
          <h1>Prepared Salaries</h1>
        </section>
        <!--
		<section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                      <a href="salary.php?p=1">Prepared Salaries</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>
		-->
          <div class="container-fluid">
            <div class="row">
                <!--puc logs-->
                <div id="pur-logs">
                  <div class="col-md-12 col-sm-12">
                    <div class="bill-form extpad">
                      <form class="form-body" method="get" action="salary.php?p=1">
                        <div class="col-md-2 no-padding">
                          <div class="form-group mar-zero">
                            <input type="hidden" name="p" value="1">
							<input type="text" name="sid" id="sid" class="form-control" placeholder="Enter Salary ID">
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <input type="hidden" name="p" value="1">
                            <select name="userid" id="userid" class="form-control"><option value="">Select Employee Name</option><?php echo $employee ?></select>
			  </div>
                        </div>
                       <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                              <button type="submit" name="search" class="btn btn-primary btn-block no-border-radius">Search</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <div class="container-fluid">
                    <div class="row">
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info blue">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info red">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info green">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info purple">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info blue">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info red">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-shopping-cart"></i>
                          Prepared Salaries
                        </div>
                      </div>
                      <div class="portlet-body">
                        <div class="table-scrollable">
                          <table class="table table-hover">
                            <thead>
                              <tr>
                                <th>Salary ID</th>
                                <th>Employee Name</th>
                                <th>Date</th>
                                <th>Basic Sal</th>
                                <th>HRA</th>
                                <th>Edu. Allw.</th>
                                <th>Transp.Allw.</th>
                                <th>Incent.</th>
                                <th>Bonus</th>
                                <th>PSS</th>
                                <th>PF Deduct.</th>
                                <th>ESI</th>
                                <th>TDS/Tax Deduct.</th>
                                <th>Other Deduct.</th>
                                <th>NPL Deduct.</th>
                                <th>Net Pay. Sal</th>
                                <th>Salary Slip</th>
                                <th>Remark</th>
                                <th>Delete</th>
                              </tr>
                            </thead>
                            <tbody>
                            
<?php

$qrytrans="select * from salary $aaa";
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
$qrytrans="select * from salary $aaa order by date DESC limit $s,15";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    $qry_exp="select sno from employee where name='".$rowtrans['name']."' and company='".$_SESSION['company']."'";
	$rs_exp=mysql_query($qry_exp) or die(mysql_error($db));
	$row_exp=mysql_fetch_array($rs_exp);
		
    echo"<tr><td>".$rowtrans['sno']."</td><td><a data-toggle='modal' href='sal_details.php?id=".$row_exp['sno']."' data-target='#myModalSal' data-backdrop='static' data-keyboard='false'>".$rowtrans['name']."</a></td><td>".date('d-m-Y',strtotime($rowtrans['date']))."</td>";

    echo "<td>".$rowtrans['basic']."</td>";

    echo "<td>".$rowtrans['hra']."</td>";

   echo"<td>".$rowtrans['ea']."</td><td>".$rowtrans['ta']."</td>";

    echo "<td>".$rowtrans['incentive']."</td><td>".$rowtrans['bonus']."</td><td>".$rowtrans['pss']."</td><td  style='text-align:left;'>".$rowtrans['pf']."</td>";
	echo"<td>".$rowtrans['esi']."</td><td>".$rowtrans['tds']."</td><td>".$rowtrans['other']."</td>";
	echo"<td>".$rowtrans['npl']."</td><td>".$rowtrans['nsc']."</td><td><a href=print_salary.php?sno=".$rowtrans['sno']." target='_blank'>Print Slip</a></td>";
	echo"<td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,30)."</td><td><a href=dlt_salary.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."><span class='btn btn-primary btn-sm fa fa-remove'></span></a></td></tr>";
    
    $i++;
}


?>
                            </tbody>
                          </table>
                        
                        </div>
<!-- Modal for salary details-->
     <div class="modal fade" id="myModalSal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-sm" style="position:fixed; top:0; right:20px;">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
 </div>
 <!-- /.modal -->
                          <!-- Pagination code starts-->
                                                          <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            } echo "Showing $start to $end of $a entries"; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
    $pag = 'p=' . $_REQUEST['p'];
    $lop = $_REQUEST['p'] - 1;
    $pop = $_REQUEST['p'] + 1;
    $amla = 'p=' . $lop;
    $amlp = 'p=' . $pop;
    $frt = 'p=1';
    $lst = 'p=' . $max;

    echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
    if ($_REQUEST['p'] > 1) {

        echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
    }
    for ($i = 1; $i <= $max; $i++) {
        if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
            $pag = 'p=' . $_REQUEST['p'];
            $aml = 'p=' . $i;
            if ($i == $_REQUEST['p']) {
                $active = 'active';
            } else {
                $active = '';
            }
            echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
            echo $i;

            echo "</a></li>";
        }
    }

    if ($_REQUEST['p'] < $max) {
        echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
    }

    echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
    ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                          <!-- Pagination code ends -->
                      </div>
                        
                    </div>
                  
                  </div>
                </div>
              </div>
          </div>
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once("footer.php"); ?>
    <?php
} //end of check login if condition
?>
