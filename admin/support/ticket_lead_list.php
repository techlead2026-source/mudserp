<!DOCTYPE html>
<?php
include_once('chklogin.php');
  if ($val==1)
    {
		
		
function fetchAMCValue($customer_name, $tkt_id, $sub_ticket) {
    global $conn;
    $amc_value = '';
     $tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id));
    if ($tkt_text_val) { 
		$query = "SELECT receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
        $result = mysqli_query($conn,$query);
        $row = mysqli_fetch_assoc($result);
        $amc_value = $row ? $row['receivable_amt'] : '';
    }
    return $amc_value;
}


      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

      $qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
      {
          $department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
      }
         
      $qrycat = "select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysqli_query($conn, $qrycat) or die (mysqli_error($conn));

      $cat='';
      while($rowcat = mysqli_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
    
      $qryacc_n="select * from account_name order by name";
      $rsacc_n = mysqli_query($conn, $qryacc_n) or die (mysqli_error($conn));

      $acc_n='';
      while($rowacc_n = mysqli_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
      }
    
      $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysqli_query($conn, $qryacc_t) or die (mysqli_error($conn));

      $acc_t='';
      while($rowacc_t = mysqli_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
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

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }

      $assign_to_cust="";
      $assgn="select name, userid from user where company='".$_SESSION['company']."' order by name";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $assign_to_cust.='<option value="'.$assgn2['userid'].'">'.display_usernamebyuserid($assgn2['name']).'</option>';
      }

      $status_ticket="";
      $assgn="select status from support_tktdetails where company_id='".$_SESSION['company_id']."' group by status";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $status_ticket.='<option value="'.$assgn2['status'].'">'.$assgn2['status'].'</option>';
      }
    
      $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $bank='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';      
      }
   
		$menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<script>
    /*
window.onload = function() {

        //Get a reference to the link on the page
        // with an id of "mylink"
        var a = document.getElementById("mylink");
        a.onclick = myFunction();

        function myFunction() {

            var x;
            if (confirm("Are you sure to Delete") == true) {
                window.location = 'dltc_cus.php';
            } else {
                window.location = 'index.php?p=1';

            }

        }
}
*/
</script>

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
    
if(isset($_GET['search'])){
	
	$cust_email = array();

if(!empty($_GET['source'])){

     $qry_customer = "
        SELECT email 
        FROM customer 
        WHERE source = '".$_GET['source']."' 
        AND company_id = '".$_SESSION['company_id']."'
    ";

    $rs_cust = mysqli_query($conn,$qry_customer);

    while($row_cus = mysqli_fetch_assoc($rs_cust)){
        
        if(!empty($row_cus['email'])){
            $cust_email[] = "'".$row_cus['email']."'";
        }
    }
}

$email_list = implode(",", $cust_email);
		
	
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    }
    $ad='';
    if($_GET['level']){
      $ad="level='".$_GET['level']."' and ";  
    }
    if($_GET['status']){
         $ad="status='".$_GET['status']."' and "; 
    }
    $aaa_key="";
    if($_GET['keyword']){
        $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or sub_ticket like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   }
   
    $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'  ";
   //  if($GET['tkt_id']) {

   // $aaa.= "and sub_ticket like '%".$_GET['tkt_id']."%' ";
   // }
} elseif (isset($_GET['c_search'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}

// print_r($aaa);
?>
          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
      if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
		if(empty($_GET['source'])){
        $qrytrans="select * from support_tktdetails $aaa";
		}else{
		 $qrytrans="select * from support_tktdetails $aaa AND cust_id IN ($email_list)";	
		}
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
          <div class="col-md-6">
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
            <form action="support_lead_ticket_export1.php" method="get" enctype="multipart/form-data">
                <input name="tkt_id" value="<?php echo $tkt_id; ?>" type="hidden">
                <input name="userid" value="<?php echo $userid; ?>" type="hidden">
                <input name="service" value="<?php echo $service; ?>" type="hidden">
                <input name="s_date" value="<?php echo $s_date; ?>" type="hidden">
                <input name="e_date" value="<?php echo $e_date; ?>" type="hidden">

                <!--<input name="userid" value="'.$_GET['userid'].'" type="hidden">
                <input name="mobile" value="'.$_GET['mobile'].'" type="hidden">-->
                <button type="submit" class="btn_download" value="Export Customer Details" name="export"><i
                        class="fa fa-download"></i> Download Tickets</button>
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
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket_lead'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'ticket_lead' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','ticket_lead', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('ticket_lead_list.php?p=1'); 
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
          
            <form method="get" action="ticket_lead_list.php?p=1" name="seach-box" id="search-box">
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
			  
			   <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select name="source" class="form-control select2" style=""> 
								<option selected disabled>Search By Source</option>
								<?php 
								
								 $qry_cus= "select distinct(source) from customer where company_id='".$_SESSION['company_id']."' and source!=''";
								$result_cus= mysqli_query($conn,$qry_cus);
								 while($row = mysqli_fetch_assoc($result_cus)){
									 ?>

							
					<option value="<?php echo $row['source']?>">
						<?php echo $row['source']?>
					</option>
					
					<?php 
								 }
								?>
							
							</select>
                </div>
              </div>
              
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
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>

              
          </section>
        </div>

        <?php
                                        if(isset($_POST['upload']))
                                        {
                                          $fname = $_FILES['file']['name'];
                                          echo 'Upload File Name is: ' .$fname. ' ';
                                          $chk_ext = explode(".", $fname);

                                          if (strtolower(end($chk_ext)) == "csv")
                                          {
                                            $file = $_FILES['file']['tmp_name'];
                                            //echo $file;
                                            $handle = fopen($file, "r");
                                            $check=1;
                                            while(($fileop = fgetcsv($handle, 1000, ","))!== false)
                                            {
                                           
                                            $subject = $fileop[0];
                                            //$cust_id = $fileop[1];
                                            $customer_name = $fileop[1];
                                            $department = $fileop[2];
                                            $category = $fileop[3];
                                            $service = $fileop[4];
                                            $level = $fileop[5];
                                            $description = $fileop[6];

                                            /*$esc_lvl = $fileop[7];
                                            $assign_to = $fileop[8];
                                            
                                            $status = $fileop[9];
                                            $date = $fileop[10];
                                            $company_id = $fileop[11];*/

                                            //$date = $fileop[7];
                                            //$date=date('Y-m-d',strtotime($date));
                                            
                                            if($check!=1)
                                            {
                                              $today = date("Y-m-d H:i:s");

                                              $qry_name = "select userid,email from customer where name='".$customer_name."' and company_id='".$_SESSION['company_id']."'";
                                              $rs_name = mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
                                              $row_name = mysqli_fetch_array($rs_name);

                                              $cust_name = $row_name['userid'];
                                              $cust_id = $row_name['email'];
                                              

                                              /*$qry_name="select name,userid from customer where email='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
                                              $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
                                              $row_name=mysqli_fetch_array($rs_name);*/
                                                        
                                              $qry_tkt = "insert into support_tktdetails (cust_id, subject, department, esc_lvl, assign_to, category, service, level, status, description, date, company_id) values ('".$cust_id."','$subject', '$department', 1,'Not Assigned', '$category','$service', '$level', 'Open', '$description', '$today', '".$_SESSION['company_id']."')";

                                              $exe_tkt=$conn->query($qry_tkt);
                                              


                                              $qry_tkt_id = "select max(tkt_id) as id from support_tktdetails where cust_id='".$cust_id."' and company_id='".$_SESSION['company_id']."'";
                                                        $rs_tkt_id=$conn->query($qry_tkt_id);
                                                        $row_tkt_id=$rs_tkt_id->fetch_assoc();
                                                        $tkt_id=$row_tkt_id['id'];
                                                        
                                              $qry_tkt_trans = "insert into support_tkt_trans (tkt_id, cust_id, department, esc_lvl, status, level, remark, remark_adder, company_id) values('$tkt_id','".$cust_id."', '$department', 1, 'Open', '$level', '$description', '".$row_name['userid']."','".$_SESSION['company_id']."')";
                                                $exe_qry_tkt = mysqli_query($conn, $qry_tkt_trans);

                                    //code for mail
                                    $qry_info = "select * from user_support where company_id='".$_SESSION['company_id']."'";
                                    $rs_info = mysqli_query($conn, $qry_info) or die (mysqli_error($conn));
                                    $row_info = mysqli_fetch_assoc($rs_info);

                                    if($row_info['email_alert_sup']==1)
                                    {
                                      if($row_info['email_alert_user']==1)
                                    {       
                                        $qry_email = "select email from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                                        $rs_email = $conn->query($qry_email);
                                        $row_email = $rs_email->fetch_assoc();
                                        $email = $row_email['email'];
                                              
                                        $qry_email1 = "select email from user where level='user' and department='".$_POST['department']."' and company_id='".$_SESSION['company_id']."'";
                                        $rs_email1 = $conn->query($qry_email1);
                                        $email1 ='';
                                        while($row_email1=$rs_email1->fetch_assoc())
                                        {
                                        $email1 .=','.$row_email1['email'];
                                        }
                                        $to = $_POST['cust_id'].$email1;
                                        //echo $to;

                                        $subject = "Ticket Id-".$tkt_id." # ".$_POST['subject'];
                                        //echo $subject;
                                        $message = '';
                                        $message .= '<pre style=font-size:15px;>'.$_POST['description'].'</pre>';
                                        $message .= 'Priority: ' .$_POST['level'].'<br>';
                                        $message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br>';
                                        $message .= 'URL: '.$row_info['url'].'<br><br>';
                                        $message .= 'Regards<br>';
                                        $message .= $row_name['name'];
                                        $message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: http://'.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
                                        $from = $_POST['cust_id'];
                                        //echo $from;
                                        //echo $message;
                                           $headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
                                           $headers .= "CC: ".$email."\r\n";
                                           //echo $email;
                                            $headers .= "Content-type: text/html\r\n";
                                        mail($to,$subject,$message,$headers);
                                        }
                                        }
                                        }
                                          $check++;
                                            }
                                          fclose($handle);
                                          echo "Data uploaded Sussessfully";
                                            
                                          }
                                          else
                                          {
                                            echo "Invalid File...";
                                          }
                                          
                                        }

                                        ?>
    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Recovery Lead</h4>
                    </div>
                    
                    <?php
					if(empty($_GET['source'])){
                    $qry_total="select * from support_tktdetails $aaa";
					}
					else{
					$qry_total="select * from support_tktdetails $aaa AND cust_id IN ($email_list)";	
					}
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    
                  </div>
                  
<!--start code for delete records ajax-->                            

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

<script type="text/javascript">



$(function() {
$(".delbutton").click(function(){
var element = $(this);
var del_id = element.attr("id");
console.log(del_id);
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this Record?")){
    $.ajax({
        type: "GET",
        url: "support_ticket_delete.php",
        data: info,
        success: function(){   
          // alert("Successfully Delete ");
          location.reload();

    }

});
    $(this).parents(".record").animate({ backgroundColor: "#fbc7c7" }, "fast")
    .animate({ opacity: "hide" }, "slow");

    $(element).closest('tr').remove();
}

return false;
});
});

</script>
<!--end code for delete records ajax-->
                            
                          <div class="box-body">
                                <div class="table-scrollable" >
                                    <table class="table table-hover">
                                      <thead>                                                         
                                        <tr>
                                          <th>TicketID</th>
										  <th>T-id</th>
                                          <th>Customer Name</th>
                                          <th>Product</th>
                                          <th>Source</th>										  
                                          <th>AMC Contract</th>
                                          <th>Bill Amt</th>
                                          <th>Rcvd Amt</th>
                                          <th>Department</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Date Opened</th>
                                          <th>Next Follow Date</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php
if(empty($_GET['source'])){
$qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit $s,$r_page";
}
else{
	 $qrytrans="select * from support_tktdetails $aaa AND cust_id IN ($email_list) order by tkt_id DESC limit $s,$r_page";
}
// echo $qrytrans;die;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
      if ($o==0)
    {
        
    
        $o=1;
    }
    else
    {
    //echo' style="background-color:#cfeafc; "';
        $o=0;
    }

  $qry_name = "select name,userid,contact,email from customer where email='".$row['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
  	$tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id)); 

  
  
  // $qry_lead = "select sno,product,source from lead_info where lead_company ='".trim($row_name['name'])."' AND person_name = '".trim($row_name['userid'])."' AND contact = '".trim($row_name['contact'])."' AND email = '".trim($row_name['email'])."' AND company = '".$_SESSION['company']."'"; 
  $qry_lead = "select sno,product,source from lead_info where contact = '".trim($row_name['contact'])."' AND email = '".trim($row_name['email'])."' AND company = '".$_SESSION['company']."'"; 
  $rs_lead = mysqli_query($conn, $qry_lead);
  $row_lead = mysqli_fetch_assoc($rs_lead);
  
 $tkt_id1 = $row['tkt_id'];

  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];

  $department = $row['department'];
  $subject = $row['subject'];
  $status = $row['status'];
  $next_follow_up_date = $row['next_follow_up_date'];
  
  $level = $row['level'];
  $date = date('d-m-Y h:i:sa',strtotime($row['date']));
 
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


$invoice_blance = 0;
  $queryck11="select * from sales_pre where ticket_id = '$tkt_id' and company_id= '".$_SESSION['company_id']."' ";
    $rstrans11 = mysql_query($queryck11, $db) or die (mysql_error($db));
   while($rowpro11 = mysql_fetch_assoc($rstrans11))
{
       $invoice_blance += ($rowpro11['amt']+$rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt'])-$rowpro11['dis_amt'];
} 



$bank_trans_blance = 0;
  $queryck1="select credit from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' ";
    $rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
   while($rowpro1 = mysql_fetch_assoc($rstrans1))
{
       $bank_trans_blance += $rowpro1['credit'];
}  

  $queryck1="select credit from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' ";
    $rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
   while($rowpro1 = mysql_fetch_assoc($rstrans1))
{
       $bank_trans_blance += $rowpro1['credit'];
}  



  // $queryck111="select * from contract where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' ";
    // $rstrans111 = mysql_query($queryck111, $db) or die (mysql_error($db));
   // while($rowpro111 = mysql_fetch_assoc($rstrans111))
// {
       // $amc_value = $rowpro111['receivable_amt'];
// } 


  ?>
  <tr>



    <td><?=$tkt_id;?>  </td>
	<td><?= $row_lead['sno'] ?></td>
    <td><?=mb_substr($customer_name,0,17);?></td>
	<td><?= $row_lead['product'] ?></td>
	<td><?= $row_lead['source'] ?></td>
	
	<td><?= fetchAMCValue($customer_name,$tkt_id,'')?></td>
    <td><?=$invoice_blance;?></td>
    <td><?=$bank_trans_blance;?></td>
	
    <td><?=$contact_person;?></td>
    <td><?=$department;?></td>
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td><?=$date;?></td>
    <td> <input type="date" name="next_follow_up_date" id="next_follow_up_date" value="<?=$next_follow_up_date;?>" onchange="next_follow_up_date(this.value,<?=$row['tkt_id'];?>)">  </td>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id1;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id1;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id1;?>' class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
        <li><a  href='#' id='<?=$tkt_id1;?>' title='Click To Delete' class='delbutton' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li>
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