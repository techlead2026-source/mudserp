<div id="popupclose">
<div class="modal-header  buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Expenses Details ID : <?php echo $_GET['id']; ?> </b></h5>
</div>
<div class="modal-body" >
<?php 
require_once('../config.php');

$qry_sales="select * from emp_expenses where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
$rs_sales=mysql_query($qry_sales) or die(mysql_error($db));
$row_sales=mysql_fetch_array($rs_sales);
 echo "<table style='width: 100%;'>"; 
echo "<tr><td style='margin-right:5px;'>Recommended By</td><td>".$row_sales['recommended']."</td></tr>";
echo "<tr><td style='margin-right:5px;'>Approved By</td><td>".$row_sales['approve']."</td></tr>";
echo "<tr><td style='margin-right:5px;'>Remarks</td><td>".$row_sales['remark']."</td></tr>";



?>
</table>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>
</div>
  
