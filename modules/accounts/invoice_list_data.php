<?php
include 'chklogin.php'; 
$data_type = $_REQUEST['types'];
$ser='<option value="">Select Product/Service </option>';
if($data_type=='Service')
{
  $qry_ser="select * from services where company='".$_SESSION['company']."' order by service";
    $rs_ser = mysql_query($qry_ser) or die (mysql_error($db));

  while($row_ser = mysql_fetch_assoc($rs_ser))
    {
        $ser.='<option value="'.$row_ser['service'].'">'.$row_ser['service'].'</option>';
  }  
}
else{
        $qry_pro="select * from products where company='".$_SESSION['company']."' order by product";
      $rs_pro = mysql_query($qry_pro) or die (mysql_error($db));
      while($row_pro = mysql_fetch_assoc($rs_pro))
      {
          $ser.='<option value="'.$row_pro['product'].'">'.$row_pro['product'].'(P)</option>';
  }  
  $qry_ser="select * from services where company='".$_SESSION['company']."' order by service";
    $rs_ser = mysql_query($qry_ser) or die (mysql_error($db));

  while($row_ser = mysql_fetch_assoc($rs_ser))
    {
        $ser.='<option value="'.$row_ser['service'].'">'.$row_ser['service'].'(S)</option>';
  }
}


echo $ser;
  