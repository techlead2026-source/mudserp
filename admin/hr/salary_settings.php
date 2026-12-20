<?php
include_once('chklogin.php');
     if ($val==1)
     {	$tday=date("Y-m-d");	$yday=date("Y-m-d",strtotime("-1 days"));
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
            /*     * ********************************
   
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Human Resource</a></li>
            <li class="active">Manage Salary Settings</li>
          </ol>        
        
        
        </section>
      
          <style>.form-control{height: 30px; }</style>
      
        <section class="content-header">        
       
          <h1>Manage Salary Settings</h1> 
        
        </section>
      
             <?php
                $type_setting='';
                $btn_type='Submit';
                $aaa="company_id='".$_SESSION['company_id']."'";
                $qrytrans="select * from salary_settings where ".$aaa;  //	
                  $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                  while ($rowtrans = mysql_fetch_array($rstrans)){
                    $type_setting ='update';
                    $btn_type='Update Now';
                      
                    $gross_sal_cal=$rowtrans['gross_sal_cal'];
                    $pf_emp_cal = $rowtrans['pf_emp_cal'];
                    $esi_emp_cal=$rowtrans['esi_emp_cal'];
                    $pf_empyr_cal = $rowtrans['pf_empyr_cal'];
                    $esi_empyr_cal = $rowtrans['esi_empyr_cal'];
                    $net_sal_cal = $rowtrans['net_sal_cal'];
                    $ctc_cal = $rowtrans['ctc_cal'];
                  }
                   if(isset($_POST['submit']))  {
                        $type_setting=$_POST['type_setting'];
                    
                        $gross_sal_cal1 = "";
                        if(isset($_POST['gross_sal_cal'])){
                            $gross_sal_cal = $_POST['gross_sal_cal'];
                            foreach($gross_sal_cal as $gross){
                                $gross_sal_cal1 .= $gross;
                                $gross_sal_cal1 .= ",";
                            }
                        }
                        $gross_sal_cal1 = rtrim($gross_sal_cal1, ',');
                       

                        $pf_emp_cal1 = "";
                        if(isset($_POST['pf_emp_cal'])){
                            $pf_emp_cal = $_POST['pf_emp_cal'];
                            foreach($pf_emp_cal as $day){
                                $pf_emp_cal1 .= $day;
                                $pf_emp_cal1 .= ",";
                            }
                        }
                        $pf_emp_cal1 = rtrim($pf_emp_cal1, ',');

                        $esi_emp_cal1 = "";
                        if(isset($_POST['esi_emp_cal'])){
                            $esi_emp_cal = $_POST['esi_emp_cal'];
                            foreach($esi_emp_cal as $day){
                                $esi_emp_cal1 .= $day;
                                $esi_emp_cal1 .= ",";
                            }
                        }
                        $esi_emp_cal1 = rtrim($esi_emp_cal1, ',');

                        $pf_empyr_cal1 = "";
                        if(isset($_POST['pf_empyr_cal'])){
                            $pf_empyr_cal = $_POST['pf_empyr_cal'];
                            foreach($pf_empyr_cal as $day){
                                $pf_empyr_cal1 .= $day;
                                $pf_empyr_cal1 .= ",";
                            }
                        }
                        $pf_empyr_cal1 = rtrim($pf_empyr_cal1, ',');

                        $esi_empyr_cal1 = "";
                        if(isset($_POST['esi_empyr_cal'])){
                            $esi_empyr_cal = $_POST['esi_empyr_cal'];
                            foreach($esi_empyr_cal as $day){
                                $esi_empyr_cal1 .= $day;
                                $esi_empyr_cal1 .= ",";
                            }
                        }
                        $esi_empyr_cal1 = rtrim($esi_empyr_cal1, ',');

                        $net_sal_cal1 = "";
                        if(isset($_POST['net_sal_cal'])){
                            $net_sal_cal = $_POST['net_sal_cal'];
                            foreach($net_sal_cal as $day){
                                $net_sal_cal1 .= $day;
                                $net_sal_cal1 .= ",";
                            }
                        }
                        $net_sal_cal1 = rtrim($net_sal_cal1, ',');

                        $ctc_cal1 = "";
                        if(isset($_POST['ctc_cal'])){
                            $ctc_cal = $_POST['ctc_cal'];
                            foreach($ctc_cal as $day){
                                $ctc_cal1 .= $day;
                                $ctc_cal1 .= ",";
                            }
                        }
                        $ctc_cal1 = rtrim($ctc_cal1, ',');

                        if($type_setting == 'update') {
                            $qrytrans="UPDATE salary_settings SET gross_sal_cal='".$gross_sal_cal1."', pf_emp_cal = '".$pf_emp_cal1."', esi_emp_cal='".$esi_emp_cal1."',pf_empyr_cal='".$pf_empyr_cal1."',esi_empyr_cal='".$esi_empyr_cal1."',net_sal_cal='".$net_sal_cal1."',ctc_cal='".$ctc_cal1."' where  company_id='".$_SESSION['company_id']."'  ";
                            $restrans = $conn->query($qrytrans); 
                        }
                        else{
                            $qrytrans="INSERT INTO salary_settings (`gross_sal_cal`,`pf_emp_cal`,`esi_emp_cal`,`pf_empyr_cal`,`esi_empyr_cal`,`net_sal_cal`,`ctc_cal`, `company_id`) VALUES ('".$gross_sal_cal1."', '".$pf_emp_cal1."', '".$esi_emp_cal1."','".$pf_empyr_cal1."','".$esi_empyr_cal1."','".$net_sal_cal1."','".$ctc_cal1."', '".$_SESSION['company_id']."');";
                            $restrans = $conn->query($qrytrans); 
                        }
                        echo "<script>alert('Added/Update successfully ');window.location='salary_settings.php?p=1';</script>";
                   }
             ?>
    <!--Search Section Ends Here-->
      
      
      
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Manage Salary Settings
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    
                      <form action="salary_settings.php" method="post">
                      <input type="hidden" value="<?php echo $type_setting; ?>" name="type_setting" />
                            <div class="row hr_setiing">
                                
                                  
                                
<!--------------------------------->
<h4 class="col-md-12">Gross Salary Amount :----</h4>
<?php
$gross_sal_cal = explode(",",$gross_sal_cal);
$pf_emp_cal = explode(",",$pf_emp_cal);
$esi_emp_cal = explode(",",$esi_emp_cal);
$pf_empyr_cal = explode(",",$pf_empyr_cal);
$esi_empyr_cal = explode(",",$esi_empyr_cal);
$net_sal_cal = explode(",",$net_sal_cal);
$ctc_cal = explode(",",$ctc_cal);

?>
<div class="col-md-12">
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="1" value="1" name="gross_sal_cal[]" <?php if( in_array('1', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="1">
        Basic Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="2" value="2" name="gross_sal_cal[]" <?php if( in_array('2', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="2">
        HRA
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="3" value="3" name="gross_sal_cal[]" <?php if( in_array('3', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="3">
        Transport Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="4" value="4" name="gross_sal_cal[]" <?php if( in_array('4', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="4">
        Education allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="5" value="5" name="gross_sal_cal[]" <?php if( in_array('5', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="5">
        Medical Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="6" value="6" name="gross_sal_cal[]" <?php if( in_array('6', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="6">
        Advance Bonus
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="7" value="7" name="gross_sal_cal[]" <?php if( in_array('7', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="7">
        Insurance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="8" value="8" name="gross_sal_cal[]" <?php if( in_array('8', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="8">
        Other Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="9" value="9" name="gross_sal_cal[]" <?php if( in_array('9', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="9">
        Compensatory Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="10" value="10" name="gross_sal_cal[]" <?php if( in_array('10', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="10">
        Incentive
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="11" value="11" name="gross_sal_cal[]" <?php if( in_array('11', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="11">
        Performance Sharing Scheme
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="12" value="12" name="gross_sal_cal[]" <?php if( in_array('12', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="12">
        Arrears
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="12_1" value="13" name="gross_sal_cal[]" <?php if( in_array('13', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="12_1">
        Mobile Allownce
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="12_2" value="14" name="gross_sal_cal[]" <?php if( in_array('14', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="12_2">
        TDS/Tax Deduction
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="12_3" value="15" name="gross_sal_cal[]" <?php if( in_array('15', $gross_sal_cal)){  echo "checked"; } ?>>
        <label for="12_3">
        Other Deduction
        </label>
        </div>
    </div>
    </div>


    

    
</div>


<h4 class="col-md-12">PF Employee Amount :----</h4>

<div class="col-md-12">
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="13" checked>
        <label for="13">
        Gross Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <label>
        (-)
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="14" value="1" name="pf_emp_cal[]" <?php if( in_array('1', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="14">
        Basic Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="15" value="2" name="pf_emp_cal[]" <?php if( in_array('2', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="15">
        HRA
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="16" value="3" name="pf_emp_cal[]" <?php if( in_array('3', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="16">
        Transport Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="17" value="4" name="pf_emp_cal[]" <?php if( in_array('4', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="17">
        Education allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="18" value="5" name="pf_emp_cal[]" <?php if( in_array('5', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="18">
        Medical Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="19" value="6" name="pf_emp_cal[]" <?php if( in_array('6', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="19">
        Advance Bonus
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="20" value="7" name="pf_emp_cal[]" <?php if( in_array('7', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="20">
        Insurance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="21" value="8" name="pf_emp_cal[]" <?php if( in_array('8', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="21">
        Other Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="22" value="9" name="pf_emp_cal[]" <?php if( in_array('9', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="22">
        Compensatory Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="23" value="10" name="pf_emp_cal[]" <?php if( in_array('10', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="23">
        Incentive
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="24" value="11" name="pf_emp_cal[]" <?php if( in_array('11', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="24">
        Performance Sharing Scheme
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="25" value="12" name="pf_emp_cal[]" <?php if( in_array('12', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="25">
        Arrears
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="25_1" value="13" name="pf_emp_cal[]" <?php if( in_array('13', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="25_1">
        Mobile Allownce
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="25_2" value="14" name="pf_emp_cal[]" <?php if( in_array('14', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="25_2">
        TDS/Tax Deduction
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="25_3" value="15" name="pf_emp_cal[]" <?php if( in_array('15', $pf_emp_cal)){  echo "checked"; } ?>>
        <label for="25_3">
        Other Deduction
        </label>
        </div>
    </div>
    </div>

    
</div>



<h4 class="col-md-12">ESI Employee Amount :----</h4>

<div class="col-md-12">
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="26" checked>
        <label for="26">
        Gross Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <label>
        (-)
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="27" value="1" name="esi_emp_cal[]" <?php if( in_array('1', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="27">
        Basic Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="28" value="2" name="esi_emp_cal[]" <?php if( in_array('2', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="28">
        HRA
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="29" value="3" name="esi_emp_cal[]" <?php if( in_array('3', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="29">
        Transport Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="30" value="4" name="esi_emp_cal[]" <?php if( in_array('4', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="30">
        Education allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="31" value="5" name="esi_emp_cal[]" <?php if( in_array('5', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="31">
        Medical Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="32" value="6" name="esi_emp_cal[]" <?php if( in_array('6', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="32">
        Advance Bonus
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="33" value="7" name="esi_emp_cal[]" <?php if( in_array('7', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="33">
        Insurance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="34" value="8" name="esi_emp_cal[]" <?php if( in_array('8', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="34">
        Other Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="35" value="9" name="esi_emp_cal[]" <?php if( in_array('9', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="35">
        Compensatory Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="36" value="10" name="esi_emp_cal[]" <?php if( in_array('10', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="36">
        Incentive
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="37" value="11" name="esi_emp_cal[]" <?php if( in_array('11', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="37">
        Performance Sharing Scheme
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="38" value="12" name="esi_emp_cal[]" <?php if( in_array('12', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="38">
        Arrears
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="38_1" value="13" name="esi_emp_cal[]" <?php if( in_array('13', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="38_1">
        Mobile Allownce
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="38_2" value="14" name="esi_emp_cal[]" <?php if( in_array('14', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="38_2">
        TDS/Tax Deduction
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="38_3" value="15" name="esi_emp_cal[]" <?php if( in_array('15', $esi_emp_cal)){  echo "checked"; } ?>>
        <label for="38_3">
        Other Deduction
        </label>
        </div>
    </div>
    </div>

    
</div>


<h4 class="col-md-12">PF Employer Amount :----</h4>

<div class="col-md-12">
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="39" checked>
        <label for="39">
        Gross Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <label>
        (-)
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="40" value="1" name="pf_empyr_cal[]" <?php if( in_array('1', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="40">
        Basic Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="41" value="2" name="pf_empyr_cal[]" <?php if( in_array('2', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="41">
        HRA
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="42" value="3" name="pf_empyr_cal[]" <?php if( in_array('3', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="42">
        Transport Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="43" value="4" name="pf_empyr_cal[]" <?php if( in_array('4', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="43">
        Education allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="44" value="5" name="pf_empyr_cal[]" <?php if( in_array('5', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="44">
        Medical Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="45" value="6" name="pf_empyr_cal[]" <?php if( in_array('6', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="45">
        Advance Bonus
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="46" value="7" name="pf_empyr_cal[]" <?php if( in_array('7', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="46">
        Insurance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="47" value="8" name="pf_empyr_cal[]" <?php if( in_array('8', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="47">
        Other Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="48" value="9" name="pf_empyr_cal[]" <?php if( in_array('9', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="48">
        Compensatory Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="49" value="10" name="pf_empyr_cal[]" <?php if( in_array('10', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="49">
        Incentive
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="50" value="11" name="pf_empyr_cal[]" <?php if( in_array('11', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="50">
        Performance Sharing Scheme
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="51" value="12" name="pf_empyr_cal[]" <?php if( in_array('12', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="51">
        Arrears
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="51_1" value="13" name="pf_empyr_cal[]" <?php if( in_array('13', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="51_1">
        Mobile Allownce
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="51_2" value="14" name="pf_empyr_cal[]" <?php if( in_array('14', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="51_2">
        TDS/Tax Deduction
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="51_3" value="15" name="pf_empyr_cal[]" <?php if( in_array('15', $pf_empyr_cal)){  echo "checked"; } ?>>
        <label for="51_3">
        Other Deduction
        </label>
        </div>
    </div>
    </div>

    
</div>



<h4 class="col-md-12">ESI Employer Amount :----</h4>

<div class="col-md-12">
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="52" checked>
        <label for="52">
        Gross Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <label>
        (-)
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="53" value="1" name="esi_empyr_cal[]" <?php if( in_array('1', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="53">
        Basic Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="54" value="2" name="esi_empyr_cal[]" <?php if( in_array('2', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="54">
        HRA
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="55" value="3" name="esi_empyr_cal[]" <?php if( in_array('3', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="55">
        Transport Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="56" value="4" name="esi_empyr_cal[]" <?php if( in_array('4', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="56">
        Education allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="57" value="5" name="esi_empyr_cal[]" <?php if( in_array('5', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="57">
        Medical Allowance
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="58" value="6" name="esi_empyr_cal[]" <?php if( in_array('6', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="58">
        Advance Bonus
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="59" value="7" name="esi_empyr_cal[]" <?php if( in_array('7', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="59">
        Insurance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="60" value="8" name="esi_empyr_cal[]" <?php if( in_array('8', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="60">
        Other Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="61" value="9" name="esi_empyr_cal[]" <?php if( in_array('9', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="61">
        Compensatory Allowance
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="62" value="10" name="esi_empyr_cal[]" <?php if( in_array('10', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="62">
        Incentive
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="63" value="11" name="esi_empyr_cal[]" <?php if( in_array('11', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="63">
        Performance Sharing Scheme
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="64" value="12" name="esi_empyr_cal[]" <?php if( in_array('12', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="64">
        Arrears
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="64_1" value="13" name="esi_empyr_cal[]" <?php if( in_array('13', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="64_1">
        Mobile Allownce
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="64_2" value="14" name="esi_empyr_cal[]" <?php if( in_array('14', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="64_2">
        TDS/Tax Deduction
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="64_3" value="15" name="esi_empyr_cal[]" <?php if( in_array('15', $esi_empyr_cal)){  echo "checked"; } ?>>
        <label for="64_3">
        Other Deduction
        </label>
        </div>
    </div>
    </div>

    
</div>


<h4 class="col-md-12">Net Salary Amount :----</h4>

<div class="col-md-12">
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="65" checked>
        <label for="65">
        Gross Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <label>
        (-)
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="66" value="1" name="net_sal_cal[]" <?php if( in_array('1', $net_sal_cal)){  echo "checked"; } ?>>
        <label for="66">
        PF Amount
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="67" value="2" name="net_sal_cal[]" <?php if( in_array('2', $net_sal_cal)){  echo "checked"; } ?>>
        <label for="67">
        ESI Amount
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="67_1" value="3" name="net_sal_cal[]" <?php if( in_array('3', $net_sal_cal)){  echo "checked"; } ?>>
        <label for="67_1">
        Employee State Welfare Amount
        </label>
        </div>
    </div>
    </div>

    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="67_2" value="4" name="net_sal_cal[]" <?php if( in_array('4', $net_sal_cal)){  echo "checked"; } ?>>
        <label for="67_2">
        Employer State Welfare Amount
        </label>
        </div>
    </div>
    </div>
    
</div>

<h4 class="col-md-12">CTC Amount :----</h4>

<div class="col-md-12">
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="68" checked>
        <label for="68">
        Gross Salary
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <label>
        (+)
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="69" value="1" name="ctc_cal[]" <?php if( in_array('1', $ctc_cal)){  echo "checked"; } ?>>
        <label for="69">
        PF Amount
        </label>
        </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="form-group clearfix">
        <div class="icheck-primary d-inline">
        <input type="checkbox" id="70" value="2" name="ctc_cal[]" <?php if( in_array('2', $ctc_cal)){  echo "checked"; } ?>>
        <label for="70">
        ESI Amount
        </label>
        </div>
    </div>
    </div>
    
</div>






<!--------------------------------->

                            </div>
                                               <div class="form-actions right" style="text-align:right;">
                                                        <button type="submit" name="submit" class="btn blue no-border-radius"> <?php echo $btn_type; ?></button>

                                            </div>
                      </form>  
       
                  </div>
              
              </div>
		 </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
        
        
		</section>
        
    
    
    <!-- Important Note about page -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1. <b>Gross Salry</b> = Basic Salary + HRA + Transport Allowance + Education Allowance + Medical Allowance + Advance Bonus + Insurance + Other Allowance + Compensatory Allowance + Incentive + Performance Sharing Scheme + Arrears + Mobile Allowance - TDS/Tax Deduction - Other Deduction
		<br>2.<b>PF Employee Amount</b> = Gross Salary - ( Basic Salary + HRA + Transport Allowance + Education Allowance + Medical Allowance + Advance Bonus + Insurance + Other Allowance + Compensatory Allowance + Incentive + Performance Sharing Scheme + Arrears + Mobile Allowance - TDS/Tax Deduction - Other Deduction)
        <br>3.<b>ESI Employee Amount</b> = Gross Salary - ( Basic Salary + HRA + Transport Allowance + Education Allowance + Medical Allowance + Advance Bonus + Insurance + Other Allowance + Compensatory Allowance + Incentive + Performance Sharing Scheme + Arrears + Mobile Allowance - TDS/Tax Deduction - Other Deduction)
		<br>4.<b>PF Employer Amount</b> = Gross Salary - ( Basic Salary + HRA + Transport Allowance + Education Allowance + Medical Allowance + Advance Bonus + Insurance + Other Allowance + Compensatory Allowance + Incentive + Performance Sharing Scheme + Arrears + Mobile Allowance - TDS/Tax Deduction - Other Deduction)
		<br>5.<b>ESI Employer Amount </b> = Gross Salary - ( Basic Salary + HRA + Transport Allowance + Education Allowance + Medical Allowance + Advance Bonus + Insurance + Other Allowance + Compensatory Allowance + Incentive + Performance Sharing Scheme + Arrears + Mobile Allowance - TDS/Tax Deduction - Other Deduction)
        <br>5.<b>Net Salary Amount </b> = Gross Salary - ( PF Amount + ESI Amount + Employee State Welfare Amount + Employer State Welfare Amount)
        <br>5.<b>CTC Amount </b> = Gross Salary + ( PF Amount + ESI Amount)
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
    
    
    <!--END TAB INFO-->
        
        
   
          </div>
        </section>
    
    
    
    
    
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>


<?php
}

	 ?>