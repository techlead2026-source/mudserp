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
 


<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content -->
         <section class="content-header col-md-12">
<?php

if(isset($_GET['tkt_id'])){
    $tkt_id = $_GET['tkt_id'];
} else {
    $tkt_id='';
}

if(isset($_GET['userid'])){
    $userid = $_GET['userid'];
} else {
    $userid='';
}

if(isset($_GET['service'])){
    $service = $_GET['service'];
} else {
    $service='';
}

if(isset($_GET['s_date'])){
    $s_date = date('Y-m-d',strtotime($_GET['s_date']));
} else {
    $s_date='';
}

if(isset($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
    $dateto=date('Y-m-d');
    $e_date = date('Y-m-d');
}
    
if(isset($_GET['search'])){
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    }
    $ad='';


      if ($_GET['stage1']) {
           $aaa="where stage1='".$_GET['stage1']."' and company_id='".$_SESSION['company_id']."'";

        # code...
      }


   //  if($_GET['level']){
   //    $ad="level='".$_GET['level']."' and ";  
   //  }
   //  if($_GET['status']){
   //       $ad="status='".$_GET['status']."' and "; 
   //  }
   //  $aaa_key="";
   //  if($_GET['keyword']){
   //      $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   // }
    // $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%'  and $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";
} elseif (isset($_GET['c_search'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or ros like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}


?>
          
           
           
          
        </section>
		
		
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

        <!----- Pagination Start ---->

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

      
        <!--- Pagination #END --->
        <?php
        if(isset($_POST['search_field_update'])){
            if(!empty($_POST['menu'])){
                $menu = implode(",",$_POST['menu']);
            } else {
                $menu = "";
            }
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'ticket' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','ticket', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('list_ticket.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>


        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="letter_stage1_master.php?p=1" name="seach-box" id="search-box">
             
              <input type="hidden" name="p" value="1">



              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <?php } ?>
              
             <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics select2">
                    <option value="">Select Customer Name</option><?php echo $cuss ?>
                  </select>
                </div> 
              </div>
              <?php } ?>

              
              
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage1" id="stage1" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Stage 1</option><?php echo $stage1; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
			  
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
<!-- 
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage2" id="stage2" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 2</option><?php echo $stage2; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage3" id="stage3" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 3</option><?php echo $stage3; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage4" id="stage4" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 4</option><?php echo $stage4; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage5" id="stage5" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 5</option><?php echo $stage5; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage6" id="stage6" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 6</option><?php echo $stage6; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage7" id="stage7" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 7</option><?php echo $stage7; ?>
                  </select>
                </div>
              </div>
              <?php } ?>  -->
			  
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
                </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Customer Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
                      <li><input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"></li>
                    </ul>
                    </div>
                  </div>
                </form>

                </div>
              </div>



              
          </section>

         
          <form action="download_letter_stage1_master.php" method="get">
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
                      <i class="fa fa-cogs"></i>Stage 1 Master
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <style>
 
                  </style>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" >
                       <form action="generate_letter.php" method="POST">
                     <div class="table-scrollable" >
								<div class="table-responsive custom-freeze-table">
                                       <div class="report-table-wrapper">
							<table class="report-table table-hover table-bordered table">
                        <thead>
                          <tr>
                            <th >S.No</th>
                            <th >Ticket ID</th>
                            <th>Customer Name</th>
                           
                            <th>Script Name</th>
                            <th>No Of Shares</th>
                            <!-- <th>Stage 3</th> -->
                            <th>Stage 1</th>
                           <!--  <th style="    width: 130px;" >Stage 2</th>
                            <th style="    width: 130px;">Stage 3</th>
                            <th style="    width: 130px;">Stage 4</th> -->
                            <th>Documents Received</th>
                            <th>Documents Pending Old</th>
                            <th>Documents Pending</th>
                            <th>Case Summary</th>
                            <th>Remarks</th>
                           <!--  <th>SRN Number</th>
                            <th>SRN Date</th> -->
                            <!-- <th style="width: 130px;">Stage 5</th>
                            <th style="width: 130px;">Stage 6</th>
                            <th style="width: 130px;">Stage 7</th>
                              -->
							  
							  <th>Mobile No</th>
                            <th>Email ID</th>
						
                            <th>G suite link</th>
                            <th>Broker Name</th>
                             <th>Pending</th>
                          
                            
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
								$aaa .= "and stage_master_status.stage1='".$_GET['stage1']."' ";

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
						AND stage_number = '1'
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
								
							$aaa .= $ticketCondition . " group by stage_master_status.cust_id ";

							if(!empty($_GET['r_page'])){
								$r_page = $_GET['r_page'];
							} else {
								$r_page = "15";
							}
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

							   
								$name = $rowtrans['name'];
                $cus_sno = base64_encode($rowtrans['sno']);
								//echo $name;
								$j = (($_REQUEST['p'] - 1) * 15) + $i;
								echo '<tr id="row'.$j.'">';
                  echo '<td>'.$i.'</td>';
                  echo '<td class="headcol"><input style="width:80px;" type="text" readonly="readonly" name="ticket_id'.$c.'" id="ticket_id'.$c.'" value ="'.$tkt_id.'"></td>';
							
								echo '<td>'.$customer_name.'<span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
								
								echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$c.'" id="mobile'.$c.'" value ="'.$row_name['name_of_script'].'"></td>';
                
                echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$c.'" id="mobile'.$c.'" value ="'.$row_name['no_of_shares'].'"></td>';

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
    $Documents_Received_Stage1 = $row_stage_get['Documents_Received_Stage1'];
    $Case_Summary_Stage1 = $row_stage_get['Case_Summary_Stage1'];
    $Remarks_Stage1 = $row_stage_get['Remarks_Stage1'];
    $Documents_Pending_Stage1 = $row_stage_get['Documents_Pending_Stage1'];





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

echo '<td><select onchange="chan('.$row_name['tkt_id'].','.$c.',1)" style="width:150px;" class="form-control" name="stage_s'.$c.'" id="stage_s'.$c.'1">';

foreach($df as $re){

    $disabled = '';

    if(
        empty($Documents_Pending_Stage1) &&
        in_array($re, $disabled_options)
    ){
        $disabled = 'disabled';
    }

    $selected = ($re == $get_status1) ? 'selected' : '';

    echo '<option value="'.$re.'" '.$selected.' '.$disabled.'>'.$re.'</option>';
}

echo '</select></td>';
?>


<script>

  
function name_of_scriptt(ticket_id,c){

    $.ajax({
            type: "POST",
           url: "update_script_name.php",
           dataType: "json",
          encode: true,
        data: {
            'broker_name' : broker_name,
        },
        dataType: 'json',
       });



};



</script>

<?php




 echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  class="wd100" type="text"  name="Documents_Received_Stage1'.$c.'" id="Documents_Received_Stage1'.$c.'" value ="'.$Documents_Received_Stage1.'"></td>';


  //echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"  name="Documents_Pending_Stage1'.$c.'" id="Documents_Pending_Stage1'.$c.'" value ="'.$Documents_Pending_Stage1.'"></td>';
  ?>
  
  <td><?php echo $row_stage_get['Documents_Pending_Stage1_old']?></td>
  
  <?php
  echo '<td><Select data-ticket-id="'.$row_name['tkt_id'].'"
    data-c="'.$c.'" multiple="multiple" style="width:150px;" class="form-control example_single" type="text"   name="Documents_Pending_Stage1'.$c.'" id="Documents_Pending_Stage1'.$c.'">';
	  $selected_docs = explode(',', $Documents_Pending_Stage1);
	
	$qry_docs = mysql_query("SELECT document_name FROM stage1_document where company_id ='".$_SESSION['company_id']."' ORDER BY document_name ASC");

while($row_doc = mysql_fetch_assoc($qry_docs))
{
    $doc_name = trim($row_doc['document_name']);

    $selected = in_array($doc_name, $selected_docs) ? 'selected' : '';

    echo '<option value="'.htmlspecialchars($doc_name).'" '.$selected.'>'
            .htmlspecialchars($doc_name).
         '</option>';
}

echo '</select></td>';
	





echo '<td><input class="wd100" type="text"  onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Case_Summary_Stage1'.$c.'" id="Case_Summary_Stage1'.$c.'" value ="'.$Case_Summary_Stage1.'"></td>';

echo '<td><input class="wd100" type="text" onblur="input_data('.$row_name['tkt_id'].','.$c.',false)"   name="Remarks_Stage1'.$c.'" id="Remarks_Stage1'.$c.'" value ="'.$Remarks_Stage1.'"></td>';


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
                    echo '<td><input onblur="input_data('.$row_name['tkt_id'].','.$c.',false)" class="wd100" type="text" name="drive_link'.$c.'" id="drive_link'.$c.'" value ="'.$row_stage_get['drive_link'].'"></td>';
                    echo '<td><input class="wd100" type="text"  onblur="name_of_scriptt('.$rowtrans['cust_id'].','.$c.',1)"  name="broker_name'.$c.'" id="broker_name'.$c.'" value ="'.$row_name['broker_name'].'"></td>';
                    echo '<td><input class="wd100" type="text"  onblur="name_of_scriptt('.$rowtrans['cust_id'].','.$c.',1)"  name="stage_1_pending'.$c.'" id="stage_1_pending'.$c.'" value ="'.$rowtrans['stage_1_pending'].'"></td>';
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


function input_data(ticket_id, c, reloadPage){
    var input = "";
    var srn_date = "";
    var drive_link = document.getElementById("drive_link"+c).value;
    var Documents_Pending_Stage1 = $('#Documents_Pending_Stage1'+c).val();
    var Remarks_Stage1 = document.getElementById("Remarks_Stage1"+c).value;
    var Documents_Received_Stage1 = document.getElementById("Documents_Received_Stage1"+c).value;
    var Case_Summary_Stage1 = document.getElementById("Case_Summary_Stage1"+c).value;
    var stage_1_pending = document.getElementById("stage_1_pending"+c).value;
    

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
        'drive_link' : drive_link,
        "Documents_Pending_Stage1":Documents_Pending_Stage1,
        "Remarks_Stage1":Remarks_Stage1,
        "Case_Summary_Stage1":Case_Summary_Stage1,
        "Documents_Received_Stage1":Documents_Received_Stage1,
        "stage_1_pending":stage_1_pending,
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


<script>
  
function chan(ticket_id,d,stage){
  console.log("opkk");
  var conceptName = document.getElementById("stage_s"+d+stage).value;
console.log("okkk")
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
<!----------------------- End : Your page Content ----------------------->
<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>

<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>

		<?php include_once("footer.php");
	}

 ?>
    