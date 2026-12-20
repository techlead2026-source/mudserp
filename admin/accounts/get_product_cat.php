<?php
include 'chklogin.php'; 
$data_type = $_REQUEST['types'];
$ser='<option value="">Select Product/Service </option>';
if($data_type=='Service')
{
  echo $qry_ser="select * from services where company='".$_SESSION['company']."' group by category order by service";
    $rs_ser = mysql_query($qry_ser) or die (mysql_error($db));

  while($row_ser = mysql_fetch_assoc($rs_ser))
    {
        $ser.='<option value="'.$row_ser['category'].'">'.$row_ser['category'].'</option>';
  }  
}
else{
       echo $qry_pro="select * from products where company='".$_SESSION['company']."' group by category order by product";
      $rs_pro = mysql_query($qry_pro) or die (mysql_error($db));
      while($row_pro = mysql_fetch_assoc($rs_pro))
      {
          $ser.='<option value="'.$row_pro['category'].'">'.$row_pro['category'].'</option>';
  }  
}

echo $ser;
  ?>
