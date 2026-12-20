<?php
     include_once('chklogin.php');
     if ($val==1)
     {
require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "List Finance and Opening from ".$_GET['s_date']." To ".$_GET['e_date'];
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Finance and Opening Statement .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php
$s_date = date('Y-m-d',strtotime($_GET['s_date']));
    
if(!empty($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
}else{
    $e_date = date('Y-m-d');
}


 if(isset($_GET['submit'])){
    $aaa=" date between '".$s_date."' and '".$e_date."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and sno like '%".$_GET['t_id']."%' and acc_t like '%".$_GET['t_type']."%' and company_id='".$_SESSION['company_id']."' and (acc_t<>'Bank Payment' and acc_t<>'Bank Income')";
  
} else {
  $aaa=" company_id='".$_SESSION['company_id']."' and (acc_t<>'Bank Payment' and acc_t<>'Bank Income')";

}

// Query---
$qrytrans = "select * from borrowing where $aaa order by date DESC";
$rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));

echo "Trans-Id"."\t". "Trans-Type"."\t"."Name(Cr/Dr)"."\t"."Bank Name"."\t"."Date"."\t"."Cheque/Draft No"."\t"."Account For"."\t"."Amount"."\t"."Cr/Dr"."\t"."Amount Paid"."\t"."Interest Paid"."\n";
$i=1; 
$i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        if($rowtrans['acc_t']=='Investment' or $rowtrans['acc_t']=='Withdraw' or $rowtrans['acc_t']=='Advance Paid')
  {
    $crdr = '(Dr)';
  }
  else if($rowtrans['acc_t']=='Loan Fund' or $rowtrans['acc_t']=='Deposit' or $rowtrans['acc_t']=='Advance Received')
  {
    $crdr = '(Cr)';
  }
  else if($rowtrans['type']==1 or $rowtrans['type']==5 or $rowtrans['type']==6)
  {
    $crdr = '(Cr)';
  }
  else if($rowtrans['type']==2 or $rowtrans['type']==3 or $rowtrans['type']==4)
  {
    $crdr = '(Dr)';
  }
        else if($rowtrans['trans_type']==25)
  {
            if($rowtrans['acc_n']=='Deposit')
            {
            $crdr = '(Cr)';
            }
            if($rowtrans['acc_n']=='Withdraw')
            {
            $crdr = '(Dr)';
            }
  }
  
  if($rowtrans['acc_t']=='Loan Fund' or $rowtrans['acc_t']=='Investment' or $rowtrans['acc_t']=='Investment OB' or $rowtrans['acc_t']=='Loan OB' or $rowtrans['acc_t']=='Giver/Receiver OB')
  {
    $paid=$rowtrans['paid'];
    $interest=$rowtrans['paid_int'];
  }
  else
  {
    $paid='NA';
    $interest='NA';;
  }
  
    //echo"<tr><td>".$rowtrans['sno']."</td><td>".$rowtrans['acc_t']."</td><td>".$rowtrans['name']."</td><td>".$rowtrans['bank']."</td><td>".date('d-m-Y',strtotime($rowtrans['date']))."</td><td>".$rowtrans['mode']."</td><td>".$rowtrans['acc_for']."</td><td>".$rowtrans['payment'].$crdr."</td><td>".$paid."</td><td>".$interest."</td></tr>";

  echo $rowtrans['sno']."\t".$rowtrans['acc_t']."\t".$rowtrans['name']."\t".$rowtrans['bank']."\t".date('d-m-Y',strtotime($rowtrans['date']))."\t".$rowtrans['mode']."\t".$rowtrans['acc_for']."\t".$rowtrans['payment']."\t".$crdr."\t".$paid."\t".$interest."\n";

    
    $i++;
}

?>



<?php
}
?>


