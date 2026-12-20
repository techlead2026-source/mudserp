<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Allocate Fund to Accounts Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    	  $qryacc_n="select * from account_name";
      $rsacc_n = mysql_query($qryacc_n) or die (mysql_error($db));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
	 
	  $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
		

			$qryacc_type="select * from account_type";
      $rsacc_type = mysql_query($qryacc_type) or die (mysql_error($db));
      $acc_type='';
	  while($rowacc_type = mysql_fetch_assoc($rsacc_type))
      {
          $acc_type.='<option title="'.$rowacc_type['tooltip'].'" value="'.$rowacc_type['name'].'">'.$rowacc_type['name'].'</option>';
	  }
	
	$qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from employee where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from expenses where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['expense'].'">'.$rst['expense'].'</option>';
		  
      }
	  
	  $qrytra="select * from bank where type='Corporate' and company='".$_SESSION['company']."'";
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


    ?>
    <!----------------------- Start : Your page Content ----------------------->
	<script>
function showUser(str) {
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
                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

<script>
function showUser1(str) {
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
                document.getElementById("acc_n1").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser1.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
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
                <li><a href="index.php"><i class="fa fa-home"></i>Accounting & Finance</a></li>
                <li class="active">Allocate Fund to Accounts</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Allocate Fund to Accounts</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
        <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="nav nav-tabs">
                            <li class="">
                                <a href="acc_chart.php?p=1">My Account Notes</a>
                            </li>
                            <li class="active">
                                <a href="acc_fund.php?p=1">Allocate Fund to Accounts</a>
                            </li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="acc_fund.php?p=1">
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input type="text" name="t_id" id="t_id" class="form-control" placeholder="Tra. ID">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <Select name="t_type" id="t_type" class="form-control">
								<option value="">T-Type</option>
								<option>Sale</option>
								<option>Purchase</option>
								<option>Expense</option>
								<option>Salary</option>
								<option>Investment</option>
								<option>Loan</option>
								<option>Deposit</option>
								<option>Withdraw</option>
								<option>Advance Received</option>
								<option>Advance Paid</option>
								<option>Receiver OB</option>
								<option>Investment OB</option>
								<option>Loan OB</option>
								<option>Capital Account</option>
								<!--<?php echo $t_type ?>-->
							</select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
									<select name="acc_t1" id="acc_t1" class="form-control" placeholder="Select Account Type" onchange="showUser1(this.value)"><option value="">-- Account Type --</option><?php echo $acc_t ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="acc_n1" id="acc_n1" class="form-control" style="font-weight:bold;" placeholder="Select Account Name"><option value="">-- Account Name --</option><?php echo $acc_n ?></select>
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
                        <form class="form-inline pull-right" method='post' action='acc_fund_update.php'>
                            <div class="form-group">
                                <select name="acc_t" id="acc_t" class="form-control" placeholder="Select Account Type" style="width:250px;float:left;margin-right:20px;" onchange="showUser(this.value)" required><option value="">-- Select Account Type --</option><?php echo $acc_t ?></select>
                            </div>
							<div class="form-group">
                                <select name="acc_n" id="acc_n" class="form-control" placeholder="Select Account Name" style="width:250px;float:left;margin-right:20px;" required><option value="">-- Select Account Name --</option><?php echo $acc_n ?></select>
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="update">Allocate Fund</button>
                            </div>

                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>View All Lead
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
                                              <th><input type="checkbox" value="checkall" id="setall">Select All</th>
                                                <th>T-Type</th>
                                                <th>T-id</th>
                                                <th>Account Type</th>
                                                <th>Account Name</th>
                                                <th>Date</th>
                                                <th>Credit(Cr)</th>
                                                <th>Debit(Dr)</th>
                                             </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE

if(isset($_GET['submit']))
              {
		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		
		if(isset($_GET['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}				  
				  $qry5="select * from account_type where sno='".$_GET['acc_t1']."'";
					$rs5 = mysql_query($qry5, $db) or die (mysql_error($db));
					$row5 = mysql_fetch_assoc($rs5);
					
					if($_GET['t_type']=='Sale')
					{
					$s_type = 'sales_id';
					}
					elseif($_GET['t_type']=='Purchase')
					{
					$s_type = 'purchase_id';
					}
					elseif($_GET['t_type']=='Expense')
					{
					$s_type = 'expence_id';
					}
					elseif($_GET['t_type']=='Salary')
					{
					$s_type = 'salary_id';
					}
					elseif($_GET['t_type']=='Investment')
					{
					$s_type = 'invest_id';
					}elseif($_GET['t_type']=='Loan')
					{
					$s_type = 'loan_id';
					}elseif($_GET['t_type']=='Deposit')
					{
					$s_type = 'deposit_id';
					}elseif($_GET['t_type']=='Withdraw')
					{
					$s_type = 'withdraw_id';
					}elseif($_GET['t_type']=='Advance Received')
					{
					$s_type = 'adv_rcv_id';
					}elseif($_GET['t_type']=='Advance Paid')
					{
					$s_type = 'adv_paid_id';
					}elseif($_GET['t_type']=='Receiver OB')
					{
					$s_type = 'receiver_ob_id';
					}elseif($_GET['t_type']=='Investment OB')
					{
					$s_type = 'investment_ob_id';
					}elseif($_GET['t_type']=='Loan OB')
					{
					$s_type = 'loan_ob_id';
					}elseif($_GET['t_type']=='Capital Account')
					{
					$s_type = 'cptl_acc_id';
					}
					else
					{
						$s_type = 'sno';
					}
					
                  $aaa="and date between '".$s_date."' and '".$e_date."' and acc_name like '%".$_GET['acc_n1']."%' and $s_type <>'' and acc_type like '%". mysql_real_escape_string($row5['name'])."%' and (sales_id like '%".$_GET['t_id']."%' or purchase_id like '%".$_GET['t_id']."%' or expence_id like '%".$_GET['t_id']."%' or salary_id like '%".$_GET['t_id']."%') and company='".$_SESSION['company']."'";
                  $checked = '';
              }
            else{
					$aaa="and company='".$_SESSION['company']."'";
				$checked = '';
				}


    $qrytrans = "select * from profit_loss where (amount <> 0 or debit <> 0) $aaa order by date";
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
    $qrytrans = "select * from profit_loss where (amount <> 0 or debit <>0) $aaa order by date DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        if($rowtrans['sales_id']!='')
	{
		$tid=$rowtrans['sales_id'];
		$type='Sale';
	}
	elseif($rowtrans['purchase_id']!='')
	{
		$tid=$rowtrans['purchase_id'];
		$type='Purchase';
	}
	elseif($rowtrans['expence_id']!='')
	{
		$tid=$rowtrans['expence_id'];
		$type='Expense';
	}
	elseif($rowtrans['salary_id']!='')
	{
		$tid=$rowtrans['salary_id'];
		$type='Salary';
	}
	elseif($rowtrans['invest_id']!='')
	{
		$tid=$rowtrans['invest_id'];
		$type='Investment';
	}
	elseif($rowtrans['loan_id']!='')
	{
		$tid=$rowtrans['loan_id'];
		$type='Loan';
	}
	elseif($rowtrans['deposit_id']!='')
	{
		$tid=$rowtrans['deposit_id'];
		$type='Deposit';
	}
	elseif($rowtrans['withdraw_id']!='')
	{
		$tid=$rowtrans['withdraw_id'];
		$type='Withdraw';
	}
	elseif($rowtrans['adv_rcv_id']!='')
	{
		$tid=$rowtrans['adv_rcv_id'];
		$type='Advance Received';
	}
	elseif($rowtrans['adv_paid_id']!='')
	{
		$tid=$rowtrans['adv_paid_id'];
		$type='Advance Paid';
	}
	elseif($rowtrans['receiver_ob_id']!='')
	{
		$tid=$rowtrans['receiver_ob_id'];
		$type='Receiver OB';
	}
	elseif($rowtrans['investment_ob_id']!='')
	{
		$tid=$rowtrans['investment_ob_id'];
		$type='Investment OB';
	}
	elseif($rowtrans['loan_ob_id']!='')
	{
		$tid=$rowtrans['loan_ob_id'];
		$type='Loan OB';
	}
	elseif($rowtrans['cptl_acc_id']!='')
	{
		$tid=$rowtrans['cptl_acc_id'];
		$type='Capital Account';
	}
	
	echo"<tr><td><input type='checkbox' name='check_list[]' value=".$rowtrans['sno']." $checked></td><td>".$type."</td><td>".$tid."</td><td>".$rowtrans['acc_type']."</td><td>".$rowtrans['acc_name']."</td><td>".date($rowtrans['date'])."</td>";
    echo"<td>".$rowtrans['amount']."</td><td>".$rowtrans['debit']."</td></tr>";
	
        $i++;
    }
    echo '</form>';
    ?>
                                        </tbody>
                                    </table>
                                </div>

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

    <script type="text/javascript">
$(document).ready(function(){		

//================== Select All =================
    $('#setall').click(function() {
            var checkedStatus = this.checked;
            $('#lead_info tbody tr').find('td input[name="check_list[]"]').each(function() {
                    $(this).prop('checked', checkedStatus);
            });
    });

});
</script>

	<script>
        webshims.setOptions('forms-ext', {types: 'date'});
        webshims.polyfill('forms forms-ext');

    //Script for selecting one check box at a time
        $(document).ready(function () {
            $('input.example').on('change', function () {
                $('input.example').not(this).prop('checked', false);
            });
        });
    </script> 


    <?php
} //end of check login if condition
?>