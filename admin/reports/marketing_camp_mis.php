<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once "chklogin.php";

// $qry_total="select * from lead_info where company='" . $_SESSION['company'] . "'";
// $data = mysqli_query($conn, $qry_total);
// $total_records = mysqli_num_rows($data);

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

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:View All Lead Page",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );

    // IVR Accounts
    $acc_activate = "0";
    $deskphone = "";
    $authcode = "";
    $qry_exist =
        "select * from tbl_ivr_acc_setting where company_id = '" .
        $_SESSION["company_id"] .
        "'";
    $dataExist = mysql_query($qry_exist);
    while ($info = mysql_fetch_assoc($dataExist)) {
        $acc_activate = $info["acc_activate"];
        $deskphone = $info["deskphone"];
        $authcode = $info["authcode"];
    }

    /*********************************
     * BEGIN Company wise leadId
     *********************************/
    $company_id = $_SESSION["company_id"];

    $qry_source =
        "SELECT source FROM lead_info where company='" .
        $_SESSION["company"] .
        "' group by source order by sno";
    $rs_source = mysql_query($qry_source);
    $source = "";
    while ($row_source = mysql_fetch_array($rs_source)) {
        $source .=
            '<option value="' .
            $row_source["source"] .
            '">' .
            $row_source["source"] .
            "</option>";
    }
	
	$qry_campaign =
        "SELECT distinct(campaign_id),campaign_name FROM lead_info where company='" .
        $_SESSION["company"] .
        "' and campaign_id!=''";
    $rs_camp = mysql_query($qry_campaign);
    $campaign_id = "";
    $campaign_names = "";
    while ($row_source = mysql_fetch_array($rs_camp)) {
        $campaign_id .=
            '<option value="' .
            $row_source["campaign_id"] .
            '">' .
            $row_source["campaign_id"] .
            "</option>";
			
		$campaign_names .=
            '<option value="' .
            $row_source["campaign_name"] .
            '">' .
            $row_source["campaign_name"] .
            "</option>";
    }
	
	
	
	$qry_state ="SELECT state FROM lead_info where company='" .$_SESSION["company"] ."' group by state order by state";
    $rs_state = mysql_query($qry_state);
    $state = "";
    while ($row_state = mysql_fetch_array($rs_state)) {
        $state .=
            '<option value="' .$row_state["state"] .'">' .$row_state["state"] ."</option>";
    } 
	
    //print_r($clead_id);
    /*     * *******************************
     * END Company wise leadId
     * ******************************* */

    $qryuser =
        "select name from user where userid='" .
        $_SESSION["user_id"] .
        "' and company='" .
        $_SESSION["company"] .
        "'";
    ($rsuser1 = mysql_query($qryuser)) or die(mysql_error($db));
    $rsuser = mysql_fetch_assoc($rsuser1);
    //echo $rsuser['name'].'<br>';

    $userid = "'" . $rsuser["name"] . "'";
    $qryuser =
        "select name from user where manager='" .
        $rsuser["name"] .
        "' and company='" .
        $_SESSION["company"] .
        "'";
    ($rsuser = mysql_query($qryuser)) or die(mysql_error($db));
    while ($rowuser = mysql_fetch_array($rsuser)) {
        $userid .= "," . "'" . $rowuser["name"] . "'";
    }

    $qrytra =
        "select distinct lead_company from lead_info where lead_company<>'' and company='" .
        $_SESSION["company"] .
        "' order by lead_company";
    ($rstr = mysql_query($qrytra)) or die(mysql_error($db));
    $company = "";

    while ($rst = mysql_fetch_assoc($rstr)) {   
        $company .=
            '<option value="' .
            $rst["lead_company"] .
            '">' .
            $rst["lead_company"] .
            "</option>";
    }

    $qrytra =
        "select distinct product from lead_info where company='" .
        $_SESSION["company"] .
        "' and product <>'' order by product";
    ($rstr = mysql_query($qrytra)) or die(mysql_error($db));
    
    $product = "";
    while ($rst = mysql_fetch_assoc($rstr)) { 
        $product .=
            '<option value="' .
            $rst["product"] .
            '">' .
            $rst["product"] .
            "</option>";
    }

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */ include_once "head.php"; /* ---------- */
    /* ------------- */ include_once "header.php"; /* ---------- */
    /* ------------- */ include_once "sidebar.php"; /* ---------- */
    //==============================================================//
    $s_date = date("Y-m-d", strtotime($_GET["s_date"]));

    if (isset($_GET["e_date"])) {
        $e_date = date("Y-m-d", strtotime($_GET["e_date"]));
    } else {
        $e_date = date("Y-m-d");
    }

    /**********************************
     * BEGIN Data form excel download form
     * ******************************** */
    if (isset($_GET["L_id"])) {
        $excel_l_id = $_GET["L_id"];
    } else {
        $excel_l_id = "";
    }

    if (isset($_GET["lead_company"])) {
        $excel_lead_company = $_GET["lead_company"];
    } else {
        $excel_lead_company = "%%";
    }

    if (isset($_GET["product"])) {
        $excel_product = $_GET["product"];
    } else {
        $excel_product = "%%";
    }

    if (isset($_GET["status"])) {
        $excel_status = $_GET["status"];
    } else {
        $excel_status = "%%";
    }

    if (isset($_GET["s_date"])) {
        $excel_s_date = $s_date;
    } else {
        $excel_s_date = "";
    }

    if (isset($_GET["e_date"])) {
        $excel_e_date = $e_date;
    } else {
        $excel_e_date = date("Y-m-d");
    }

    $qrycat =
        "select * from custom_lead_status where company_id='" .
        $_SESSION["company_id"] .
        "'";
    ($rscat = mysql_query($qrycat)) or die(mysql_error($db));
    $qualified_data = [];
    while ($row_source = mysql_fetch_array($rscat)) {
        //$source.='<option value="' . $row_source['source'] . '">' . $row_source['source'] . '</option>';
        $qualified_data[] = $row_source["qualified_data"];
    }

    /*     * ********************************
     * END Data form excel download form
     * ******************************** */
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
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <?php if (
                    $_SESSION["product_type"] == "ERP"
                ) { ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php">MIS Reports</a></li>
                <li class="active">Marketing Camp Wise MIS</li><?php } else { ?> <li><a href="#"><i class="fa fa-home"></i>Dashboard</a></li>
                    <li class="active">Marketing Camp Wise MIS</li><?php } ?>
                
            </ol>
        </section>
        <section class="content-header">
            <h1>Marketing Camp Wise MIS</h1>
			
			 <ul class="nav navbar-nav navbar-right">
			   <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="export_cdr.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="keyword" value="<?php echo $_GET[
                            "keyword"
                        ]; ?>">
                        <input type="hidden" name="clead" value="<?php echo $_GET[
                            "clead"
                        ]; ?>">
                        <input type="hidden" name="L_id" value="<?php echo $_GET[
                            "L_id"
                        ]; ?>">
                        <input type="hidden" name="lead_company" value="<?php echo $_GET[
                            "lead_company"
                        ]; ?>">
                        <input type="hidden" name="product" value="<?php echo $_GET[
                            "product"
                        ]; ?>">
                        <input type="hidden" name="status" value="<?php echo $_GET[
                            "status"
                        ]; ?>">
                        <input type="hidden" name="source" value="<?php echo $_GET[
                            "source"
                        ]; ?>">
                        <input type="hidden" name="state" value="<?php echo $_GET[
                            "state"
                        ]; ?>">
						 <input type="hidden" name="campaign_id" value="<?php echo $_GET[
                            "campaign_id"
                        ]; ?>">
                        <input type="hidden" name="s_date" value="<?php echo $_GET[
                            "s_date"
                        ]; ?>">
                        <input type="hidden" name="e_date" value="<?php echo $_GET[
                            "e_date"
                        ]; ?>">
						 <input type="hidden" name="price_min" value="<?php echo $_GET[
                            "price_min"
                        ]; ?>">
						 <input type="hidden" name="price_max" value="<?php echo $_GET[
                            "price_max"
                        ]; ?>">
                        <input type="hidden" name="submit" value="<?php echo $_GET[
                            "submit"
                        ]; ?>">  
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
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
        <! --END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="marketing_camp_mis.php?p=1">
                            <div class="col-md-4 no-padding">
                                <div class="form-group">
                                    <select style="    width: 25%;  float: left;" class="form-control" name="clead" id="clead" >
                                        <option value="%%">-LID-</option>
                                       
                                    </select>
                                    <!--                                </div>
                                                                </div>
                                        <div class="col-md-1 no-padding">
                                            <div class="form-group">-->
                                    <input style="    width: 23%; margin: 0px 4px 0px 6px;
                                        float: left;" class="form-control" type="text" name="L_id" id="L_id" placeholder="T-ID">
                                    <!--                                </div>
                                                                </div>
                                                                <div class="col-md-2 no-padd-rht">
                                                                    <div class="form-group">-->
                                                                        <input type="hidden" name="p" value="1">
                                                                        <select style="    width: 48%;
                                        float: left;" name="lead_company" id="lead_company" class="form-control" >
                                                                            <option value="%%">Company Name</option>
                                                                            <?php echo $company; ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3 no-padding">
                                                                    <div class="form-group">
                                                                        <select name="product" style=" margin: 0px 4px 0px 6px;    width:47%;
                                        float: left;" id="product" class="form-control" placeholder="Product/service">
                                        <option value="%%">Product/service</option>
                                        <option value="blank">Blank</option>
                                        <?php echo $product; ?>
                                    </select>
                                    <!--                                </div>
                                                                </div>
                                                                <div class="col-md-2 no-padd-rht">
                                                                    <div class="form-group">-->
                                    <select style="width: 47%; float: left;" name="status" id="status" class="form-control" placeholder="Product/service">
                                    <option value="%%">Status</option>
                                    <?php
         $cs_lead = k_lead_setting_status($db, $company_id);
         if ($cs_lead == "Yes") {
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
                                    <?php
         }
         ?>
                                    </select>
                                </div>
                            </div>
                             <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <select name="source" style="margin: 0px 4px 0px 6px; width: 85%" class="form-control" placeholder="source">
                                        <option value="">Source</option>
                                        <?php echo $source; ?>
                                    </select>
                                </div>
                                </div>
								
								
								<div class="col-md-2 no-padding">
									<div class="form-group">
										<select name="campaign_id" style="margin: 0px 4px 0px 6px; width: 85%" class="form-control" placeholder="">
											<option value="">Campaign</option>
											<?php echo $campaign_id; ?>
										</select>
									</div>
                                </div>
								
								
								<div class="col-md-2 no-padding">
									<div class="form-group">
										<select name="campaign_name" style="margin: 0px 4px 0px 6px; width: 85%" class="form-control" placeholder="">
											<option value="">Campaign Name</option>
											<?php echo $campaign_names; ?>
										</select>
									</div>
                                </div>
								
								 <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <select name="state" style="margin: 0px 4px 0px 6px; width: 85%" class="form-control" >
                                        <option value="">State</option>
                                        <?php echo $state; ?>
                                    </select>
                                </div>
                                </div>
								
                            <div class="col-md-3 no-padding">
                                <div class="form-group">
                                <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date" style="width:50%;float:left;">
                                <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date(
                                    "d-m-Y"
                                ); ?>" placeholder="Select End Date" style="width:50%;">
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
							
							 <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
							
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </div>
					
				   <?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails $aaa";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
        if (isset($_GET['p']))
        { 
            if ($_GET['p']<1)
                { $p=1; }
                else{
            $p= $_REQUEST['p']; }}
        else
        { $p=1; }

        if ($p>=$max)
        { if ($p==1)
                { $q=$r=1; }
                
            else
                { $q= $p-1;
                $r= $p;
            }
        }
        elseif ($p=="1") 
            { $q= $p;
                $r= $p;
            } 
        else 
        { $q= $p-1;
            $r= $p;
        }

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>   
          
              <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- common search -->
                        <form class="form-inline" method='get' action='marketing_camp_mis.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
                        </form>
                        <!-- /common search -->
                            <form class="form-inline" method='post' action='lead_delete.php'>
                           

                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Marketing Camp Wise MIS
                                </div>
                        <?php
                        $cs_lead = k_lead_setting_status($db, $company_id);
                        $qua_que = "";
                        //print_r($qualified_data);
                        if ($cs_lead) {
                            if (php8_count($qualified_data) > 0) {
                                if (
                                    isset($qualified_data[0]) &&
                                    $qualified_data[0] != ""
                                ) {
                                    //print_r(json_decode($qualified_data[0]));
                                    $qualified_data = explode(
                                        ",",
                                        json_decode($qualified_data[0])
                                    );
                                    $qua_que = "AND status NOT IN ($qualified_data)";
                                }
                            }
                        }

                        if (isset($_GET["submit"])) {
                            $aaa = "";
                            if ($s_date) {
                                $aaa .=
                                    "date between '" .
                                    $s_date .
                                    "' and '" .
                                    $e_date .
                                    "' and ";
                            }
                            if ($_REQUEST["source"]) {
                                $aaa .=
                                    "source='" . $_REQUEST["source"] . "' and ";
                            }
								
							if ($_REQUEST["state"]) {
								$aaa .= "state='" . $_REQUEST["state"] . "' and ";
                            }
							
							if ($_REQUEST["campaign_id"]) {
								$aaa .= "campaign_id='" . $_REQUEST["campaign_id"] . "' and ";
                            }
							
							
							
							if ($_REQUEST["campaign_name"]) {
								$aaa .= "campaign_name='" . $_REQUEST["campaign_name"] . "' and ";
                            }
							
							
                             

								if (!empty($_GET["lead_company"]) && $_GET["lead_company"] != "%%") {
									$aaa .= "lead_company LIKE '%" . mysql_real_escape_string($_GET["lead_company"]) . "%' AND ";
								}

								if (!empty($_GET["product"]) && $_GET["product"] != "%%" && $_GET["product"] != 'blank') {
									$aaa .= "product LIKE '%" . mysql_real_escape_string($_GET["product"]) . "%' AND ";
								}
								if (!empty($_GET["product"]) && $_GET["product"] == 'blank') {
									$aaa .= "product = '' AND ";
								}
								 
								if (!empty($_GET["status"]) && $_GET["status"] != "%%") {
									// if($_GET["status"] == 'New Lead'){
										// $aaa .= "status LIKE '%" . mysql_real_escape_string($_GET["status"]) . "%' AND ";
									// }else{
										$aaa .= "status LIKE '" . mysql_real_escape_string($_GET["status"]) . "' AND ";
									// }
								}

								if (!empty($_GET["L_id"]) && $_GET["L_id"] != "%%") {
									$aaa .= "sno LIKE '%" . mysql_real_escape_string($_GET["L_id"]) . "%' AND ";
								}

								if (!empty($_GET["clead"]) && $_GET["clead"] != "%%") {
									$aaa .= "sno LIKE '" . mysql_real_escape_string($_GET["clead"]) . "' AND ";
								}

								// Always apply company filter (assuming session is always set)
								$aaa .= "company='" . mysql_real_escape_string($_SESSION["company"]) . "'";

								// Optional: remove trailing " AND " if needed
								$aaa = rtrim($aaa, " AND "); 

								
								if ($_GET["price_min"] != "") {
									$aaa .=
										"and CAST(dealsize AS UNSIGNED) between '" .
										$_GET["price_min"] .
										"' AND '" .
										$_GET["price_max"] .
										"'";
								}
                        } elseif (isset($_GET["c_search"])) {
                            $erer = "";
                            $key_data = $_GET["keyword"];
                            if ($key_data) {
                                $erer .=
                                    " or extra_col1 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col2 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col3 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col4 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col5 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col6 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col7 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col8 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col9 like '%" . $key_data . "%'";
                                $erer .=
                                    " or extra_col10 like '%" .
                                    $key_data .
                                    "%'";
                                $erer .=
                                    " or extra_col11 like '%" .
                                    $key_data .
                                    "%'";
                                $erer .=
                                    " or extra_col12 like '%" .
                                    $key_data .
                                    "%'";
                                $erer .=
                                    " or extra_col13 like '%" .
                                    $key_data .
                                    "%'";
                                $erer .=
                                    " or extra_col14 like '%" .
                                    $key_data .
                                    "%'";
                                $erer .=
                                    " or extra_col15 like '%" .
                                    $key_data .
                                    "%'";
                            }
                            $aaa =
                                "(lead_company like '%" .
                                $_GET["keyword"] .
                                "%' or source like '%" .
                                $_GET["keyword"] .
                                "%' or designation like '%" .
                                $_GET["keyword"] .
                                "%' or person_name like '%" .
                                $_GET["keyword"] .
                                "%' or product like '%" .
                                mysql_real_escape_string($_GET["keyword"]) .
                                "%' or status like '" .
                                mysql_real_escape_string($_GET["keyword"]) .
                                "%' or sno like '%" .
                                mysql_real_escape_string($_GET["keyword"]) .
                                "%' or lead_adder like '%" .
                                mysql_real_escape_string($_GET["keyword"]) .
                                "%' or assign_to like '%" .
                                mysql_real_escape_string($_GET["keyword"]) .
                                "%' or contact like '%" .
                                mysql_real_escape_string($_GET["keyword"]) .
                                "%' or email like '%" .
                                mysql_real_escape_string($_GET["keyword"]) .
                                "%' $erer) and company='" .
                                $_SESSION["company"] .
                                "'";
                            if ($_GET["price_min"] != "") {
                                $aaa .=
                                    "and CAST(dealsize AS UNSIGNED) between '" .
                                    $_GET["price_min"] .
                                    "' AND '" .
                                    $_GET["price_max"] .
                                    "'";
                            }
                        } else {
                            $aaa = "company='" . $_SESSION["company"] . "' ";
                        }

                         $qry_total = "select * from lead_info where status<>'Junk Lead' AND $aaa order by sno DESC";

                        // print_r($qry_total);
                        // die;
                        $data = mysqli_query($conn, $qry_total);
                        $total_records = mysqli_num_rows($data);
                        //                        print'<script>alert ("Total records= '. $total_records .'")</script>';
                        $dealsize = 0;
                        $qrydeal =
                            "select dealsize from lead_info where company='" .
                            $_SESSION["company"] .
                            "' AND $aaa";
                        ($rdeal = mysql_query($qrydeal)) or
                            die(mysql_error($db));
                        while ($row = mysql_fetch_assoc($rdeal)) {
                            $dealsize = $row["dealsize"] + $dealsize;
                        }
                        ?>                                
                                <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>
                    <div class="caption pull-right">
                        Total Deal Size: INR <?php echo $dealsize; ?> &nbsp;
                    </div>
                                
                                
                                
                                
                            </div>
                            <div class="portlet-body">
                                
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover table-bordered" id="lead_info">
                                        <thead>
                                            <tr>
                                            
                                                <!-- <th>L-ID</th> -->
                                                <th>T-ID</th>
                                                <th>Camp ID</th>
                                                <th>Camp Name</th>
                                                <th>Adset Name</th>
                                                <th>Total Payment Rcvd.</th>
                                                <th>Added By</th>
                                                <th>Assign To</th>
                                                <th>Contact No.</th>
                                                <!--<th>Company</th>-->
                                               <th>
                                               <?php
                                               //---------------Currency Query for deal size---------

                                               $qrybiz =
                                                   "select * from company_info where company_id='" .
                                                   $_SESSION["company_id"] .
                                                   "'";
                                               $qrybizres = mysql_query(
                                                   $qrybiz
                                               );
                                               $bizt = mysql_fetch_assoc(
                                                   $qrybizres
                                               );
                                               $biz = $bizt["biztype"];
                                               //----------------------------Query end--------------
                                               //echo $biz;
                                               if ($biz = b2c) {
                                                   echo "Contact Person";
                                               } else {
                                                   echo "Company Name";
                                               }
                                               ?> 
                                                </th>
                                                <!--<th>Deal Size</th>-->
                                                <th>Product/Service</th>
                                                <th>Reporting Date</th>
                                                <th>Lead Status</th>
                                                <th>Deal Size</th>
                                                <th>Ageing</th>
                                                <th>Score</th>
                                                <th>ACTION</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $caller_no = "";
                                        $qrytrans_11 =
                                            "select mobile from user where sno='" .
                                            $_SESSION["user_sno"] .
                                            "' AND company_id = '" .
                                            $_SESSION["company_id"] .
                                            "' limit 1";
                                        ($rstrans_11 = mysql_query(
                                            $qrytrans_11,
                                            $db
                                        )) or die(mysql_error($db));
                                        while (
                                            $user_data1 = mysql_fetch_array(
                                                $rstrans_11
                                            )
                                        ) {
                                            $caller_no = $user_data1["mobile"];
                                        }

                                        // --- MAIN QUERY FOR RESULT STARTS HERE
                                        //    if (isset($_GET['submit'])) {
                                        //
                                        //        $aaa = "date between '" . $s_date . "' and '" . $e_date . "' and lead_company like '%" . $_GET['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_GET['product']) . "%' and status like '" . mysql_real_escape_string($_GET['status']) . "%' and sno like '%" . $_GET['L_id'] . "%' and sno like '" . $_GET['clead'] . "' and company='" . $_SESSION['company'] . "'";
                                        //    }
                                        //    elseif (isset($_GET['c_search'])) {
                                        //
                                        //        $aaa = "(lead_company like '%" . $_GET['keyword'] . "%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%') and company='" . $_SESSION['company'] . "'";
                                        //    }
                                        //  else {
                                        //        $aaa = "company='" . $_SESSION['company'] . "'";
                                        //    }

                                        $qrytrans = "select sno from lead_info where status<>'Junk Lead' AND $aaa order by sno DESC";
                                        $result1 = mysql_query($qrytrans);
                                        $a = mysql_num_rows($result1);

                                        //$total_records=$a;
                                        //print'<script>alert ("Total records= '. $total_records .'")</script>';
                                        $max = ceil($a / 15);
                                        if (isset($_GET["p"])) {
                                            if ($_GET["p"] < 1) {
                                                $p = 1;
                                            } else {
                                                $p = $_REQUEST["p"];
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
                                        $t = $r * 15;
                                        $qrytrans = "select fb_comment_id,email,lead_adder,sno,product,date,assign_to,contact,person_name,dealsize,status,campaign_id,campaign_name,adset_name from lead_info where $aaa order by last_update DESC limit $s,$r_page"; 

                                        // print_r($qrytrans);
                                        // die;
                                        ($rstrans = mysql_query(
                                            $qrytrans,
                                            $db
                                        )) or die(mysql_error($db));
                                        $i = 1;
                                        $o = 0;
                                        $temp = [];
                                        while (
                                            $rowtrans = mysql_fetch_array(
                                                $rstrans
                                            )
                                        ) {
											
											//customer table 
											
									$qry_cust = "SELECT name 
									 FROM customer 
									 WHERE contact='".$rowtrans['contact']."' 
									 AND email='".$rowtrans['email']."'";

						$rs_cust = mysqli_query($conn, $qry_cust);

						$tot_rcvd = 0;

						if($rowre_cust = mysqli_fetch_assoc($rs_cust)){

							$cust_name = $rowre_cust['name'];

							// total received amount
											$qry_bank = "SELECT 
								SUM(
									CASE 
										WHEN invoice_id LIKE 'MMPL%' 
										THEN credit - (credit * 18 / 100)
										ELSE credit
									END
								) as total_rcvd
							  FROM bank_trans_with_ticket 
							  WHERE name='$cust_name'";

				$rs_bank = mysqli_query($conn, $qry_bank);

				$row_bank = mysqli_fetch_assoc($rs_bank);

				$tot_rcvd = number_format($row_bank['total_rcvd'],2);

				if(empty($tot_rcvd)){
					$tot_rcvd = 0;
				}
						}
											
											

                                            //        -------------------------------

                                            $name_user = "";
                                            $qrytrans_1 =
                                                "select * from user where userid='" .
                                                $rowtrans["lead_adder"] .
                                                "' limit 1";
                                            ($rstrans_1 = mysql_query(
                                                $qrytrans_1,
                                                $db
                                            )) or die(mysql_error($db));
                                            while (
                                                $user_data = mysql_fetch_array(
                                                    $rstrans_1
                                                )
                                            ) {
                                                $name_user = $user_data["name"];
                                            }
                                            if ($name_user == "") {
                                                $name_user =
                                                    $rowtrans["lead_adder"];
                                            }
                                            $name_user;
                                            //          $name_user = $rowtrans['lead_adder'];
                                            //        -------------------------------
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

                                            $j = ($_REQUEST["p"] - 1) * 15 + $i;
                                            $cno = $rowtrans["sno"];

                                            $age_day = 0;
                                            $out_time = date("Y-m-d");
                                            $in_time = date(
                                                "Y-m-d",
                                                strtotime($rowtrans["date"])
                                            );
                                            $to_time = strtotime($out_time);
                                            $from_time = strtotime($in_time);
                                            //echo round(abs($to_time - $from_time) / 60,2). " minute";
                                            $age_day = round(
                                                abs($to_time - $from_time) /
                                                    86400,
                                                2
                                            );
                                            $d_designation =
                                                $rowtrans["designation"];
                                            $product = $rowtrans["product"];
                                            $company =
                                                $rowtrans["lead_company"];
                                            echo "<tr>";
                                            echo "<td>" .
                                                $rowtrans["sno"] .
                                                "</td>";
												 echo "<td>" .
                                                $rowtrans["campaign_id"] .
                                                "</td>";
												
												 echo "<td>" .
                                                $rowtrans["campaign_name"] .
                                                "</td>";
												 echo "<td>" .
                                                $rowtrans["adset_name"] .
                                                "</td>";
												
												echo "<td>" .
                                                $tot_rcvd .
                                                "</td>";
                                           echo "<td title='" .
    display_usernamebyuserid($name_user) .
    "'>" .
    mb_substr(display_usernamebyuserid($name_user), 0, 10) .
    "</td>";
                                            echo "<td title='" .
    display_usernamebyuserid($rowtrans["assign_to"]) .
    "'>" .
    mb_substr(display_usernamebyuserid($rowtrans["assign_to"]), 0, 10) .
    "</td>";

                                            //echo"<td>" . mb_substr($name_user, 0, 10) . "</td>";
                                            //echo"<td>" . mb_substr($rowtrans['assign_to'], 0, 10) . "</td>";
                                            ?>
<td> 
    <?php if ($_SESSION["company_id"] == "527") { ?>
    <a onclick="return confirm('Are you sure you want to place a call?');" href="tata_ivr_outgoing.php?agent_no=<?= $caller_no ?>&destination_number=<?= formatInternationalNumber($rowtrans["contact"]) ?>&clead=<?= $_GET["clead"] ?>&L_id=<?= $_GET["clead"] ?>&p=<?= $_GET[
    "p"
] ?>&lead_company=<?= $_GET["lead_company"] ?>&product=<?= $_GET[
    "product"
] ?>&status=<?= $_GET["status"] ?>&source=<?= $_GET[
    "source"
] ?>&s_date=<?= $_GET["s_date"] ?>&e_date=<?= $_GET[
    "e_date"
] ?>&submit=<?= $_GET[
    "submit"
] ?>&urls=lead" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call"><i class="fa fa-volume-control-phone"></i> <?= $rowtrans[
    "contact"
] ?></a>
    <?php } else { ?>
    <?php if ($acc_activate == "1") { ?>
    <a onclick="click_to_call('<?= $caller_no ?>', '<?= substr($rowtrans['contact'], -10) ?>')" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call" href="#"><i class="fa fa-volume-control-phone"></i> <?= $rowtrans[
    "contact"
] ?></a>
    <?php } else { ?>
        <?= $rowtrans["contact"] ?> 
    <?php } ?>
    <?php } ?>                    
</td>
                                            <?php
                                            //echo"<td>".$rowtrans['person_name']."</td>";
                                            //if ($biz=b2b){
                                            //echo"<td title='".$company."'>" .mb_substr($company,0,15). "</td>";
                                            //} else{
                                            echo "<td title='" .
                                                $rowtrans["person_name"] .
                                                "'>" .
                                                mb_substr(
                                                    $rowtrans["person_name"],
                                                    0,
                                                    15
                                                ) .
                                                "</td>";
                                                
                                            // }
                                            // echo'<td>' . $rowtrans['person_name'] . '</td>';
                                            //         echo"<td>" . $rowtrans['dealsize'] . "</td>";
                                            echo "<td title='" .
                                                $product .
                                                "'>" .
                                                mb_substr($product, 0, 13) .
                                                "</td>";
                                            echo "<td>" .
                                                date(
                                                    "d-m-Y",
                                                    strtotime($rowtrans["date"])
                                                ) .
                                                "</td>";
                                            echo "<td>" .
                                                $rowtrans["status"] .
                                                "</td>";
                                            echo "<td>" .
                                                $rowtrans["dealsize"] .
                                                "</td>";

                                            echo "<td>" . $age_day . "</td>";
                                            ?>
                            <td class="text-center">
<?php
$total_score = 0;
$qrytransS =
    "select total_score from lead_info_score where lead_id = '" .
    $rowtrans["sno"] .
    "'";
$rstransS = mysql_query($qrytransS, $db);
while ($rowtransS = mysql_fetch_array($rstransS)) {
    $total_score = $rowtransS["total_score"];
}
if (!empty($rowtrans["email"])) {
    $total_score = $total_score + 1;
}
if (!empty($rowtrans["person_name"])) {
    $total_score = $total_score + 1;
}
if (!empty($rowtrans["contact"])) {
    $total_score = $total_score + 2;
}
echo $total_score;
?>
                            </td>


                                                        <!-- Start Model Fb Comment  -->
<!-- Modal -->
<div id="myModal<?php echo $i; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Reply</h4>
      </div>
      <div class="modal-body">
        
        <input type="" placeholder="Enter Your Message....." value="Hello" class="form-control" id="reply_message" name="reply_message">

        <br>
        <Span class="btn btn-primary" onclick="fb_comment_reply(<?php echo $rowtrans['sno']; ?>)">Submit</Span>


      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
        <!-- End Fb Comment Reply Model -->






                                            <?php


                                                echo "<td><a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='../lead/lead_view.php?id=" .
                                                $rowtrans["sno"] .
                                                "&p=" .
                                                $_REQUEST["p"] .
                                                "' title='View'><i class='fa fa-eye'></i></a>";
                                           

                                        ?>
                                                
													 
													

                                                </td>
                                                <?php
                                            echo "</tr>";
                                            $i++;

                                        }

    //echo '</form>';

    //echo "<pre>";
    ?>
                                        </tbody>
                                    </table>
                                </div>
                                </form>






        <!-- Fb Reply Ajax Start  -->

        <script>
            function fb_comment_reply(lead_id){
                var message = $("#reply_message").val();
                console.log(message);
                $.ajax({
                    url:"facebook_reply_comment.php",
                    data:{message:message,lead_id:lead_id},
                })



            }
        </script>

        <!-- End Fb comment Reply Model -->












                                <!-- Model for tacking log entry -->
                                <div class="modal fade" id="chatmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /Model for tracking log entry -->
                                
                                <!-- View lead Modal -->
                                <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /view lead Model -->

                                <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php
                                            $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            }
                                            if ($end == "0") {
                                                $start = 0;
                                            }
                                            echo "Showing $start to $end of $a entries";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "https://" . $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    $pag = "p=" . $_REQUEST["p"];
    $lop = $_REQUEST["p"] - 1;
    $pop = $_REQUEST["p"] + 1;
    $amla = "p=" . $lop;
    $amlp = "p=" . $pop;
    $frt = "p=1";
    $lst = "p=" . $max;

    echo "<li class='prev'><a href='" .
        str_replace($pag, $frt, $change) .
        "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
    if ($_REQUEST["p"] > 1) {
        echo "<li class='prev'><a href='" .
            str_replace($pag, $amla, $change) .
            "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
    }
    for ($i = 1; $i <= $max; $i++) {
        if ($i >= $_REQUEST["p"] - 4 && $i <= $_REQUEST["p"] + 4) {
            $pag = "p=" . $_REQUEST["p"];
            $aml = "p=" . $i;
            if ($i == $_REQUEST["p"]) {
                $active = "active";
            } else {
                $active = "";
            }
            echo "<li class=$active><a href='" .
                str_replace($pag, $aml, $change) .
                "'>";
            echo $i;

            echo "</a></li>";
        }
    }

    if ($_REQUEST["p"] < $max) {
        echo "<li class='next'><a href='" .
            str_replace($pag, $amlp, $change) .
            "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
    }

    echo "<li class='next'><a href='" .
        str_replace($pag, $lst, $change) .
        "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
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
   
        <!-- /Important Note about page -->           
           </div>
        
        </section>
        <!--END TAB INFO-->
   
    </div>
    <!-- End : Your page Content -->
    <?php include_once "footer.php"; ?>
    <script src="js/leadScript.js"></script>  <!------------View All Leads Page Script ------------>  
    
    <script>
        
    //Script for selecting one check box at a time
        $(document).ready(function () {
            $('input.example').on('change', function () {
                $('input.example').not(this).prop('checked', false);
            });
        });
    </script> 

<!--    <script type="text/javascript">
        window.onload = function ()
        {
            // The plain javascript api is very similar to the jquery version with some exceptions.
            // There is no chaining like in the jquery api. So when you create a instance it
            // will return all methods and properties.
            //
            var $scrollbar = document.getElementById("scrollbar1")
                    , scrollbar = tinyscrollbar($scrollbar)
                    ;

            // You can now call methods liks scrollbar.update() or scrollbar.contentPosition

            // Here is a example how you can bind the move event to the scrollbar container.
            //
            $scrollbar.addEventListener("move", function ()
            {
                console.log(scrollbar.contentPosition);
            }, false);
        }
    </script>-->
    <?php
}

//end of check login if condition
?>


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
    <?php $group_name = "Sales Team"; ?>
<script type="text/javascript">

    function click_to_call(caller_no, calling_no){
        $.ajax({
        url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a="+caller_no+"&calling_party_b="+calling_no+"&deskphone=<?= $deskphone ?>&authcode=<?= $authcode ?>&call_from_did=1&group_name=<?= $group_name ?>",
        type: "GET",
        success: function (response) {
            alert(response);
        },
      });
    }
</script>


