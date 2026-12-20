<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Borrowing List Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	  $qrytra="select * from employee where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus="";
      $cus.='<option value="">---- Employee ----</option>';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
      $cus.='<option value="">---- Customers ----</option>';
	  $qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
      $cus.='<option value="">---- Vendors ----</option>';
	  $qrytra="select * from vendor where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	  
	  
	  $qry_type="select distinct acc_t from borrowing where company_id='".$_SESSION['company_id']."' and acc_t<>''";
      $rs_type=mysql_query($qry_type) or die (mysql_error($db));
      $t_type='';
	  while($row_type = mysql_fetch_assoc($rs_type))
      {
          $t_type.='<option>'.$row_type['acc_t'].'</option>';		  
      }
	  
	  
	  $qry_level="select level from user where userid='".$_SESSION['user_id']."'";
	  $rs_level=mysql_query($qry_level,$db) or die(mysql_error($db));
	  $row_level=mysql_fetch_array($rs_level);
	  $level=$row_level['level'];
	  
	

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
if(isset($_GET['submit']))
{
  
  $aaa="date between '".$s_date."' and '".$e_date."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and sno like '%".$_GET['t_id']."%' and acc_t like '%".$_GET['t_type']."%' and company_id='".$_SESSION['company_id']."' and (acc_t<>'Bank Payment' and acc_t<>'Bank Income')";
  
}
else {
  $aaa="company_id='".$_SESSION['company_id']."' and (acc_t<>'Bank Payment' and acc_t<>'Bank Income')";

}
			  
$qrytrans="select * from borrowing where $aaa order by date";
$result1=  mysql_query($qrytrans);
			  
$qrytrans1="select sum(payment) as payment from borrowing where $aaa and trans_type='20'";
$rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
$rowtrans1 = mysql_fetch_array($rstrans1);
$investment=0.00+$rowtrans1['payment'];

$qrytrans2="select sum(payment) as payment from borrowing where $aaa and trans_type='17'";
$rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
$rowtrans2 = mysql_fetch_array($rstrans2);
$loan=0.00+$rowtrans2['payment'];   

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
                <li><a href="banking.php">Banking</a></li>
                <li><a href="banking_ob.php">Add Finance and Opening </a></li>
                <li class="active">Finance and Opening</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>List Finance and Opening</h1>
            <ul class="nav navbar-nav navbar-right">
              <li class="cus-btn"><a href="banking_ob.php"><i class="fa fa-plus"></i></a> </li>
              <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="borrowing_list_download.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="t_id" value="<?php echo $_GET['t_id']; ?>">
                        <input type="hidden" name="t_type" value="<?php echo $_GET['t_type']; ?>">
                        <input type="hidden" name="userid" value="<?php echo $_GET['userid']; ?>">
                        <input type="hidden" name="bank" value="<?php echo $_GET['bank']; ?>">
                        <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
                        <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>">
                        <button type="submit" name="submit" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
                    
                </ul>
        </section>
        <!-- BEGIN TAB SECTION-->
      <!---  <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="nav nav-tabs">
                         <li class="">
                                <a href="borrowing_add.php?p=1">Add Bank Transactions</a>
                            </li>    
                         <li class="active">
                                <a href="borrowing_list.php?p=1">List Bank Transactions</a>
                            </li>
                        <li class="">
                                <a href="banking.php?p=1">Banking Logs</a>
                            </li>
                           
                           
                            <li class="">
                                <a href="banking_ob.php?p=1">Add Opening Balance</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>  -->
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="borrowing_list.php?p=1">
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input type="text" name="t_id" id="t_id" class="form-control" placeholder="TransID">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="t_type" class="form-control"><option value="%%">Trans-Type</option><?php echo $t_type; ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
									<select name="userid" id="userid" class="form-control">
									<option value="%%">Select Name</option>
									<?php echo $cus; ?>
									</select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <select name="bank" id="bank" class="form-control" placeholder="Bank Details"><option value="%%">Select Bank</option><?php echo $bank ?></select>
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
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </div>

					<div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="col-md-5 col-md-offset-7">   
                        <div class="form-group">
                                <button class="btn btn-success">Total Investment: <?php echo $currency.' '.number_format($investment,2); ?></button>
                                <button class="btn blue">Total Loan: <?php echo $currency.' '.number_format($loan,2); ?></button>
                            </div>
                            </div>
<!--                            <div class="col-md-4 no-padd-rht">
                            <div class="form-group">
                                <button class="btn blue">Total Loan: <?php echo $currency.' '.number_format($loan,2); ?></button>
                            </div>
                            </div>-->

                    </div>                    

					<div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>List Finance and Opening
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr>
                                              <th>Trans-Id</th>
                                                <th>Trans-Type</th>
                                                <th>Name(Cr/Dr)</th>
                                                <th>Bank Name</th>
                                                <th>Date</th>
                                                <th>Cheque/Draft No</th>
                                                <th>Account For</th>
                                                <th>Amount(<?php echo $currency; ?>)</th>
                                                <th>Amount Paid</th>
                                                <th>Interest Paid</th>
                                                <!--<th>Edit</th>-->
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
	$qrytrans = "select * from borrowing where $aaa order by date";
    $result1 = mysql_query($qrytrans);
    $a = mysql_num_rows($result1);
    $max = ceil($a / 15);
    if (isset($_GET['p'])) {
        if ($_GET['p'] < 1) {
            $p = 1;
        } else {
            $p = $_REQUEST['p'];
        }
    } else {
        $p = 1;
    }

    if ($p >= $max) {
        if ($p == 1) {
            $q = $r = 1;
        } else {
            $q = $p - 1;
            $r = $p;
        }
    } elseif ($p == "1") {
        $q = $p;
        $r = $p;
    } else {
        $q = $p - 1;
        $r = $p;
    }

    $s = ($p - 1) * 15;
    $t = ($r * 15);
    $qrytrans = "select * from borrowing where $aaa order by date DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        if($rowtrans['acc_t']=='Investment' or $rowtrans['acc_t']=='Withdraw' or $rowtrans['acc_t']=='Advance Paid')
	{
		$crdr = '(Dr)';
	}
	else if($rowtrans['acc_t']=='Loan Fund' or $rowtrans['acc_t']=='Deposit' or $rowtrans['acc_t']=='Advance Received')
	{
		$crdr = '(Cr)';
	}
	else if($rowtrans['type']==1 or $rowtrans['type']==5 or $rowtrans['type']==6)
	{
		$crdr = '(Cr)';
	}
	else if($rowtrans['type']==2 or $rowtrans['type']==3 or $rowtrans['type']==4)
	{
		$crdr = '(Dr)';
	}
        else if($rowtrans['trans_type']==25)
	{
            if($rowtrans['acc_n']=='Deposit')
            {
            $crdr = '(Cr)';
            }
            if($rowtrans['acc_n']=='Withdraw')
            {
            $crdr = '(Dr)';
            }
	}
	
	if($rowtrans['acc_t']=='Loan Fund' or $rowtrans['acc_t']=='Investment' or $rowtrans['acc_t']=='Investment OB' or $rowtrans['acc_t']=='Loan OB' or $rowtrans['acc_t']=='Giver/Receiver OB')
	{
		$paid="<a href='borrowing_paid.php?id=".$rowtrans['sno']."' >".$rowtrans['paid']."</a>";
		$interest=$rowtrans['paid_int'];
	}
	else
	{
		$paid='NA';
		$interest='NA';;
	}
	
    echo"<tr><td><a href='borrowing_trans.php?p=1&id=".$rowtrans['sno']."' >".$rowtrans['sno']."</td><td>".$rowtrans['acc_t']."</td><td>".$rowtrans['name']."</td><td>".$rowtrans['bank']."</td><td>".date('d-m-Y',strtotime($rowtrans['date']))."</td><td>".$rowtrans['mode']."</td><td>".$rowtrans['acc_for']."</td><td>".$rowtrans['payment'].$crdr."</td><td>".$paid."</td><td>".$interest."</td>";
     echo "<td>";
     echo "<a  href='borrowing_edit.php?id=".$rowtrans['sno']."&pay=".$rowtrans['payment']."'><span class='btn btn-default btn-xs fa fa-pencil'></a>";
    if($level=='admin')
	  {
	 echo "<a href=dlt_banking.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."><span class='btn btn-default btn-xs fa fa-trash'></span></a>";
	  }
          echo "</td></tr>";
    
    $i++;
}


  
    ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Model for tacking log entry -->
                                <!-- Download Modal -->
                                <div class="modal fade" id="chatmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /Model for tracking log entry -->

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
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>


                </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>