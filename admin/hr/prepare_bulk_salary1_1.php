<?php  require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */include_once('chklogin.php');


     if ($val==1)
     {
//visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payroll/Applicable Exemptions Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
     
if (isset($_POST['submit']))
         {
//     echo "<br>===================<br><pre>";
//     $monthNames =$_POST['monthNames'];
     $month2 =$_POST['monthNames']; 
     $p_date =$_POST['p_date'];
     $acc_t =$_POST['acc_t'];
     $acc_n =$_POST['acc_n'];
     $acc_tt =$_POST['acc_tt'];
     $acc_nt =$_POST['acc_nt'];
     $userid =$_POST['userid'];
     $ecode =$_POST['ecode'];
     $job =$_POST['job'];
     $basic =$_POST['basic'];
     $hra =$_POST['hra'];
     $t_all =$_POST['t_all'];
     $e_all =$_POST['e_all'];
     $bonus =$_POST['bonus'];
     $vehicle =$_POST['vehicle'];
     $emp_tCompensatory =$_POST['emp_tCompensatory'];
     $nnpl =$_POST['nnpl'];
     $incentive =$_POST['incentive'];
     $pss =$_POST['pss'];
     $arrears =$_POST['arrears'];
     $other =$_POST['other'];
     $pf =$_POST['pf'];
     $esi =$_POST['esi'];
     $tds =$_POST['tds'];
     $npl =$_POST['npl'];
     $nsbd =$_POST['nsbd'];
     $total_d =$_POST['total_d'];
     $nsc =$_POST['nsc'];
     $pte =$_POST['pte'];
//     echo "</pre><br>===================<br>";
     echo "<br>===================<br>";
      print_r($_POST);
     echo "<br>===================<br>";
    print_r($_POST['check_list']);
    $total_row = php8_count($_POST['check_list']);
    for($ii=0;$ii<$total_row;$ii++){
        echo $userid[$ii];
        echo "<br>===================<br>";
        echo "<pre>";
        $p_date =date('Y-m-d',strtotime($p_date));
        echo $query1="insert into salary (name,emp_tCompensatory,code,job_type,bank,date,month,basic,hra,ea,ta,incentive,bonus,pss,vm,arrears,nsbd,nnpl,npl,pf,tds,esi,other,total_d,nsc,remark,company) 
	values ('".$userid[$ii]."','".$emp_tCompensatory[$ii]."','".$ecode[$ii]."','".$job[$ii]."' ,'' ,'".$p_date."','".$month2."','".$basic[$ii]."','".$hra[$ii]."' ,'".$e_all[$ii]."','".$t_all[$ii]."','".$incentive[$ii]."',
		'".$bonus[$ii]."' ,'".$pss[$ii]."','".$vehicle[$ii]."','".$arrears[$ii]."', '".$nsbd[$ii]."' ,'".$nnpl[$ii]."','".$npl[$ii]."','".$pf[$ii]."','".$tds[$ii]."' ,'".$esi[$ii]."','".$other[$ii]."','".$total_d[$ii]."','".$nsc[$ii]."','".$remark."','".$_SESSION['company']."')";
//$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
          echo "</pre>";
    }
//    print_r($_POST);
}

     }
?>
