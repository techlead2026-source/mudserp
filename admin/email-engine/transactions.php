<?php 
include_once('../chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payroll Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	 
$menu_active = 'transactions';
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
		
		
 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Email Engine</a></li>
			<li class="active">Transactions</li>
          </ol>
        </section>
		
        <section class="content-header">
          <h1>View Transactions</h1>
        </section>
        
          <div class="container-fluid">
            <div class="row">
                <!--puc logs-->
                <div id="pur-logs">
                  
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-shopping-cart"></i>
                          View Transactions
                        </div>
                      </div>
                      <div class="portlet-body">
                        <div class="table-scrollable">
                          <table class="table table-hover">
                            <thead>
                              <tr>
                                <th>S.No.</th>
                                <th>No of Mails</th>
                                <th>Customer Emails</th>
                                <th>Status Mails</th>
                                <th>Date</th>
                              </tr>
                            </thead>
                            <tbody>
                            
<?php

$qrytrans="select * from email_transactions where comp_id = '".$_SESSION['company_id']."'";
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
$qrytrans="select * from email_transactions where comp_id = '".$_SESSION['company_id']."' order by id DESC limit $s,15";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
$i=1;
while ($rowtrans = mysql_fetch_array($rstrans)){ ?>
<tr>
  <td><?=$rowtrans['id'];?></td>
  <td><?=$rowtrans['email_count'];?></td>
  <td><?=$rowtrans['email_customer'];?></td>
  <td><?=$rowtrans['email_status'];?></td>
  <td><?=$rowtrans['trans_date'];?></td>
</tr>

<?php $i++; } ?>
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
<!-- --------------------- End : Your page Content ---------------------- -->

 <?php include_once("footer.php"); ?>
    <?php
} //end of check login if condition
?>
