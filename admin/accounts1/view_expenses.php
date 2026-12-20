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
//$rowemp['expenses_type'];
$gst_type=$row_sales['gst_type'];
//echo $gst_type;
 echo "<table style='width: 100%;'>"; 
 
 if($gst_type == '(CGST + SGST)')
 {
     $abv = $row_sales['samt']/2;
    echo "<tr><td style='margin-right:5px;'>CGST :</td><td>".$row_sales['cgst_amt']."</td><td style='margin-right:5px;'>SGST :</td><td>".$row_sales['sgst_amt']."</td></tr>"; 
 
    echo "<tr>";
 }
  elseif($gst_type == 'IGST'){
       echo "<tr><td style='margin-right:5px;'>".$gst_type." :</td><td>".$row_sales['igst_amt']."</td>";   
        echo "<td style='margin-right:5px;'>Bill Amount :</td><td>".$row_sales['amt']."</td></tr>";
  }
  elseif($gst_type == 'UTGST'){
      echo "<tr><td style='margin-right:5px;'>".$gst_type." :</td><td>".$row_sales['utgst_amt']."</td>";  
        echo "<td style='margin-right:5px;'>Bill Amount :</td><td>".$row_sales['amt']."</td></tr>";
  }
  else{
      
     echo "<tr><td style='margin-right:5px;'> Tax:</td><td>".$row_sales['samt']."</td>";  
    echo "<td style='margin-right:5px;'>Bill Amount :</td><td>".$row_sales['amt']."</td></tr>";
//   echo "<td style='margin-right:5px;'>Bill Amount :</td><td>".$row_sales['amt']."</td></tr>";
 }
  if($gst_type == '(CGST + SGST)')
  {
     echo "<td style='margin-right:5px;'>Bill Amount :</td><td>".$row_sales['amt']."</td>"; 
  }
//echo "<td style='margin-right:5px;'>Bill Amount :</td><td>".$row_sales['amt']."</td>";
//echo "<tr><td style='margin-right:5px;'>Discount :</td><td>".$row_sales['discount']."</td></tr>";
//echo "<tr><td style='margin-right:5px;'>Recommended By :</td><td>".$row_sales['recommended']."</td></tr>";
echo "<td style='margin-right:5px;'>Approved By :</td><td>".$row_sales['approve']."</td></tr>";
echo "<tr><td style='margin-right:5px;'>Remarks :</td><td>".$row_sales['remark']."</td></tr>";




?>
</table>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>
</div>
  
