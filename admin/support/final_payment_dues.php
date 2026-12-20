
<?php
include_once('chklogin.php');

  if ($val==1)
    {
		 // ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
				
// function fetchAMCValue($customer_name, $tkt_id, $sub_ticket,$script_id) {
    // global $conn;
    // $amc_value = '';
	// $amc_id='';
	 // $milestones = []; 
     // $tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id));
    // if ($tkt_text_val) { 
		// $query = "SELECT sno,receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
        // $result = mysqli_query($conn,$query);
        // $row = mysqli_fetch_assoc($result);
        // $amc_value = $row ? $row['receivable_amt'] : '';
        // $amc_id = $row ? $row['sno'] : '';
    // }
    // if ($script_id) {
        // $qry_milestone = "SELECT milestone_date, milestone_stage, milestone_amount 
                          // FROM stage_milestone 
                          // WHERE agreement_id = '$script_id'";
						  
						  
                          
        // $rowre_milestone = mysqli_query($conn, $qry_milestone);
        
        // while ($milestone_data = mysqli_fetch_assoc($rowre_milestone)) {
            // $milestones[] = [
                // 'milestone_date' => $milestone_data['milestone_date'],
                // 'milestone_stage' => $milestone_data['milestone_stage'],
                // 'milestone_amount' => $milestone_data['milestone_amount'],
            // ];
        // }
    // }
    

    // return [
        // 'amc_value' => $amc_value,
        // 'milestones' => $milestones, 
    // ];
// }

$milestoneData = array();

$qry_milestone = "
    SELECT agreement_id,
           milestone_date,
           milestone_stage,
           milestone_amount
    FROM stage_milestone
";

$rs_milestone = mysqli_query($conn,$qry_milestone);

while($r = mysqli_fetch_assoc($rs_milestone)){

    $milestoneData[$r['agreement_id']][] = array(

        'milestone_date'   => $r['milestone_date'],
        'milestone_stage'  => $r['milestone_stage'],
        'milestone_amount' => $r['milestone_amount']
    );
}


$contractData = array();

$qry_contract = "
    SELECT distributor,
           sub_contract,
           receivable_amt,
           sno
    FROM contract
    WHERE company='".$_SESSION['company']."'
    ORDER BY sno DESC
";

$rs_contract = mysqli_query($conn,$qry_contract);

while($row_contract = mysqli_fetch_assoc($rs_contract)){

    $tkt_text = trim(
        preg_replace(
            "/[0-9]/",
            "",
            $row_contract['sub_contract']
        )
    );

    $contractData[
        $row_contract['distributor']
    ][
        $tkt_text
    ][] = array(

        'receivable_amt' => $row_contract['receivable_amt'],
        'sno'            => $row_contract['sno']
    );
}


function fetchAMCValue1($customer_name, $tkt_id, $sub_ticket, $script_id) {

    global $contractData, $milestoneData;

    $amc_value = '';
    $amc_id = '';
    $milestones = array();

    $tkt_text_val = trim(
        preg_replace("/[0-9]/", "", $tkt_id)
    );

    /* ================= AMC VALUE ================= */

    if(
        isset(
            $contractData[$customer_name][$tkt_text_val]
        )
    ){

        $contract_row =
            $contractData[$customer_name][$tkt_text_val][0];

        $amc_value = $contract_row['receivable_amt'];
        $amc_id    = $contract_row['sno'];
    }

    /* ================= MILESTONES ================= */

    if ($script_id) {

        $milestones = isset($milestoneData[$script_id])
            ? $milestoneData[$script_id]
            : array();
    }

    return array(

        'amc_value' => $amc_value,
        'milestones' => $milestones

    );
}



/* ================= FUNCTION ================= */

function fetchAMCValue($customer_name, $tkt_id, $sub_ticket, $script_id)
{
    global $contractData, $milestoneData;

    $amc_value = '';
    $amc_id = '';
    $milestones = array();

    $tkt_text_val = strtoupper(
        preg_replace('/[0-9\s]+/', '', trim($tkt_id))
    );

    /* ================= AMC VALUE ================= */

    if ($tkt_text_val != '' && preg_match('/^[A-Z]+$/', $tkt_text_val)) {

        $pattern = '/^[0-9\s]*'
                 . $tkt_text_val
                 . '[0-9\s]*$/iD';

        foreach ($contractData as $row) {

            if (
                $row['distributor'] == $customer_name
                && preg_match($pattern, trim($row['sub_contract']))
            ) {

                $amc_value = $row['receivable_amt'];
                $amc_id = $row['sno'];

                // Preload is ordered by sno DESC: first match is latest.
                break;
            }
        }
    }

    /* ================= MILESTONES ================= */

    if ($script_id) {

        $milestones = isset($milestoneData[$script_id])
            ? $milestoneData[$script_id]
            : array();
    }

    /* ================= RETURN ================= */

    return array(
        'amc_value'  => $amc_value,
        'milestones' => $milestones
    );
}

// function creator_name($sno){
	// global $conn;
	// $query = "SELECT userid FROM user WHERE sno = '$sno' AND company_id = '" . $_SESSION['company_id'] . "' ORDER BY sno DESC LIMIT 1";
	// $result = mysqli_query($conn,$query);
	// $row = mysqli_fetch_assoc($result);
	// if($row){
		// return display_usernamebyuserid($row['userid']);
	// }else{
		// return '';
	// }
// }

$creatorArr = array();

$qryUser = "
    SELECT sno, userid
    FROM user
    WHERE company_id = '".$_SESSION['company_id']."'
";

$rsUser = mysqli_query($conn, $qryUser);

while($rowUser = mysqli_fetch_assoc($rsUser)){

    $creatorArr[$rowUser['sno']] = display_usernamebyuserid($rowUser['userid']);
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
		
		$qrycat = "SELECT DISTINCT cruent_status FROM stage_status_log WHERE status_type = '0' AND stage_number = '7' AND cruent_status IS NOT NULL AND cruent_status != ''";
$rscat = mysqli_query($conn, $qrycat) or die(mysqli_error($conn));
$stage7 = '';
$selected_stage7 = isset($_GET['stage7']) ? $_GET['stage7'] : '';
while ($data = mysqli_fetch_array($rscat)) {
    $selected = ($data['cruent_status'] == $selected_stage7) ? 'selected' : '';
    $stage7 .= '<option value="' . $data['cruent_status'] . '" ' . $selected . '>' . $data['cruent_status'] . '</option>';
}     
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
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    }
    $ad='';
    if($_GET['level']){
      $ad="level='".$_GET['level']."' and ";  
    }
   if ($_GET['stage7']) {
    $status = mysqli_real_escape_string($conn, $_GET['stage7']);
    $ad = "tkt_id IN (
                SELECT DISTINCT s.ticket_id 
                FROM stage_status_log AS s
                JOIN (
                    SELECT ticket_id, MAX(id) AS max_id
                    FROM stage_status_log
                    WHERE stage_number = '7' AND status_type = '0' 
                    AND cruent_status = '$status' 
                    AND cruent_status != ''
                    GROUP BY ticket_id
                ) AS latest ON s.ticket_id = latest.ticket_id AND s.id = latest.max_id
            ) AND ";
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
            $r_page = "500"; 
        }
        $qrytrans="SELECT COUNT(*) as total FROM support_tktdetails $aaa";
		$data = mysqli_query($conn, $qrytrans);
		$row_total = mysqli_fetch_assoc($data);
        $a = $row_total['total'];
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
            <form action="list_ticket_export_new.php" method="post" enctype="multipart/form-data">
                <input name="aaa" value="<?php echo $aaa; ?>" type="hidden">
                <button type="submit" class="btn_download" value="Export Customer Details" name="export">
					<i class="fa fa-download"></i> Download Tickets
				</button>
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
          
            <form method="get" action="final_payment_dues.php?p=1" name="seach-box" id="search-box">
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
               
                  <select name="assign_to" class="select2 form-control js-example-diacritics">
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
                  <select class="form-control js-example-diacritics" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>
			  
			   <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage7" id="stage7" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 7</option><?php echo $stage7; ?>
                  </select>
                </div>
              </div>
              
              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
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

    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Revenue Dues</h4>
                    </div>
                    
                    <?php
                $qry_total = "SELECT COUNT(*) as total FROM support_tktdetails $aaa";
				$data = mysqli_query($conn, $qry_total);
				$row_total = mysqli_fetch_assoc($data);
				$total_records = $row_total['total'];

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
                                      <table id="ticketTable" class="table table-hover table-bordered">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID   </th>
                                          <th>Customer Name</th>
										  <th>AMC Contract</th>
                                          <th>Bill Amt</th>
                                          <th>Rcvd Amt</th>	
                                          <th>Department</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Stage 7</th>
                                          <th>Date Opened</th>
                                          <th>Creator</th>
                                          <th>Assignee</th>
                                          <th>Case Type</th>
                                          <th>Milestone Date</th>
                                          <th>Milestone Stage</th>
                                          <th>Milestone Amt.</th> 
                                          <th>Total Milestone Amt.</th> 
                                          <th>Milestone Due</th> 
                                          <th>Milestone not due</th> 
                                          <th>Milestone Received</th>
                                          <th>Milestone Balance Amount</th>
                                          <th>Total Balance Receivable</th>
                                          <th>Final Payment Dues</th>
                                          <th>Payment Received Till Date</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php  

$caseTypeData = array();

$qry_case_type = "
    SELECT sno,case_type_n
    FROM agreement_variable
";

$rs_case_type = mysqli_query($conn,$qry_case_type);

while($row_case_type = mysqli_fetch_assoc($rs_case_type)){

    $caseTypeData[$row_case_type['sno']] =
        $row_case_type['case_type_n'];
}


	$milestoneData = array();

				$qry = "SELECT agreement_id,
							   milestone_date,
							   milestone_stage,
							   milestone_amount
						FROM stage_milestone";

				$rs = mysqli_query($conn,$qry);

				while($r = mysqli_fetch_assoc($rs)){

					$milestoneData[$r['agreement_id']][] = array(

						'milestone_date1'   => $r['milestone_date'],
						'milestone_stage1'  => $r['milestone_stage'],
						'milestone_amount1' => $r['milestone_amount']
					);
				}


//get customers 
			$customerData = array();

			$qry = "SELECT email,name,userid
					FROM customer
					WHERE company_id='".$_SESSION['company_id']."'";

			$rs = mysqli_query($conn,$qry);

			while($r = mysqli_fetch_assoc($rs)){

				$customerData[$r['email']] = $r;
			}
			
			//end customers 
			
			
			$invoiceBalanceData = array();
$totalGSTData = array();

$qry_sales = "
    SELECT ticket_id,
           amt,
           dis_amt,
           cgst_amt,
           sgst_amt,
           igst_amt
    FROM sales_pre
    WHERE company_id='".$_SESSION['company_id']."'
";

$rs_sales = mysqli_query($conn,$qry_sales);

while($row_sales = mysqli_fetch_assoc($rs_sales)){

    $ticket_id = trim($row_sales['ticket_id']);

    if(!isset($invoiceBalanceData[$ticket_id])){

        $invoiceBalanceData[$ticket_id] = 0;
    }

    if(!isset($totalGSTData[$ticket_id])){

        $totalGSTData[$ticket_id] = 0;
    }

    // invoice balance
    $invoiceBalanceData[$ticket_id] +=
        ($row_sales['amt'] - $row_sales['dis_amt']);

    // total gst
    $totalGSTData[$ticket_id] +=
        (
            $row_sales['cgst_amt']
            +
            $row_sales['sgst_amt']
            +
            $row_sales['igst_amt']
        );
}



/* ================= BANK BALANCE PRELOAD ================= */

$bankBalanceData = array();

$qry_bank = "
    SELECT ticket_id,
           credit
    FROM bank_trans_with_ticket
    WHERE company='".$_SESSION['company']."'
";

$rs_bank = mysqli_query($conn,$qry_bank);

while($row_bank = mysqli_fetch_assoc($rs_bank)){

    $ticket_id = trim($row_bank['ticket_id']);

    if(!isset($bankBalanceData[$ticket_id])){

        $bankBalanceData[$ticket_id] = 0;
    }

    $bankBalanceData[$ticket_id] += $row_bank['credit'];
}



$finalDueData = array();

				$qry_final_due = "
					SELECT ticket_id
					FROM stage_status_log
					WHERE stage_number = '7' AND status_type = '0'
					AND (
						cruent_status = 'LOC RECEIVED'
						OR cruent_status = 'CREDITED'
					)
				";

				$rs_final_due = mysqli_query($conn, $qry_final_due);

				while($row_final_due = mysqli_fetch_assoc($rs_final_due)){

					$finalDueData[$row_final_due['ticket_id']] = 1;
				}
				
				
				
				/* =========================
   LATEST STAGE LOG DATA
========================= */
						$latestStageLog = array();

						$qry_stage = "
							SELECT *
							FROM stage_status_log where status_type = '0'
							ORDER BY id DESC
						";

						$rs_stage = mysqli_query($conn, $qry_stage);

						while($row_stage = mysqli_fetch_assoc($rs_stage)){

							$ticket_id = $row_stage['ticket_id'];

							// if stage7 filter applied
							if(!empty($_GET['stage7'])){

								if(
									$row_stage['stage_number'] == '7'
									&&
									$row_stage['cruent_status'] == $_GET['stage7']
								){

									if(!isset($latestStageLog[$ticket_id])){

										$latestStageLog[$ticket_id] = $row_stage;
									}
								}

							}else{

								// normal latest row
								if(!isset($latestStageLog[$ticket_id])){

									$latestStageLog[$ticket_id] = $row_stage;
								}
							}
						}
						
						//end 
						
						
						$customerPendingData = array();

$qry_stage_log = "
    SELECT ticket_id,
           cruent_status
    FROM stage_status_log
    WHERE stage_number = '2' AND status_type = '0'
";

$rs_stage_log = mysqli_query($conn,$qry_stage_log);

while($row_stage_log = mysqli_fetch_assoc($rs_stage_log)){

    if(

        $row_stage_log['cruent_status'] == 'CUSTOMER PENDING'
        ||

        $row_stage_log['cruent_status'] == 'CP (7 Days)'
        ||

        $row_stage_log['cruent_status'] == 'CP (15 Days)'
        ||

        $row_stage_log['cruent_status'] == 'CP (30 Days)'
        ||

        $row_stage_log['cruent_status'] == 'CP (60 Days)'

    ){

        $customerPendingData[
            $row_stage_log['ticket_id']
        ] = 1;
    }
}

  
 $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC ";
 // $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC ";  
//echo $qrytrans;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
	
	//case type 
	// $qry_casetype= "select case_type_n from agreement_variable where sno='".$row['script_id']."'";
	// $rowre_casetype= mysqli_query($conn, $qry_casetype);
	// $row_casetype= mysqli_fetch_assoc($rowre_casetype);
	// $case_type= $row_casetype['case_type_n'];
	
	$case_type = isset($caseTypeData[$row['script_id']])
    ? $caseTypeData[$row['script_id']]
    : '';
	//endcasetype
	
	
	
$milestones123 = isset($milestoneData[$row['script_id']])
    ? $milestoneData[$row['script_id']]
    : array();
	
	
	
	$ticket_id = $row['tkt_id'];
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

  // $qry_name = "select name, userid from customer where email='".$row['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  // $rs_name = mysqli_query($conn, $qry_name);
  // $row_name = mysqli_fetch_array($rs_name);
  
  $customer_name = $customerData[$row['cust_id']]['name'];
  $contact_person = $customerData[$row['cust_id']]['userid'];
  
 $tkt_id1 = $row['tkt_id'];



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


		$invoice_blance = isset($invoiceBalanceData[$tkt_id])
    ? $invoiceBalanceData[$tkt_id]
    : 0;

$total_gst = isset($totalGSTData[$tkt_id])
    ? $totalGSTData[$tkt_id]
    : 0;


  



$bank_trans_blance = isset($bankBalanceData[$tkt_id])
    ? $bankBalanceData[$tkt_id]
    : 0;



if($bank_trans_blance > $total_gst){
	$bank_trans_blance = $bank_trans_blance - $total_gst;
}
	$tkt_text_val = preg_replace("/[0-9]/", "", $tkt_id);


$row_stage = isset($latestStageLog[$ticket_id])
    ? $latestStageLog[$ticket_id]
    : array();


 $datass = fetchAMCValue($customer_name, $tkt_id, '',$row['script_id']);
    $amc_value = htmlspecialchars($datass['amc_value']);
    // $milestones = $datass['milestones'];


					$final_payment_due = 0;

			if(isset($finalDueData[$ticket_id])){

				$final_payment_due =
					$amc_value - $bank_trans_blance;
			}

			if($final_payment_due > 0){

  ?>
  <tr>



    <td class="text-center"><?=$tkt_id;?>  </td>
    <td><?=mb_substr($customer_name,0,17);?></td>
<td><?= $amc_value?></td>




    <td><?=$invoice_blance;?></td>
    <td><?=$bank_trans_blance;?></td>
	
    <!-- <td><?=$contact_person;?></td>-->
    <td><?=$department;?></td>
    <!-- <td><a href="edit_ticket.php?id=<?=$tkt_id1;?>"><b><?=mb_substr($subject,0,25);?></b></a></td>-->
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td><?= ($row_stage['stage_number'] == '7') ? $row_stage['cruent_status'] : '';?></td>
    <td><?=$date;?></td> 
   <td>
    <?= isset($creatorArr[$row['add_by']]) 
        ? $creatorArr[$row['add_by']] 
        : ''; ?>
</td>
    <td><?= display_usernamebyuserid($row['assign_to']);?></td>
    <td><?=$case_type;?></td>
	
    <td>
        <ul>
            <?php foreach ($milestones123 as $milestone): ?>
                <li><?= htmlspecialchars($milestone['milestone_date1']) ?></li>
            <?php endforeach; ?>
        </ul>
    </td>
    <td>
        <ul>
            <?php foreach ($milestones123 as $milestone): ?>
                <li><?= htmlspecialchars($milestone['milestone_stage1']) ?></li>
            <?php endforeach; ?>
        </ul>
    </td>
    <td>
        <ul>
            <?php 
				$milestone_amt_due = 0;
				$milestone_not_due = 0;
				$total_milestone = 0;
				$milestone_received = 0;
				$milestone_not_received = 0;
				$original_date = $row['date']; // e.g. "2025-08-13"
				$after_30days = date('Y-m-d', strtotime($original_date . ' +30 days'));
				$after_60days = date('Y-m-d', strtotime($original_date . ' +60 days'));
				$after_90days = date('Y-m-d', strtotime($original_date . ' +90 days'));
				foreach ($milestones123 as $milestone): 
					$total_milestone += $milestone['milestone_amount1'];
				if($milestone['milestone_stage1'] == 'ISR Forms'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'CUSTOMER PENDING' OR cruent_status = 'CP (7 Days)' OR cruent_status = 'CP (15 Days)' OR cruent_status = 'CP (30 Days)' OR cruent_status = 'CP (60 Days)' )";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
				
					// if(!empty($row_stage_log) ){
						// $milestone_amt_due += $milestone['milestone_amount1'];
					// }else{
						// $milestone_not_due += $milestone['milestone_amount1'];
					// }
					
					if(isset($customerPendingData[$ticket_id])){

					$milestone_amt_due +=
						$milestone['milestone_amount1'];

				}else{

					$milestone_not_due +=
						$milestone['milestone_amount1'];
				}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'ISR Forms' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'ISR Forms' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
					
				}else if($milestone['milestone_stage1'] == 'RTA Confirmation'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'DONE' )";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'RTA Confirmation' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
							if($row_ml_rc){
						   
							$taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		
							}else{
								$milestone_not_received += $milestone['milestone_amount1'];	
							}
						}
					//=======milestone received or not ==============//
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'RTA Confirmation' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
							if($row_ml_rc){
						   
							$taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		
							}else{
								$milestone_not_received += $milestone['milestone_amount1'];	
							}
						}
					//=======milestone received or not ==============//
					
					
				}else if($milestone['milestone_stage1'] == 'SRN Filing'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'VR PENDING')";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Filing' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone received or not ==============//
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Filing' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone received or not ==============//
					
				}else if($milestone['milestone_stage1'] == 'SRN Approved'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 6 AND ticket_id = '$ticket_id' AND (cruent_status = 'APPROVED')";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Approved' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Approved' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					 
				}else if($milestone['milestone_stage1'] == 'Within 30 Days'){
					 
					if(date('Y-m-d') > $after_30days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 30 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
						   if($row_ml_rc){
							   
							   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
								$gst = $row_ml_rc['credit'] - $taxable;

								$milestone_received += $taxable;			
							}else{
								$milestone_not_received += $milestone['milestone_amount1'];	
							}
						}
					//=======milestone received or not ==============//
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 30 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
						   if($row_ml_rc){
							   
							   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
								$gst = $row_ml_rc['credit'] - $taxable;

								$milestone_received += $taxable;			
							}else{
								$milestone_not_received += $milestone['milestone_amount1'];	
							}
						}
					//=======milestone received or not ==============//
					
				}else if($milestone['milestone_stage1'] == 'Within 60 Days'){
					if(date('Y-m-d') > $after_60days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 60 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
						   if($row_ml_rc){
							   
							   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
								$gst = $row_ml_rc['credit'] - $taxable;

								$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	  
						}
					}
					//=======milestone received or not ==============//
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 60 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
						   if($row_ml_rc){
							   
							   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
								$gst = $row_ml_rc['credit'] - $taxable;

								$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	  
						}
					}
					//=======milestone received or not ==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 90 Days'){ 
					 if(date('Y-m-d') > $after_90days){ 
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 90 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
					//=======milestone received or not ==============// 
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 90 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 120 Days'){ 
					 if(date('Y-m-d') > $after_120days){ 
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 120 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
					//=======milestone received or not ==============// 
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 120 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 150 Days'){ 
					 if(date('Y-m-d') > $after_150days){ 
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 150 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
					//=======milestone received or not ==============// 
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 150 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 180 Days'){ 
					 if(date('Y-m-d') > $after_180days){ 
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 180 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
					//=======milestone received or not ==============// 
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 180 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					
				}
				?>
                <li><?= htmlspecialchars($milestone['milestone_amount1']) ?></li>
            <?php endforeach; ?>
        </ul>
    </td>
    <td>
		<?= $total_milestone ?>
    </td>
    <td>
		<?= $milestone_amt_due ?>
    </td>
    <td>
		<?= $milestone_not_due ?>
    </td>
	<td><?= $milestone_received?></td>
	<td><?php  $balance = round($milestone_amt_due - $milestone_received, 2); echo ($balance > 0) ? $balance : 0;   ?></td> 
    <td>
		<?= $amc_value-$bank_trans_blance ?>
    </td>
	<td>
		<?php 
		echo $final_payment_due;	
		?>
	</td>
	<td><?= $bank_trans_blance?></td>

    <!--<td> <input type="date" name="next_follow_up_date" id="next_follow_up_date" value="<?=$next_follow_up_date;?>" onchange="next_follow_up_date(this.value,<?=$row['tkt_id'];?>)">  </td>-->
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
}

?>

                       
                           </tbody>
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
 
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {

    $('#ticketTable').DataTable({
        "pageLength": 15,
        "scrollX": true,
        "ordering": true,
        "searching": true,
        "paging": true,
        "lengthMenu": [[15, 25, 50, 100], [15, 25, 50, 100]]
    });

});
</script>
 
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