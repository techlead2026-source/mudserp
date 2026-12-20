<?php 
include_once('chklogin.php');
if ($val==1)
    {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);        
  


		$qrytra = "SELECT email, name FROM customer WHERE company='" . $_SESSION['company'] . "' AND email != '' ORDER BY name";
		$rstr = mysqli_query($conn, $qrytra) or die(mysqli_error($conn));

		$cuss = '';
		while($rst = mysqli_fetch_assoc($rstr)) {
			$cuss .= '<option value="' . htmlspecialchars($rst['email']) . '">' . htmlspecialchars($rst['name']) . '</option>';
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
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
               
 ?>
 
 
 		<style>

.report-table-wrapper{
    width:100%;
    overflow-x:auto;
    max-height:1000px;
    overflow-y:auto;
}

.report-table{
    border-collapse: separate;
    border-spacing:0;
    min-width:max-content;
}

.report-table th,
.report-table td{
    white-space: nowrap;
    padding:10px;
    border:1px solid #ddd;
    background:#fff;
}

/* HEADER FIX */

.report-table thead th{
    position: sticky;
    top: 0;
    z-index: 5;
    background:#f5f5f5;
}

/* S.NO FIX */

.report-table th:nth-child(1),
.report-table td:nth-child(1){
    position: sticky;
    left: 0;
    z-index: 6;
    background: #f5f5f5;
    width:70px;
    min-width:70px;
    max-width:70px;
}

.report-table th:nth-child(2),
.report-table td:nth-child(2){
    position: sticky;
    left:70px;
    z-index: 6;
    background:#fff;
    width:150px;
    min-width:150px;
    max-width:150px;
}

.report-table th:nth-child(3),
.report-table td:nth-child(3){
    position: sticky;
    left:220px; /* 70 + 200 */
    z-index: 6;
    background:#fff;
    width:180px;
    min-width:180px;
}

.report-table th:nth-child(4),
.report-table td:nth-child(4){
    position: sticky;
    left:400px;   /* 70 + 150 + 180 */
    z-index:6;
    background:#fff;
    width:180px;
    min-width:180px;
    max-width:180px;
}



/* TOP LEFT CORNER */

.report-table thead th:nth-child(1),
.report-table thead th:nth-child(2),
.report-table thead th:nth-child(3),
.report-table thead th:nth-child(4){
    z-index: 10;
}

</style>

<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content -->
         <section class="content-header col-md-12">
          
          
        </section>

   

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="letter_stage2_master.php?p=1" name="seach-box" id="search-box">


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
                  <select name="stage1" id="stage1" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Stage 1</option><?php echo $stage1; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage2" id="stage2" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Stage 2</option><?php echo $stage2; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage3" id="stage3" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Stage 3</option><?php echo $stage3; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage4" id="stage4" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Stage 4</option><?php echo $stage4; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage5" id="stage5" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Stage 5</option><?php echo $stage5; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage6" id="stage6" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Stage 6</option><?php echo $stage6; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage7" id="stage7" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Stage 7</option><?php echo $stage7; ?>
                  </select>
                </div>
              </div>
			   
			    <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="log_start_date" id="s_date" class="form-control" placeholder="Logs Start Date">
                </div>
              </div>
			  
			   <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="log_end_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Logs End Date">
                </div>
              </div>
			 
            
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
       

                </div>
              </div>
			</form>



              
          </section>
		  
		
          <form action="download_letter_stage2_master.php" method="get">
          <button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
        </form>
        </div>

          
               
          
          
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Stage 2 Master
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
                      <div class="table-scrollable" >
								<div class="table-responsive custom-freeze-table">
                                       <div class="report-table-wrapper">
							<table class="report-table table-hover table-bordered table">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Ticket ID</th>
                            <th>Customer Name</th>
                           
                            <th>Script Name</th>
                            <th>No Of Shares</th>
                            <th>Claimant Name</th>
                            <!-- <th>Stage 3</th> -->
                            <th>RTA Name</th>
                            <th>RTA Email</th>
                            <th>RTA State</th>
                            <th>Folio Number</th>
                            <th>Stage 1</th>
                            <th style="    width: 130px;" >Stage 2</th>
                            <th style="    width: 130px;">Billing Address</th>
                            <th style="    width: 130px;">Corresponding Address</th>
                            <th style="    width: 130px;">Address as per Aadhaar</th>
                            <th style="    width: 130px;">No of Shares as per RTA</th>
                            <th style="    width: 130px;">RTA Customer Pending Document</th>
                            <th style="    width: 130px;">RTA Docs Received</th>
                            <th style="    width: 130px;">Documents Received</th>
                            <th style="    width: 130px;">Documents Pending Old</th>
                            <th style="    width: 130px;">Documents Pending</th>
                            <th style="    width: 130px;">Date of Receiving</th>
                            <th style="    width: 130px;">Documents Enclosed in Courier</th>
                            <th style="    width: 130px;">Case Summary</th>
                            <th>Case Type</th>
                            <th>Courier Inward</th>
                            <th>Courier Agency</th>
                            <th>Handed_Over_Stage2 Over </th>
                            <th>Date of Dispatch </th>
							<th>Date of Dispatch NEW </th>
                            <th>Courier Outward RTA</th>
                            <th>POD</th>
                            <th>Status of POD</th>
                            <th>Date of Delivered</th>
                            <th>Date of Delivered NEW</th>
							
                             <th>Mobile No</th>
                            <th>Email ID</th>
							
                            <th>G suite link</th>
                          <th>Broker Name</th>
                          
                            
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
				
					if(!empty($_GET['log_start_date']) && $_GET['log_start_date']){
								$logs_start_date  = date('Y-m-d',strtotime($_GET['log_start_date']));
								$logs_end_date  = date('Y-m-d',strtotime($_GET['log_end_date']));
								
								//echo "startdate".$logs_start_date;
								//echo "enddate".$logs_end_date;
								$tickets_ids_array = array();
								 $qry_logs_ids = "
						SELECT DISTINCT ticket_id
						FROM stage_status_log
						WHERE DATE(cruent_updated) BETWEEN '".$logs_start_date."' AND '".$logs_end_date."'
						AND stage_number = '2'
						";
								$rs_logs_ids = mysqli_query($conn,$qry_logs_ids);
								while($row_logs = mysqli_fetch_assoc($rs_logs_ids)){
									$tickets_ids_array[] = $row_logs['ticket_id'];
								}
								// echo '<pre>';
						// print_r($tickets_ids_array);
						// echo '</pre>';
						
						
							}
							
							$ticketCondition = '';

					if(!empty($tickets_ids_array)){
						$ticketCondition = " AND stage_master_status.cust_id IN ('" . implode("','", $tickets_ids_array) . "')";
					}	



                

                 if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
		$aaa .= $ticketCondition . " group by stage_master_status.cust_id ";
        // print_r($aaa);
              $qrytrans="SELECT stage_master_status.*, support_tktdetails.sub_ticket AS support_sub_ticket FROM stage_master_status $aaa";
              // print_r($qrytrans);
              // die;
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
                                                          // $qrytrans = "select * from support_tktdetails ".$agg."' order by tkt_id ASC limit $s,15";   
								$qrytrans="SELECT stage_master_status.*, support_tktdetails.sub_ticket AS support_sub_ticket FROM stage_master_status $aaa order by id DESC limit $s,$r_page";
?>


<script>

  $(document).ready(function(){
    var p = 0;
    for(p=1; p<16; p++){

      console.log(p)
      dat(p)
      }
  })


  function dat(p){
    var script = $("#name_of_script"+p).val();
      $.ajax({
            type: "POST",
           url: "script_get.php",
           dataType: "json",
          encode: true,
        data: {
            'id' : script,
           
        },
        success: function (result) {
        console.log(p,"success", result);
            $("#RTA_Name_Stage2"+p).val(result.rta_name);
            $("#RTA_Email_Stage2"+p).val(result.rta_email);

      },
       })

  }

</script>

<?php

                  $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                 
              $i=1; /// intializing for row generation
              $o=0;
              $c = 1;

            
                  while ($rowtrans = mysql_fetch_array($rstrans))
              {

              	$cus="where tkt_id='".$rowtrans['cust_id']."'  AND company_id = '".$_SESSION['company_id']."'";

                    $qry_name = "select * from support_tktdetails $cus ";

                      $rs_name = mysqli_query($conn, $qry_name);
              $row_name = mysqli_fetch_array($rs_name);
			  $ticket_ids = $row_name['tkt_id'];
			  
			  $qry_fetch_Add = "select adress_1st from letter_stage2 where ticket_id = '".$ticket_ids."' order by sno desc limit 1";
			  $row_add = mysqli_query($conn,$qry_fetch_Add);
			 $rowre_add =  mysqli_fetch_assoc($row_add);
			 $address_as_per_adhar = $rowre_add['adress_1st'];
 

                 if ($row_name['sub_ticket']) {
    # code...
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
  $billing_address = $row_name1['address'];


								$name = $rowtrans['name'];
                $cus_sno = base64_encode($rowtrans['sno']);
								//echo $name;
								$j = (($_REQUEST['p'] - 1) * 15) + $i;
								echo '<tr id="row'.$j.'">';
                  echo '<td>'.$i.'</td>';
                  echo '<td><input style="width:80px;" type="text" readonly="readonly" name="ticket_id'.$c.'" id="ticket_id'.$c.'" value ="'.$rowtrans['id'].'"></td>';
							
								echo '<td><a href="stage_status_log2.php?id='.$row_name['tkt_id'].'" >'.$customer_name.'</a><span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
								
								echo '<td><input class="wd100" type="text" readonly="readonly" name="name_of_script'.$c.'" id="name_of_script'.$c.'" value ="'.$row_name['name_of_script'].'"></td>';
                
                echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$c.'" id="mobile'.$c.'" value ="'.$row_name['no_of_shares'].'"></td>';

                echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="Claimant_name'.$c.'" id="Claimant_name'.$c.'" value ="'.$rowtrans['Claimant_name'].'"></td>'; 


               


								// echo '<td><input class="wd100" type="text" readonly="readonly"  name="email'.$c.'" id="email'.$c.'" value ="'.$rowtrans['number_of_shares'].'"></td>';

               
                  
     $sql_ticket = "select * from stage_master_status where cust_id = '".$row_name['tkt_id']."' ";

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
    $Case_Type_Stage2 = $row_stage_get['Case_Type_Stage2'];
    $document_recved = $row_stage_get['document_recved'];
    $case_summary = $row_stage_get['case_summary'];
    $Remarks = $row_stage_get['Remarks'];
    $Pending = $row_stage_get['Pending'];
    $Courier_Inward_Stage2 = $row_stage_get['Courier_Inward_Stage2'];
    $Courier_Agency_Stage2 = $row_stage_get['Courier_Agency_Stage2'];
    $Handed_Over_Stage2 = $row_stage_get['Handed_Over_Stage2'];
    $Date_of_Dispatch_Stage2 = $row_stage_get['Date_of_Dispatch_Stage2'];
	 $Date_of_Dispatch_Stage2_new = $row_stage_get['Date_of_Dispatch_Stage2_new'];
    $Courier_Outward_to_RTA_Stage2 = $row_stage_get['Courier_Outward_to_RTA_Stage2'];
    $POD_Stage2 = $row_stage_get['POD_Stage2'];
    $Status_of_POD_Stage2 = $row_stage_get['Status_of_POD_Stage2'];
    $Date_of_delivered_Stage2 = $row_stage_get['Date_of_delivered_Stage2'];
    $Folio_Number_Stage2 = $row_stage_get['Folio_Number_Stage2'];
    $RTA_Name_Stage2 = $row_stage_get['RTA_Name_Stage2'];
    $RTA_State_stage2 = $row_stage_get['RTA_State_stage2'];
    $RTA_Name_Stage2 = $row_stage_get['RTA_Name_Stage2'];
    $RTA_Email_Stage2 = $row_stage_get['RTA_Email_Stage2'];
    $Documents_Enclosed_in_Courier_Stage2 = $row_stage_get['Documents_Enclosed_in_Courier_Stage2'];
    $stage_2_pending = $row_stage_get['stage_2_pending'];
    $Date_of_Receiving_Stage2 = $row_stage_get['Date_of_Receiving_Stage2'];
    $Documents_Received_Stage2 = $row_stage_get['Documents_Received_Stage2'];
    $rta_customer_pending_document = $row_stage_get['rta_customer_pending_document'];
    $rta_docs_received = $row_stage_get['rta_docs_received_stage2'];
    $corresponding_address = $row_stage_get['corresponding_address'];
    $no_of_shares_as_per_rta = $row_stage_get['no_of_shares_as_per_rta'];
    $Date_of_delivered_Stage_new2 = date('d-m-y',$row_stage_get['Date_of_delivered_Stage_new2']);
    $Date_of_delivered_Stage_new2 = $row_stage_get['Date_of_delivered_Stage_new2'];




                    echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="RTA_Name_Stage2'.$c.'" id="RTA_Name_Stage2'.$c.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }"  value ="'.$RTA_Name_Stage2.'"></td>'; 
                    echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="RTA_Email_Stage2'.$c.'" id="RTA_Email_Stage2'.$c.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }"  value ="'.$RTA_Email_Stage2.'"></td>'; 
                    echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="RTA_State_stage2'.$c.'" id="RTA_State_stage2'.$c.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }"  value ="'.$RTA_State_stage2.'"></td>'; 
                    echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }"   name="Folio_Number_Stage2'.$c.'" id="Folio_Number_Stage2'.$c.'" value ="'.$Folio_Number_Stage2.'"></td>';

    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '1'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    $s = "stage1";
	
	 $disabled_options = array(
    'CUSTOMER PENDING',
    'RNR',
    'CP (7 Days)',
    'CP (15 Days)',
    'CP (30 Days)',
    'CP (60 Days)'
);


    echo '<td><Select  onchange="chan('.$rowtrans['cust_id'].','.$c.',1)" style="width:150px;" class="form-control" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'1" >';
foreach($df as $re){

    $disabled = '';

    if(
        empty($stage_2_pending) &&
        in_array($re, $disabled_options)
    ){
        $disabled = 'disabled';
    }

    $selected = ($re == $get_status1) ? 'selected' : '';

  echo '<option value="'.$re.'" '.$selected.' '.$disabled.'>'.$re.'</option>';
}

  ?></select>

</td>





<?php


    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '2'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
	
	 $disabled_options_stage2 = array(
    'CUSTOMER PENDING',
    'RNR',
    'CP (7 Days)',
    'CP (15 Days)',
    'CP (30 Days)',
    'CP (60 Days)'
);


    echo '<td><Select onchange="chan('.$rowtrans['cust_id'].','.$c.',2)" style="width:150px;" class="form-control" class="form-group" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'2" >';
foreach($df as $re){

    $disabled = '';

    if(
        empty($stage_2_pending) &&
        in_array($re, $disabled_options_stage2)
    ){
        $disabled = 'disabled';
    }

    $selected = ($re == $get_status) ? 'selected' : '';

  echo '<option value="'.$re.'" '.$selected.' '.$disabled.'>'.$re.'</option>';
}

  ?></select>

</td>





    
 <td><?php echo $billing_address?></td>

 <?php

echo '<td>
<input
    type="text"
    class="wd100"
    name="corresponding_address'.$c.'"
    id="corresponding_address'.$c.'"
    value="'.$corresponding_address.'"

    onfocus="this.setAttribute(\'data-old\', this.value)"
    onblur="input_data('.$row_name['tkt_id'].','.$c.',false); address_log('.$row_name['tkt_id'].','.$c.');"

    onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }"
>
</td>';

?>
 
 
<td><?php echo $address_as_per_adhar;?></td>
 
 <?php
 echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="no_of_shares_as_per_rta'.$c.'" id="no_of_shares_as_per_rta'.$c.'" value ="'.$no_of_shares_as_per_rta.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
 
 echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="rta_customer_pending_document'.$c.'" id="rta_customer_pending_document'.$c.'" value ="'.$rta_customer_pending_document.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
 echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="rta_docs_received'.$c.'" id="rta_docs_received'.$c.'" value ="'.$rta_docs_received.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';

 echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="Documents_Received_Stage2'.$c.'" id="Documents_Received_Stage2'.$c.'" value ="'.$Documents_Received_Stage2.'"></td>';
 
 
 //echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="stage_2_pending'.$c.'" id="stage_2_pending'.$c.'" value ="'.$stage_2_pending.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
 ?>
   <td><?php echo $row_stage_get['stage_2_pending_old']?></td>
 
 <?php
  echo '<td><Select data-ticket-id="'.$row_name['tkt_id'].'"
    data-c="'.$c.'" multiple="multiple" style="width:150px;" class="form-control example_single" type="text"   name="stage_2_pending'.$c.'" id="stage_2_pending'.$c.'">';
	  $selected_docs = explode(',', $stage_2_pending);
	  
	$qry_docs = mysql_query("SELECT document_name FROM stage2_document where company_id ='".$_SESSION['company_id']."' ORDER BY document_name ASC");

while($row_doc = mysql_fetch_assoc($qry_docs))
{
    $doc_name = trim($row_doc['document_name']);

    $selected = in_array($doc_name, $selected_docs) ? 'selected' : '';

    echo '<option value="'.htmlspecialchars($doc_name).'" '.$selected.'>'
            .htmlspecialchars($doc_name).
         '</option>';
}

echo '</select></td>';
?>





<script>

$('.example_single').multiselect({
    includeSelectAllOption: true,
    enableFiltering: true,
    enableCaseInsensitiveFiltering: true,
    filterPlaceholder: 'Search...',
    buttonWidth: '150px',
    maxHeight: 100,
    dropUp: false,
    numberDisplayed: 1,
    nonSelectedText: 'Select Documents',
    nSelectedText: ' Documents Selected',
    allSelectedText: 'All Selected',
   onDropdownHide: function() {

        var ticket_id = $(this.$select).data('ticket-id');
        var c = $(this.$select).data('c');

       input_data(ticket_id,c,true); //i added true for relaod 
    }
});


function input_data(ticket_id,c,reloadPage) {
    var input = "";
    var srn_date = "";
    var drive_link = document.getElementById("drive_link"+c).value;
    var Documents_Received_Stage2 = document.getElementById("Documents_Received_Stage2"+c).value;
    var rta_customer_pending_document = document.getElementById("rta_customer_pending_document"+c).value;
    var rta_docs_received = document.getElementById("rta_docs_received"+c).value;
    var no_of_shares_as_per_rta = document.getElementById("no_of_shares_as_per_rta"+c).value;
	var corresponding_address = document.getElementById("corresponding_address"+c).value;
    var Date_of_Receiving_Stage2 = document.getElementById("Date_of_Receiving_Stage2"+c).value;
    var Date_of_Dispatch_Stage2 = document.getElementById("Date_of_Dispatch_Stage2"+c).value;
	  var Date_of_Dispatch_Stage2_new = document.getElementById("Date_of_Dispatch_Stage2_new"+c).value;
    var Documents_Enclosed_in_Courier_Stage2 = document.getElementById("Documents_Enclosed_in_Courier_Stage2"+c).value;
    // var Remarks = document.getElementById("Remarks"+c).value;
    var Courier_Inward_Stage2 = document.getElementById("Courier_Inward_Stage2"+c).value;
    var case_summary = document.getElementById("case_summary"+c).value;
    var Courier_Agency_Stage2 = document.getElementById("Courier_Agency_Stage2"+c).value;
    var Handed_Over_Stage2 = document.getElementById("Handed_Over_Stage2"+c).value;
    var Courier_Outward_to_RTA_Stage2 = document.getElementById("Courier_Outward_to_RTA_Stage2"+c).value;
    var POD_Stage2 = document.getElementById("POD_Stage2"+c).value;
    var Status_of_POD_Stage2 = document.getElementById("Status_of_POD_Stage2"+c).value;
    var Date_of_delivered_Stage2 = document.getElementById("Date_of_delivered_Stage2"+c).value;
    var Date_of_delivered_Stage_new2 = document.getElementById("Date_of_delivered_Stage_new2"+c).value;
	
    var Case_Type_Stage2 = document.getElementById("Case_Type_Stage2"+c).value;
    var Folio_Number_Stage2 = document.getElementById("Folio_Number_Stage2"+c).value;
    var RTA_State_stage2 = document.getElementById("RTA_State_stage2"+c).value;
    var RTA_Name_Stage2 = document.getElementById("RTA_Name_Stage2"+c).value;
    var Claimant_name = document.getElementById("Claimant_name"+c).value;
    var RTA_Email_Stage2 = document.getElementById("RTA_Email_Stage2"+c).value;
   // var stage_2_pending = document.getElementById("stage_2_pending"+c).val;
	  var stage_2_pending = $('#stage_2_pending'+c).val();
	
	//alert(stage_2_pending);
 

// var input = $("#inp_list_generatedPassword").val();
console.log(input);
if (srn_date == "") {
  srn_date = "";
}else{
  srn_date = srn_date;
}
if(Date_of_delivered_Stage_new2==""){
	Date_of_delivered_Stage_new2="";
}
else{
	Date_of_delivered_Stage_new2=Date_of_delivered_Stage_new2;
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
        'rta_customer_pending_document' : rta_customer_pending_document,
        'rta_docs_received' : rta_docs_received,
        'corresponding_address' : corresponding_address,
        'no_of_shares_as_per_rta' : no_of_shares_as_per_rta,
        'Documents_Received_Stage2' : Documents_Received_Stage2,
        'case_summary' : case_summary,
        'Courier_Inward_Stage2' : Courier_Inward_Stage2,
        'Courier_Agency_Stage2' : Courier_Agency_Stage2,
        'Handed_Over_Stage2' : Handed_Over_Stage2,
        'Courier_Outward_to_RTA_Stage2' : Courier_Outward_to_RTA_Stage2,
        'POD_Stage2' : POD_Stage2,
        'Status_of_POD_Stage2' : Status_of_POD_Stage2,
        'Case_Type_Stage2' : Case_Type_Stage2,
        'Date_of_delivered_Stage2' : Date_of_delivered_Stage2,
        'Folio_Number_Stage2' : Folio_Number_Stage2,
        'RTA_State_stage2' : RTA_State_stage2,
        'RTA_Name_Stage2' : RTA_Name_Stage2,
        'RTA_Email_Stage2' : RTA_Email_Stage2,
        'Claimant_name' : Claimant_name,
        'Date_of_Receiving_Stage2' : Date_of_Receiving_Stage2,
        'Date_of_Dispatch_Stage2' : Date_of_Dispatch_Stage2,
		 'Date_of_Dispatch_Stage2_new' : Date_of_Dispatch_Stage2_new,
        'Documents_Enclosed_in_Courier_Stage2' : Documents_Enclosed_in_Courier_Stage2,
        'stage_2_pending' : stage_2_pending,
        'Date_of_delivered_Stage_new2' : Date_of_delivered_Stage_new2,
    },
    dataType: 'json',
	
		 success: function(response){

        if(reloadPage){
                location.reload();
            }
	 }
   });
};
</script>


<?php

 echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="Date_of_Receiving_Stage2'.$c.'" id="Date_of_Receiving_Stage2'.$c.'" value ="'.$Date_of_Receiving_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
  echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="Documents_Enclosed_in_Courier_Stage2'.$c.'" id="Documents_Enclosed_in_Courier_Stage2'.$c.'" value ="'.$Documents_Enclosed_in_Courier_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';

echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="case_summary'.$c.'" id="case_summary'.$c.'" value ="'.$case_summary.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Case_Type_Stage2'.$c.'" id="Case_Type_Stage2'.$c.'" value ="'.$Case_Type_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';


  echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Courier_Inward_Stage2'.$c.'" id="Courier_Inward_Stage2'.$c.'" value ="'.$Courier_Inward_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>'; 

  echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Courier_Agency_Stage2'.$c.'" id="Courier_Agency_Stage2'.$c.'" value ="'.$Courier_Agency_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
  
  echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Handed_Over_Stage2'.$c.'" id="Handed_Over_Stage2'.$c.'" value ="'.$Handed_Over_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
  echo '<td><input class="wd100" type="date"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Date_of_Dispatch_Stage2'.$c.'" id="Date_of_Dispatch_Stage2'.$c.'" value ="'.$Date_of_Dispatch_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
   echo '<td><input class="wd100" type="date"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Date_of_Dispatch_Stage2_new'.$c.'" id="Date_of_Dispatch_Stage2_new'.$c.'" value ="'.$Date_of_Dispatch_Stage2_new.'"></td>';
  
  echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Courier_Outward_to_RTA_Stage2'.$c.'" id="Courier_Outward_to_RTA_Stage2'.$c.'" value ="'.$Courier_Outward_to_RTA_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';


    echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="POD_Stage2'.$c.'" id="POD_Stage2'.$c.'" value ="'.$POD_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';


 // echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Status_of_POD_Stage2'.$c.'" id="Status_of_POD_Stage2'.$c.'" value ="'.$Status_of_POD_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
 ?>
<td>
<select class="form-control"
        onchange="input_data(<?php echo $row_name['tkt_id']; ?>,<?php echo $c; ?>)"
        name="Status_of_POD_Stage2<?php echo $c; ?>"
        id="Status_of_POD_Stage2<?php echo $c; ?>">
    <option value="">--status--</option>
    <option value="Dispatches" <?php if($Status_of_POD_Stage2 == 'Dispatches'){echo 'selected';}?>>Dispatches</option>
    <option value="Delivered" <?php if($Status_of_POD_Stage2 == 'Delivered'){echo 'selected';}?>>Delivered</option>
    <option value="Undelivered" <?php if($Status_of_POD_Stage2 == 'Undelivered'){echo 'selected';}?>>Undelivered</option>
</select>
</td>
 <?php 
  echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Date_of_delivered_Stage2'.$c.'" id="Date_of_delivered_Stage2'.$c.'" value ="'.$Date_of_delivered_Stage2.'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
  
 echo '<td><input class="wd100" type="date" onchange="input_data('.$row_name['tkt_id'].','.$c.'); chan('.$rowtrans['cust_id'].','.$c.', 2);" name="Date_of_delivered_Stage_new2'.$c.'" id="Date_of_delivered_Stage_new2'.$c.'" value ="'.$Date_of_delivered_Stage_new2.'"></td>';


echo '<td>
        <input class="wd100"
               type="text"
               readonly="readonly"
               title="'.$contact.'"
               value="'.maskPhone($contact).'">
      </td>';

echo '<td>
        <input class="wd150"
               type="text"
               readonly="readonly"
               title="'.$email.'"
               value="'.maskEmail($email).'">
      </td>';

                    echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)" class="wd100" type="text" name="drive_link'.$c.'" id="drive_link'.$c.'" value ="'.$rowtrans['drive_link'].'"  onkeydown="if(event.key === \'Enter\'){ event.preventDefault(); return false; }" ></td>';
                    echo '<td><input class="wd100" type="text"  onblur="name_of_scriptt('.$rowtrans['cust_id'].','.$c.',1)"  name="broker_name'.$c.'" id="broker_name'.$c.'" value ="'.$row_name['broker_name'].'"></td>';
 ?>

















<script>
  
function chan(ticket_id,d,stage){
	
  console.log("opkk");
  var conceptName = document.getElementById("stage_s"+d+stage).value;
  var Dates_of_delivered_Stage_new2 = document.getElementById("Date_of_delivered_Stage_new2"+d).value;
    var cor = document.getElementById("Courier_Outward_to_RTA_Stage2"+d).value;
	 var pod = document.getElementById("POD_Stage2"+d).value;
console.log("okkk")


    $.ajax({
      type: "POST",
      url: "update_stage_status.php",
      data: {"data":conceptName,"ticket_id":ticket_id,"stage":stage,"Date_of_del":Dates_of_delivered_Stage_new2,"cor":cor,"pod":pod},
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


    if(stage == 2 && conceptName == "RTA PENDING"){
      console.log("saurav")
       $.ajax({
      type: "POST",
      url: "email_stage_2_rta_pending.php",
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






console.log(conceptName,"okkk")
     if(stage == 2 && conceptName == "RTA CUSTOMER PENDING"){
      console.log("saurav")
       $.ajax({
      type: "POST",
      url: "rta_customer_pending_stage2.php",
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


function address_log(ticket_id, d)
{
	//alert(d);
    var txt = document.getElementById("corresponding_address"+d);

    var old_address = txt.getAttribute("data-old");
    var new_address = txt.value;

    if(old_address == new_address){
        return;
    }

    $.ajax({
        type: "POST",
        url: "update_stage_status.php", 
        data: {
            action: "corresponding_address_change",
            ticket_id: ticket_id,
            old_address: old_address,
            new_address: new_address
        },
        success: function(res){
            console.log(res);
            txt.setAttribute("data-old", new_address);
        },
        error: function(xhr){
            console.log(xhr.responseText);
        }
    });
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
					  </div>
					  </div>
					  </div>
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

<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
<!----------------------- End : Your page Content ----------------------->
<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
    