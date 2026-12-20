<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
  include_once('chklogin.php');
  if ($val==1){
  include_once("sal_cal.php"); 
  
  if (isset($_POST['submit_user'])){
      $months = $_REQUEST['months'];
      $years = $_REQUEST['years'];
      $n_date = $years."-".$months;
        $re_page ="months=$months&years=$years";
      $sql1 ="DELETE FROM `salary_extra_val` WHERE `sal_month` like '%" . $n_date . "%' and company_id='".$_SESSION['company_id']."' ";
      $rstr_kk = mysql_query($sql1) or die (mysql_error($db)); 

      $total_row = php8_count($_POST['empsno']); 
      $s_date =$n_date."-".date('d');
      $incentive =$_POST['incentive'];
      $arrears =$_POST['arrears'];
      $pss =$_POST['pss'];
      $emp_sno =$_POST['empsno'];
      $other_deduction =$_POST['other'];

      echo "<pre>";
      print_r($_POST);
      echo "</pre>";
      for($ii=0;$ii<$total_row;$ii++){
        echo $ii;

        
      }
  }
	 
	
}
	 ?>




