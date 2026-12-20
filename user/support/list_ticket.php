<!DOCTYPE html>
<?php
include_once('chklogin.php');

  if ($val==1)       
    {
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

     <?php
                                    //     if(isset($_POST['upload']))
                                    //     {
                                    //       $fname = $_FILES['file']['name'];
                                    //       echo 'Upload File Name is: ' .$fname. ' ';
                                    //       $chk_ext = explode(".", $fname);

                                    //       if (strtolower(end($chk_ext)) == "csv")
                                    //       {
                                    //         $file = $_FILES['file']['tmp_name'];
                                    //         //echo $file;
                                    //         $handle = fopen($file, "r");
                                    //         $check=1;
                                    //         while(($fileop = fgetcsv($handle, 1000, ","))!== false)
                                    //         {
                                           
                                    //         $subject = $fileop[0];
                                    //         //$cust_id = $fileop[1];
                                    //         $customer_name = $fileop[1];
                                    //         $department = $fileop[2];
                                    //         $category = $fileop[3];
                                    //         $service = $fileop[4];
                                    //         $level = $fileop[5];
                                    //         $description = $fileop[6];

                                    //         /*$esc_lvl = $fileop[7];
                                    //         $assign_to = $fileop[8];
                                            
                                    //         $status = $fileop[9];
                                    //         $date = $fileop[10];
                                    //         $company_id = $fileop[11];*/

                                    //         //$date = $fileop[7];
                                    //         //$date=date('Y-m-d',strtotime($date));
                                            
                                    //         if($check!=1)
                                    //         {
                                    //           $today = date("Y-m-d H:i:s");

                                    //           $qry_name = "select userid,email from customer where name='".$customer_name."' and company_id='".$_SESSION['company_id']."'";
                                    //           $rs_name = mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
                                    //           $row_name = mysqli_fetch_array($rs_name);

                                    //           $cust_name = $row_name['userid'];
                                    //           $cust_id = $row_name['email'];
                                              

                                    //           /*$qry_name="select name,userid from customer where email='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
                                    //           $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
                                    //           $row_name=mysqli_fetch_array($rs_name);*/
                                                        
                                    //           $qry_tkt = "insert into support_tktdetails (cust_id, subject, department, esc_lvl, assign_to, category, service, level, status, description, date, company_id) values ('".$cust_id."','$subject', '$department', 1,'Not Assigned', '$category','$service', '$level', 'Open', '$description', '$today', '".$_SESSION['company_id']."')";

                                    //           $exe_tkt=$conn->query($qry_tkt);
                                              


                                    //           $qry_tkt_id = "select max(tkt_id) as id from support_tktdetails where cust_id='".$cust_id."' and company_id='".$_SESSION['company_id']."'";
                                    //                     $rs_tkt_id=$conn->query($qry_tkt_id);
                                    //                     $row_tkt_id=$rs_tkt_id->fetch_assoc();
                                    //                     $tkt_id=$row_tkt_id['id'];
                                                        
                                    //           $qry_tkt_trans = "insert into support_tkt_trans (tkt_id, cust_id, department, esc_lvl, status, level, remark, remark_adder, company_id) values('$tkt_id','".$cust_id."', '$department', 1, 'Open', '$level', '$description', '".$row_name['userid']."','".$_SESSION['company_id']."')";
                                    //             $exe_qry_tkt = mysqli_query($conn, $qry_tkt_trans);

                                    // //code for mail
                                    // $qry_info = "select * from user_support where company_id='".$_SESSION['company_id']."'";
                                    // $rs_info = mysqli_query($conn, $qry_info) or die (mysqli_error($conn));
                                    // $row_info = mysqli_fetch_assoc($rs_info);

                                    // if($row_info['email_alert_sup']==1)
                                    // {
                                    //   if($row_info['email_alert_user']==1)
                                    // {       
                                    //     $qry_email = "select email from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                                    //     $rs_email = $conn->query($qry_email);
                                    //     $row_email = $rs_email->fetch_assoc();
                                    //     $email = $row_email['email'];
                                              
                                    //     $qry_email1 = "select email from user where level='user' and department='".$_POST['department']."' and company_id='".$_SESSION['company_id']."'";
                                    //     $rs_email1 = $conn->query($qry_email1);
                                    //     $email1 ='';
                                    //     while($row_email1=$rs_email1->fetch_assoc())
                                    //     {
                                    //     $email1 .=','.$row_email1['email'];
                                    //     }
                                    //     $to = $_POST['cust_id'].$email1;
                                    //     //echo $to;

                                    //     $subject = "Ticket Id-".$tkt_id." # ".$_POST['subject'];
                                    //     //echo $subject;
                                    //     $message = '';
                                    //     $message .= '<pre style=font-size:15px;>'.$_POST['description'].'</pre>';
                                    //     $message .= 'Priority: ' .$_POST['level'].'<br>';
                                    //     $message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br>';
                                    //     $message .= 'URL: '.$row_info['url'].'<br><br>';
                                    //     $message .= 'Regards<br>';
                                    //     $message .= $row_name['name'];
                                    //     $message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: http://'.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
                                    //     $from = $_POST['cust_id'];
                                    //     //echo $from;
                                    //     //echo $message;
                                    //        $headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
                                    //        $headers .= "CC: ".$email."\r\n";
                                    //        //echo $email;
                                    //         $headers .= "Content-type: text/html\r\n";
                                    //     mail($to,$subject,$message,$headers);
                                    //     }
                                    //     }
                                    //     }
                                    //       $check++;
                                    //         }
                                    //       fclose($handle);
                                    //       echo "Data uploaded Sussessfully";
                                            
                                    //       }
                                    //       else
                                    //       {
                                    //         echo "Invalid File...";
                                    //       }
                                          
                                    //     }

                                        ?>
    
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
                  
<!--start code for delete records ajax-->                            
<script type="text/javascript">

$(function() {
$(".delbutton").click(function(){
var element = $(this);
var del_id = element.attr("id");
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this Record?")){
    $.ajax({
        type: "GET",
        url: "support_ticket_delete.php",
        data: info,
        success: function(){   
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


$ivrData = [];
$q = "SELECT exective_no, test, test_date FROM tbl_tata_ivr ORDER BY id DESC";
$rs = mysqli_query($conn, $q);

while ($r = mysqli_fetch_assoc($rs)) {
    $mob1 = str_replace(' ', '', $r['exective_no']);
    if ($mob1) $ivrData[$mob1] = $r;
    $mob2 = str_replace(' ', '', $r['test']);
    if ($mob2) $ivrData[$mob2] = $r;
}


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
  
  
  
$sel_data = isset($ivrData[$contactss]) ? $ivrData[$contactss] : null;
$sel_date_time = isset($sel_data['test_date']) ? $sel_data['test_date'] : null;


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
 
 
 
if(!empty($row['next_follow_up_date'])){
		 $next_follow_up_date = $row['next_follow_up_date']; 
	 }
	
	 else if(!empty($prev_follow_up_dates)){
		  $timestamp = strtotime($prev_follow_up_dates);
		  $next_follow_up_timestamp = strtotime("+15 days", $timestamp);
		  $next_follow_up_dates = date('Y-m-d', $next_follow_up_timestamp);
		  $next_follow_up_date =$next_follow_up_dates;
		   
	 }else{
		 
		 $next_follow_up_date = $row['next_follow_up_date']; 
	 }
	 //code by nirmal on 17-10-2024 
	 // if(!empty($row['next_follow_up_date'])){
		 // $next_follow_up_date = $row['next_follow_up_date']; 
	 // }
  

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