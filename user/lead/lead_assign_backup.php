<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
		function formatInternationalNumber($input_number, $default_country_code = '+91') {
			$known_country_codes = [ '+1', '+7', '+20', '+27', '+30', '+31', '+32', '+33', '+34', '+36',
				'+39', '+40', '+41', '+43', '+44', '+45', '+46', '+47', '+48', '+49', '+51', '+52', '+53',
				'+54', '+55', '+56', '+57', '+58', '+60', '+61', '+62', '+63', '+64', '+65', '+66', '+81',
				'+82', '+84', '+86', '+90', '+91', '+92', '+93', '+94', '+95', '+98', '+211', '+212',
				'+213', '+216', '+218', '+220', '+221', '+222', '+223', '+224', '+225', '+226', '+227',
				'+228', '+229', '+230', '+231', '+232', '+233', '+234', '+235', '+236', '+237', '+238',
				'+239', '+240', '+241', '+242', '+243', '+244', '+245', '+246', '+247', '+248', '+249',
				'+250', '+251', '+252', '+253', '+254', '+255', '+256', '+257', '+258', '+260', '+261',
				'+262', '+263', '+264', '+265', '+266', '+267', '+268', '+269', '+290', '+291', '+297',
				'+298', '+299', '+350', '+351', '+352', '+353', '+354', '+355', '+356', '+357', '+358',
				'+359', '+370', '+371', '+372', '+373', '+374', '+375', '+376', '+377', '+378', '+379',
				'+380', '+381', '+382', '+383', '+385', '+386', '+387', '+389', '+420', '+421', '+423',
				'+500', '+501', '+502', '+503', '+504', '+505', '+506', '+507', '+508', '+509', '+590',
				'+591', '+592', '+593', '+594', '+595', '+596', '+597', '+598', '+599', '+670', '+672',
				'+673', '+674', '+675', '+676', '+677', '+678', '+679', '+680', '+681', '+682', '+683',
				'+685', '+686', '+687', '+688', '+689', '+690', '+691', '+692', '+850', '+851', '+852',
				'+853', '+855', '+856', '+870', '+871', '+872', '+873', '+874', '+878', '+880', '+881',
				'+882', '+883', '+886', '+888', '+960', '+961', '+962', '+963', '+964', '+965', '+966',
				'+967', '+968', '+970', '+971', '+972', '+973', '+974', '+975', '+976', '+977', '+979',
				'+992', '+993', '+994', '+995', '+996', '+998'
			];

			$number = preg_replace('/\s+/', '', $input_number); // remove spaces
			$number = ltrim($number, '+');

			if (substr($number, 0, 1) === '0') {
				$number = substr($number, 1);
			}

			// If 10 digits, assume local
			if (preg_match('/^\d{10}$/', $number)) {
				return $default_country_code . $number;
			}

			// Try to detect country code
			usort($known_country_codes, function($a, $b) {
				return strlen($b) - strlen($a);
			});

			foreach ($known_country_codes as $code) {
				$clean_code = ltrim($code, '+');
				if (strpos($number, $clean_code) === 0) {
					$local_number = substr($number, strlen($clean_code));
					return '+' . $clean_code . $local_number;
				}
			}

			// Fallback
			return $default_country_code . $number;
		}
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

    visited($_SERVER['REMOTE_ADDR'], 'Visited Today Lead Assign Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    // IVR Accounts
    $acc_activate="0";
    $deskphone="";
    $authcode = "";
    $qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysql_query($qry_exist);
    while($info = mysql_fetch_assoc( $dataExist )){
        $acc_activate = $info['acc_activate'];
        $deskphone = $info['deskphone'];
        $authcode = $info['authcode'];
    }

    /*     * *******************************
     * BEGIN Company wise leadId
     * ******************************* */
    // $qry_clead_id = "SELECT * FROM lead_info where company='" . $_SESSION['company'] . "' $sqlQlfed order by sno";
    // $rs_clead_id = mysql_query($qry_clead_id);
    // $ci = 1;
    // $clead = '';
    // while ($row_clead_id = mysql_fetch_array($rs_clead_id)) {
    //     $sn = $row_clead_id['sno'];
    //     if ($ci == 1) {

    //         $clead_id = array($row_clead_id['sno'] => $ci);
    //         //echo $clead_id[$sn];
    //         $clead.='<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
    //     } else {
    //         $clead_id += array($row_clead_id['sno'] => $ci);
    //         //echo $clead_id[$sn];
    //         $clead.='<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
    //     }

    //     $ci++;
    // }
//print_r($clead_id);
    /*     * *******************************
     * END Company wise leadId
     * ******************************* */

    $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $userid1 ='<option value="'.$rsuser['name'].'">'.$rsuser['name'].'</option>';
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['name']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  $userid1 .='<option value="'.$rowuser['name'].'">'.$rowuser['name'].'</option>';
	  $i++;


       // One Level Manaager's User Found
        if(!empty($rowuser['name'])){
            $qryuserL1 = "select name from user where manager='" . $rowuser['name'] . "' and company='" . $_SESSION['company'] . "'";
            $rsuserL1 = mysql_query($qryuserL1) or die(mysql_error($db));
            while ($rowuserL1 = mysql_fetch_array($rsuserL1)) {
                $userid .= ',' . "'" . $rowuserL1['name'] . "'";
            }
        }
        // One Level Manager User's Found #END


	  }
			$rowuser_no = mysql_num_rows($rsuser);
			
	if(isset($manager2))
	  {
	  $qryuser1="select name from user where manager IN (".$manager2.") and company='".$_SESSION['company']."'";
      //echo $qryuser1;
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['name']."'";
	  $userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'</option>';
	  }
	  }



     
   //------Query Start for Listing Assignee List ------------------------      
          $qryuser4="select name from user where company='".$_SESSION['company']."'";
     	  $rsuser4 = mysql_query($qryuser4) or die (mysql_error($db));
          while($rowuser4 = mysql_fetch_array($rsuser4))
          {
             $userid5 .='<option value="'.$rowuser4['name'].'">'.$rowuser4['name'].'</option>'; 
          }
	
   //------Query End for Listing Assignee List ------------------------       

    $qrytra = "select distinct lead_company from lead_info where lead_company<>'' and company='" . $_SESSION['company'] . "' and assign_to IN (".$userid.") $sqlQlfed order by lead_company";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $company = '';

    while ($rst = mysql_fetch_assoc($rstr)) {
        $company.='<option value="' . $rst['lead_company'] . '">' . $rst['lead_company'] . '</option>';
    }

    $qrytra = "select distinct product from lead_info where company='" . $_SESSION['company'] . "' and product <>'' $sqlQlfed order by product";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));

    $product = '';
    while ($rst = mysql_fetch_assoc($rstr)) {

        $product.='<option value="' . $rst['product'] . '">' . $rst['product'] . '</option>';
    }

    $qry_source = "SELECT * FROM lead_info where company='".$_SESSION['company']."' $sqlQlfed group by source order by sno";
    $rs_source = mysql_query($qry_source);
    $source = '';
    while ($row_source = mysql_fetch_array($rs_source)) {
          $source.='<option value="' . $row_source['source'] . '">' . $row_source['source'] . '</option>';
    }
    
    $qrytra="select distinct state from lead_info where company='".$_SESSION['company']."' and state<>'' $sqlQlfed order by state";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  $states='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
		  $states.='<option value="'.$rst['state'].'">'.$rst['state'].'</option>';
      }  
    
$qrytra="select distinct assign_to from lead_info where company='".$_SESSION['company']."' $sqlQlfed order by assign_to";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  $assign_to='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
		  $assign_to.='<option value="'.$rst['assign_to'].'">'.$rst['assign_to'].'</option>';
       }
	           
	  
	  // $qrytra="select distinct name from user where company='".$_SESSION['company']."' order by name";
      // $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  // $assign_to='';
      // while($rst = mysql_fetch_assoc($rstr))
      // {
         
		  // $assign_to.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
      // }
      
      
                        
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		
		if(isset($_GET['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}

    /*     * ********************************
     * BEGIN Data form excel download form
     * ******************************** */
    if (isset($_GET['L_id'])) {
        $excel_l_id = $_GET['L_id'];
    } else {
        $excel_l_id = '';
    }

    if (isset($_GET['lead_company'])) {
        $excel_lead_company = $_GET['lead_company'];
    } else {
        $excel_lead_company = '%%';
    }

    if (isset($_GET['product'])) {
        $excel_product = $_GET['product'];
    } else {
        $excel_product = '%%';
    }

	if (isset($_GET['status'])) {
        $excel_status = $_GET['status'];
    } else {
        $excel_status = '%%';
    }
	
    if (isset($_GET['s_date'])) {
        $excel_s_date = $s_date;
    } else {
        $excel_s_date = '';
    }

    if (isset($_GET['e_date'])) {
        $excel_e_date = $e_date;
    } else {
        $excel_e_date = date("Y-m-d");
    }

    /*     * ********************************
     * END Data form excel download form
     * ******************************** */
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
	<div class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Marketing & Sales</a></li>
                                <li><a href="lead_add.php?p=1">Add New Lead</a></li>
                                <li><a href="lead.php?p=1">Manage All Leads</a></li>
                                <li><a href="track_followup.php?p=1">Pending Followup</a></li>
                                <li><a href="quotation_list.php?p=1">Manage Quotation</a></li>
                                <li><a href="lead_assign.php">Lead Distribution</a></li>
                                 
                                     <?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="lead_add.php?p=1">Add New Lead</a></li>
                <li><a href="lead.php?p=1">Manage All Leads</a></li>
                <li><a href="track_followup.php?p=1">Pending Followup</a></li>
                <li><a href="lead_assign.php?p=1">Lead Distribution</a></li>
                <li><a href="quotation_list.php?p=1">Manage Quotation</a></li>
                
                    
                    <?php
}
?>
            </ol>
        </section>
        <section class="content-header">
            <h1>Lead Distribution</h1>
            <ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
             <!--   <li class="">
                    <!---------------------PRINT STATEMENT : START --------------------------------------->
                    <!------------------------------------------------------------>
              <!--      <form role="form" method="get" action="lead_print.php" target="_blank" style="margin-right:10px;float:right;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="L_id" id="L_id" value="<?php echo $excel_l_id; ?>">
                        <input type="hidden" name="lead_company" id="lead_company" value="<?php echo $excel_lead_company; ?>">
                        <input type="hidden" name="product" id="product" value="<?php echo $excel_product; ?>">
                        <input type="hidden" name="status" id="status" value="<?php echo $excel_status; ?>">
						<input type="hidden" name="s_date" id="s_date1" value="<?php echo $excel_s_date; ?>">
                        <input type="hidden" name="e_date" id="e_date1" value="<?php echo $excel_e_date; ?>">
                        <input type="hidden" name="lead_adder_cdr" id="lead_adder_cdr" value="%%">
                        <button type="submit" name="lead_print"  class="dow-btn" style="background-color: #26A69A;" value="Print Lead List"><i class="fa fa-print"></i></button>
                    </form>
                </li> -->
                <!---/ Add Customer Modal box-->
                <!--- bulk Modal box-->
                <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Add Leads using Excel file</h4>
                                </div>
                                <div class="modal-body mart15">
                                    <form class="form-horizontal" method="post" action="import_cdr.php?p=1" enctype="multipart/form-data">
                                        <div class="form-body padlr20">
                                            <div class="form-group text-center">
                                                <input id="exampleInputFile1" type="file" name="file" title="Example : filename.csv " required>
                                            </div>
                                            <div class="form-group mart30">
                                                <div class="form-action">
                                                    <div class="">
                                                        
                                                        <input type="submit" name="upload" value="Upload File" class="btn btn-circle btn-success">
														<input type="reset" name="reset" value="Reset" class="btn btn-circle btn-info">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mart30">
                                                <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                                            </div>
                                            <div class="form-group">
                                                <a class="btn btn-default btn-outline" href="../../sample_lead.csv">Click here to download sample CSV file.</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            <!--    <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                 <!--   <form role="form" method="get" action="export_cdr.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="L_id" id="L_id" value="<?php echo $excel_l_id; ?>">
                        <input type="hidden" name="lead_company" id="lead_company" value="<?php echo $excel_lead_company; ?>">
                        <input type="hidden" name="product" id="product" value="<?php echo $excel_product; ?>">
                        <input type="hidden" name="status" id="status" value="<?php echo $excel_status; ?>">
						<input type="hidden" name="s_date" id="s_date1" value="<?php echo $excel_s_date; ?>">
                        <input type="hidden" name="e_date" id="e_date1" value="<?php echo $excel_e_date; ?>">
                        <input type="hidden" name="lead_adder_cdr" id="lead_adder_cdr" value="%%">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>   -->
                <!---/ bulk Modal box-->
            </ul>
        </section>
        <!-- BEGIN TAB SECTION-->
    <!--
        <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a href="lead.php?p=1">View All Lead</a>
                            </li>
                            <li class="">
                                <a href="lead_mis.php?p=1">View Miss Call Lead</a>
                            </li>
                            <li class="">
                                <a href="lead_add.php">Add New Lead</a>
                            </li>
                            <li class="">
                                <a href="lead_assign.php?p=1">Assign Lead</a>
                            </li>
                            <li class="">
                                <a href="quotation_list.php?p=1">View Quotation</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">



                        


                        <form class="mart15" method="get" action="lead_assign.php?p=1">
                           
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input class="form-control" type="text" name="L_id" id="L_id" placeholder="T-ID">
                                </div>
                            </div>
                            
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <select name="assign_to" id="assign_to" class="form-control" placeholder="Assigned To"><option value="%%">Assigned To</option><?php echo $assign_to ?></select>
                                </div>
                            </div>
                            
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="lead_company" id="lead_company" class="form-control" >
                                        <option value="%%">Company Name</option>
										<?php echo $company ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <select name="product" id="product" class="form-control" placeholder="Product/service">
                                        <option value="%%">Product/service</option>
                                        <option value="blank">Blank</option>
										<?php echo $product ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-1 no-padding">
                                <div class="form-group" style="padding: 0 4px 0 0">
                                    <select name="source" class="form-control" placeholder="source">
                                        <option value="">Source</option>
                                                            <?php echo $source ?>
                                    </select>
                                </div>
                            </div>


                        <div class="col-md-1 no-padding">
                            <div class="form-group">
                                <select name="status" id="status" class="form-control" placeholder="Product/service">
                                    <option value="%%">Status</option>
                                    <?php
                                        function k_lead_setting_status($db, $company_id)
                                        {
                                            $data = "";
                                            $lea_box = 'Yes';
                                            $qrytransv = "select * from sales_setup where company_id='" . $company_id . "'";
                                            $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
                                            $rowre = mysql_fetch_assoc($rstransv);
                                            $data_additional_information = '';
                                            if ($rowre['sales_setup_custom'] == 'Activate') {
                                                if ($rowre['lead_status'] == '3') {
                                                    $lea_c = 'Required';
                                                } else if ($rowre['lead_status'] == '5') {
                                                    $lea_c = 'Required';
                                                } else if ($rowre['lead_status'] == '4') {
                                                    $lea_edi = 'readonly';
                                                } else if ($rowre['lead_status'] == 'No') {
                                                    $lea_box = 'No';
                                                }
                                                $data = $lea_box;
                                            } else {
                                                $data = 'No';
                                            }
                                            return $data;
                                        }
                                        function k_lead_status_custom($db, $company_id)
                                        {
                                            $qrycat1 = "select * from custom_lead_status where company_id='" . $company_id . "'";
                                            $rscat1 = mysql_query($qrycat1) or die(mysql_error($db));
                                            $lead_st = '<option value="New Lead">New Lead</option> 
                                            <option value="Converted">Converted</option> 
                                            <option value="Visited">Visited</option>';
                                            $lead_field = '';
                                            while ($row_cat1 = mysql_fetch_assoc($rscat1)) {
                                                $lead_field = $row_cat1['field_name'];
                                                $df =  json_decode($row_cat1['status_data']);
                                                foreach ($df as $re) {
                                                    $lead_st .= "<option value='$re'>$re</option>";
                                                }
                                            }
                                            return $lead_st;
                                        }
                                        $company_id = $_SESSION['company_id'];
                                        $cs_lead = k_lead_setting_status($db, $company_id);
                                        var_dump($cs_lead);
                                        if ($cs_lead == 'Yes') {
                                            echo k_lead_status_custom($db, $company_id);
                                        } else {
                                            ?>
                                    <option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Confirm</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>
                                    <option>Converted</option>
                                    <?php }  ?>
                                </select>
                            </div>
                        </div>


<!--							<div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="status" id="status" class="form-control" placeholder="Status">
									<option value="%%">Status</option>
                                                                        //<?php
//                                                                       $company_id=$_SESSION['company_id'];
//                                                                       $cs_lead= k_lead_setting_status($db,$company_id);
//                                                                        if($cs_lead=='Yes'){
//                                                                            echo k_lead_status_custom($db,$company_id);
//                                                                        }else{    
////                                                                        ?>
									<option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Confirm</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>
                                    <option>Converted</option>
                                    </select>
                                </div>
                            </div>-->
                            
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <select name="state" id="state" class="form-control" placeholder="state"><option value="%%">Select State</option><?php echo $states ?></select>
                                </div>
                            </div>
                            <div class="col-md-3 no-padding">
                                <div class="form-group">
                                <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date" style="width:50%;float:left;">
                                <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date" style="width:50%;">
                                </div>
                            </div>
							
                            <div class="col-md-5 no-padding">
                                <div class="form-group">
                                     <label for="price-max">Min:</label>
								   <input type="number"  style="width: 147px;"  name="price_min" id="price-min" value="" min="0" >
									<label for="price-max">Max:</label>
									<input type="number" style="width: 147px;"   name="price_max" id="price-max" value="" min="0" >
								 </div>
                            </div> 
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- common search -->
						<form class="form-inline" method='get' action='lead_assign.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>
                        <!-- /common search -->
				<form class="form-inline" method='post' action='lead_assign_update.php'>
                      
                    <!--
                    <div class="form-group">
                          <select name="s_name" id="s_name" class="form-control" style="width:250px;float:left;margin-right:20px;" required>
                              <option value="">-- Select Name --</option>
							  <?php echo $userid5; ?> 
                          </select>
					</div>
                      <div class="form-group">
                        <button class="btn blue" type="submit" name="update">Assign Lead</button>
                      </div> 
                      
-->

                        <div class="form-group">
                          <select class="form-control" name="level" id="level" onchange="showUser(this.value)" required>
                            <option value="">-- Select Level --</option> 
                            <option value="5">Level-5 Distributor</option>
                            <option value="4">Level-4 Manager</option>
                            <option value="3">Level-3 Manager</option>
                            <option value="2">Level-2 Manager</option>
                            <option value="1">Level-1 Sales</option>                            
                          </select>
                      </div>
                      <div class="form-group">
                          <select name="s_name" id="s_name" class="form-control" style="width:200px;float:left;margin-right:20px;" required>
                              <option value="">-- Select Name --</option>
                          </select>
                      </div>
                      <div class="form-group">
                        <button class="btn blue" type="submit" name="update">Assign Lead</button>
                      </div>

                    </div>	
					
				
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Lead Distribution
                                </div>
                 <?php
    
     $qry_total = "select * from lead_info where assign_to IN (".$userid.") and company='" . $_SESSION['company'] . "' $sqlQlfed ";
                        $data = mysql_query($qry_total, $db) or die(mysql_error($db));
                        $total_records = mysql_num_rows($data);
                        
             ?>
                                <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>               
                                
                                
                                
                                
                                
                                
                                
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover table-bordered" id="lead_info">
                                        <thead>
                                            <tr>
                                              <th><input type="checkbox" value="checkall" id="setall"> All</th>
                                                <th>L-ID</th>
                                                <th>T-ID</th>
                                               <th>Added By</th>
                                                <th>Assign To</th>
                                                <th>Contact No.</th>
                                                <th>Contact Person</th>
                                                <th>Company Name</th>
                                                <th>Product/Service</th>
                                                <th>Report Date</th>
                                                <th>Lead Status</th>
                                                <th>Ageing</th>
                                                <th>Deal Size</th>
                                                <th>Score</th>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    $caller_no="";
    $qrytrans_11 = "select mobile from user where sno='".$_SESSION['user_sno']."' AND company_id = '".$_SESSION['company_id']."' limit 1";
    $rstrans_11 = mysql_query($qrytrans_11, $db) or die(mysql_error($db));
    while ($user_data1 = mysql_fetch_array($rstrans_11)) {
        $caller_no = $user_data1['mobile'];
    }
    // --- MAIN QUERY FOR RESULT STARTS HERE

    if (isset($_GET['submit'])) {

        $aaa='';
		if($_GET['product'] == 'blank'){
			$pro_filter = " and product = '' ";
		}else{
			$pro_filter = " and product like '%" . mysql_real_escape_string($_GET['product']) . "%' ";
		}
		
			 
		if (!empty($_GET["status"]) && $_GET["status"] != "%%") {
			// if($_GET["status"] == 'New Lead'){
				// $where_status = "and status like '%" . mysql_real_escape_string($_GET['status']) . "%' ";
			// }else{
				$where_status = "and status like '" . mysql_real_escape_string($_GET['status']) . "' ";
			// }
		}
		
        $aaa .= "date between '" . $s_date . "' and '" . $e_date . "' and lead_company like '%" . $_GET['lead_company'] . "%' $pro_filter $where_status and assign_to like '" . mysql_real_escape_string($_GET['assign_to']) . "%'and state like '" . mysql_real_escape_string($_GET['state']) . "%'and sno like '%" . $_GET['L_id'] . "%'  and company='" . $_SESSION['company'] . "'";

        if($_REQUEST['source']){
          $aaa .= " AND source='".$_REQUEST['source']."' "; 
        }
		
		if($_REQUEST['assign_to']){
                                  $aaa .= " AND assign_to='".$_REQUEST['assign_to']."' ";  
                              } 
		
		if ($_GET["price_min"] != "") {
			$aaa .=
				"and CAST(dealsize AS UNSIGNED) between '" .
				$_GET["price_min"] .
				"' AND '" .
				$_GET["price_max"] .
				"'";
		}
    } 
	elseif (isset($_GET['c_search'])) {
              $erer='';
              $key_data=$_GET['keyword'];
              if($key_data){
                $erer .=" or extra_col1 like '%".$key_data."%'";
                $erer .=" or extra_col2 like '%".$key_data."%'";
                $erer .=" or extra_col3 like '%".$key_data."%'";
                $erer .=" or extra_col4 like '%".$key_data."%'";
                $erer .=" or extra_col5 like '%".$key_data."%'";
                $erer .=" or extra_col6 like '%".$key_data."%'";
                $erer .=" or extra_col7 like '%".$key_data."%'";
                $erer .=" or extra_col8 like '%".$key_data."%'";
                $erer .=" or extra_col9 like '%".$key_data."%'";
                $erer .=" or extra_col10 like '%".$key_data."%'";
                $erer .=" or extra_col11 like '%".$key_data."%'";
                $erer .=" or extra_col12 like '%".$key_data."%'";
                $erer .=" or extra_col13 like '%".$key_data."%'";
                $erer .=" or extra_col14 like '%".$key_data."%'";
                $erer .=" or extra_col15 like '%".$key_data."%'"; 
              }
        $aaa = "(lead_company like '%" . $_GET['keyword'] . "%' or source like '%".$_GET['keyword']."%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%' $erer) and company='" . $_SESSION['company'] . "'";
    }
	else {
        $aaa = "company='" . $_SESSION['company'] . "'";
    }


    
    $qrytrans = "select * from lead_info where $aaa and assign_to IN (".$userid.") $sqlQlfed order by sno DESC";
    $result1 = mysql_query($qrytrans);
    $a = mysql_num_rows($result1);
    $max = ceil($a / 15);
    if (isset($_GET['p'])) {
        if ($_GET['p'] < 1) {
            $p = 1;
        } else {
            $p = $_REQUEST['p'];
        }
    } else {
        $p = 1;
    }

    if ($p >= $max) {
        if ($p == 1) {
            $q = $r = 1;
        } else {
            $q = $p - 1;
            $r = $p;
        }
    } elseif ($p == "1") {
        $q = $p;
        $r = $p;
    } else {
        $q = $p - 1;
        $r = $p;
    }

    $s = ($p - 1) * 15;
    $t = ($r * 15);
   $qrytrans = "select * from lead_info where $aaa and assign_to IN (".$userid.") $sqlQlfed order by date DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        $cno = $rowtrans['sno'];
        $product= $rowtarns['product'];
        $age_day=0;
        $out_time = date('Y-m-d');
        $in_time =date('Y-m-d',strtotime($rowtrans['date']));
        $to_time = strtotime($out_time);
        $from_time = strtotime($in_time);
        //echo round(abs($to_time - $from_time) / 60,2). " minute";
        $age_day = round(abs($to_time - $from_time) / 86400,2);
        // === Assignee No ====
        /*
        $caller_no="";
        $qrytrans_11 = "select mobile from user where name='".$rowtrans['assign_to']."' AND company_id = '".$_SESSION['company_id']."' limit 1";
        $rstrans_11 = mysql_query($qrytrans_11, $db) or die(mysql_error($db));
        while ($user_data1 = mysql_fetch_array($rstrans_11)) {
            $caller_no = $user_data1['mobile'];
        }
        */
        // === Assignee No. #END ===
        
        if ( $rowtrans['status']=='converted'){echo "<td>&nbsp;</td>";} else{
        echo"<tr><td><input class='example' type='checkbox' name='check_list[]' value=".$rowtrans['sno']." style='height:13px;'></td>";
        }
        echo"<td>" . $clead_id[$cno] . "</td><td>" . $rowtrans['sno'] . "</td>";
        echo"<td>" . mb_substr($rowtrans['lead_adder'], 0, 10) . "</td>";
        echo"<td>" . mb_substr($rowtrans['assign_to'], 0, 10) . "</td>";
        ?>
<td>
    <?php if($_SESSION['company_id'] == '527'){ ?>
        <a onclick="return confirm('Are you sure you want to place a call?');" href="tata_ivr_outgoing.php?agent_no=<?=$caller_no?>&destination_number=<?=formatInternationalNumber($rowtrans['contact']);?>&clead=<?=$_GET['clead']?>&L_id=<?=$_GET['clead']?>&p=<?=$_GET['p']?>&lead_company=<?=$_GET['lead_company']?>&product=<?=$_GET['product']?>&status=<?=$_GET['status']?>&source=<?=$_GET['source']?>&s_date=<?=$_GET['s_date']?>&e_date=<?=$_GET['e_date']?>&submit=<?=$_GET['submit']?>&urls=lead_assign" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call"><i class="fa fa-volume-control-phone"></i> <?php  

$var = $rowtrans['contact'];
$newstring = substr($var, -6);
$var = str_replace($newstring, "XXXXXX", $var);
echo $var;
?></a>
    <?php } else { ?>
        <?php if($acc_activate == '1'){ ?>
            <a onclick="click_to_call('<?=$caller_no;?>', '<?=substr($rowtrans['contact'], -10)?>')" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call" href="#"><i class="fa fa-volume-control-phone"></i> <?php  

$var = $rowtrans['contact'];
$newstring = substr($var, -6);
$var = str_replace($newstring, "XXXXXX", $var);
echo $var;
?></a>
        <?php } else { ?>
            <?php  

$var = $rowtrans['contact'];
$newstring = substr($var, -6);
$var = str_replace($newstring, "XXXXXX", $var);
echo $var;
?>
        <?php } ?>
    <?php } ?>
</td>
        <?php
        
        //echo"<td>".$rowtrans['person_name']."</td>";
        //echo'<td>' . $rowtrans['person_name'] . '</td>';
        echo"<td title='".$rowtrans['person_name']."'>" .mb_substr($rowtrans['person_name'],0,15). "</td>";
        echo"<td title='".$rowtrans['lead_company']."'>" . mb_substr($rowtrans['lead_company'],0,13) . "</td>";
        // echo"<td>" . $rowtrans['product'] . "</td>";
        echo"<td title='".$rowtrans['product']."'>" . mb_substr($rowtrans['product'],0,13) . "</td>";
        echo"<td>" . date('d-m-Y',strtotime($rowtrans['date'])) . "</td>";
        echo"<td title='".$rowtrans['status']."'>" . mb_substr($rowtrans['status'],0,13) . "</td>";


        echo"<td>" . $age_day . "</td>";
        echo"<td>" . $rowtrans['dealsize'] . "</td>";
                                            ?>
                            <td class="text-center">
<?php
$total_score = 0;
$qrytransS = "select total_score from lead_info_score where lead_id = '".$rowtrans['sno']."'";
$rstransS = mysql_query($qrytransS, $db);
while ($rowtransS = mysql_fetch_array($rstransS)) {
    $total_score = $rowtransS['total_score'];
}
if(!empty($rowtrans['email'])){
    $total_score = ($total_score+1);
}
if(!empty($rowtrans['person_name'])){
    $total_score = ($total_score+1);
}
if(!empty($rowtrans['contact'])){
    $total_score = ($total_score+2);
}
echo $total_score;
?>
                            </td>
                                            <?php
        echo"<td><a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='lead_view.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
		echo"<a style='margin-right:5px;'  href='lead_chat.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' class='btn btn-default btn-xs'><i class='fa fa-file-text'></i></a>";
        echo "<a href='update_lead.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' class='btn btn-default btn-xs'><i class='fa fa-pencil'></i></a></td>";

//		echo"<a style='margin-right:5px;' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#chatmodal' href='lead_chat.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' class='btn btn-default btn-xs'><i class='fa fa-file-text'></i></a>";
        //echo"<a href='update_lead_dist.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."' class='btn btn-default btn-xs'><i class='fa fa-pencil'></i></a></td>"; //--- edit button
        
        echo '</tr>';
        $i++;
    }
    echo '</form>';
    ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Model for tacking log entry -->
                                <!-- Download Modal -->
                                <div class="modal fade" id="chatmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /Model for tracking log entry -->

								<!-- View lead Modal -->
                                <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /view lead Model -->
								
                                <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            } 
                                            if($end == '0'){
                                                $start=0;
                                            }
                                            echo "Showing $start to $end of $a entries"; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
    $pag = 'p=' . $_REQUEST['p'];
    $lop = $_REQUEST['p'] - 1;
    $pop = $_REQUEST['p'] + 1;
    $amla = 'p=' . $lop;
    $amlp = 'p=' . $pop;
    $frt = 'p=1';
    $lst = 'p=' . $max;

    echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
    if ($_REQUEST['p'] > 1) {

        echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
    }
    for ($i = 1; $i <= $max; $i++) {
        if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
            $pag = 'p=' . $_REQUEST['p'];
            $aml = 'p=' . $i;
            if ($i == $_REQUEST['p']) {
                $active = 'active';
            } else {
                $active = '';
            }
            echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
            echo $i;

            echo "</a></li>";
        }
    }

    if ($_REQUEST['p'] < $max) {
        echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
    }

    echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
    ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                  

                    
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>
                </div>
 <!-- Important Note about page -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Leads added by any users from “Add New Lead” tab would be displayed in the “View all Lead” Tab.
		<br>2.	View all lead tab consists of all type of leads either added manually or reported directly from missed call, website, email campaign, SMS campaign etc by using API plugins facilitated by Goodpick BORG.
		<br>3.	There are three action buttons given on the most right of each lead row for viewing more info about details, Add Tracking logs &amp; edit lead information respectively.
		<br>4.	Column named “Added by” shows the sales person name who adds the lead &amp; “Assign to” shows the name of sales person whom this lead has been assigned currently.
		<br>5.	Reporting Date is the Date when the lead has been either added manually or reported through API Plug-ins.
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page -->            
		   </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
  <script type="text/javascript">
$(document).ready(function(){		

//================== Select All =================
    $('#setall').click(function() {
            var checkedStatus = this.checked;
            $('#lead_info tbody tr').find('td input[name="check_list[]"]').each(function() {
                    $(this).prop('checked', checkedStatus);
            });
    });

});
</script>  
    <?php
} //end of check login if condition
?>

<script type="text/javascript">
    function click_to_call(caller_no, calling_no){
        $.ajax({
        url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a="+caller_no+"&calling_party_b="+calling_no+"&deskphone=<?=$deskphone;?>&authcode=<?=$authcode;?>&call_from_did=1",
        type: "GET",
        success: function (response) {
            alert(response);
        },
      });
    }
</script>


<script>
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("s_name").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","gets_name.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>