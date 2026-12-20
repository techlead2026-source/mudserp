<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Product/Service Details ID <?php echo $_GET['id']; ?></b></h5>
</div>
<div class="modal-body" style="text-align:center; margin-left:2%">
<?php 
require_once('../config.php');
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice List/ sales ID '.$_GET['id'].' View More Records ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

$qry_sales="select * from proforma_sales where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
$rs_sales=mysql_query($qry_sales) or die(mysql_error($db));
$row_sales=mysql_fetch_array($rs_sales);
$gst_type = $row_sales['gst_type'];
//$qry_pre="select * from sales_pre_tmp where customer='".$row_sales['customer']."' and maxid='".$row_sales['maxid']."' and session_id='".$row_sales['session_id']."' and company_id='".$_SESSION['company_id']."'";
$qry_pre="select * from proforma_pre where customer='".$row_sales['customer']."' and maxid='".$row_sales['maxid']."' and session_id='".$row_sales['session_id']."' and company_id='".$_SESSION['company_id']."'";
$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));
//if($rowtrans['gst_type'] == 'IGST') { 
//            
//        echo '<th style="text-align:center; border:1px solid #F2F2F2;">IGST</th>'
//        . '<th style="text-align:center; border:1px solid #F2F2F2;">IGST Amt.</th>';  
//        }
//        elseif($rowtrans['gst_type'] == 'UTGST') { 
//          echo '<th style="text-align:center; border:1px solid #F2F2F2;">UTGST</th>'
//        . '<th style="text-align:center; border:1px solid #F2F2F2;">UTGST Amt.</th>';  
//        }
//        else{
//               echo '<th style="text-align:center; border:1px solid #F2F2F2;">CGST</th>'
//        . '<th style="text-align:center; border:1px solid #F2F2F2;">CGST Amt.</th>';   
//            echo '<th style="text-align:center; border:1px solid #F2F2F2;">SGST</th>'
//        . '<th style="text-align:center; border:1px solid #F2F2F2;">SGST Amt.</th>';   
//        } 
echo "<table style='width:100%;'><tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:25%'>Product/Service</th>"
. "<th style='text-align:center;width:10%'>Rate</th>"
        . "<th style='text-align:center;width:10%'>Unit</th>"
        . "<th style='text-align:center;width:15%'>Price</th>";
if($gst_type == 'IGST')
{
   echo  "<th style='text-align:center;width:20%'>IGST %</th>"
        . "<th style='text-align:center;width:20%'>IGST Amount</th>";  
}
elseif($gst_type == 'UTGST'){
   echo  "<th style='text-align:center;width:20%'>UTGST %</th>"
        . "<th style='text-align:center;width:20%'>UTGST Amount</th>";  
}
else{
     echo  "<th style='text-align:center;width:10%'>CGST %</th>"
        . "<th style='text-align:center;width:10%'>CGST Amount</th>";
     echo  "<th style='text-align:center;width:10%'>SGST %</th>"
        . "<th style='text-align:center;width:10%'>SGST Amount</th>";
}
      
        echo  "</tr>";

while($row_pre=mysql_fetch_array($rs_pre))
{
	echo "<tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_pre['service']."</td>"
                . "<td style='text-align:center;'>".$row_pre['rate']."</td>"
                . "<td style='text-align:center;'>".$row_pre['unit']."</td>"
                . "<td style='text-align:center;'>".$row_pre['amt']."</td>";
                if($gst_type == 'IGST')
                {
                   echo"<td style='text-align:center;'>".$row_pre['igst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['igst_amt']."</td>";
                }
                elseif($gst_type == 'UTGST'){
                   echo"<td style='text-align:center;'>".$row_pre['utgst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['utgst_amt']."</td>";
                }
                else{
                   echo"<td style='text-align:center;'>".$row_pre['cgst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['cgst_amt']."</td>";
                   echo"<td style='text-align:center;'>".$row_pre['sgst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['sgst_amt']."</td>";
                } 
                echo"</tr>";
}

?>
</table>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>
