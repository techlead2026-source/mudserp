<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Inventory List Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	 
	$qrycat="select * from pr_category where company='".$_SESSION['company']."';";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
      
      $qry_product="select distinct product from products where company='".$_SESSION['company']."'and product<>'';";
      $rs_product = mysql_query($qry_product) or die (mysql_error($db));
      $product='';
        while($row_product = mysql_fetch_assoc($rs_product))
      {
        $product.='<option value="'.$row_product['product'].'">'.$row_product['product'].'</option>';
      }

	     
      if(isset($_GET['search']))
              {
				 
                  $aaa="and category like '%".$_GET['category']."%' and product like '%".$_GET['product']."%'";
                  
              }
              else {
                  $aaa="";
//                  $aaa="and ((balance!=0) && (quantity!=0))";
                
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
            <li class="active">View Balance Stock</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>View Balance Stock</h1>
        </section>
         <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="inventory_list.php?p=1">
                            <div class="col-md-3 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="category" class="form-control">
                                        <option value="%%">Category Name</option>
                                        <?php echo $cat ?>
                                    </select>
                                </div>
                            </div>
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
                        View Balance Stock
                      </div>
                    </div>
                    <div class="portlet-body">
                      <div class="table-scrollable">
                        <table class="table table-hover">
                          <thead>
                            <tr>
                              <th>Invt. ID</th>
                              <th>Product Category</th>
                              <th>Product Name</th>
<!--                              <th>MSQ</th>
                              <th>MOQ</th>-->
                              <!--<th>In Stock</th>-->
                              <th>Balance Stock</th>
                              <!--<th>Rate(<?php echo $currency; ?>)</th>-->
                              <th>Avg. Current Value(<?php echo $currency; ?>)</th>
                              <!--<th>Remark</th>-->
                              <!--<th>Action</th>-->
                            </tr>
                          </thead>
                          <tbody>
                            
<?php
 $qrytrans="select * from stock_trans where company='".$_SESSION['company']."' $aaa group by product_name order by sno DESC";
// $qrytrans="select * from products_trans where company='".$_SESSION['company']."' $aaa";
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
function cate_name($product_id,$cate_name,$db){
    $qrytrans1="select * from stock_trans where company='".$_SESSION['company']."' and product_name='$product_id'";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
        while ($row1 = mysql_fetch_array($rstrans1))
        {
            if($row1[$cate_name]){
            return $row1[$cate_name];
            }
        }
}
function price_avg($product_id,$cate_name,$db){
    $total_am =0;
    $pk=0;
    $qrytrans1="select * from stock_trans where company='".$_SESSION['company']."' and product_name='$product_id'";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
        while ($row1 = mysql_fetch_array($rstrans1))
        {
             $total_am +=$row1[$cate_name];
            $pk++;
        }
        $avg_amt= $total_am/$pk;
//        echo $total_am."KKR".$pk."==============".round($avg_amt)."--<br>";
        
        return round($avg_amt);
}
$qrytrans="select product_id,sum(product_cr) as pr_cr, sum(product_dr) as pr_dr,product_name from stock_trans where company='".$_SESSION['company']."' $aaa group by product_name order by sno DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    $j = (($_REQUEST['p'] - 1) * 15) + $i;
    
//    if(($rowtrans['quantity'] =='0.00') && ($rowtrans['balance'] =='0.00'))
//    {
//        
//    }
//    else{
        $cate_name1=cate_name($rowtrans['product_name'],'cate_name',$db);
        $price_avg1=price_avg($rowtrans['product_name'],'price',$db);
        $totat_st = $rowtrans['pr_cr'] - $rowtrans['pr_dr'];
       echo"<tr><td>".$rowtrans['product_id']."</td>"
                . "<td>".mb_substr($cate_name1,0,20)."</td>"
                . "<td>".mb_substr($rowtrans['product_name'],0,25)."</td>"
//                . "<td>".$rowtrans['msq']."</td>"
//                . "<td>".$rowtrans['moq']."</td>"
//                . "<td>".$rowtrans['quantity']."</td>"
                . "<td>".$totat_st."</td>"
//                . "<td>".$rowtrans['price']."</td>"
                . "<td>".$price_avg1*$totat_st."</td>";
    //echo'<td><button><a href="emp_view.php?id=168" class="DTTT_button_small"> <i class="fa fa-eye"></i></a></button><button onclick="emp_del(this,168)" id="btn168" class="DTTT_button_small example3 .anc_trend"> <i class="fa fa-trash-o"></i></button></td>';
//	echo "<td>";
//         echo '<a href="inventory_edit.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
//    echo '<a href="inventory_del.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Click To Delete"><i class="fa fa-trash-o"></i></a> ';
//
//	echo "</td> </tr>";
	echo "</tr>";
        $i++; 
//    }
	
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