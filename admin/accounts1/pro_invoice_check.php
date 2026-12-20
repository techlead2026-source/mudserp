<?php
    include_once('chklogin.php');
  if ($val==1){
    $q = $_REQUEST['q'];
//    $queryck="select * from proforma_invoice where company= '".$_SESSION['company']."' and invoice_no='".$q."' and invoice_to<>'CASH'";
    $queryck="select * from proforma_invoice where company= '".$_SESSION['company']."' and invoice_no='".$q."' ";
    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
    $num=  mysql_num_rows($rstrans); 
    if ($num==0){
      echo '<span class="fa fa-check" style="color:green;"></span>';
    }
    else{
      echo '<span style="color:red;">Already Exists*</span>';
    }
  }
?>