<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1){
		 
		 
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
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Assign Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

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

/*********************************
 * BEGIN Company wise leadId
 *********************************/

//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
         
		 $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $userid .= ','."'".$rowuser['name']."'";
	 
	  }
		 
	$qrytra="select distinct lead_company from lead_info where lead_company<>'' and company='".$_SESSION['company']."' $sqlQlfed order by lead_company";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $company='';
	 
      while($rst = mysql_fetch_assoc($rstr))
      {
          $company.='<option value="'.$rst['lead_company'].'">'.$rst['lead_company'].'</option>';
		 
      }
	  
	  	$qrytra="select distinct product from lead_info where company='".$_SESSION['company']."' and product <>'' order by product";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  $product='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
		  $product.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
      
       $qry_source = "SELECT * FROM lead_info where company='".$_SESSION['company']."' $sqlQlfed group by source order by sno";
    $rs_source = mysql_query($qry_source);
    $source = '';
    while ($row_source = mysql_fetch_array($rs_source)) {
          $source.='<option value="' . $row_source['source'] . '">' . display_lead_source($row_source['source']) . '</option>';
    }
             
          $qrytra="select distinct state from lead_info where company='".$_SESSION['company']."' and state<>'' order by state";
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
    
               //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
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
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            
          <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                         <li><a href="index.php">Marketing & Sales</a></li>
                        <li><a href="lead.php?p=1">Manage All Leads</a></li>
            <li class="active">Lead Distribution</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                  <li><a href="lead.php?p=1">Manage All Leads</a></li>
		  <li class="active">Lead Distribution</li><?php
}
                
                ?>    
              
              
          </ol>
        </section>
        <section class="content-header">
          <h1>Lead Distribution</h1>
          <ul class="nav navbar-nav navbar-right">
              <li class="">
                  <form role="form" method="get" action="export_lead_assign.php" style="float:right; margin-right:10px;">
                      <input type="hidden" name="p" value="1">
                      <input type="hidden" name="keyword" value="<?=$_GET['keyword']?>">

                      <input type="hidden" name="clead" value="<?=$_GET['clead']?>">
                      <input type="hidden" name="L_id" value="<?=$_GET['L_id']?>">
                      <input type="hidden" name="lead_company" value="<?=$_GET['lead_company']?>">
                      <input type="hidden" name="assign_to" value="<?=$_GET['assign_to']?>">
                      <input type="hidden" name="product" value="<?=$_GET['product']?>">
                      <input type="hidden" name="status" value="<?=$_GET['status']?>">
                      <input type="hidden" name="source" value="<?=$_GET['source']?>">
                      <input type="hidden" name="state" value="<?=$_GET['state']?>">
                      <input type="hidden" name="s_date" value="<?=$_GET['s_date']?>">
                      <input type="hidden" name="e_date" value="<?=$_GET['e_date']?>">
					  <input type="hidden" name="price_min" value="<?php echo $_GET["price_min"]; ?>">
					  <input type="hidden" name="price_max" value="<?php echo $_GET["price_max"]; ?>"> 
                      <input type="hidden" name="submit" value="<?=$_GET['submit']?>">
                      <input type="hidden" name="c_search" value="<?=$_GET['c_search']?>">

                      <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                  </form>
              </li>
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
                  <li class="">
                      <a href="lead.php?p=1">View All Lead</a>
                  </li>
                  <li class="">
                      <a href="lead_mis.php?p=1">View Miss Call Lead</a>
                  </li>
                   <li class="">
                      <a href="lead_add.php">Add New Lead</a>
                  </li>
                  <li class="active">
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
                        <form class="mart15" method="get" action="lead_assign_backup.php?p=1">
                          <input type="hidden" name="p" value="1">
                            
                            <div class="col-md-1 no-padding">
                              <div class="form-group" style="padding: 0 4px 0 0">
                                  <select class="form-control" name="clead" id="clead">
                                    <option value="%%">-LID-</option>
                                    <?php echo $clead ?>
                                  </select>
                              </div>
                            </div>
                            <div class="col-md-1 no-padding">
                              <div class="form-group" style="padding: 0 4px 0 0">
                                  <input type="text" name="L_id" id="L_id" placeholder="T-ID" class="form-control">
                              </div>
                            </div>
                            <div class="col-md-1 no-padding">
                              <div class="form-group" style="padding: 0 4px 0 0">
                                  <select name="lead_company" id="lead_company" class="form-control" >
                                      <option value="%%">Company Name</option>
                                      <?php echo $company ?>
                                  </select>
                              </div>
                            </div>
                            <div class="col-md-1 no-padding">
                                <div class="form-group" style="padding: 0 4px 0 0">
                                    <select name="assign_to" id="assign_to" class="form-control" placeholder="Assigned To"><option value="%%">Assigned To</option><?php echo $assign_to ?></select>
                                </div>
                            </div>

                            <div class="col-md-1 no-padding">
                                <div class="form-group" style="padding: 0 4px 0 0">
                                    <select name="product"  id="product" class="form-control" placeholder="Product/service">
                                        <option value="%%">Product/service</option>
                                        <option value="blank">Blank</option>
                                        <?php echo $product ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-1 no-padding">
                                <div class="form-group" style="padding: 0 4px 0 0">
                                    <select name="status" id="status" class="form-control" placeholder="Product/service">
                                      <option value="%%">Status</option>
                  
                                     <?php
                                                                       
                                       $cs_lead= k_lead_setting_status($db,$company_id);
                                        if($cs_lead=='Yes'){
                                            echo k_lead_status_custom($db,$company_id);
                                        }else{    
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

                            
                            <div class="col-md-1 no-padding">
                                <div class="form-group" style="padding: 0 4px 0 0">
                                    <select name="source" class="form-control" placeholder="source">
                                        <option value="">Source</option>
										                    <?php echo $source ?>
                                    </select>
                                </div>
                            </div>

                              <div class="col-md-1 no-padding">
                                <div class="form-group" style="padding: 0 4px 0 0">
                                    <select name="state" id="state" class="form-control" placeholder="State"><option value="%%">State</option><?php echo $states ?></select>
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
		
		
                
<!--              <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="get" action="lead_assign.php?p=1">
                      <div class="col-md-1 no-padding">
                        <div class="form-group">
                            <select class="form-control" name="clead" id="clead" >
                              <option value="%%">-LID-</option>
                              <?php echo $clead ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input class="form-control" type="text" name="L_id" id="L_id" placeholder="Tracking id">
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input type="hidden" name="p" value="1">
			    <select name="lead_company" id="lead_company" class="form-control" >
                                <option value="%%">Company/Person Name</option>
                                <?php echo $company ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <select name="product" id="product" class="form-control" placeholder="Product/service">
                                <option value="%%">Product/service</option>
                                <?php echo $product ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date">
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                        </div>
                      </div>
                      <div class="col-md-1">
                        <div class="form-group">
                            <input type="submit" name="submit" value="Search" class="btn blue">
                        </div>
                      </div>
                    </form>
                  </div>-->
                    
                  <div class="col-md-12 col-sm-12 col-xs-12">
                      <form class="form-inline" method="get" action="lead_assign.php?p=1" style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>
                    <form class="form-inline" method='post' action='lead_assign_update.php'>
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
                    <?php   // --- MAIN QUERY FOR RESULT STARTS HERE

                           
                    
                          if (isset($_GET['submit'])) {
                              $aaa='';
                              if($s_date){
                                  $aaa.="date between '" . $s_date . "' and '" . $e_date . "' and "; 
                              }
                              if($_REQUEST['source']){
                                  $aaa.="source='".$_REQUEST['source']."' and "; 
                              }
							  
							  if($_REQUEST['assign_to']){
                                  $aaa.="assign_to='".$_REQUEST['assign_to']."' and "; 
                              }

                            // $aaa.= "lead_company like '%" . $_GET['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_GET['product']) . "%' and status like '" . mysql_real_escape_string($_GET['status']) . "%' and state like '" . mysql_real_escape_string($_GET['state']) . "%' and sno like '%" . $_GET['L_id'] . "%' and sno like '" . $_GET['clead'] . "' and assign_to like '%".$_GET['assign_to']."%' and company='" . $_SESSION['company'] . "'";
							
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
							
							
                       $checked = '';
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

                            $aaa = "(lead_company like '%" . $_GET['keyword'] . "%' or source like '%".$_GET['keyword']."%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%') and assign_to like '%".$_GET['assign_to']."%' and company='" . $_SESSION['company'] . "'";
                       $checked = '';
					   if ($_GET["price_min"] != "") {
									$aaa .=
										"and CAST(dealsize AS UNSIGNED) between '" .
										$_GET["price_min"] .
										"' AND '" .
										$_GET["price_max"] .
										"'";
								}
                            }
                        else {
                            $aaa = "company='" . $_SESSION['company'] . "'";
                            $checked = '';
                        }

                         $dealsize=0;
                  $qrydeal="select dealsize from lead_info where company='".$_SESSION['company']."' AND $aaa $sqlQlfed";
                    $rdeal = mysql_query($qrydeal) or die (mysql_error($db));
                     while($row = mysql_fetch_assoc($rdeal)){
                     $dealsize=$row['dealsize']+$dealsize;
                     }

                        ?>
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-cogs"></i>Lead Distribution
                        </div>
                        <div class="caption pull-right">
                          Total Deal Size : INR <?php echo $dealsize;?>&nbsp;
                        </div>
                       
                      </div>
                      <div class="portlet-body" style="display: block;">
                        <div class="table-scrollable">
                          <table class="table table-hover table-bordered" id="lead_info">
                            <thead>
                              <tr>
                              
                                <th><input type="checkbox" value="checkall" id="setall">All</th>
                                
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
                                <!--
                                <th>Follow Up</th>
                                <th>Company/Person Name</th>
                                <th>Email ID</th>
                                <th>Product/service</th>
                                <th>Category</th>
                                <th>Lead Source</th>
                                <th>State</th>
                                <th>City</th>
                                <th>Remark</th>
								-->
                                <th>ACTION</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php   // --- MAIN QUERY FOR RESULT STARTS HERE


$caller_no="";
$qrytrans_11 = "select mobile from user where sno='".$_SESSION['user_sno']."' AND company_id = '".$_SESSION['company_id']."' limit 1";
$rstrans_11 = mysql_query($qrytrans_11, $db) or die(mysql_error($db));
while ($user_data1 = mysql_fetch_array($rstrans_11)) {
    $caller_no = $user_data1['mobile'];
}

                           
                    
                         

//                        $qry_total = "select * from lead_info where status<>'Junk Lead' AND $aaa order by sno DESC";
//                        $data = mysqli_query($conn, $qry_total);
//                        $total_records = mysqli_num_rows($data);          
//                              
//if(isset($_GET['submit']))
//              {
//				  
//                  $aaa="date between '".$s_date."' and '".$e_date."' and lead_company like '%".$_GET['lead_company']."%' and product like '%". mysql_real_escape_string($_GET['product'])."%' and sno like '%".$_GET['L_id']."%' and sno like '".$_GET['clead']."' and company='".$_SESSION['company']."'";
//                  $checked = '';
//              }
//		else{
//			$aaa="company='".$_SESSION['company']."'";
//			$checked = '';
//		}
  
$qrytrans="select * from lead_info where status<>'Junk Lead' AND $aaa $sqlQlfed order by sno DESC";
$result1=  mysql_query($qrytrans);
$a = mysql_num_rows($result1);
$max= ceil($a/15);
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

$s=($p-1)*15;
$t=($r*15);


$qrytrans="select * from lead_info where status<>'Junk Lead' AND $aaa $sqlQlfed order by date DESC limit $s,$r_page";

// print_r($qrytrans);

// die;


$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
$i=1;
$o=0;
while ($rowtrans = mysql_fetch_array($rstrans))
{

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
    $cno=$rowtrans['sno'];
    $product=$rowtrans['product'];
    echo"<tr>";
    
if($rowtrans['status']=='Converted'){ echo "<td>&nbsp;</td>"; }else{
   echo  "<td><input type='checkbox' name='check_list[]' value=".$rowtrans['sno']." $checked style='height:13px;'></td>";
}
//-------------Ageing calculation start -------         
        $age_day=0;
        $out_time = date('Y-m-d');
        $in_time =date('Y-m-d',strtotime($rowtrans['date']));
        $to_time = strtotime($out_time);
$from_time = strtotime($in_time);
//echo round(abs($to_time - $from_time) / 60,2). " minute";
$age_day = round(abs($to_time - $from_time) / 86400,2);
  //--------------------------Aging Calculation End ------ 
            echo "<td>".$clead_id[$cno]."</td><td>".$rowtrans['sno']."</td><td>".mb_substr($rowtrans['lead_adder'],0,10)."</td><td>".mb_substr($rowtrans['assign_to'],0,10)."</td>";
            ?>
<td>
    <?php if($_SESSION['company_id'] == '527'){ ?>
        <a onclick="return confirm('Are you sure you want to place a call?');" href="tata_ivr_outgoing.php?agent_no=<?=$caller_no?>&destination_number=<?=formatInternationalNumber($rowtrans['contact']);?>&clead=<?=$_GET['clead']?>&L_id=<?=$_GET['clead']?>&p=<?=$_GET['p']?>&lead_company=<?=$_GET['lead_company']?>&product=<?=$_GET['product']?>&status=<?=$_GET['status']?>&source=<?=$_GET['source']?>&s_date=<?=$_GET['s_date']?>&e_date=<?=$_GET['e_date']?>&submit=<?=$_GET['submit']?>&urls=lead_assign" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call"><i class="fa fa-volume-control-phone"></i> <?=$rowtrans['contact'];?></a>
    <?php } else { ?>
        <?php if($acc_activate == '1'){ ?>
            <a onclick="click_to_call('<?=$caller_no;?>', '<?=substr($rowtrans['contact'], -10)?>')" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call" href="#"><i class="fa fa-volume-control-phone"></i> <?=$rowtrans['contact'];?></a>
        <?php } else { ?>
            <?=$rowtrans['contact'];?>
        <?php } ?>
    <?php } ?>
</td>

            <?php
            
            echo "<td>".mb_substr($rowtrans['person_name'],0,12) ."</td> <td>".mb_substr($rowtrans['lead_company'],0,13)."</td>";
            echo"<td title='".$product."'>" . mb_substr($product,0,13) . "</td>";
            echo "<td>".date('d-m-Y',strtotime($rowtrans['date']))."</td><td>".$rowtrans['status']."</td><td>" . $age_day . "</td>";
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
    //echo"<td>".$rowtrans['product_s']."</td><td>".$rowtrans['source']."</td><td>".$rowtrans['state']."</td><td>".$rowtrans['city']."</td><td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,35)."</td></tr>";
            echo"<td><a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='lead_view.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
            echo"<a class='btn btn-default btn-xs'  href='lead_chat.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='Add Log'><i class='fa fa-file-text'></i></a>";
            echo"<a style='margin-right:5px;' href='update_lead.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."' class='btn btn-default btn-xs' title='Edit'><i class='fa fa-pencil'></i></a></td>";
    $i++;
}

?>
  </form>
                  </tbody>
                          </table>
                        </div>
                        <div class="row">
                          <div class="col-md-5 col-sm-12">
                            <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                              <?php 
                              $start=$s+1; 
                              if($a>$start+15){$end=$start+14; 
                              } else{
                                $end=$a;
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
                                  $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
                            $pag='p='.$_REQUEST['p'];
                            $lop=$_REQUEST['p']-1;
                            $pop=$_REQUEST['p']+1;
                            $amla='p='.$lop;
                            $amlp='p='.$pop;
                            $frt ='p=1';
                            $lst='p='.$max;

                            echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                            if ($_REQUEST['p']>1)
                            { 

                            echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
                            }
                            for($i=1; $i<=$max; $i++)
                            { 
                                     if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
                                      {
                                    $pag='p='.$_REQUEST['p'];
                                      $aml='p='.$i;
                                      if($i==$_REQUEST['p'])
                                      {
                                      $active='active';
                                      }
                                      else{$active='';}
                                     echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
                                      echo $i;

                                      echo "</a></li>";
                                    }
                                    }

                            if ($_REQUEST['p']<$max)
                            { 
                            echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
                            }

                             echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

                                    ?>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                
            </div>
          <!-- Important Note about page -->
          <!-- View lead Modal -->
          <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog" role="document" style="width: 900px;">
                  <div class="modal-content">

                  </div>
              </div>
          </div>
          <!-- /view lead Model -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Assign lead facilitates supervisor/Manager/Super User to assign any Lead/s to any of the team members reporting to them to follow-up &amp; conversion.
		<br>2.	Make a selection of lead/s to be assigned to any of the team members based on level shown just above the lead list table.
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