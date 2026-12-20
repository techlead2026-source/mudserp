<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
$qry_report="select report_name,page_name from inventory_report_select";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
	 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
   
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    $qrycat="select distinct(product) from track_order where company='".$_SESSION['company']."' order by sno";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $product_name='';
        while($rowcat = mysql_fetch_assoc($rscat))
        {
          $product_name.='<option value="'.$rowcat['product'].'">'.$rowcat['product'].'</option>';
        } 
    $qrycat1="select distinct(distributor) from track_order where company='".$_SESSION['company']."' order by sno";
    $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
    $Distributor='';
        while($rowcat1 = mysql_fetch_assoc($rscat1))
        {
          $Distributor.='<option value="'.$rowcat1['distributor'].'">'.$rowcat1['distributor'].'</option>';
        } 
 
//visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			 

    
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
 ?>
<!----------------------- Start : Your page Content ----------------------->
 <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Shortage Stock Tracking Report </li>
          </ol>
        </section>
<!--        <section class="content-header">
          <h1>Track  Order</h1>
        </section>-->
     <section class="content-header">
		<div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">Shortage Stock Tracking Report </h1>
		 </div>
		 <div class="col-md-7 col-sm-7 col-xs-7">
			<form class="mart15" method="post" action="inventory_report_select.php" style="float:right;">
					<div class="col-md-9">
						<div class="form-group">
							<select name="select_report" class="form-control" style="width:350px" onchange="this.form.submit()" required>
							<?php echo $select_report; ?>
							</select>
						</div>
					</div>
		</form>
		</div>
		</div>
        </section>
     <?php  
       $e_date = date('Y-m-d');
        if(isset($_GET['search']))
        {
             $s_date =$_GET['s_date'];
             $e_date = $_GET['e_date'];

          if(!empty($_GET['w_name'])){
            $ware_s = " and b.warehouse = '".$_GET['w_name']."' ";
          } else {
            $ware_s = "";
          }
            //$cashinv = $_POST['cashinv'] != "" ? ($_POST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
            $aaa="date(a.add_date) between '".$s_date."' and '".$e_date."' and a.company='".$_SESSION['company']."' $ware_s";

        }
        else {
//            $s_date = $e_date = date('Y-m-d');
//            $aaa="date(add_date) between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
            $aaa="a.company='".$_SESSION['company']."'";

        }
     ?>
        <div class="col-md-11 col-sm-11 col-xs-11">
               <form class="mart15" method="get" action="shortage_stock_tracking.php?p=1">

                <input type="hidden" name="p" value="1">


                  <div class="col-md-2 no-padd-rht">
                      <div class="form-group">
                          <select name="w_name" class="form-control">
                              <option value="">Warehouse Name</option>
  <?php
  $qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  $wareh = '';
  while ($rowware = mysql_fetch_assoc($rsware)) { ?>
    <option value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
  <?php } ?>
                          </select>
                      </div>
                  </div>
                           
                            
                             
                   <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="s_date" id="s_date" value="<?php echo $s_date;?>" class="form-control" placeholder="Select Start Date">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo $e_date; ?>" placeholder="Select End Date">
                                </div>
                            </div>
							<div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="search" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form> 

        </div>
        <div class="col-md-1 col-sm-1 col-xs-1">
               <form class="mart15" method="get" action="exports/shortage_stock_tracking.php">
                <input type="hidden" name="p" value="1">
                <input type="hidden" name="w_name" value="<?php echo $_GET['w_name']; ?>">
                <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
                <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>">
                
                <input type="hidden" name="search" value="<?php echo $_GET['search']; ?>">
                <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                  
                        </form> 

        </div>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Shortage Stock Tracking Report (Data)
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                   <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr>                                    
                                    <th>Sno.</th>
                                    <th>Category</th>
                                    <th>Product Name/Grade</th>
                                    <th>Warehouse</th>
                                    <th>MSQ </th> 
                                    <th>MoQ</th> 
                                    <th>Balance Stock</th> 
                                </tr>
                                <?php 
                            $char_data='[["Product Name","Quantity"]';
                            $qrytrans="select a.*, b.warehouse from products a, products_trans b where a.sno = b.product_id AND  $aaa AND b.warehouse > 0 AND a.msq >= a.quantity GROUP BY a.sno, b.warehouse";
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

                        $qrydist="select a.*, b.warehouse from products a, products_trans b where a.sno = b.product_id AND  $aaa AND b.warehouse > 0 AND a.msq >= a.quantity GROUP BY a.sno, b.warehouse order by a.sno desc limit $s,15";

                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                     $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      
                                        $abal = $rowdist['quantity'];
                                        if($rowdist['msq']>=$abal)
                                        {
                                        $char_data .= ',["'.$rowdist['product'].'",'.$abal.']';
                                      echo "<tr>";
                                      echo "<td>".$i."</td>"; 
                                      echo "<td>";  
                                     echo mb_substr($rowdist['category'],0,20);
                                    echo "</td>";
                                      echo "<td>";  
                                     echo mb_substr($rowdist['product'],0,20);
                                    echo "</td>";
          ?>
          <?php
            $loc="";
            $qryware = "select w_location from warehouse_location where id='" . $rowdist['warehouse'] . "'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            while ($rowware = mysql_fetch_assoc($rsware)) {
              $loc="y";
              echo "<td>".$rowware['w_location']."</td>";
            }
            if($loc==""){
              echo "<td>-</td>";
            }
          ?>
          <?php
                                      echo "<td>".$rowdist['msq']."</td>"; 
                                      echo "<td>".$rowdist['moq']."</td>"; 
                                      echo "<td>".$abal."</td>"; 
                                      echo "</tr>"; 
                                  $i++;  
                                        }
                                  }
                                  $char_data .= ']';
                                
                                ?>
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
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
                  <div class="col-md-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Shortage Stock Tracking Report (Chart)
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                    <div class="form-body"> 
                       <div id="donutchart" style="width: 100%; height: 450px;"></div>   
                    </div>
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
                 
          </div>
        </section>
      </div>
            <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<script>
$(function() {
$('#s_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
<script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
		<?php echo $char_data; ?>);

        var options = {
          title: 'Shortage Stock Tracking Report',
          pieHole: 0.4,
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('donutchart'));
        chart.draw(data, options);
      }
    </script>
 <?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>