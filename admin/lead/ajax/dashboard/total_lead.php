
<?php

    include_once('../../chklogin.php');
    if ($val==1){
        $qry_total="select sno from lead_info where company='".$_SESSION['company']."'";
        $rs_total=mysql_query($qry_total);
        $total=mysql_num_rows($rs_total);
        if($total > 0){
            echo $total;
        } else {
            echo "0";
        }
     } else{
        echo "Nothig Found";
     }

?>