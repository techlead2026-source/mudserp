<?php 
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Expenses Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
$qryacc_t="select * from account_type  order by name";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
            {
          $acc_t.='<option value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
        $qryacc_n="select * from account_name WHERE type in ('14','15')  order by name";
          $rsacc_n = mysql_query($qryacc_n,$db) or die (mysql_error($db));
          $acc_n='<option style="font-weight:bold;" value="%%">-- Account Name --</option>';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
        {
          $acc_n.='<option style="font-weight:bold;" title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
        }	 
		 
		 $qrytra="select * from expenses where company='".$_SESSION['company']."'  order by expense";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $id='';
	  $expenses='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
		  $expenses.='<option value="'.$rst['expense'].'">'.$rst['expense'].'</option>';
	  }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	  
	  $qrytra="select * from employee where company='".$_SESSION['company']."' group by name";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $employee='';
	  $ecode='';
    while($rst = mysql_fetch_assoc($rstr)){
      $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
    }
	  

// Add Service Products  #Start
$qry_ser="select * from services where company='".$_SESSION['company']."'";
$rs_ser = mysql_query($qry_ser) or die (mysql_error($db));
$ser='';
while($row_ser = mysql_fetch_assoc($rs_ser)){
    $ser.='<option value="'.$row_ser['service'].'" '.(($row_ser['service']==$_GET['pro_ser'])?'selected="selected"':"").'>'.$row_ser['service'].'(S)</option>';
}
$qry_pro="select * from products where company='".$_SESSION['company']."'";
$rs_pro = mysql_query($qry_pro) or die (mysql_error($db)); 
while($row_pro = mysql_fetch_assoc($rs_pro)){
    $ser.='<option value="'.$row_pro['product'].'" '.(($row_pro['product']==$_GET['pro_ser'])?'selected="selected"':"").'>'.$row_pro['product'].'(P)</option>';
 } 
// Add Service Product #END 
	
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
//		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		
//		if(isset($_GET['e_date']))
//		{
//		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
//		}
//		else
//		{
//		$e_date = date('Y-m-d');
//		}
//                 if($_REQUEST['s_date'] !='')
//		{
//		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
//		}
//		else
//		{
//		$s_date = date('Y');
//                $s_date = $s_date."-04-01";
//		}
//                ----Date-----------
                 if (date('m') <= 3) {//Upto June 2014-2015
//                   echo  $financial_year = (date('Y')-1) . '-' . date('Y');
                    $s_date = (date('Y')-1)."-03-31";
                    $e_date = date('Y')."-04-01";
                } else {//After June 2015-2016
//                    echo $financial_year = date('Y') . '-' . (date('Y') + 1);
                     $s_date = date('Y')."-03-31";
                    $e_date = (date('Y')+1)."-04-01";
                } 


		/* ---------- Date Filters ---------- */
if (isset($_REQUEST['s_date']) && $_REQUEST['s_date'] != '') {
    $s_date = date('Y-m-d', strtotime($_REQUEST['s_date']));
}

if (isset($_REQUEST['e_date']) && $_REQUEST['e_date'] != '') {
    $e_date = date('Y-m-d', strtotime($_REQUEST['e_date']));
}

/* ---------- WHERE Conditions ---------- */
$where = array();
$where[] = "company = '" . $_SESSION['company'] . "'";

if ($s_date != '' && $e_date != '') {
    $where[] = "date BETWEEN '$s_date' AND '$e_date'";
}

/* ---------- Search Filter ---------- */
if (isset($_GET['search'])) {

    $userid  = isset($_GET['userid']) ? $_GET['userid'] : '';
    $e_id    = isset($_GET['e_id']) ? $_GET['e_id'] : '';
    $service = isset($_GET['service']) ? $_GET['service'] : '';

    $cc_ser = "&s_date=".$s_date
            ."&e_date=".$e_date
            ."&emp_name=".$userid
            ."&sno=".$e_id
            ."&type=".$service
            ."&search=search";

    if ($userid != '') {
        $where[] = "emp_name LIKE '%" . mysql_real_escape_string($userid) . "%'";
    }

    if ($e_id != '') {
        $where[] = "sno LIKE '%" . mysql_real_escape_string($e_id) . "%'";
    }

    if (isset($_GET['acc_n1']) && $_GET['acc_n1'] != '') {
        $acc_n1 = mysql_real_escape_string($_GET['acc_n1']);
        $where[] = "type LIKE '%$acc_n1%'";
    }

    if (isset($_GET['pro_ser']) && $_GET['pro_ser'] != '') {
        $pro_ser = mysql_real_escape_string($_GET['pro_ser']);
        $where[] = "pro_service = '$pro_ser'";
    }

    if (isset($_GET['ticket_id']) && $_GET['ticket_id'] != '') {
        $ticket_id = mysql_real_escape_string($_GET['ticket_id']);
        $where[] = "ticket_id LIKE '%$ticket_id%'";
    }
	
	

} else {

    $cc_ser = "&s_date=".$s_date."&e_date=".$e_date."&search=search1";
}
$where[] = "salary_id != ''";
	$where[] = "salary_id IS NOT NULL";
/* ---------- Final WHERE ---------- */
$aaa = "WHERE " . implode(" AND ", $where);

 ?>
 <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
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
<!--  <script>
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
</script>-->

	
<!----------------------- Start : Your page Content ----------------------->



<?php
  $totalExpense=0;

  $qrytrans2="select SUM(total) as tot_expnse from emp_expenses $aaa and expenses_type!='Fixed Assets' and b_id=0";
  $rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
  while ($rowtrans2 = mysql_fetch_array($rstrans2)){
    $totalExpense = $rowtrans2['tot_expnse'];
  }
?>

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
            <li><a href="expenses_add.php">Add Purchase Bill</a></li>
                <li class="active">Manage Salary Expenses</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage Salary Expenses</h1>
          <ul class="nav navbar-nav navbar-right">
                  <!--  <li class="cus-btn"><a href="expenses_add.php?p=1"><i class="fa fa-plus"></i></a> </li>
                    <li class="dow-btn" style="background-color: #26A69A; color: #fff;">
                      <a style="background-color: #26A69A; color: #fff;" target="_blank" href="expenses_print_pdf.php?p=1<?php echo $cc_ser; ?>" ><i class="fa fa-print"></i></a>
                    </li>


                <li>
                    <form role="form" method="get" action="expenses_download.php" style="float:right; margin-right:10px;">
                        
                        <input type="hidden" name="e_id" value="<?php echo $_GET['e_id']; ?>">
                        <input type="hidden" name="ticket_id" value="<?php echo $_GET['ticket_id']; ?>">
                        <input type="hidden" name="acc_n1" value="<?php echo $_GET['acc_n1']; ?>">
                        <input type="hidden" name="userid" value="<?php echo $_GET['userid']; ?>">
                        <input type="hidden" name="pro_ser" value="<?php echo $_GET['pro_ser']; ?>">
                        <input type="hidden" name="s_date" value="<?php echo $s_date; ?>">
                        <input type="hidden" name="e_date" value="<?php echo $e_date; ?>">
                        <input type="hidden" name="search" value="<?php echo $_GET['search']; ?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>

-->
                </ul>
             
        </section>
     <!---   <section class="tab-sec" style="margin-bottom:10px;">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-8">
                <ul class="nav nav-tabs">
                 <li class="">
					<a href="expenses_add.php?p=1">Add Expenses</a>
				</li>
				<li class="active">
					<a href="salary_expenses.php?p=1">Manage Expenses</a>
				</li>
                </ul>
              </div>
                
                
            </div>
          </div>
        </section -->
          <div class="container-fluid">
            <div class="row">
                <!--puc logs-->
                <div id="pur-logs">
                  <div class="col-md-12 col-sm-12">
                    <div class="bill-form extpad">
                      <form class="form-body" method="get" action="salary_expenses.php?p=1">
					  
					  <input type="hidden" name="p" value="1">
                        <div class="col-md-1 no-padding">
                          <div class="form-group mar-zero">
                            <input type="text" name="e_id" id="e_id" class="form-control" placeholder="Exp. ID" value="<?=$_GET['e_id'];?>">
                          </div>
                        </div>
						
						  <div class="col-md-1 no-padding">
                          <div class="form-group mar-zero">
                            <input type="text" name="ticket_id" id="" class="form-control" placeholder="Tkt ID" value="<?=$_GET['ticket_id'];?>">
                          </div>
                        </div>
						
						
<!--                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <input type="hidden" name="p" value="1">
									<select name="acc_t1" id="acc_t1" class="form-control" placeholder="Select Account Type" onchange="showUser1(this.value)"><option value="">Account Type</option><?php echo $acc_t ?></select>
						</div>
                        </div>-->
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group"> 
                            <select name="acc_n1" id="acc_n1" class="form-control" style="font-weight:bold;" placeholder="Select Account Name">
                                 <?php echo $acc_n ?></select>
                          </div>
                        </div>
						<div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <select name="userid" id="userid" class="form-control" placeholder="Vendor Name">
                              <option value="">Payee name</option>
                              <?php echo $employee ?></select>
                          </div>
                        </div>
						<div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <select name="pro_ser" class="form-control" placeholder="Product/Service">
								<option value="">Product/Service Name</option>
								<?php echo $ser; ?>
							</select>
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-md-1 no-padd-rht">
                          <div class="form-group">
                            <input type="submit" name="search" value="search" class="btn btn-primary btn-block no-border-radius">
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption col-md-12 pull-left">
                          <i class="fa fa-shopping-cart"></i>
                          Manage Salary Expenses 
                          <span class="pull-right" style="font-size: 18px;padding: 0; text-align: right; margin-right: 5px;">
                            Total Expense:- <b><?=$totalExpense;?></b>
                          </span>
                        </div>
                      </div>
                      <div class="portlet-body">
                        <div class="table-scrollable">
                          <table class="table table-hover">
                            <thead>
                              <tr>
                                <th>Exp-id</th>
                                <th>Ticket ID</th>
                                <!--<th>Edit</th>-->
                                <th>Bill/Voucher No.</th>
                                <th>Expense Account Name</th>
                                <th>Payee Name</th>
                                <th>Date</th>
                                <!--<th>Bill Amount</th>-->
                                <!--<th>VAT/S.Tax</th>-->
                                <th>Net Payable</th>
                                <!--<th>Discount</th>-->
<!--                                <th>Recommended by</th>
                                <th>Approved By</th>
                                <th>Remark</th>-->
								                <th>Product/Service</th>
                                <th>Accoun To</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                            
<?php
$qrytrans="select * from emp_expenses $aaa and expenses_type!='Fixed Assets' and b_id=0";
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
$qrytrans="select * from emp_expenses $aaa and expenses_type!='Fixed Assets' and b_id=0 order by date desc limit $s,15";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    if($rowtrans['od'] == 0)
		{
		$page = 'salary_expenses.php';
		}
		else
		{
		$page = 'update_expense.php';
		}
		
		if($rowtrans['payment']+$rowtrans['tds'] == 0)
		{
			$editpage = 'expenses_e.php';
		}
		else
		{
			$editpage = 'salary_expenses.php';
		}
                $viewpage = 'view_expenses.php';
	
	$qry_exp="select sno from employee where name='".$rowtrans['emp_name']."' and company='".$_SESSION['company']."'";
	$rs_exp=mysql_query($qry_exp) or die(mysql_error($db));
	$row_exp=mysql_fetch_array($rs_exp);
	
    echo"<td>".$rowtrans['sno']."</td>";
    echo"<td>".$rowtrans['ticket_id']."</td>";
    echo "<td>".$rowtrans['voucher']."</td>";
    echo "<td title='".$rowtrans['type']."'>".mb_substr($rowtrans['type'],0,35)."</td>";
    echo "<td title='".$rowtrans['emp_name']."'><a data-toggle='modal' href='exp_details.php?id=".$row_exp['sno']."' data-target='#myModalExp' data-backdrop='static' data-keyboard='false'>".mb_substr($rowtrans['emp_name'],0,25)."</a></td>";
    echo "<td>".date('d-m-Y',strtotime($rowtrans['date']))."</td>";
    echo "<td>".$rowtrans['total']."</td>";
    echo "<td>".$rowtrans['pro_service']."</td>";
    echo "<td>".$rowtrans['sel_acc_t']."</td>";
    echo "<td style='text-align:center;'><a style='margin-right:5px;' data-toggle='modal' class='btn btn-default btn-xs' href='view_expenses.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false' title='View More'><b><i class='fa fa-eye'></i></b></a><a style='margin-right:5px;' href=$editpage?id=".$rowtrans['sno']."&p=".$_REQUEST['p']." class='btn btn-default btn-xs'><span class='fa fa-pencil'></span></a><a style='margin-right:5px;' href=dlt_expenses.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']." class='btn btn-default btn-xs'><span class='fa fa-remove'></span></a></td></tr>";

    $i++;
}


?>
                            </tbody>
                          </table>
                        
                        </div>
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
	<!-- Modal for showing Multiple product --> 
 <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-md" >
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
 </div>  
	  <!-- Modal for expense details-->
     <div class="modal fade" id="myModalExp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-sm" style="position:fixed; top:0; right:20px;">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
 </div>
 <!-- /.modal -->	
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once("footer.php"); ?>
    <?php
} //end of check login if condition
?>
