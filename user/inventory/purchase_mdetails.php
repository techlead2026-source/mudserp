<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Product/Service Details</b></h5>
</div>
<div class="modal-body" style="text-align:center; margin-left:2%">
<?php 
require_once('../config.php');

$qry_sales="select * from purchase where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
$rs_sales=mysql_query($qry_sales) or die(mysql_error($db));
$row_sales=mysql_fetch_array($rs_sales);

$qry_pre="select * from purchase_pre where vendor='".$row_sales['vendor']."' and maxid='".$row_sales['maxid']."' and session_id='".$row_sales['session_id']."' and company_id='".$_SESSION['company_id']."'";
$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));

echo "<table><tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:30%'>Product/Service</th><th style='text-align:center;width:13%'>Rate</th><th style='text-align:center;width:13%'>Unit</th><th style='text-align:center;width:20%'>Price</th><th style='text-align:center;width:10%'>VAT/S. %</th><th style='text-align:center;width:14%'>VAT/S. Amount</th></tr>";

while($row_pre=mysql_fetch_array($rs_pre))
{
	echo "<tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_pre['service']."</td><td style='text-align:center;'>".$row_pre['rate']."</td><td style='text-align:center;'>".$row_pre['unit']."</td><td style='text-align:center;'>".$row_pre['amt']."</td><td style='text-align:center;'>".$row_pre['tax_prsnt']."</td><td style='text-align:center;'>".$row_pre['tax_amt']."</td></tr>";
}

?>
</table>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>

