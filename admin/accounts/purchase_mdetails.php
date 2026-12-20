<div id="popupclose">
<div class="modal-header  buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Product Details ID : <?php echo $_GET['id']; ?> </b></h5>
</div>
<div class="modal-body" >
<?php 
require_once('../config.php');

$qry_sales="select * from purchase where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
$rs_sales=mysql_query($qry_sales) or die(mysql_error($db));
$row_sales=mysql_fetch_array($rs_sales);
$gst_type = $row_sales['gst_type'];
 echo "<table style='width: 100%;'><tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:25%'>Product/Service</th>"
 
. "<th style='text-align:center;width:10%'>Tkt ID</th>"
. "<th style='text-align:center;width:10%'>Rate</th>"
         . "<th style='text-align:center;width:10%'>Unit</th>"
         . "<th style='text-align:center;width:15%'>Price</th>";
 if($gst_type == '(CGST + SGST)')
 {
  echo "<th style='text-align:center;width:10%'>SGST %</th>"
    . "<th style='text-align:center;width:10%'>SGST Amount</th>";   
  echo "<th style='text-align:center;width:10%'>CGST %</th>"
    . "<th style='text-align:center;width:10%'>CGST Amount</th>";   
 }
 else{
     if($gst_type!='') { } else{ $gst_type ="GST";}
   echo "<th style='text-align:center;width:20%'>".$gst_type."%</th>"
         . "<th style='text-align:center;width:20%'>".$gst_type." Amount</th>";  
 }
         
         echo"</tr>";
//if($row_sales['s_type'] == 'Multiple')
//{
    $qry_pre="select * from purchase_pre where vendor='".$row_sales['vendor']."' and maxid='".$row_sales['maxid']."' and session_id='".$row_sales['session_id']."' and company_id='".$_SESSION['company_id']."'";
   $rs_pre=mysql_query($qry_pre) or die(mysql_error($db));

  

   while($row_pre=mysql_fetch_array($rs_pre))
   {
        echo "<tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_pre['service']."</td>"
                . "<td style='text-align:center;'>".$row_pre['ticket_id']."</td>"
                . "<td style='text-align:center;'>".$row_pre['rate']."</td>"
                . "<td style='text-align:center;'>".$row_pre['unit']."</td>"
                . "<td style='text-align:center;'>".$row_pre['amt']."</td>";
         if($gst_type == '(CGST + SGST)')
            {
               echo"<td style='text-align:center;'>".$row_pre['cgst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['cgst_amt']."</td>";
             echo"<td style='text-align:center;'>".$row_pre['sgst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['sgst_amt']."</td>";            
             
            }
            elseif($gst_type == 'IGST')
            {
              echo"<td style='text-align:center;'>".$row_pre['igst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['igst_amt']."</td>";  
            }
            elseif($gst_type == 'UTGST'){
               echo"<td style='text-align:center;'>".$row_pre['utgst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['utgst_amt']."</td>"; 
            }
            else{
               echo"<td style='text-align:center;'>".$row_pre['tax_prsnt']."</td>"
                . "<td style='text-align:center;'>".$row_pre['tax_amt']."</td>"; 
            }
               
                echo "</tr>";
   }   
//}
//else{
//    echo "<tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_sales['service']."</td><td style='text-align:center;'>".$row_sales['rate']."</td><td style='text-align:center;'>".$row_sales['unit']."</td><td style='text-align:center;'>".$row_sales['amt']."</td>";
//    $to_amt = $row_sales['amt'];     
//    $sa_amt = $row_sales['samt'];
//    $tax_per = ($sa_amt*100)/$to_amt;
//    echo "<td style='text-align:center;'>".$tax_per."</td>";
////          $_POST['unit']*$_POST['rate']*$_POST['tax_prsnt']/100;
//          echo  "<td style='text-align:center;'>".$row_sales['samt']."</td></tr>";
//          
//}
echo "<tr><td>Remarks</td><td colspan='5'>".$row_sales['remark']."</td></tr>"



?>
</table>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>
</div>
    
<!--<script>
  function cross()
    {
        var fewSeconds = 1;
        document.getElementById("popupclose").style.display = "none"; 
        setTimeout(function(){
          document.getElementById("popupclose").style.display = ""; 
       }, fewSeconds*10);
       
    }
</script>-->

