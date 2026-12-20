<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/List Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
		
	  $qryacc_n="select * from account_name order by name";
      $rsacc_n = mysql_query($qryacc_n) or die (mysql_error($db));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
	 
	  $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
	  }
	  
	 
	 $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }
	 
	 
	 $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	 
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
//		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date'])); 
                if (date('m') <= 3) {//Upto June 2014-2015
//                   echo  $financial_year = (date('Y')-1) . '-' . date('Y');
                    $s_date = (date('Y')-1)."-03-31";
                    $e_date = date('Y')."-04-01";
                } else {//After June 2015-2016
//                    echo $financial_year = date('Y') . '-' . (date('Y') + 1);
                     $s_date = date('Y')."-03-31";
                    $e_date = (date('Y')+1)."-04-01";
                } 
		if(isset($_REQUEST['e_date']))
		{
                    $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
		} 
		if($_REQUEST['s_date'] !='')
		{
		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
		} 
               
//                echo "dsfsdfsdf";         
    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if(isset($_REQUEST['search']))
              {
    			 //--N.K. BHARTI - 22-Mar-2017
                  //$cashinv = $_REQUEST['cashinv'] != "" ? ($_REQUEST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
                  $aaa="and b.invoice_cat='sales' and a.p_date between '".$s_date."' and '".$e_date."' and a.customer like '%".$_REQUEST['userid']."%' and a.sno like '%".$_REQUEST['s_id']."%' and a.service like '%".  mysql_real_escape_string($_REQUEST['service'])."%' and a.company='".$_SESSION['company']."'";
                  $aaa_2="and invoice_cat='sales' and p_date between '".$s_date."' and '".$e_date."' and customer like '%".$_REQUEST['userid']."%' and sno like '%".$_REQUEST['s_id']."%' and service like '%".  mysql_real_escape_string($_REQUEST['service'])."%' and company='".$_SESSION['company']."'";
                 $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&customer=".$_REQUEST['userid']."&sales_id=".$_REQUEST['s_id']."&service=".$_REQUEST['service']."&search=search"; 
                         
              }
              else {
                   $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&search=search1";
                  $aaa="and b.invoice_cat='sales' and a.company='".$_SESSION['company']."' and a.p_date between '".$s_date."' and '".$e_date."' ";
                  $aaa_2="and invoice_cat='sales' and company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."' ";
                
              } 
    /*******************************
     * End Search Condition Code 
     ********************************/
    
    /**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/
               $qrytrans1="select sum(a.total) as total, sum(a.paid) as paid, sum(a.od) as od, sum(a.unit) as unit, sum(a.samt) as samt, sum(a.tds) as tds from po_sales a join po_invoice b on b.invoice_no = a.invoice $aaa and a.b_id=0";
//    echo $qrytrans1="select sum(total) as total, sum(paid) as paid, sum(od) as od, sum(unit) as unit, sum(samt) as samt, sum(tds) as tds from po_sales $aaa_2";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
	$total=0.00+$rowtrans1['total'];
	$paid =0.00+$rowtrans1['paid'];
	$od =0.00+$rowtrans1['od'];
	$unit=0.00+$rowtrans1['unit'];
	$samt =0.00+$rowtrans1['samt'];
	$tds =0.00+$rowtrans1['tds'];
	/**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/         
              
   
    ?>
    <!----------------------- Start : Your page Content ----------------------->

<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
<?php
  $po_inv_link ='../../common/accounts/list_po_invoice.php';
  include $po_inv_link;
  
include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>