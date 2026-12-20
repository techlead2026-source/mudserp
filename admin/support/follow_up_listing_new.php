<?php
include_once('chklogin.php');

  if ($val==1)
    {
      function followupInput($name)
      {
          return isset($_GET[$name]) && is_string($_GET[$name]) ? trim($_GET[$name]) : '';
      }

      function followupHtml($value)
      {
          return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
      }

      function followupDate($value)
      {
          foreach (array('d-m-Y', 'Y-m-d') as $format) {
              $date = DateTime::createFromFormat('!'.$format, $value);
              if ($date && $date->format($format) === $value) {
                  return $date;
              }
          }
          return null;
      }

      function followupOption($value, $label, $selected)
      {
          return '<option value="'.followupHtml($value).'"'
              . ((string) $value === $selected ? ' selected' : '')
              . '>'.followupHtml($label).'</option>';
      }

      $companyId = (int) $_SESSION['company_id'];
      $today = new DateTime('today', new DateTimeZone('Asia/Kolkata'));
      $tomorrow = clone $today;
      $tomorrow->modify('+1 day');

      $filters = array();
      foreach (array('keyword', 'tkt_id', 'userid', 'service', 'assign_to', 'status', 'level', 's_date', 'e_date') as $name) {
          $filters[$name] = followupInput($name);
      }

      $conditions = array(
          "company_id = ".$companyId,
          "next_follow_up_date >= '1000-01-01'",
          "next_follow_up_date < '".$tomorrow->format('Y-m-d')."'"
      );

      foreach (array('userid' => 'cust_id', 'service' => 'service', 'assign_to' => 'assign_to', 'status' => 'status', 'level' => 'level') as $name => $column) {
          if ($filters[$name] !== '') {
              $conditions[] = $column." = '".mysqli_real_escape_string($conn, $filters[$name])."'";
          }
      }

      foreach (array('keyword', 'tkt_id') as $name) {
          if ($filters[$name] === '') {
              continue;
          }

          $literal = strtr($filters[$name], array('!' => '!!', '%' => '!%', '_' => '!_'));
          $match = " LIKE '%".mysqli_real_escape_string($conn, $literal)."%' ESCAPE '!'";
          $ticketIdMatch = "tkt_id".$match." OR sub_ticket".$match
              ." OR CONCAT(tkt_id, sub_ticket)".$match;
          $conditions[] = $name === 'keyword'
              ? "(".$ticketIdMatch." OR service".$match." OR subject".$match." OR EXISTS (SELECT 1 FROM customer c WHERE c.email = t.cust_id AND c.company_id = t.company_id AND c.name".$match."))"
              : "(".$ticketIdMatch.")";
      }

      $startDate = followupDate($filters['s_date']);
      $endDate = followupDate($filters['e_date']);
      $dateFilterError = '';
      if (($filters['s_date'] !== '' && !$startDate) || ($filters['e_date'] !== '' && !$endDate)) {
          $dateFilterError = 'Enter follow-up dates in DD-MM-YYYY format.';
      } elseif ($startDate && $endDate && $startDate > $endDate) {
          $dateFilterError = 'Start Date must be on or before End Date.';
      }

      if ($dateFilterError !== '') {
          $conditions[] = '1 = 0';
      } else {
          if ($startDate) {
              $conditions[] = "next_follow_up_date >= '".$startDate->format('Y-m-d')."'";
          }
          if ($endDate && $endDate->format('Y-m-d') < $today->format('Y-m-d')) {
              $endDate->modify('+1 day');
              $conditions[] = "next_follow_up_date < '".$endDate->format('Y-m-d')."'";
          }
      }

      $aaa = implode(' AND ', $conditions);
      $requestedPageSize = followupInput('r_page');
      $r_page = in_array($requestedPageSize, array('15', '30', '50'), true) ? (int) $requestedPageSize : 15;

      if (followupInput('export') === '1') {
          $exportQuery = "SELECT t.tkt_id, t.sub_ticket, t.cust_id, t.assign_to, t.department,
                                 t.service, t.subject, t.status, t.level, t.date,
                                 t.prev_follow_up_date, t.next_follow_up_date
                          FROM support_tktdetails t
                          WHERE $aaa
                          ORDER BY t.next_follow_up_date ASC, t.tkt_id DESC";
          $exportRows = mysqli_query($conn, $exportQuery) or die(mysqli_error($conn));
          header('Content-Type: text/csv; charset=UTF-8');
          header('Content-Disposition: attachment; filename="next-follow-up-tickets.csv"');
          $output = fopen('php://output', 'w');
          fputcsv($output, array('Ticket ID', 'Sub Ticket', 'Customer Email', 'Assignee', 'Department',
              'Service', 'Subject', 'Status', 'Priority', 'Date Opened',
              'Previous Follow-up Date', 'Next Follow-up Date'));
          while ($exportRow = mysqli_fetch_row($exportRows)) {
              foreach ($exportRow as &$cell) {
                  if (preg_match('/^[=+@\-\t\r\n]/', (string) $cell)) {
                      $cell = "'".$cell;
                  }
              }
              unset($cell);
              fputcsv($output, $exportRow);
          }
          fclose($output);
          exit;
      }

      echo '<!DOCTYPE html>';

      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''));                    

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
          $pro .= followupOption($rst['product'], $rst['product'], $filters['service']);
      }
   
   
      $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro .= followupOption($rst['service'], $rst['service'], $filters['service']);
      }
    
      $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cus .= followupOption($rst['email'], $rst['name'], $filters['userid']);
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }

      $assign_to_cust = '';
      $assigneeNames = array();
      $assgn = "SELECT userid, name, display_username FROM user WHERE company_id = ".$companyId." ORDER BY name, userid";
      $assgn1 = mysqli_query($conn, $assgn) or die(mysqli_error($conn));
      while ($assgn2 = mysqli_fetch_assoc($assgn1)) {
          $assigneeId = $assgn2['userid'];
          if ($assigneeId === '' || strcasecmp($assigneeId, 'Not Assigned') === 0 || isset($assigneeNames[$assigneeId])) {
              continue;
          }
          $label = trim((string) $assgn2['display_username']);
          if ($label === '') {
              $label = trim((string) $assgn2['name']);
          }
          $assigneeNames[$assigneeId] = $label === '' ? $assigneeId : $label;
          $assign_to_cust .= followupOption($assigneeId, $assigneeNames[$assigneeId], $filters['assign_to']);
      }

      $status_ticket="";
      $assgn="select status from support_tktdetails where company_id='".$_SESSION['company_id']."' group by status";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $status_ticket .= followupOption($assgn2['status'], $assgn2['status'], $filters['status']);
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

if ($dateFilterError !== '') {
    echo '<div class="alert alert-warning">'.followupHtml($dateFilterError).'</div>';
}
?>
          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
        $countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM support_tktdetails t WHERE $aaa")
            or die(mysqli_error($conn));
        $countRow = mysqli_fetch_assoc($countResult);
        $a = (int) $countRow['total'];
        $max = (int) ceil($a / $r_page);
        $p = min(max(1, (int) followupInput('p')), max(1, $max));
        $s = ($p - 1) * $r_page;
        $pageParams = array_filter($filters, 'strlen');
        $pageParams['r_page'] = $r_page;

        function followupLink($params, $page)
        {
            $params['p'] = $page;
            return followupHtml('follow_up_listing_new.php?'.http_build_query($params));
        }
        ?>

        <div class="col-md-12 pagination_new">
          <div class="col-md-6">
              <div class="col-md-3">
              <a href="<?=followupLink($pageParams, 1)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($p > 1){ ?>
              <a href="<?=followupLink($pageParams, $p - 1)?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?= $max ? $p : 0 ?> of <?=$max;?> (Total Tickets: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($p < $max) {  ?>
                    <a href="<?=followupLink($pageParams, $p + 1)?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=followupLink($pageParams, max(1, $max))?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-7 text-right">
		  
		  <!-- 
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <li><a href="#" onclick="openTicket()"> <span class="fa fa-plus"></span> Add New Ticket</a></li>
            <li>
            <a href="<?echo // followupHtml('follow_up_listing_new.php?'.http_build_query($pageParams + array('export' => 1))) ?>" class="btn_download">
              <i class="fa fa-download"></i> Download Tickets
            </a>
            </li>
          </ul> -->
          </div>
        </div>
        <!--- Pagination #END --->
        <?php
        if(isset($_POST['search_field_update'])){
            if (isset($_POST['menu']) && is_array($_POST['menu'])) {
                $menu = implode(',', array_intersect(array('1','2','3','4','5','6','7'), $_POST['menu']));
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
                window.location.assign(<?= json_encode('follow_up_listing_new.php?'.http_build_query($pageParams + array('p' => 1)), JSON_HEX_TAG) ?>); 
            </script>
            <?php
        }
        $searchFiels = "1,2,3,4,5,6,7";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="follow_up_listing_new.php" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" value="<?= followupHtml($filters['keyword']) ?>" class="form-control" placeholder="Keywords">
                </div>
              </div>
             <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" value="<?= followupHtml($filters['tkt_id']) ?>" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <?php } ?>
              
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
                    <option value="">All Assignees</option>
                    <?= followupOption('Not Assigned', 'Not Assigned', $filters['assign_to']) ?>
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
              
              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" value="<?= followupHtml($filters['s_date']) ?>" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('7', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?= followupHtml($filters['e_date'] === '' ? $today->format('d-m-Y') : $filters['e_date']) ?>" placeholder="Select End Date">
                </div>
              </div>
              <?php } ?>
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15" <?= $r_page === 15 ? 'selected' : '' ?>> 15 Records Per Page</option>
                    <option value="30" <?= $r_page === 30 ? 'selected' : '' ?>> 30 Records Per Page</option>
                    <option value="50" <?= $r_page === 50 ? 'selected' : '' ?>> 50 Records Per Page</option>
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
                      <h4 class="box-title">Next Follow Up </h4>
                    </div>
                    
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
  
  
   function pre_follow_up_date(pre_follow_up_date,id){

    console.log(id)
     $.ajax({
        type: "GET",
        url: "pre_follow_up_date_update.php",
        data: {id:id,pre_follow_up_date:pre_follow_up_date},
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
                                          <th width="1">TicketID</th>
                                          <th>Customer Name</th>
                                          <th>Agent Name</th>
                                          <th>Assignee</th>
                                          <th>Department</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Date Opened</th>
                                          <th>Previous Follow Date</th>
                                          <th>Next Follow Date</th>
                                          <th>Latest Call Date &amp; Direction (If Missed)</th>
                                          <th>Show Logs</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php

 $qrytrans="select * from support_tktdetails t WHERE $aaa order by next_follow_up_date ASC, tkt_id DESC limit $s,$r_page";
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

   $qry_name = "select name, userid, contact, spoc_contact from customer where email='".$row['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
 $tkt_id1 = $row['tkt_id'];

  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];
  
    $ivrNumbers = array();
    $ivrCandidates = array(
        isset($row_name['contact']) ? $row_name['contact'] : '',
        isset($row_name['spoc_contact']) ? $row_name['spoc_contact'] : ''
    );
    foreach ($ivrCandidates as $number) {
        $number = preg_replace('/\s+/', '', (string)$number);
        if ($number !== '' && preg_match('/[0-9]/', $number)) {
            $ivrNumbers[$number] = "'" . mysqli_real_escape_string($conn, $number) . "'";
        }
    }
	// print_r($ivrNumbers);
	// echo 45646;

  $department = $row['department'];
  $subject = $row['subject'];
  $status = $row['status'];
  $next_follow_up_date = $row['next_follow_up_date'];
  $prev_follow_up_date = $row['prev_follow_up_date'];
  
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
 

    $lastMissedDate = '-';
    $direction = '';
    $sel_date_time = null;
    if (!empty($ivrNumbers)) {
        $ivrContact = implode(',', $ivrNumbers);
        // Keep the previous follow-up calculation based on the latest answered call.
        $qrytrans111 = "SELECT call_status, test_date, direction,
            (SELECT a.test_date FROM tbl_tata_ivr a
             WHERE (a.exective_no IN ($ivrContact) OR a.test IN ($ivrContact))
               AND a.call_status = 'answered'
             ORDER BY a.id DESC LIMIT 1) AS answered_date
            FROM tbl_tata_ivr
            WHERE (exective_no IN ($ivrContact) OR test IN ($ivrContact))
            ORDER BY id DESC LIMIT 1";
        $rstrans111 = mysqli_query($conn, $qrytrans111) or die(mysqli_error($conn));
        if ($sel_data = mysqli_fetch_assoc($rstrans111)) {
            $sel_date_time = $sel_data['answered_date'];
            if (strtolower(trim((string)$sel_data['call_status'])) === 'missed'
                && !empty($sel_data['test_date'])
                && substr($sel_data['test_date'], 0, 10) !== '0000-00-00') {
                $ivrTime = strtotime($sel_data['test_date']);
                if ($ivrTime !== false) {
                    $lastMissedDate = date('d-m-Y', $ivrTime);
					$direction = trim((string)$sel_data['direction']);
                }
            }
        }
        mysqli_free_result($rstrans111);
    }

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

	
	 // if(empty($next_follow_up_date)){
		 // if (!empty($sel_date)) {
    // $timestamp = strtotime($sel_date);
		  // $next_follow_up_timestamp = strtotime("+15 days", $timestamp);
		  // $next_follow_up_dates = date('Y-m-d', $next_follow_up_timestamp);
		  // $next_follow_up_date =$next_follow_up_dates;
// } else {
    // $next_follow_up_date = $row['next_follow_up_date'];
// }
		 
	 // }
	 
	 
	 //31 aug 2024
	 
	  // if(empty($next_follow_up_date)){
		 // if (!empty($prev_follow_up_dates)) {
    // $timestamp = strtotime($prev_follow_up_dates);
		  // $next_follow_up_timestamp = strtotime("+15 days", $timestamp);
		  // $next_follow_up_dates = date('Y-m-d', $next_follow_up_timestamp);
		  // $next_follow_up_date =$next_follow_up_dates;
// } else {
    // $next_follow_up_date = $row['next_follow_up_date'];
// }
		 
	 // }
	 
	 
	 
	 // if(!empty($prev_follow_up_dates)){
		  // $timestamp = strtotime($prev_follow_up_dates);
		  // $next_follow_up_timestamp = strtotime("+15 days", $timestamp);
		  // $next_follow_up_dates = date('Y-m-d', $next_follow_up_timestamp);
		  // $next_follow_up_date =$next_follow_up_dates;
		   
	 // }else{
		 
		 
		 // $next_follow_up_date = $row['next_follow_up_date']; 
	 // }
	 
	 
	 // if (!empty($row['next_follow_up_date']) && ($row['next_follow_up_date'] != $current_date)) {
   
		// $next_follow_up_date = $row['next_follow_up_date'];
	// }elseif ($sel_date == $current_date) {
		// $timestamp = strtotime($sel_date);
		// $next_follow_up_date = date('Y-m-d', strtotime("+15 days", $timestamp));
	// } else {

		// $next_follow_up_date = $row['next_follow_up_date'];
	// }
	
	 if (!empty($row['next_follow_up_date'])) {
   
		$next_follow_up_date = $row['next_follow_up_date'];
	}else{
		if($sel_date){
			$timestamp = strtotime($sel_date);
			$next_follow_up_date = date('Y-m-d', strtotime("+15 days", $timestamp));
		}else{
			$next_follow_up_date = '';
		}
	} 

	 
	 // else{
		 // $timestamp = strtotime($prev_follow_up_dates);
		  // $next_follow_up_timestamp = strtotime("+15 days", $timestamp);
		  // $next_follow_up_dates = date('Y-m-d', $next_follow_up_timestamp);
		  // $next_follow_up_date =$next_follow_up_dates;
		 
		
	 // }
	 
	
  ?>
  <tr>



    <td class="text-center"><?=$tkt_id;?>  </td>
    <td><?=mb_substr($customer_name,0,17);?></td>
    <td><?= followupHtml($contact_person) ?></td>
    <td><?= followupHtml(isset($assigneeNames[$row['assign_to']]) ? $assigneeNames[$row['assign_to']] : $row['assign_to']) ?></td>
    <td><?=$department;?></td>
    <td><a href="edit_ticket.php?id=<?=$tkt_id1;?>"><b><?=mb_substr($subject,0,25);?></b></a></td>
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td><?=$date;?></td>
    <td> <input type="date" name="prev_follow_up_date" id="prev_follow_up_date" value="<?=$prev_follow_up_dates;?>" onchange="pre_follow_up_date(this.value,<?=$row['tkt_id'];?>)">  </td>
	
    <td> <input type="text" name="next_follow_up_date" id="next_follow_up_date" value="<?=$next_follow_up_date;?>" onchange="next_follow_up_date(this.value,<?=$row['tkt_id'];?>)" readonly>  </td>
	
	
	 
    <td><?= followupHtml($lastMissedDate) ?><?= $direction !== '' ? ' (' . followupHtml($direction) . ')' : '' ?></td>
  <?php                echo '<td><a href="stage_status_log.php?id='.$row['tkt_id'].'" ><i class="fa fa-file"></i><span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
 ?>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id1;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id1;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id1;?>' class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
		<!-- 
        <li><a  href='#' id='<?=$tkt_id1;?>' title='Click To Delete' class='delbutton' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li> -->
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