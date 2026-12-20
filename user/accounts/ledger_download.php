<?php
     include_once('chklogin.php');
     if ($val==1){
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Ledger Statement from ".$_GET['s_date']." To ".$_GET['e_date'];
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Banking Statement .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

echo "hi..";

if(date("m")>3){
	$year = date("Y");
	$date = $year."-04-01";
	$cdate = date("Y-m-d");
} else {
	$year = date("Y")-1;
	$date = $year."-04-01";
	$cdate = date("Y-m-d");
}

if(isset($_GET['submit'])) {
	$sdate=date('Y-m-d',strtotime($_GET['s_date'])); 
	$edate=date('Y-m-d',strtotime($_GET['e_date']));
	$sqlSrchs = "";
	if(!empty($_GET['type'])){
		$sqlSrchs = " AND ref_type = '".$_GET['type']."'";
	}
	if(!empty($_GET['user'])){
		$sqlSrchs = " AND crdr_cstname = '".$_GET['user']."'";
	}
	$aaa=" and date_sdate between '".$sdate."' and '".$edate."' and (ref_type like '%".$_GET['keywords']."%' OR name like '%". mysql_real_escape_string($_GET['keywords'])."%' OR date_sdate like '". mysql_real_escape_string($_GET['keywords'])."%' OR mode_invoice like '%".$_GET['keywords']."%' OR ref_no like '%".$_GET['keywords']."%' OR account_for_remark like '%".$_GET['keywords']."%' OR crdr_cstname like '%".$_GET['keywords']."%') {$sqlSrchs} and company='".$_SESSION['company']."'";
} else {
	$aaa=" and date_sdate between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
}


$qrytrans="select * from tbl_ledger where 1 $aaa order by date_sdate";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

echo "Type" ."\t". "Bank Name/Sales" ."\t". "Date" ."\t". "Mode" ."\t". "Ref No" ."\t". "Credit(Cr)" ."\t". "Debit(Dr)" ."\t". "Account For"."\t". "Creditor/Debitor" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1)){
    echo $rowtrans['ref_type']."\t".$rowtrans['name']."\t".$rowtrans['date_sdate']."\t".$rowtrans['mode_invoice']."\t".$rowtrans['ref_no']."\t".$rowtrans['credit']."\t".$rowtrans['debit_payable']."\t".$rowtrans['account_for_remark']."\t".$rowtrans['crdr_cstname']."\n";
$i++;   
}

?>



<?php
}
?>