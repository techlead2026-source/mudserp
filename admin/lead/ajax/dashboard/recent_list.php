
<?php

include_once('../../chklogin.php');
if ($val==1){
    $qry_tkt="select sno, lead_company, person_name, status from lead_info where company='".$_SESSION['company']."' order by sno desc limit 5";
    $rs_tkt=mysql_query($qry_tkt);
    echo "<ul class='todo-list ui-sortable'>";
    while($row_tkt=mysql_fetch_assoc($rs_tkt)){
      echo "<li>";
      echo '<span class="handle ui-sortable-handle">';
      echo '<i class="fa fa-ellipsis-v"></i>';
      echo '<i class="fa fa-ellipsis-v"></i>';
      echo '</span>';
      echo "<a href='lead.php?p=1' style='text-decoration:none;'><b>Tracking Id-</b>".$row_tkt['sno'].", <b>Company-</b> ".$row_tkt['lead_company'].", <b>Contact Person-</b> ".display_usernamebyuserid($row_tkt['person_name'])." </b><small class='label label-danger'><i class='fa fa-status'></i>".$row_tkt['status']."</small></a>";
      echo "</li>";
    }
    echo "</ul>";
 } else{
      echo "<ul class='todo-list ui-sortable'>";
      echo "<li><h4>Nothig Found</h4></li>";
      echo "</ul>";
 }

?>