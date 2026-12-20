<?php
include_once ('chklogin.php');
if ($val == 1){


  $qry_companies="select company_name from company_info";
  $rs_companies=  mysql_query($qry_companies,$db) or die(mysql_error($db));
  $companies='';
  while($row_companies= mysql_fetch_array($rs_companies))
  {
      $companies .="<option>".$row_companies['company_name']."</option>";
  }
  
  if (isset($_POST['submit']))
  {
  $queryck="select company_name from company_info where company_name= '".$_POST['new_name']."'";
  $rs_ck = mysql_query($queryck, $db) or die (mysql_error($db));
  $num=  mysql_num_rows($rs_ck);
    if ($num==0)
    {
    
$update_1="UPDATE company_info SET company_name='".$_POST['new_name']."' WHERE company_name='".$_POST['old_name']."'";
$rs_1 = mysql_query($update_1, $db) or die (mysql_error($db));

$update_2="UPDATE licence_info SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_2 = mysql_query($update_2, $db) or die (mysql_error($db));

$update_3="UPDATE user SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3 = mysql_query($update_3, $db) or die (mysql_error($db));

$update_4="UPDATE user_lead SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_4 = mysql_query($update_4, $db) or die (mysql_error($db));

$update_5="UPDATE bank SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_5 = mysql_query($update_5, $db) or die (mysql_error($db));

$update_6="UPDATE bank_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_6 = mysql_query($update_6, $db) or die (mysql_error($db));

$update_7="UPDATE borrowing SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_7 = mysql_query($update_7, $db) or die (mysql_error($db));

$update_8="UPDATE borrowing_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_8 = mysql_query($update_8, $db) or die (mysql_error($db));

$update_9="UPDATE customer SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_9 = mysql_query($update_9, $db) or die (mysql_error($db));

$update_10="UPDATE employee SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_10 = mysql_query($update_10, $db) or die (mysql_error($db));

$update_11="UPDATE emp_expenses SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_11 = mysql_query($update_11, $db) or die (mysql_error($db));

$update_12="UPDATE exp_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_12 = mysql_query($update_12, $db) or die (mysql_error($db));

$update_13="UPDATE invoice SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_13 = mysql_query($update_13, $db) or die (mysql_error($db));

$update_14="UPDATE lead_info SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_14 = mysql_query($update_14, $db) or die (mysql_error($db));

$update_15="UPDATE lead_ivr SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_15 = mysql_query($update_15, $db) or die (mysql_error($db));

$update_16="UPDATE lead_logs_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_16 = mysql_query($update_16, $db) or die (mysql_error($db));

$update_17="UPDATE lead_quotepro SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_17 = mysql_query($update_17, $db) or die (mysql_error($db));

$update_18="UPDATE lead_quotepro_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_18 = mysql_query($update_18, $db) or die (mysql_error($db));

$update_19="UPDATE opening_blnc SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_19 = mysql_query($update_19, $db) or die (mysql_error($db));

$update_20="UPDATE partners SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_20 = mysql_query($update_20, $db) or die (mysql_error($db));

$update_21="UPDATE partner_lic_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_21 = mysql_query($update_21, $db) or die (mysql_error($db));

$update_22="UPDATE products SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_22 = mysql_query($update_22, $db) or die (mysql_error($db));

$update_23="UPDATE products_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_23 = mysql_query($update_23, $db) or die (mysql_error($db));

$update_24="UPDATE profit_loss SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_24 = mysql_query($update_24, $db) or die (mysql_error($db));

$update_25="UPDATE proforma_i SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_25 = mysql_query($update_25, $db) or die (mysql_error($db));

$update_26="UPDATE proforma_s SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_26 = mysql_query($update_26, $db) or die (mysql_error($db));

$update_27="UPDATE pr_category SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_27 = mysql_query($update_27, $db) or die (mysql_error($db));

$update_28="UPDATE purchase SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_28 = mysql_query($update_28, $db) or die (mysql_error($db));

$update_29="UPDATE purchase_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_29 = mysql_query($update_29, $db) or die (mysql_error($db));

$update_30="UPDATE salary SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_30 = mysql_query($update_30, $db) or die (mysql_error($db));

$update_31="UPDATE salary_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_31 = mysql_query($update_31, $db) or die (mysql_error($db));

$update_32="UPDATE sales SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_32 = mysql_query($update_32, $db) or die (mysql_error($db));

$update_33="UPDATE sales_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_33 = mysql_query($update_33, $db) or die (mysql_error($db));

$update_34="UPDATE services SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_34 = mysql_query($update_34, $db) or die (mysql_error($db));

$update_35="UPDATE vendor SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_35 = mysql_query($update_35, $db) or die (mysql_error($db));

$update_36="UPDATE expenses SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_36 = mysql_query($update_36, $db) or die (mysql_error($db));

$update_37="UPDATE lead_level SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_37 = mysql_query($update_37, $db) or die (mysql_error($db));

$update_31="UPDATE lead_logs SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_31 = mysql_query($update_31, $db) or die (mysql_error($db));

$update_3_01="UPDATE user_license_info SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3_01 = mysql_query($update_3_01, $db) or die (mysql_error($db));
$update_3_02="UPDATE track_order SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3_02 = mysql_query($update_3_02, $db) or die (mysql_error($db));
$update_3_03="UPDATE track SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3_03 = mysql_query($update_3_03, $db) or die (mysql_error($db));
$update_3_04="UPDATE lead_quotecus SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3_04 = mysql_query($update_3_04, $db) or die (mysql_error($db));
$update_3_05="UPDATE dis_products_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3_05 = mysql_query($update_3_05, $db) or die (mysql_error($db));
$update_3_06="UPDATE contract SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3_06 = mysql_query($update_3_06, $db) or die (mysql_error($db));
$update_3_07="UPDATE claim_trans SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3_07 = mysql_query($update_3_07, $db) or die (mysql_error($db));
$update_3_08="UPDATE claim SET company='".$_POST['new_name']."' WHERE company='".$_POST['old_name']."'";
$rs_3_08 = mysql_query($update_3_08, $db) or die (mysql_error($db));

print'<script>alert ("Company Name Updated Successfully");</script>';

}	
else
{
    print'<script>
        alert ("This name company is already exists");
</script>';   
}

}

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------
    include_once ("inc/head.php");
    include_once ("inc/header.php");
    include_once ("inc/sidebar.php");
    //==============================================================
    
?>
 
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Change Company Name</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Change Company Name</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Change Company Name
                      </div>
                    </div>
                      <div class="portlet-body ">
                        <div class="row">
                          <div class="col-md-12">
                      <!------ Main Content Here------>
<form role="form" method="post" action="changeName.php">
	<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
	<label>Select Current Name of The Company</label>
        <select name="old_name" class="form-control input-sm" required>
            <option value="">Select Current Name of The Company</option>
            <?php echo $companies; ?>
        </select>
	</div>
	<div class="form-group col-xs-5 col-sm-5 col-md-5">
	<label>Enter New Name of Company</label>
	<input type="text" name="new_name" class="form-control input-sm" placeholder="Enter New Name of Company" required>
	</div>
	<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1">
	<input type="submit" name="submit" value="Change Company Name" class="btn btn-info btn-block">
	</div>
	</form>
                      <!------ Main Content Here #END------>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
          </div>
       
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once ("inc/footer.php"); ?>
    <?php
} //end of check login if condition

?>
