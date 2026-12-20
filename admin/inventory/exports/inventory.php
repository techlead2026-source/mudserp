<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Balance Stock List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Balance Stock .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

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
        return round($avg_amt);
}

if (!empty($_GET['search'])) {

  $s_date =$_GET['s_date'];
  $e_date = $_GET['e_date'];

  if(!empty($_GET['w_name'])){
    $ware_s = " b.warehouse = '".$_GET['w_name']."' and ";
  } else {
    $ware_s = "";
  }

  $aaa=" $ware_s  b.product_name like '%".$_GET['product']."%' and b.cate_name like '%".$_GET['category']."%'  and date(b.date) between '".$s_date."' and '".$e_date."' and ";
} else {
  $s_date="";
  $e_date = date('Y-m-d');
  $aaa="";
}



$qrytrans="select b.warehouse, b.product_id,sum(b.product_cr) as pr_cr, sum(b.product_dr) as pr_dr, b.product_name, a.uom, b.track_id, sum(b.lock_stock) as ls_cr from products a join stock_trans b on b.product_id = a.sno where $aaa a.company='".$_SESSION['company']."' group by b.product_name, b.warehouse order by a.sno desc";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

echo "SNo" ."\t"."Invt. ID" . "\t". "Product Category" ."\t". "Product Name/Grade" ."\t". "Warehouse" ."\t"."Locked Stock" ."\t". "Balance Stock" ."\t". "Avg. Current Value" ."\n";

$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
  

  $loc="";
  $location = "";
  $qryware = "select w_location from warehouse_location where id='" . $rowtrans['warehouse'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  while ($rowware = mysql_fetch_assoc($rsware)) {
    $loc="y";
    $location =  $rowware['w_location'];
  }
  if($loc==""){
    $location = "-";
  }

  if($rowtrans['pr_dr'] > $rowtrans['ls_cr']){
    $lock = "0";
  } else {
    $lock = round(($rowtrans['ls_cr']-$rowtrans['pr_dr']),3);
  }

  if($rowtrans['pr_dr'] > $rowtrans['ls_cr']){
    $balance = round(($rowtrans['pr_cr']-$rowtrans['pr_dr']),3);
  } else {
    $balance = round(($rowtrans['pr_cr'] - $rowtrans['ls_cr']),3);
  }

  $uoms = "";
  $qryware = "select uom from products where sno='" . $rowtrans['product_id'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  while ($rowware = mysql_fetch_assoc($rsware)) {
    $uoms = $rowware['uom'];
  }

  $cate_name1=cate_name($rowtrans['product_name'],'cate_name',$db);
  $price_avg1=price_avg($rowtrans['product_name'],'price',$db);
  $totat_st = $rowtrans['pr_cr'] - $rowtrans['pr_dr'];


    echo $i."\t".$rowtrans['product_id']."\t".$cate_name1."\t".$rowtrans['product_name']."\t".$location."\t".$lock." ".$uoms."\t".$balance." ".$uoms."\t".round(($price_avg1*($totat_st-$rowtrans['ls_cr'])),3)."\n";



$i++; 
     
}

?>



<?php
}
?>