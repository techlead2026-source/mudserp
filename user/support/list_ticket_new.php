<!DOCTYPE html>
<?php
include_once('chklogin.php');

  if ($val==1)       
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

     // Optimized query function
		function getOptions($conn, $query, $valueField, $labelField) {
			$options = '';
			$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
			while ($row = mysqli_fetch_assoc($result)) {
				$options .= '<option value="'.$row[$valueField].'">'.$row[$labelField].'</option>';
			}
			return $options;
		} 

		// Cache session variables to reduce repeated lookups
		$company_id = mysqli_real_escape_string($conn, $_SESSION['company_id']);
		$company = mysqli_real_escape_string($conn, $_SESSION['company']);

		// Optimized queries
		$queries = [
			'products' => "SELECT product FROM products WHERE company='$company' ORDER BY product",
			'services' => "SELECT service FROM services WHERE company='$company' ORDER BY service",
			'customer' => "SELECT email, name, sno FROM customer WHERE company='$company' AND email != '' ORDER BY name",
			'user' => "SELECT name, userid FROM user WHERE company='$company' ORDER BY name",
			'ticket_status' => "SELECT DISTINCT status FROM support_tktdetails WHERE company_id='$company_id'",
		];

		// Fetch options
		$pro = getOptions($conn, $queries['products'], 'product', 'product');
		$pro .= getOptions($conn, $queries['services'], 'service', 'service'); // merge products and services
		$cus = $id = '';
		$result = mysqli_query($conn, $queries['customer']);
		while ($row = mysqli_fetch_assoc($result)) {
			$cus .= '<option value="'.$row['email'].'">'.$row['name'].'</option>';
			$id .= '<option value="'.$row['sno'].'">'.$row['sno'].'</option>';
		}
		$assign_to_cust = getOptions($conn, $queries['user'], 'userid', 'name');
		$status_ticket = getOptions($conn, $queries['ticket_status'], 'status', 'status');
		
		
   
        $menu_active="list_ticket";
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");   /*----------*/
        //==============================================================// 
         
    ?>



<script>
function showUser(str) {
  str = encodeURIComponent(str);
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
                document.getElementById("assign_to").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
    $('#s_date').datepick();
    $('#e_date').datepick();
});
</script>

<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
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
 

if(isset($_GET['search']))
        {
         $ad='';
        if($_GET['level']){
          $ad="level='".$_GET['level']."' and ";  
        }
        if($_GET['status']){
             $ad="status='".$_GET['status']."' and ";
//          $ad="status !='Closed' and ";  
        }
        $aaa_key="";
    if($_GET['keyword']){
        $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or sub_ticket like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   }
   
    $aaa.=" $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";
                  
        }   
        else 
        {
        $aaa=" department like '".$user_department."' and (esc_lvl like '".$user_esc_lvl."' or esc_lvl like '1') and company_id='".$_SESSION['company_id']."'";  
                
        }            


        // print_r($aaa);      

        // die;    
		
		// if($user_esc_lvl == '0'){
          // $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
        // }                      

// if($user_esc_lvl == '1'){
          // $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
        // }  
		
		
        if($user_esc_lvl == '2'){
          $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
        }
		
		
        if($user_esc_lvl == '3'){
          $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
        }  
		
		// if($user_esc_lvl == '5'){
          // $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
        // }
		
		
		// if($user_esc_lvl == '%%'){
          // $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
        // }   
?>

          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
         $qrytrans="select * from support_tktdetails WHERE $aaa";

        // print_r($qrytrans);
        // die;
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

        <div class="col-md-12 pagination_new">
          <div class="col-md-5 ">
            <div class="col-md-3">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Tickets: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-7 text-right">
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <li><a href="#" onclick="openTicket()"> <span class="fa fa-plus"></span> Add New Ticket</a></li>

            <li>
            <form action="support_ticket_export.php" method="get" enctype="multipart/form-data">
                
                <input name="tkt_id" value="<?php echo $_GET['tkt_id']; ?>" type="hidden">
                <input name="userid" value="<?php echo $_GET['userid']; ?>" type="hidden">
                <input name="service" value="<?php echo $_GET['service']; ?>" type="hidden">
                <input name="assign_to" value="<?php echo $_GET['assign_to']; ?>" type="hidden">
                <input name="status" value="<?php echo $_GET['status']; ?>" type="hidden">
                <input name="s_date" value="<?php echo $_GET['s_date']; ?>" type="hidden">
                <input name="e_date" value="<?php echo $_GET['e_date']; ?>" type="hidden">
                <input name="search" value="<?php echo $_GET['search']; ?>" type="hidden">
                
                  <ul style="list-style: none;padding: 0px;"> 
                        <a href="support_ticket_export.php" class="btn_download" value="Export Customer Details"><i
                        class="fa fa-download"></i> Download Tickets</a>
                </ul>
                
            </form>
            </li>

          </ul>
          </div>
        </div>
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
          
            <form method="get" action="list_ticket.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
             <!--  <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <?php } ?> -->
              
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics select2">
                    <option value="">Select Customer Name</option><?php echo $cus ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('4', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="assign_to" class="form-control js-example-diacritics select2">
                    <option value="">Select Assign Name</option>
                    <option value="Not Assigned">Not Assigned</option>
                    <?php echo $assign_to_cust ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('5', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics select2" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('7', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
              <?php } ?>
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option <?php if($_GET['r_page'] == "15"){ echo "selected"; } ?> value="15"> 15 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "30"){ echo "selected"; } ?> value="30"> 30 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "50"){ echo "selected"; } ?> value="50"> 50 Records Per Page</option>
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
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>

            


          </section>
        </div>

    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage Tickets </h4>
                    </div>
                    
                    <?php
                    $qry_total="select * from support_tktdetails WHERE $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>
                  </div>
    
<!--end code for delete records ajax-->
                            
                          <div class="box-body">
                                <div class="table-scrollable" >
                                    <table class="table table-hover">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID</th>
                                          <th>CustomerName</th>
                                          <th>Department</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
										  <th>Country Name</th>
										  <th>State Name</th>
                                          <th>Date Opened</th>
                                          <th>Previous Follow Date</th>
                                          <th>Next Follow Date</th>
                                          <th>Show Logs</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php

 $qrytrans="select * from support_tktdetails WHERE $aaa order by tkt_id DESC limit $s,$r_page";
//echo $qrytrans;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
  echo "<tr";
      if ($o==0)
    {
        
    
        $o=1;
    }
    else
    {
    //echo' style="background-color:#cfeafc; "';
        $o=0;
    }

  $qry_name = "select name,contact, userid from customer where email='".$row['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);


  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];

  $department = $row['department'];
  $subject = $row['subject'];
  $status = $row['status'];
  
  $contactss = $row_name['contact'];
   $contactss = str_replace(' ', '', $contactss);
  
  $level = $row['level'];
    $country_name = $row['country_name'];
	  $state_name = $row['state_name'];
  $date = date('d-m-Y h:i:sa',strtotime($row['date']));
  // $tkt_id = $row['tkt_id'];

  $next_follow_up_date = $row['next_follow_up_date'];
  $prev_follow_up_date = $row['prev_follow_up_date'];


  if ($row['sub_ticket']) {
    # code...
    if ($row['sub_ticket'] == ' A') {
          $tkt_id = $row['tkt_id'].$row['sub_ticket'];
          // $tkt_id = $row['tkt_id'];
    }else{

     $tkt_id = $row['sub_ticket'];
     // $tkt_id = $row['tkt_id'];
    }
  }else{
     $tkt_id = $row['tkt_id'];
  }


  $tkt_id1 = $row['tkt_id'];
  
  $cust= $row['cust_id'];
  
  
  
  $qrytrans111 = "select * from tbl_tata_ivr where 1 and (exective_no  = '$contactss' or test = '$contactss') order by id DESC limit 1";
    $rstrans111 = mysql_query($qrytrans111, $db) or die(mysql_error($db));
	$sel_data= mysql_fetch_assoc($rstrans111);
	$sel_date_time = isset($sel_data['test_date']) ? $sel_data['test_date'] : null;
	// $sel_date_time = null;

if ($sel_date_time) {
    $timestamp = strtotime($sel_date_time);
    $sel_date = $timestamp ? date('Y-m-d', $timestamp) : '';
} else {
    $sel_date = '';
}
	 
 $current_date= date('Y-m-d');	
 if($sel_date>=$current_date){
	 $prev_follow_up_dates=$sel_date;
 }elseif($prev_follow_up_date>=$current_date){
	 $prev_follow_up_dates=$prev_follow_up_date;
 }
 elseif(!empty($prev_follow_up_date)){
	 $prev_follow_up_dates=$prev_follow_up_date;
 }
 else{
	 $prev_follow_up_dates = !empty($prev_follow_up_date) ? $prev_follow_up_date : $sel_date;
 }
 
 
 

	
	 if(!empty($prev_follow_up_dates)){
		  $timestamp = strtotime($prev_follow_up_dates);
		  $next_follow_up_timestamp = strtotime("+15 days", $timestamp);
		  $next_follow_up_dates = date('Y-m-d', $next_follow_up_timestamp);
		  $next_follow_up_date =$next_follow_up_dates;
		   
	 }else{
		 
		 $next_follow_up_date = $row['next_follow_up_date']; 
	 }
	 //code by nirmal on 17-10-2024 
	 if(!empty($row['next_follow_up_date'])){
		 $next_follow_up_date = $row['next_follow_up_date']; 
	 }
  

  ?>
  <tr>
    <td class="text-center"><?=$tkt_id;?></td>
    <td><?=mb_substr($customer_name,0,17);?></td>
    <!-- <td><?=$contact_person;?></td> -->
    <td><?=$department;?></td>
    <td><a href="edit_ticket.php?id=<?=$tkt_id1;?>"><b><?=mb_substr($subject,0,25);?></b></a></td>
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
	 <td><span class='active'><?=$country_name;?></span></td>
	  <td><span class='active'><?=$state_name;?></span></td>
    <td><?=$date;?></td>
    <td> <input type="date" name="prev_follow_up_date" id="prev_follow_up_date" value="<?=$prev_follow_up_dates;?>" onchange="next_follow_up_date(this.value,<?=$row['tkt_id'];?>)">  </td>
    <td> <input type="date" name="next_follow_up_date" id="next_follow_up_date" value="<?=$next_follow_up_date;?>" onchange="next_follow_up_date_update(this.value,<?=$row['tkt_id'];?>)" >  </td>
  <?php                echo '<td><a href="stage_status_log.php?id='.$row['tkt_id'].'" ><i class="fa fa-file"></i><span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
 ?>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id1;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id1;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id1;?>' class=''> <i class='fa fa-pencil'></i>View Ticket History</a></li>
        <!-- <li><a  href='#' id='<?=$row['tkt_id'];?>' title='Click To Delete' class='' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li> -->
      </ul>
    </td>
  </tr>

<?php
}

?>

                       
                           <tbody>
                        </table>
                    </div>

                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
     ?>

<script>
  function next_follow_up_date(next_follow_up_date,id){

    console.log(id)
     $.ajax({
        type: "GET",
        url: "next_follow_up_date_update.php",
        data: {id:id,next_follow_up_date:next_follow_up_date},
        success: function(){   
          alert("Successfully Update ");
          // location.reload();

    }

  })
  }
</script>

<script>
  function next_follow_up_date_update(next_follow_up_date, id) {
    console.log(id);

    // Display confirmation dialog
    if (confirm("Are you sure you want to update the next follow-up date?")) {
        $.ajax({
            type: "GET",
            url: "next_follow_up_date_update_new.php",
            data: { id: id, next_follow_up_date: next_follow_up_date },
            success: function () {
                alert("Successfully Updated");
                // location.reload(); // Uncomment if you want to reload the page after update
            },
            // error: function () {
                // alert("There was an error updating the follow-up date.");
            // }
        });
    } else {
        console.log("Update canceled.");
    }
}

</script>

<script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>