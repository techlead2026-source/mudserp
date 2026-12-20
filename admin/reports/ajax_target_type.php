<?php 
include_once('chklogin.php');
if ($val==1){
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 


  $tragetType = $_POST['tragetType'];

  if($tragetType == '1'){
    echo "<option value=''>Select Employee Name</option>";
    $qrydist2="select * from user where company_id='".$_SESSION['company_id']."' and user_status='Active'";
    $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
      while($rowdist2 = mysql_fetch_assoc($rsdist2)){
        echo "<option value='".$rowdist2['sno']."'>".display_usernamebyuserid($rowdist2['name'])."-(".$rowdist2['userid'].")</option>";
    }
  } else if($tragetType == '2'){
    echo "<option value=''>Select Product/Service</option>";
    $qrydist2="select sno, product from products where company_id='".$_SESSION['company_id']."' GROUP BY product";
    $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
      while($rowdist2 = mysql_fetch_assoc($rsdist2)){
        echo "<option value='P-".$rowdist2['sno']."'>".$rowdist2['product']."-(P)</option>";
    }
    $qrydist3="select sno, service from services where company_id='".$_SESSION['company_id']."' GROUP BY service";
    $rsdist3 = mysql_query($qrydist3) or die (mysql_error($db)); 
      while($rowdist3 = mysql_fetch_assoc($rsdist3)){
        echo "<option value='S-".$rowdist3['sno']."'>".$rowdist3['service']."-(S)</option>";
    }
  } else if($tragetType == '3'){
    echo "<option value=''>Select Product Categories</option>";
    $qrydist2="select sno, category from products where company_id='".$_SESSION['company_id']."' GROUP BY category";
    $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
      while($rowdist2 = mysql_fetch_assoc($rsdist2)){
        echo "<option value='P-".$rowdist2['sno']."'>".$rowdist2['category']."-(P)</option>";
    }
    $qrydist2="select sno, category from services where company_id='".$_SESSION['company_id']."' GROUP BY category";
    $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
      while($rowdist2 = mysql_fetch_assoc($rsdist2)){
        echo "<option value='S-".$rowdist2['sno']."'>".$rowdist2['category']."-(S)</option>";
    }
  } else if( $tragetType == '4'){
    $qrycat="select * from custom_lead_source where company_id='".$_SESSION['company_id']."'";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    while($row_cat = mysql_fetch_assoc($rscat)){
      $df =  json_decode($row_cat['status_data']);

      echo "<option value=''>Select ".$row_cat['field_name']."</option>";
      foreach($df as $re){
          echo "<option value='$re'>$re</option>";
      }
    }
  }

}









