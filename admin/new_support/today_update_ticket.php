<!DOCTYPE html>

<?php
include_once('chklogin.php');

  if ($val==1)
    {
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Today Updated Ticket Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
		//=====================get single row data start ===================
		function get_tkt_remark($id){
			$db = $GLOBALS['db'];
			$qry_support_tkt_trans = "SELECT * FROM support_tkt_trans where tkt_id = $id order by desc";
			$rs_support_tkt_trans = mysqli_query($conn, $qry_support_tkt_trans) or die (mysqli_error($conn));
			$row_support_tkt_trans = mysqli_fetch_assoc($rs_support_tkt_trans);
			if($row_support_tkt_trans){
				return $row_support_tkt_trans['remark'];
			}else{
				return false;
			}
		}
		//=====================get single row data end =====================
     // visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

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
    
   
      $qrypro="select product from products where company='".$_SESSION['company']."' order by  LOWER(TRIM(product))";
      $rspro = mysqli_query($conn, $qrypro) or die (mysqli_error($conn));
      $pro='';
      while($rst = mysqli_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
   
   
      $qrytra="select service from services where company='".$_SESSION['company']."'  order by TRIM(service)";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
      }
    
      $qrytra="select sno,email,name from customer where company='".$_SESSION['company']."' and email!='' order by Trim(name)";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
	  
	  
	  

      $assign_to_cust="";
      $assgn="select name, userid,display_username from user where company='".$_SESSION['company']."' and user_status='Active' ORDER BY LOWER(TRIM(display_username)) ASC";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $assign_to_cust.='<option value="'.$assgn2['userid'].'">'.$assgn2['display_username'].'</option>';
      }
	  
	  
	  // $qry_name12 = "select name from user where sno='".$row['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
	// $rs_name12 = mysqli_query($conn, $qry_name12);
	// $row_name12 = mysqli_fetch_array($rs_name12);  
  
 
   // $qry_name123 = "select name from customer where sno='".$row['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
  // $rs_name123 = mysqli_query($conn, $qry_name123);
  // $row_name123 = mysqli_fetch_array($rs_name123);
  
	  $added_by = "";
$added_by_array = array();

$add = "SELECT DISTINCT(add_by) FROM support_tktdetails WHERE company_id='" . $_SESSION['company_id'] . "'";
$add1 = mysqli_query($conn, $add) or die(mysqli_error($conn));

while ($add2 = mysqli_fetch_assoc($add1)) {
    $add_by = $add2['add_by'];
    $name = '';

    // Check in user table
    $qry_name12 = "SELECT name, display_username FROM user WHERE sno='$add_by' AND company_id='" . $_SESSION['company_id'] . "'";
    $rs_name12 = mysqli_query($conn, $qry_name12);
    $row_name12 = mysqli_fetch_array($rs_name12);

    // Check in customer table
    $qry_name123 = "SELECT name FROM customer WHERE sno='$add_by' AND company_id='" . $_SESSION['company_id'] . "'";
    $rs_name123 = mysqli_query($conn, $qry_name123);
    $row_name123 = mysqli_fetch_array($rs_name123);

    if (!empty($row_name12['display_username'])) {
        $name = $row_name12['display_username'];
    } elseif (!empty($row_name123['name'])) {
        $name = $row_name123['name'];
    }

    if ($name != '') {
        $added_by_array[$add_by] = $name;
    }
}

// ✅ Sort alphabetically by name
//asort($added_by_array);
natcasesort($added_by_array);

foreach ($added_by_array as $id => $name) {
    $added_by .= '<option value="' . $id . '">' . $name . '</option>';
}

	  
	  

      $status_ticket="";
      $assgn="select status from support_tktdetails where company_id='".$_SESSION['company_id']."' group by status order by TRIM(status)";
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
   
		$menu_active="today_update_ticket";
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
	  
	  
	  <style>
	  @media screen and (max-width:700px){
		 
	 
	  }
	  

	 
	  </style>
      	  
<style>
    /* Rotating animation */
    @keyframes rotate {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    .rotating {
        animation: rotate 1s linear infinite;
    }
	
</style>
<style>
html body .search_icon_div,
html body #search_icon_div {
    position: absolute !important;
    left: 0 !important;
    right: auto !important;
    top: 100% !important;
    margin-left: 0 !important;
}
html body .search_icon {
    position: relative !important;
    vertical-align: middle !important;
}
</style>


        
        <section class="content-header col-md-12 res_dev">
<?php

//---------------- TODAY UPDATED TICKET FILTER (last_update) ----------------//
if (!empty($_GET['s_update']) && !empty($_GET['e_update'])) {

    $u_start = date("Y-m-d 00:00:00", strtotime($_GET['s_update']));
    $u_end   = date("Y-m-d 23:59:59", strtotime($_GET['e_update']));

    $ticket_update_at = "last_update BETWEEN '$u_start' AND '$u_end'";

} else {

    $today_start = date("Y-m-d 00:00:00");
    $today_end   = date("Y-m-d 23:59:59");

    $ticket_update_at = "last_update BETWEEN '$today_start' AND '$today_end'";
}
//----------------------------------------------------------------------------//

if(isset($_GET['search'])) {
		//visited($_SERVER['REMOTE_ADDR'], 'Searched:Help Desk Management/Searched Ticket List ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

	
		$search_keyword = $_REQUEST["tkt_id"];
$search_flexible = str_replace(' ', '%', $search_keyword);


    $conditions = ["company_id='" . $_SESSION['company_id'] . "'", $ticket_update_at];

    if (!empty($_GET['tkt_id'])) {
        $tkt_id = mysqli_real_escape_string($conn, $_GET['tkt_id']);
        $conditions[] = "tkt_id LIKE '%$search_flexible%' or subject LIKE '%$search_flexible%'";     
    }

    if (!empty($_GET['level'])) {
        $level = mysqli_real_escape_string($conn, $_GET['level']);
        $conditions[] = "level = '$level'";
    }
	
	    if (!empty($_GET['userid'])) {
        $userid = mysqli_real_escape_string($conn, $_GET['userid']);
        $conditions[] = "cust_id LIKE '%$userid%'";
    }
	
	
	 if (!empty($_GET['assign_to'])) {
        $assingto = mysqli_real_escape_string($conn, $_GET['assign_to']);
        $conditions[] = "assign_to LIKE '%$assingto%'";
    }
	
	 if (!empty($_GET['added_by'])) {
        $add_by = mysqli_real_escape_string($conn, $_GET['added_by']);
        $conditions[] = "add_by LIKE '%$add_by%'";
    }

    if (!empty($_GET['service'])) {
        $service = mysqli_real_escape_string($conn, $_GET['service']);
        $conditions[] = "service LIKE '%$service%'";
    }

    $s_date = !empty($_GET['s_date']) ? $_GET['s_date'] : '1970-01-01';
    $e_date = !empty($_GET['e_date']) ? $_GET['e_date'] : date('Y-m-d');
	$formated_sdate=  date("Y-m-d", strtotime($s_date));
	$formated_edate=  date("Y-m-d", strtotime($e_date));

    if (!empty($s_date) && !empty($e_date)) {
        $conditions[] = "DATE(date) BETWEEN '" . mysqli_real_escape_string($conn, $formated_sdate) . "' AND '" . mysqli_real_escape_string($conn, $formated_edate) . "'";
    }

    if (!empty($_GET['status'])) {
        if ($_GET['status'] == 'Pending') {
            $conditions[] = "status IN ('Open','Customer','Pending','Hold','Assigned','Resolved','In Progress','Customer Pending','Rejected','Reopen','Customer Reply','New Open')";
        } else {
            $status = mysqli_real_escape_string($conn, $_GET['status']);
            $conditions[] = "status = '$status'";
        }
    }

    $aaa = "WHERE " . implode(" AND ", $conditions);
} else {
    $aaa = "WHERE company_id='" . $_SESSION['company_id'] . "' AND $ticket_update_at";
}
 


// if(isset($_GET['tkt_id'])){
    // $tkt_id = $_GET['tkt_id'];
// } else {
    // $tkt_id='';
// }

// if(isset($_GET['userid'])){
    // $userid = $_GET['userid'];
// } else {
    // $userid='';
// }

// if(isset($_GET['service'])){
    // $service = $_GET['service'];
// } else {
    // $service='';
// }

// if(isset($_GET['s_date'])){
    // $s_date = date('Y-m-d',strtotime($_GET['s_date']));
// } else {
    // $s_date='';
// }

// if(isset($_GET['e_date'])){
    // $e_date = date('Y-m-d',strtotime($_GET['e_date']));
// } else {
    // $dateto=date('Y-m-d');
    // $e_date = date('Y-m-d');
// }
    
// if(isset($_GET['search'])){
    // if($s_date!='1970-01-01'){
        // $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    // }
    // $ad='';
    // if($_GET['level']){
      // $ad="level='".$_GET['level']."' and ";  
    // }
	 // if($_GET['status']=='Pending'){
         // $ad="status IN ('Open','Customer','Pending','Hold','Assigned','Resolved','In Progress','Customer Pending','Rejected','Reopen','Customer Reply','New Open') and "; 
    // }
    // else if($_GET['status']){
         // $ad="status='".$_GET['status']."' and "; 
    // }
	
	
	 // if($_GET['status']=='Pending'){
         // $ad="status In('Open','Customer Pending','Hold') and "; 
    // }
	
    // $aaa_key="";
    // if($_GET['keyword']){
        // $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   // }
    // $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%'  and $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%' and add_by like '%".$_GET['added_by']."%'";  
// } elseif (isset($_GET['c_search'])) {
    // $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
// } else {
   // $aaa="where company_id='".$_SESSION['company_id']."'";
            
// }


if(logged_userdata('level') == 'user'){
	$aaa .=" and department like '".$user_department."' and esc_lvl like '".$user_esc_lvl."' ";
	if($user_esc_lvl == '2'){
		$aaa .= " and assign_to = '".$_SESSION['user_id']."'";
	}

	if($user_esc_lvl == '3'){
		$aaa .= " and assign_to = '".$_SESSION['user_id']."'";
	}
}
?>
          
           
           
          
        </section>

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

           $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$change = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>
<div class="row">
        <div class="col-md-12 pagination_new">
          <div class="col-md-9 col-sm-7 col-xs-12 no-padding"  style="margin:10px 0;">
            <div class="col-md-2 col-xs-3 ">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-7  col-xs-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Tickets: <?=$a;?>)
            </div>
            <div class="col-md-2  col-xs-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
		 
          <div class="col-md-3 col-sm-5 col-xs-12 text-right" style="padding: 5px 0;">
		  
			<button id="ticket_refresh" style="margin: 0px 4px; width: auto; height: 30px; background-color: #337ab7; border: 4px solid #337ab7; border-radius: 4px;">
				<i class="fa fa-refresh" id="refresh_icon" style="color: white;"></i>
			</button>
			
		  <button id="open_srch"style="margin: 0px 4px;width: auto;height: 30px;background-color:#337ab7;border:4px solid #337ab7;border-radius: 4px;"><i class="fa fa-search" style="color:white;"></i></button> 

          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <!--<li><a href='<?php echo $page_link; ?>add_ticket.php?p=1' 
      onclick='window.open("<?php echo $page_link; ?>add_ticket.php?p=1", "newwindow", "width=1340,height=800"); return false;'> <span class="fa fa-plus"></span> Add New Ticket</a></li>-->
	  
	  <?php if(has_permissions('SD_1')){?>
	  <li>
		<a
		href="javascript:void(0);" 
		title="Track" 
		onclick="openInNewTab('<?php echo $page_link; ?>add_ticket.php?p=1')">
	  
      <span class="fa fa-plus"></span> Add New Ticket</a>
   </a>
	  </li>
	  <?php } ?>
	  
            <li>
            <form action="support_ticket_export.php" method="get" enctype="multipart/form-data">
                <input name="tkt_id" value="<?php echo $_GET['tkt_id']; ?>" type="hidden">
                <input name="userid" value="<?php echo $_GET['userid']; ?>" type="hidden">
                <input name="added_by" value="<?php echo $_GET['added_by']; ?>" type="hidden">
                <input name="assign_to" value="<?php echo $_GET['assign_to']; ?>" type="hidden">
                <input name="level" value="<?php echo $_GET['level']; ?>" type="hidden">
                <input name="status" value="<?php echo $_GET['status']; ?>" type="hidden">
                <input name="service" value="<?php echo $_GET['service']; ?>" type="hidden">
                <input name="s_date" value="<?php echo $_GET['s_date']; ?>" type="hidden">
                <input name="e_date" value="<?php echo $_GET['e_date']; ?>" type="hidden">

                <!--<input name="userid" value="'.$_GET['userid'].'" type="hidden">
                <input name="mobile" value="'.$_GET['mobile'].'" type="hidden">-->
                <button type="submit" class="btn_download" value="Export Customer Details" name="export"><i
                        class="fa fa-download"></i> Download Tickets</button>
            </form>
               
            
            </li>
          </ul>
          </div>
		  
		     <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
			 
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
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'today_update_ticket'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'today_update_ticket' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','today_update_ticket', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('today_update_ticket.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'today_update_ticket'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>
<div class="row">
        <div class="col-md-12">
          <section class="search" id="hideshow"> 
          
            <form method="get" action="today_update_ticket.php?p=1" name="seach-box" id="search-box">
             <!-- <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>-->
                    <input type="hidden" name="p" value="1">
              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Search by keywords">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics">
                    <option selected disabled>Select Customer Name</option><?php echo $cus ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control" placeholder="Bank Details">
                    <option selected disabled>Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <?php } ?>
			   <?php if( in_array('8', $searchFiels)){ ?>
			   <div class="col-md-2 no-padding-left">
               <div class="form-group">
                  <select name="added_by" class="form-control js-example-diacritics">
                    <option selected disabled>Added By</option>
                    <?php echo $added_by ?> 
                  </select>
                </div> 
              </div>
			   <?php } ?>
              
              <?php if( in_array('4', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="assign_to" class="form-control js-example-diacritics">
                    <option selected disabled>Select Assignee Name</option>
                    <option value="Not Assigned">Not Assigned</option>
                    <?php echo $assign_to_cust ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('5', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics" placeholder="Select Status" name="status" >
                    <option selected disabled>Select Status</option>
					 <option value="Pending">Pending</option> 
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>
			  
			   <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics" name="level" >
                    <option selected disabled>Select Priority Level</option>
                      <?php echo display_priority($_SESSION['company_id'])?>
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

              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input class="form-control" type="text" name="s_update" id="s_update" autocomplete="off" placeholder="Ticket Updated From">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input class="form-control" type="text" name="e_update" id="e_update" autocomplete="off" placeholder="Ticket Updated To">
                </div>
              </div>

              <div class="col-md-2 no-padding-left">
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
                  <input type="submit" name="search" value="Filter" class="btn blue" id="filter">
             </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Customer Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="8" <?php if( in_array('8', $searchFiels)){ echo "checked"; }?>> Added By</label></li>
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
        </div>

		<style>
		@media screen and (max-width:768px){
			
				#table-margin{
					padding-right: 0px;
					padding-left: 0px;
				}
			}
		
		
		</style>
    
        <section class="cus-list">
          <div class="container-fluid" id="table-margin">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary" style="margin-top:10px" >
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Today Updated Ticket  </h4>
                    </div>
					 <div class="caption pull-right">
                      <h4 class="box-title">Total Tickets: <?php echo $a;?> </h4>
                    </div>
                    
                    <?php
                    $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    
                  </div>
                  
<!--start code for delete records ajax-->                            



<!--end code for delete records ajax-->
                            
                          <div class="box-body">
                                <div class="table-scrollable" >
                                    <table class="table table-hover">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID</th>
                                          <th>Customer Name</th>
                                    <!--  <th>Agent Name</th>-->
                                          <th>SPOC Person Name</th>
                                          <th>Added By</th>
                                          <th>Assignee Name</th>
                                          <th>Department</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Ageing (in days)</th>
                                          <th>Date Opened</th>
										  <th>Last Updated</th>
                                          <th>Closed Date</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php

     $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit $s,$r_page";  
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
	
	//ageing calculation
										$ticket_add_date = $row['date']; 
										$status = $row['status'];
										$closed_date = $row['closed_date'] ?? null; 

$ticket_add_date_dt = new DateTime($ticket_add_date);

if ($status !== 'Closed') {
    $end_date = new DateTime();
} else {
    $end_date = new DateTime($closed_date);
}

$interval = $end_date->diff($ticket_add_date_dt);
$ageing_days = $interval->days; 

  $qry_name = "select name, userid,contact from customer where 1 and (email='".$row['cust_id']."' OR authority_email = '".$row['cust_id']."') AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
  
	$qry_name12 = "select name,display_username from user where sno='".$row['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
	$rs_name12 = mysqli_query($conn, $qry_name12);
	$row_name12 = mysqli_fetch_array($rs_name12);  
  
 
	$qry_name78 = "select name,display_username from user where userid='".$row['assign_to']."' AND company_id = '".$_SESSION['company_id']."'";
	$rs_name78 = mysqli_query($conn, $qry_name78);
	$row_name78 = mysqli_fetch_array($rs_name78);         
  
  
 
   $qry_name123 = "select name from customer where sno='".$row['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
  $rs_name123 = mysqli_query($conn, $qry_name123);
  $row_name123 = mysqli_fetch_array($rs_name123);



  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];
  $cutomer_contact = $row_name['contact'];

  $department = display_department_name($row['department']);
  $subject = $row['subject'];
  $status = $row['status'];
  
  $level = display_priority_name($row['level']);
  
  
 
		$date_opened = formatDateByCompany($row['date']);
		$hasTime = (date('H:i:s', strtotime($row['date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $date_opened)) {
    $date_opened .= ' ' . date('H:i:s A', strtotime($row['date']));
}

$last_update = formatDateByCompany($row['last_update']);
		$hasTime = (date('H:i:s', strtotime($row['last_update'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $last_update)) {
    $last_update .= ' ' . date('H:i:s', strtotime($row['last_update']));
}


$closed_date = formatDateByCompany($row['closed_date']);
		$hasTime = (date('H:i:s', strtotime($row['closed_date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $closed_date)) {
    $closed_date .= ' ' . date('H:i:s', strtotime($row['closed_date']));
}



  $tkt_id = $row['tkt_id'];
  ?>
  <tr>
    <td class="text-center"><?=$tkt_id;?></td>
    <td><?=mb_substr($customer_name,0,17);?></td>
    <td><?=$contact_person;?></td>
    <td>
	<?php  
	if($row_name12['display_username']!=''){
		echo $row_name12['display_username'];
	}
	elseif($row_name123['name']!=''){
		echo $row_name123['name'];
	}
	else{
		echo '--';     
	}
	
	if($row['email_date_check']){
		echo " (E-Ticket)";
	}
	?>
	
	
	</td>
    <td>
	<?php
	if($row_name78['display_username']!=''){
		echo $row_name78['display_username'];
	}
	else{
		echo "Not Assigned";      
	}
	
	?>          
	</td>
    <td><?=$department;?></td>
		<td><a href="javascript:void(0);" title="<?=$subject?>" onclick="openInNewTab('edit_ticket.php?id=<?=$tkt_id;?>');">
		<b><?=mb_substr($subject, 0, 25);?></b>
	</a></td>
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td style="text-align: center;"><span class='active'><?=$ageing_days?></span></td>
    <td><?=$date_opened;?></td>
	
	<td><?=$last_update;?></td>
	<td><?php
if($row['closed_date']=='0000-00-00 00:00:00' or $row['closed_date']==''){
	echo '--';
}
else{
	echo $closed_date;
}
	?></td>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id;?>">
        <li><a href="javascript:void(0);" onclick="openInNewTab('edit_ticket.php?id=<?=$tkt_id;?>');" class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
		<!--<li> <?php echo"<a class=''  href='lead_chat_bot.php?id=" . $cutomer_contact . "&person_name=".$customer_name."' title='Add Log'><i class='fa fa-whatsapp'></i> Whatsapp Chat</a>";?></li>-->
		
		<li>
  <?php
    echo "<a class='' href='javascript:void(0)' onclick=\"openInNewTab('lead_chat_bot.php?id={$cutomer_contact}&person_name={$customer_name}')\" title='Add Log'><i class='fa fa-whatsapp'></i> Whatsapp Chat</a>";
  ?>
</li>   

		
		
        <li><a href='delete_ticket.php?id=<?=$tkt_id;?>' title='Click To Delete' class='' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li>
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
  
    $(document).on("click", function(e) {
    if (!$(e.target).closest('.tbl_actn_btn, .tbl_actn_btn_menu').length) {
        $(".tbl_actn_btn_menu").slideUp("slow");
    }
}); 

  
</script>
<script>
    function refreshTickets() {
        const button = document.getElementById("ticket_refresh");
        const icon = document.getElementById("refresh_icon");

        // Disable button and add rotating animation
        button.classList.add("disabled");
        icon.classList.add("rotating");

        // Trigger the URL request
        fetch("<?= ADMIN_URL?>/recive_mail_zapier.php")
            .then((response) => {
                if (response.ok) {
                    return response.text(); // Process response if needed
                } else {
                    throw new Error("Failed to refresh");
                }
            })
            .then((data) => {
                console.log("Refresh completed:", data);
                // Refresh the page after execution
                location.reload();
            })
            .catch((error) => {
                console.error("Error during refresh:", error);
            })
            .finally(() => {
                // Remove rotating animation and enable button
                icon.classList.remove("rotating");
                button.classList.remove("disabled");
            });
    }

    // Manual click listener
    document.getElementById("ticket_refresh").addEventListener("click", refreshTickets);

    // Auto refresh every 15 minutes (900,000 milliseconds)
    setInterval(refreshTickets, 900000);
</script>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL; ?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(function () {
        var today = moment();

        $("#s_update").datetimepicker({
            format: 'DD-MM-YYYY',
            defaultDate: today,
            maxDate: today
        });

        $("#e_update").datetimepicker({
            format: 'DD-MM-YYYY',
            defaultDate: today,
            maxDate: today
        });
    });
</script>

