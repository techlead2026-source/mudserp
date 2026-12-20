<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Inventory List Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	 
//	$qrycat="select distinct category from dis_products_trans where company='".$_SESSION['company']."'and dis_id='".$_SESSION['user_id']."'";//"select * from pr_category where company='".$_SESSION['company']."';";
//      $rscat = mysql_query($qrycat) or die (mysql_error($db));
//      $cat='';
//        while($rowcat = mysql_fetch_assoc($rscat))
//      {
//        $cat.='<option value="'.$rowcat['category'].'">'.$rowcat['category'].'</option>';
//      }
      
//      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
//      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
//      $sub_cat='';
//        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
//      {
//        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
//      }
      
      $qry_product="select distinct product_id from distributor_inventory where company_id='".$_SESSION['company_id']."'and dis_id='".$_SESSION['user_id']."'";
      $rs_product = mysql_query($qry_product) or die (mysql_error($db));
      $product='';
        while($row_product = mysql_fetch_assoc($rs_product))
      {
            $product_id = $row_product['product_id'];
        $product.='<option value="'.$product_id.'">'.get_product_name($product_id).'</option>';
      }

	     
      if(isset($_GET['search']))
              {
				 
                  $aaa="and product_id like '%".$_GET['product']."%'";
                  
              }
              else {
                  $aaa="";
                
              }

      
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
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Manage Stock</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage Stock</h1>
        </section>
         <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="inventory_list.php?p=1">
<!--                            <div class="col-md-3 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="category" class="form-control">
                                        <option value="%%">Category Name</option>
                                        <?php echo $cat ?>
                                    </select>
                                </div>
                            </div>-->
                            <div class="col-md-3 no-padd-rht">
                                <div class="form-group">
                                    <select name="product" class="form-control">
                                        <option value="%%">Product Name</option>
                                            <?php echo $product ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="search" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </div><div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption pull-left">
                        <i class="fa fa-cubes"></i>
                        Manage Stock
                      </div>
                    </div>
                    <div class="portlet-body">
                      <div class="table-scrollable">
                        <table class="table table-hover">
                          <thead>
                            <tr>
                              <th>Inventory ID</th>
                              <th>Product Category</th>
                              <th>Product Name</th>
                              <th>In Stock</th>
                              <th>Out Stock</th>
                              <th>Rate(<?php echo $currency; ?>)</th>
                              <!--<th>Current Asset Value(<?php echo $currency; ?>)</th>-->
                              <!--<th>Remark</th>-->
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            
<?php  

$qrytrans="select * from distributor_inventory where dis_id ='".$_SESSION['user_id']."'and  company_id='".$_SESSION['company_id']."' $aaa";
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
$qrytrans="select * from distributor_inventory where dis_id ='".$_SESSION['user_id']."'  and company_id='".$_SESSION['company_id']."' $aaa order by sno DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      
$i=1;
$o=0;
$total_in_st =$total_out_st=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    $j = (($_REQUEST['p'] - 1) * 15) + $i;
    
    $total_in_st += $rowtrans['quantity_cr'];
    $total_out_st += $rowtrans['quantity_dr'];
    $product_id =$rowtrans['product_id'];
	echo"<tr><td>".$rowtrans['sno']."</td><td>".get_categoryname($product_id)."</td><td>".get_product_name($product_id)."</td><td>".$rowtrans['quantity_cr']."</td><td>".$rowtrans['quantity_dr']."</td><td>".$rowtrans['rate']."</td>";//<td>".$rowtrans['asset']."</td>";
    echo'<td>';
    if($rowtrans['quantity_dr']==0) {
      echo '<a href="inventory_edit.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
    echo '<a href="inventory_del.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Click To Delete"><i class="fa fa-trash-o"></i></a> ';
//      echo '<button><a href="inventory_edit.php?id='.$rowtrans['sno'].'" class="DTTT_button_small"> <i class="fa fa-pencil"></i></a></butto'
//            . 'n><button onclick="inventory_del(this,168)" id="btn168" class="DTTT_button_small example3 .anc_trend"> <i class="fa fa-trash-o"></i></button>'
    }  echo '</td>';
	$i++;
}

?>
                              <tr>
                                  <td colspan="3" class="text-bold">Total</td> 
                                  <td><?php echo $total_in_st;?></td>
                                  <td><?php echo $total_out_st;?></td> 
                                  <td></td>
                                  <td></td>
                              </tr>
                          </tbody>
                        </table>
                      </div>
                        <div class="row">
                            <div class="col-md-9 text-bold text-right">
                                Total Balance <?php echo $total_in_st-$total_out_st;?>
                                
                            </div>
                            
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
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>
 <script type="text/javascript">
 $(document).ready(function(){
  $("#tip1").attr("aria-hidden","true");
  $("#tip2").attr("aria-hidden","true");
  $("#tip1").addClass("hidden");
  $("#tip2").addClass("hidden");
 </script>
      <?php
} //end of check login if condition
?>