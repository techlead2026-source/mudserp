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
            <li class="active">Out Stock Report </li>
          </ol>
        </section>
<!--        <section class="content-header">
          <h1>Track  Order</h1>
        </section>-->
     <section class="content-header">
		<div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">Out Stock Report </h1>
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
            $ware_s = "  warehouse = '".$_GET['w_name']."' and ";
          } else {
            $ware_s = "";
          }
            //$cashinv = $_POST['cashinv'] != "" ? ($_POST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
            $aaa=" $ware_s date(add_date) between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";

        }
        else {
//            $s_date = $e_date = date('Y-m-d');
//            $aaa="date(add_date) between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
            $aaa="company='".$_SESSION['company']."'";

        }
     ?>
        <div class="col-md-11 col-sm-11 col-xs-11">
               <form class="mart15" method="get" action="out_stock_report.php?p=1">

                  <div class="col-md-2 no-padd-rht">
                      <div class="form-group">
                          <select name="w_name" class="form-control">
                              <option value="">Warehouse</option>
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
               <form class="mart15" method="get" action="exports/out_stock_report.php">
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
                  <div class="col-md-6"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Out Stock Report (Data)
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                   <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr>                                    
                                    <th>Sno.</th>
                                    <th>Product Name/Grade</th>
                                    <th>Warehouse</th>
                                    <th>Quantity</th> 
                                </tr>
                                <?php 
                         $qrydist="select sum(product_dr) as total_sales,sum(product_cr) as total_pur, product_name, warehouse from stock_trans where $aaa  GROUP BY product_name, warehouse";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      $abal = $rowdist['total_sales']-$rowdist['total_pur'];
                                      if($abal>0)
                                      {
                                        $abal = $rowdist['total_sales']-$rowdist['total_pur'];
                                      echo "<tr>";
                                      echo "<td>".$i."</td>";  echo "<td>"; 
//                                     echo  wordwrap($sdfdf, 2);
                                     echo mb_substr($rowdist['product_name'],0,20);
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
                                      echo "<td>".$abal."</td>"; 
                                      echo "</tr>"; 
                                  $i++;
                                      }    
                                  }
                                
                                ?>
                            </table>
                        </div>
                            <!-- Pagination code starts-->
                                                           
                          <!-- Pagination code ends -->
                        </div>
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
                  <div class="col-md-6"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Out Stock Report (Chart)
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



<?php 
$char_data='[["Product Name","Quantity"]';
$qrydist="select sum(product_dr) as total_sales,sum(product_cr) as total_pur, product_name, warehouse from stock_trans where $aaa  GROUP BY product_name, warehouse";
$rsdist = mysql_query($qrydist) or die (mysql_error($db));
$dist='';
$i=1;
$o=0;
  while($rowdist = mysql_fetch_assoc($rsdist))
  {
      $j = (($_REQUEST['p'] - 1) * 15) + $i;
      $abal = $rowdist['total_sales']-$rowdist['total_pur'];
      if($abal>0)
      {
        $abal = $rowdist['total_sales']-$rowdist['total_pur'];
        $char_data .= ',["'.$rowdist['product_name'].'",'.$abal.']';
  $i++;
      }    
  }
  $char_data .= ']';

?>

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
          title: 'Out Stock Report',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
        chart.draw(data, options);
      }
    </script>
 <?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>