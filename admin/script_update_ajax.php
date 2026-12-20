<?php 
include_once('chklogin.php');

  
     $qrytrans = "select * from script_master_bouns_year where script_no  = '".$_REQUEST['sno']."' ";
//              $qrytrans="select * from services where company='".$_SESSION['company']."' order by sno limit $s,15";
              $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));

        $rowtrans = mysql_fetch_assoc($rstrans);

echo $qrytrans;
        if (empty($rowtrans)) {
          # code...
           $query = "Insert Into   script_master_bouns_year SET 
        `".$_REQUEST['id']."` = '".$_REQUEST['dataa']."' 
         , script_no   = '".$_REQUEST['sno']."',
         script_namee = '".$_REQUEST['script_namee']."'
         ";
         echo $query;
        $rstrans = $conn->query($query);
        }else{
        $query = "update  script_master_bouns_year SET 
        `".$_REQUEST['id']."` = '".$_REQUEST['dataa']."',
          script_namee = '".$_REQUEST['script_name']."'
         where script_no   = '".$_REQUEST['sno']."'
         ";
         echo $query;
        $rstrans = $conn->query($query);
      }


?>