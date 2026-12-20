<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Product Details ID <?php echo $_GET['id']; ?></b></h5>
</div>
<div class="modal-body" style="text-align:center;">
    <div class="table-responsive">
        
   
<?php 
require_once('chklogin.php');

    $qry_pre1="select * from dis_invoice where id='".$_GET['id']."'";
    $rs_pre1=mysql_query($qry_pre1) or die(mysql_error($db));
    $row_pre1=mysql_fetch_array($rs_pre1);
//    while()
//    {
        $remarks = $row_pre1['remarks'];
//    }
    $qry_pre="select * from dis_invoice_trans where dis_invoice_id='".$_GET['id']."'";
    $rs_pre=mysql_query($qry_pre) or die(mysql_error($db));

echo "<table class='table table-border table-responsive'><tr style='border-bottom:1px solid grey;'>"
. "<th style='text-align:left;width:20%'>Product</th>"
. "<th style='text-align:left;width:18%'>Description</th>"
. "<th style='text-align:left;width:7%'>HSN</th>"
        . "<th style='text-align:center;width:7%'>Rate</th>"
        . "<th style='text-align:center;width:7%'>Unit</th>"
        . "<th style='text-align:center;width:7%'>Price</th>";
        if($row_pre1['gst_type'] == 'IGST')
        {
           echo "<th style='text-align:center;width:15%'>IGST %</th>"
        . "<th style='text-align:center;width:15%'>IGST Amt.</th>";
        }
        elseif($row_pre1['gst_type']=='UTGST')
        {
          echo "<th style='text-align:center;width:15%'>UTGST %</th>"
        . "<th style='text-align:center;width:15%'>UTGST Amt.</th>";
        }
        else{
            echo "<th style='text-align:center;width:7%'>CGST. %</th>"
        . "<th style='text-align:center;width:8%'>CGST Amt.</th>";
            echo "<th style='text-align:center;width:7%'>SGST. %</th>"
        . "<th style='text-align:center;width:8%'>SGST Amt.</th>"; 
        }
        
        echo"</tr>";

while($row_pre=mysql_fetch_array($rs_pre))
{
    $rate = $row_pre['rate'];
    $product_id = $row_pre['product_id'];
    $quantity = $row_pre['quantity'];
    $tax_percent = $row_pre['tax_percent'];
	echo "<tr style='border-bottom:1px solid grey;'>"
            . "<td style='text-align:left;'>".get_product_name($product_id)."</td>"
            . "<td style='text-align:center;'>".$row_pre['description']."</td>"
            . "<td style='text-align:center;'>".$row_pre['hsn']."</td>"
            . "<td style='text-align:center;'>".$rate."</td>"
            . "<td style='text-align:center;'>".$quantity."</td>"
            . "<td style='text-align:center;'>".$row_pre['rate']*$row_pre['quantity']."</td>";
              if($row_pre1['gst_type'] == 'IGST')
                {
                   echo "<td style='text-align:center;'>".$row_pre['igst']."</td>"
               . "<td style='text-align:center;'>".$row_pre['igst_amt']."</td>";
                }
                elseif($row_pre1['gst_type']=='UTGST')
                {
                  echo "<td style='text-align:center;'>".$row_pre['utgst']."</td>"
               . "<td style='text-align:center;'>".$row_pre['utgst_amt']."</td>";
                }
                else{
                   echo "<td style='text-align:center;'>".$row_pre['cgst']."</td>"
               . "<td style='text-align:center;'>".$row_pre['cgst_amt']."</td>";
                   echo "<td style='text-align:center;'>".$row_pre['sgst']."</td>"
               . "<td style='text-align:center;'>".$row_pre['sgst_amt']."</td>";
                }
            echo"</tr>";
}
echo "<tr><td>Remarks</td><td colspan='6'>$remarks<td></tr>"

?>
</table>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>
