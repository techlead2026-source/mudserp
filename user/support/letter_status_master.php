<?php 
include_once('chklogin.php');

if ($val==1)
    {
		
		// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);        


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
  

		
      $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysqli_query($conn, $qrypro) or die (mysqli_error($conn));
      $pro='';
      while($rst = mysqli_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
   
   
      $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
      }
    
	


      $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cuss='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cuss.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
      }
	  
	  $qrytra="select * from user where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $assign='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $assign.='<option value="'.$rst['userid'].'">'.$rst['userid'].'</option>';
      }




    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '7'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage7='';
      foreach ($df as $key => $row_department) {
          $stage7.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    




          $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '1'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage1='';
      foreach ($df as $key => $row_department) {
          $stage1.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    




    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '2'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage2='';
      foreach ($df as $key => $row_department) {
          $stage2.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '3'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage3='';
      foreach ($df as $key => $row_department) {
          $stage3.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '4'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage4='';
      foreach ($df as $key => $row_department) {
          $stage4.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '5'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage5='';
      foreach ($df as $key => $row_department) {
          $stage5.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '6'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage6='';
      foreach ($df as $key => $row_department) {
          $stage6.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    




      // print_r($stage1);


      // die;       
      
    $tday=date("Y-m-d");
    $yday=date("Y-m-d",strtotime("-1 days"));

     if (isset($_GET['del'])) {

    $protransv="delete from letter_stage2 where sno='".$_GET['del']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
    
      
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/Agreement /Deleted Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

 echo "<script language=javascript>window.location = 'letter_master.php?p=1'</script>"; 
         # code...
       }     


    //=================================================================================// 
    /*--------------  Start: code for register customer using excel/csv file ----------*/
    /*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
    //=================================================================================// 


    //=================================================================================// 
    /*--------------  End: code for register customer using excel/csv file ----------*/
    /*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
    //=================================================================================// 
    

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");   /*----------*/
    //==============================================================// 
         

	// IVR Accounts
    $acc_activate="0";
    $deskphone="";
    $authcode = "";
    $ivr_acc_type = "";
    $qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysql_query($qry_exist);
    while($info = mysql_fetch_assoc( $dataExist )){
      $acc_activate = $info['acc_activate'];
      $deskphone = $info['deskphone'];
      $authcode = $info['authcode'];
      $ivr_acc_type = $info['acc_type'];
    }
		 
 ?>

<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content -->
         <section class="content-header col-md-12">      
          
        </section>

      

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="letter_status_master.php?p=1" name="seach-box" id="search-box">

                    <input type="hidden" name="p" value="1">
             
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics select2">
                    <option value="">Select Customer Name</option><?php echo $cuss ?>
                  </select>
                </div> 
              </div>
			  
			  
			   <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
			  
			  
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage1" id="stage1" class="form-control select2" >
                    <option value="">Select Stage 1</option><?php echo $stage1; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage2" id="stage2" class="form-control select2" >
                    <option value="">Select Stage 2</option><?php echo $stage2; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage3" id="stage3" class="form-control select2" >
                    <option value="">Select Stage 3</option><?php echo $stage3; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage4" id="stage4" class="form-control select2" >
                    <option value="">Select Stage 4</option><?php echo $stage4; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage5" id="stage5" class="form-control select2" >
                    <option value="">Select Stage 5</option><?php echo $stage5; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage6" id="stage6" class="form-control select2" >
                    <option value="">Select Stage 6</option><?php echo $stage6; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage7" id="stage7" class="form-control select2" >
                    <option value="">Select Stage 7</option><?php echo $stage7; ?>
                  </select>
                </div>
              </div>
			   <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="assign_to" id="stage7" class="form-control select2" >
                    <option value="">Select assign</option><?php echo $assign; ?>
                  </select>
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
            
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">

                </div>
              </div>
                </form>



              
          </section>
		  
		  

          <div class="row">
            <div class="col-md-1">

             <form action="download_cus.php" method="get">
          <button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
        </form>
          </div>

           <div class="col-md-1">

             <form action="download_cus_all.php" method="get">
          <button type="submit" class="dow-btn" title="All Data With Script" value="Export Customer Details"><i class="fa fa-download"></i></button>
        </form>
          </div>
         </div>
          </div> 
               
          
          
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Stage Status Master
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" >
                       <form action="generate_letter.php" method="POST">
                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <!-- <th>Orignal</th> -->
                            <th>Ticket ID</th>
                            <th>Customer Name</th>
							 <th>RTA Name</th>
                            <th>Broker Name</th>
                           
                            <th>Script Name</th>
                            <th>No Of Shares</th>
                            <th style ="min-width: 215px;">Regulatory Expenses</th>
                            <th>Stage 1</th>
                            <th style="    width: 130px;" >Stage 2</th>
                            <th style="    width: 130px;">Stage 3</th>
                            <th style="    width: 130px;">Stage 4</th>
                            <th>SRN Number</th>
                            <th>SRN Date</th>
                            <th style="width: 130px;">Stage 5</th>
                            <th style="width: 130px;">Stage 6</th>
                            <th style="width: 130px;">Stage 7</th>
							 <th>Date Opened</th>
                             <th>Mobile No</th>
                            <th>Email ID</th>
                             <th>SPOC Mobile No</th>
                            <th>SPOC Email ID</th>
                            <th>G suite link</th>
                          
                            
                          </tr>
                        </thead>
                        <tbody class="bg-same">
            
            <?php


				$aaa = " INNER JOIN support_tktdetails ON support_tktdetails.tkt_id = stage_master_status.cust_id and support_tktdetails.cust_id = stage_master_status.cust_email WHERE stage_master_status.company_id = '".$_SESSION['company_id']."' AND stage_master_status.cust_email != ''";

				if (!empty($_GET['tkt_id'])) {
					$aaa .= " AND (support_tktdetails.sub_ticket LIKE '". $_GET['tkt_id']."%' OR support_tktdetails.tkt_id LIKE '". $_GET['tkt_id']."%') ";
				}

				if (!empty($_GET['userid'])) {
					$aaa .= " AND stage_master_status.cust_email = '".$_GET['userid']."'";
				}
				
				
				
				if (!empty($_GET['service'])) {
					$aaa .= " AND support_tktdetails.service = '".$_GET['service']."'";
				}
				
                if (!empty($_GET['stage1'])) {
                  # code...
                  $aaa .= "and stage_master_status.stage1='".$_GET['stage1']."' ";
                  
                }
                if (!empty($_GET['stage2'])) {
                  # code...
                  $aaa .= "and stage_master_status.stage2='".$_GET['stage2']."' ";
                  
                }

                if (!empty($_GET['stage3'])) {
                  # code...
                  $aaa .= "and stage_master_status.stage3='".$_GET['stage3']."' ";
                  
                }
                if (!empty($_GET['stage4'])) {
                  # code...
                  $aaa .= "and stage_master_status.stage4='".$_GET['stage4']."' ";
                  
                }
                if (!empty($_GET['stage5'])) {
                  # code...
                  $aaa .= "and stage_master_status.stage5='".$_GET['stage5']."' ";
                  
                }
                if (!empty($_GET['stage6'])) {
                  # code...
                  $aaa .= "and stage_master_status.stage6='".$_GET['stage6']."' ";
                  
                }
				 if (!empty($_GET['stage7'])) {
                  # code...
                  $aaa .= "and stage_master_status.stage7='".$_GET['stage7']."' ";
                  
                }
				if (!empty($_GET['assign_to'])) {
    
					$assign_to = $_GET['assign_to'];
					$aaa .= " AND support_tktdetails.assign_to = '$assign_to'";
				}

				if(!empty($_GET['r_page'])){
					$r_page = $_GET['r_page'];
				} else {
					$r_page = "15";
				}
				$aaa .= ' group by stage_master_status.cust_id ';
				$qrytrans="SELECT stage_master_status.*, support_tktdetails.sub_ticket AS support_sub_ticket FROM stage_master_status $aaa";
				 
				 $result1=  mysqli_query($conn, $qrytrans);          
				$a = mysqli_num_rows($result1);
				$max= ceil($a/$r_page);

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
					 
					 $qrytrans="SELECT stage_master_status.*, support_tktdetails.sub_ticket AS support_sub_ticket, support_tktdetails.script_id FROM stage_master_status $aaa order by id DESC limit $s,$r_page";
					 
					$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                 
              $i=1; /// intializing for row generation
              $o=0;
              $c = 1;

            
                  while ($rowtrans = mysql_fetch_array($rstrans))
              {
				  
				  
				$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id = '" . $rowtrans['script_id'] . "' and company_id = '".$_SESSION['company_id']."'";
				$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

				// Reset the milestones array for each agreement_id
				$reg_exp = [];
				$total_regexp = 0;
				while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
					$total_regexp += $reg_expenses['expense_amount'];
					$reg_exp[] = [
						'document_type1' => $reg_expenses['document_type'],
						'prepared_by1' => $reg_expenses['prepared_by'],
						'expense_amount' => $reg_expenses['expense_amount']
					];
				}
				  
				  
                
                       $cus="where tkt_id='".$rowtrans['cust_id']."'  AND company_id = '".$_SESSION['company_id']."'";

                    $qry_name = "select * from support_tktdetails $cus ";

                      $rs_name = mysqli_query($conn, $qry_name);
              $row_name = mysqli_fetch_array($rs_name);

      if ($row_name['sub_ticket']) {

    if ($row_name['sub_ticket'] == ' A') {

          $tkt_id = $row_name['tkt_id'].$row_name['sub_ticket'];
          // $tkt_id = $row_name['tkt_id'];
    }else{

     $tkt_id = $row_name['sub_ticket'];
     // $tkt_id = $row_name['tkt_id'];
    }
  }else{
     $tkt_id = $row_name['tkt_id'];
  }

               
                     $cus1="where email='".$row_name['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";

               

                  $qry_name1 = "select * from customer $cus1 ";

                  // print_r($qry_name1);
                  // die;
  // echo $qry_name;die();
  $rs_name1 = mysqli_query($conn, $qry_name1);
  $row_name1 = mysqli_fetch_array($rs_name1);


  $customer_name = $row_name1['name'];
  $email = $row_name1['email'];
  $contact = $row_name1['contact'];
   $date = date('d-m-Y h:i:sa',strtotime($row_name['date']));
 

                 
                $name = $rowtrans['name'];
                $cus_sno = base64_encode($rowtrans['sno']);
                //echo $name;
                $j = (($_REQUEST['p'] - 1) * 15) + $i;
                echo '<tr id="row'.$j.'">';
                 echo '<td>'.$i.'</td>';
                // echo '<td>'.$rowtrans['cust_id'].'</td>';
                 
                  echo '<td><input style="width:80px;" type="text" readonly="readonly" name="ticket_id'.$c.'" id="ticket_id'.$c.'" value ="'.$tkt_id.'"></td>';
              
               echo '<td><a href="stage_status_log.php?id='.$row_name['tkt_id'].'" >'.$customer_name.'<span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
			   
                 $qrytrans = "select * from script_master where script_name = '".$row_name['name_of_script']."' ";

              $rstrans11 = mysql_query($qrytrans, $db) or die (mysql_error($db));
              $rowtrans11 = mysql_fetch_array($rstrans11);
							 	   echo '<td><input class="wd100" type="text" value ="'.$rowtrans11['rta_name'].'"></td>';
                echo '<td><input readonly="readonly"  class="wd100" type="text"  onkeyup="name_of_scriptt('.$rowtrans['cust_id'].','.$c.',1)"  name="broker_name'.$c.'" id="broker_name'.$c.'" value ="'.$row_name['broker_name'].'"></td>';

                
                echo '<td><input readonly="readonly"  class="wd100" type="text"  onkeyup="name_of_scriptt('.$rowtrans['cust_id'].','.$c.',1)"  name="name_of_script'.$c.'" id="name_of_script'.$c.'" value ="'.$row_name['name_of_script'].'"></td>';
                
                echo '<td><input class="wd100" readonly="readonly"  type="text"  name="no_of_shares'.$c.'" onkeyup="name_of_scriptt('.$rowtrans['cust_id'].','.$c.',1)"  id="no_of_shares'.$c.'" value ="'.$row_name['no_of_shares'].'"></td>';
				
				?>

				<td>
					<ul>
						<?php foreach ($reg_exp as $reg_exps): ?> 
							<li><?= htmlspecialchars($reg_exps['document_type1']) ?> | <?= htmlspecialchars($reg_exps['prepared_by1']) ?></li>
						<?php endforeach; ?> 
					</ul>
				</td>
			<?php
                // echo '<td><input class="wd100" type="text" readonly="readonly"  name="email'.$c.'" id="email'.$c.'" value ="'.$rowtrans['number_of_shares'].'"></td>';

     $sql_ticket = "select * from stage_master_status where cust_id = '".$rowtrans['cust_id']."'";

    $data = mysqli_query($conn, $sql_ticket);
    $row_stage_get = mysqli_fetch_array($data);

    $get_status = $row_stage_get['stage2'];
    $get_status3 = $row_stage_get['stage3'];
    $get_status4 = $row_stage_get['stage4'];
    $get_status5 = $row_stage_get['stage5'];
    $get_status6 = $row_stage_get['stage6'];
    $get_status7 = $row_stage_get['stage7'];
    $get_status1 = $row_stage_get['stage1'];   
    $srn_number = $row_stage_get['srn_number'];
    $srn_date = $row_stage_get['srn_date'];



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '1'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    $s = "stage1";
    echo '<td><Select disabled readonly  onchange="chan('.$rowtrans['cust_id'].','.$c.',1)" style="width:150px;" class="form-control" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'1" >';
  foreach($df as $re){
    if ($re == $get_status1) {
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>

<script>

  
function name_of_scriptt(ticket_id,c){

    var name_of_script = document.getElementById("name_of_script"+c).value;
    var no_of_shares = document.getElementById("no_of_shares"+c).value;
    var broker_name = document.getElementById("broker_name"+c).value;


$.ajax({
        type: "POST",
       url: "update_script_name.php",
       dataType: "json",
      encode: true,
    data: {
        'name_of_script' : name_of_script,
        'no_of_shares' : no_of_shares,
        'ticket_id' : ticket_id,
        'broker_name' : broker_name,
    },
    dataType: 'json',
   });



};



</script>



<?php


    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '2'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    echo '<td><Select disabled readonly style="width:150px;" class="form-control" onchange="chan('.$rowtrans['cust_id'].','.$c.',2)" class="form-group" type="text" readonly="readonly"    name="stage_s'.$c.'" id="stage_s'.$c.'2" >';
  foreach($df as $re){
    if ($re == $get_status) {
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>

    
<?php


$qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '3'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    echo '<td><Select disabled readonly style="width:150px;" class="form-control" readonly="readonly"  onchange="chan('.$rowtrans['cust_id'].','.$c.',3)" class="form-group" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'3" >';
  foreach($df as $re){
    if ($re == $get_status3) {
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>
<?php

$qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '4'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    echo '<td><Select disabled readonly style="width:150px;" class="form-control" readonly="readonly"  onchange="chan('.$rowtrans['cust_id'].','.$c.',4)" class="form-group" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'4" >';
  foreach($df as $re){
    if ($re == $get_status4) {    
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>

<script>
function input_data(ticket_id,c) {
    var input = document.getElementById("inp_list_generatedPassword"+c).value;
    var srn_date = document.getElementById("srn_date"+c).value;
    var drive_link = document.getElementById("drive_link"+c).value;
    

// var input = $("#inp_list_generatedPassword").val();
console.log(input);
if (srn_date == "") {
  srn_date = "";
}else{
  srn_date = srn_date;
}
// $('#output').val(input);
$.ajax({
        type: "POST",
       url: "update_stage_input_filed.php",
       dataType: "json",
      encode: true,
    data: {
        'keyValue' : input,
        'srn_date' : srn_date,
        'ticket_id' : ticket_id,
        'drive_link' : drive_link
    },
    dataType: 'json',
   });
};
</script>


<?php




 echo '<td><input onkeyup="input_data('.$rowtrans['cust_id'].','.$c.')"  class="wd100" type="text"  name="mobile'.$c.'" id="inp_list_generatedPassword'.$c.'" value ="'.$srn_number.'"></td>';


  echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$rowtrans['cust_id'].','.$c.')"  name="srn_date'.$c.'" id="srn_date'.$c.'" value ="'.$srn_date.'"></td>';

$qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '5'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    echo '<td><Select disabled readonly style="width:150px;" class="form-control" readonly="readonly"  onchange="chan('.$rowtrans['cust_id'].','.$c.',5)" class="form-group" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'5" >';
  foreach($df as $re){
    if ($re == $get_status5) {
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>

<?php


$qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '6'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    echo '<td><Select disabled readonly style="width:150px;" class="form-control" readonly="readonly"  onchange="chan('.$rowtrans['cust_id'].','.$c.',6)" class="form-group" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'6" >';
  foreach($df as $re){
    if ($re == $get_status6) {
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>




<?php


$qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '7'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    echo '<td><Select disabled readonly style="width:150px;" class="form-control" readonly="readonly"  onchange="chan('.$rowtrans['cust_id'].','.$c.',7)" class="form-group" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'7" >';
  foreach($df as $re){
    if ($re == $get_status7) {
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>
<?php


$qrytratt = "select spoc_email,spoc_contact from customer where company='".$_SESSION['company']."' and email = '$email' and contact = '$contact'";
      $rstrtt = mysqli_query($conn, $qrytratt) or die (mysqli_error($conn));

      $rsttt = mysqli_fetch_assoc($rstrtt);
	  
				echo '<td><input class="wd130" type="text" readonly="readonly" name="userid'.$c.'" id="userid'.$c.'" value ="'.$date.'"></td>';
				//echo '<td title="'.$contact.'" ><input class="wd100" type="text" readonly="readonly" name="userid'.$c.'" id="userid'.$c.'" value ="'.maskPhone($contact).'" ></td>';
				
				?>
				<td>
				 <?php
				 $contact_phone = $contact;
				  $assign_to_caller = $row_name['assign_to'];
				  // $assign_to_caller = $_SESSION['user_id'];
				 
				 
				// === Assignee No ====
					$caller_no="";
					$qrytrans_11 = "select mobile from user where userid='".$assign_to_caller."' AND company_id = '".$_SESSION['company_id']."' limit 1";
					$rstrans_11 = mysql_query($qrytrans_11, $db) or die(mysql_error($db));
					while ($user_data1 = mysql_fetch_array($rstrans_11)) {
						$caller_no = substr($user_data1['mobile'], -10);
					}
				// === Assignee No. #END ===
				 
				 
                      // TATA IVR-->
                      if(!empty($caller_no)){ ?>
                        <a onclick="return confirm('Are you sure you want to place a call?');" href="tata_ivr_outgoing.php?agent_no=<?=$caller_no?>&destination_number=<?= formatInternationalNumber($contact_phone);?>" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to call <?= $contact_phone?>"><i class="fa fa-volume-control-phone"></i> <?=maskPhone($contact_phone);?></a>
                      <?php } else {
                        echo '<a class="text-primary" data-toggle="tooltip" data-placement="top" title="'.$contact_phone.'" href="#"><i class="fa fa-volume-control-phone"></i>'.maskPhone($contact_phone).'</a>';
                      }
                    
                  
                  ?>
				</td>
				
				<?php
                echo '<td title="'.$email.'" ><input class="wd150" type="text" readonly="readonly"  name="email_id'.$c.'" id="email_id'.$c.'" value ="'.maskEmail($email).'" ></td>';
				
				$spoc_contact = $rsttt['spoc_contact'];
				echo "<td>";
                      // TATA IVR-->
                      if(!empty($caller_no)){ ?>
                        <a onclick="return confirm('Are you sure you want to place a call?');" href="tata_ivr_outgoing.php?agent_no=<?=$caller_no?>&destination_number=<?= formatInternationalNumber($spoc_contact);?>" data-toggle="tooltip" data-placement="top" title="Click to call <?= $spoc_contact?>"><i class="fa fa-volume-control-phone"></i> <?=maskPhone($spoc_contact);?></a>
                      <?php } else {
                        echo '<a class="text-primary" data-toggle="tooltip" data-placement="top" title="'.$spoc_contact.'" href="#"><i class="fa fa-volume-control-phone"></i>'.maskPhone($spoc_contact).'</a>';
                      }
                    
                  
				 
				 echo "</td>";
				
				// echo '<td><input class="wd100" type="text" readonly="readonly"  value ="'.$rsttt['spoc_contact'].'"></td>';


                echo '<td><input class="wd150" type="text" readonly="readonly"  value ="'.$rsttt['spoc_email'].'"></td>';
				
                    echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')" class="wd100" type="text" name="drive_link'.$c.'" id="drive_link'.$c.'" value ="'.$row_name['drive_link'].'"></td>';
 ?>

















<script>
  
function chan(ticket_id,d,stage){
	// console.log("opkk");
	var conceptName = document.getElementById("stage_s"+d+stage).value;
	// console.log("okkk")
	
	// Confirmation message
	var confirmMsg = "You are updating Stage " + stage + " to " + conceptName + ". Continue?";

	if (!confirm(confirmMsg)) {
		// User clicked Cancel → stop here
		return;
	}
	
    $.ajax({
      type: "POST",
      url: "update_stage_status.php",
      data: {"data":conceptName,"ticket_id":ticket_id,"stage":stage},
      dataType: "json",
      encode: true,
      success: function (result) {
        console.log("success", result);
      },
      error: function (result, status, err) {
        console.log("error", result.responseText);
        console.log("error", status.responseText);
        console.log("error", err.Message);
      }
    });



        if(stage == 6 && conceptName == "APPROVED"){
      console.log("saurav")
       $.ajax({
      type: "POST",
      url: "email_triger_stage6_approved_weekly.php",
      data: {"data":conceptName,"ticket_id":ticket_id,"stage":stage},
      dataType: "json",
      encode: true,
      success: function (result) {
        console.log("success", result);
      },
      error: function (result, status, err) {
        console.log("error", result.responseText);
        console.log("error", status.responseText);
        console.log("error", err.Message);
      }
    });
    }



  if(stage == 7 && conceptName == "LOC RECEIVED"){
      $.ajax({
      type: "POST",
      url: "email_triger_stage7_loc.php",
      data: {"data":conceptName,"ticket_id":ticket_id,"stage":stage},
      dataType: "json",
      encode: true,
      success: function (result) {
        console.log("success", result);
      },
      error: function (result, status, err) {
        console.log("error", result.responseText);
        console.log("error", status.responseText);
        console.log("error", err.Message);
      }
    });
    }

    
}

</script>


<?php






           
                echo '</tr>';
                $i++;
                $c++;
              }

            ?>

                        </tbody>
                      </table>
                      <input type="submit" class="btn btn-primary" name="" value="Generate">
              </form>
                    </div>
                     <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            } echo "Showing $start to $end of $a entries"; ?>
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
              </div>
            </div>
          </div>
        </section>
      </div>
       <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
<!----------------------- End : Your page Content ----------------------->
<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>
    <?php include_once("footer.php");
  }

 ?>
	<?php
		$group_name = 'Service Team';
	?>
	<script type="text/javascript">
		function click_to_call(caller_no, calling_no){
			$.ajax({
			url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a="+caller_no+"&calling_party_b="+calling_no+"&deskphone=<?=$deskphone;?>&authcode=<?=$authcode;?>&call_from_did=1&group_name=<?=$group_name;?>",
			type: "GET",
			success: function (response) {
				alert(response);
			},
		  });
		}
	</script>