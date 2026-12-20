
<?php

include_once('../../chklogin.php');
if ($val==1){

    $qualified_data="";
    $qrycat="select qualified_data from custom_lead_status where company_id='".$_SESSION['company_id']."'";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    while($row_cat = mysql_fetch_assoc($rscat)){
        $qualified_data = $row_cat['qualified_data'];
    }
    $qualified_data = str_replace("[", "(",$qualified_data);
    $qualified_data = str_replace("]", ")",$qualified_data);
    if(!empty($qualified_data)){
        $sqlQlfed = " AND status IN ".$qualified_data."";
    } else {
        $sqlQlfed = "";
    }


    $today=date('Y-m-d');
    $aaa = "next_c" . "all<='".date('Y-m-d')."' and next_call<>'1970-01-01' and next_call<>'0000-00-00' and status<>'Converted' and status<>'Junk Lead' and status<>'Not interested' and status<>'Lost Lead' and company='" . $_SESSION['company'] . "'";
    $qry_followup = "select * from lead_info where $aaa $sqlQlfed order by next_call DESC";
    $rs_followup=mysql_query($qry_followup);
    $followup=mysql_num_rows($rs_followup);
    if($followup > 0){
        echo $followup;
    } else {
        echo "0";
    }
 } else{
    echo "Nothig Found";
 }

?>