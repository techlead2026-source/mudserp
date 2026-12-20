<!DOCTYPE html>
<?php
include 'chklogin.php';
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Analytiacal Reports/Ticket summary - In details Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
     // BEGIN select list code of reports
    $qry_report    = "select report_name,page_name from support_report_select";
    $rs_report     = mysqli_query($db,$qry_report) or die(mysqli_error($db));
    $select_report = '<option value="">Select Report Type</option>';
    while ($row_report = mysqli_fetch_assoc($rs_report)) {
        $select_report .= '<option value="' . $row_report['page_name'] . '">' . $row_report['report_name'] . '</option>';
    }
     // END select list code of reports
    $qry_department = "select distinct name from department where company_id='" . $_SESSION['company_id'] . "' order by name";
    $rs_department  = mysqli_query($db,$qry_department) or die(mysqli_error($db));
    $department     = '';
    while ($row_department = mysqli_fetch_assoc($rs_department)) {
        $department .= '<option value="' . $row_department['name'] . '">' . $row_department['name'] . '</option>';
    }

    $qry_status = "select distinct status from support_tktdetails where company_id='" . $_SESSION['company_id'] . "' order by status";
    $rs_status  = mysqli_query($db,$qry_status) or die(mysqli_error($db));
    $status     = '';
    while ($row_status = mysqli_fetch_assoc($rs_status)) {
        $status .= '<option value="' . $row_status['status'] . '">' . $row_status['status'] . '</option>';
    }

    $qry_user = "select distinct userid from user where company_id='" . $_SESSION['company_id'] . "' order by userid";
    $rs_user  = mysqli_query($db,$qry_user) or die(mysqli_error($db));
    $user     = '';
    while ($row_user = mysqli_fetch_assoc($rs_user)) {
        $user .= '<option value="' . $row_user['userid'] . '">' . $row_user['userid'] . '</option>';
    }

     $creator_list="";
     $creators="select name, sno from user where company='".$_SESSION['company']."' order by name";
     $creators1 = mysqli_query($db, $creators) or die (mysqli_error($conn));
     while($creators2 = mysqli_fetch_assoc($creators1))
     {
     $creator_list.='<option value="'.$creators2['sno'].'">'.$creators2['name'].'</option>';
     }

    $qrycat = "select * from pr_category where company='" . $_SESSION['company'] . "' order by name";
    $rscat  = mysqli_query($db,$qrycat) or die(mysqli_error($db));
    $cat    = '';
    while ($rowcat = mysqli_fetch_assoc($rscat)) {
        $cat .= '<option value="' . $rowcat['name'] . '">' . $rowcat['name'] . '</option>';
    }

    $menu_active="";
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */include "head.php"; /* ---------- */
    /* ------------- */include "header.php"; /* ---------- */
    /* ------------- */include "sidebar1.php"; /* ---------- */
    //==============================================================//
    $s_date = date('Y-m-d', strtotime($_GET['s_date']));

    if (isset($_GET['e_date'])) {
        $e_date = date('Y-m-d', strtotime($_GET['e_date']));
    } else {
        $e_date = date('Y-m-d');
    }

    $task_query = '';
    if (isset($_GET['search'])) {
        $task_search = '';
        if($_GET['creator_name'] && $_GET['creator_name']!=''){
            $task_search="and task_content.add_by='".$_GET['creator_name']."' and task_content.ticket_id IS NOT NULL";
        }
        if($_GET['assignee_name'] && $_GET['assignee_name']!=''){
            $task_search="and FIND_IN_SET('".$_GET['assignee_name']."',task_content.emp_id) and task_content.ticket_id IS NOT NULL";
        }
        if($_GET['status_name'] && $_GET['status_name']!=''){
            $task_search="and task_content.status='".$_GET['status_name']."' and task_content.ticket_id IS NOT NULL";
        }

        $search_deadline = $_GET['deadline'];
        if(isset($search_deadline) && $search_deadline!="" && !is_null($search_deadline)){
            //$task_search="and task_content.com_date='".$_GET['deadline']."' and ticket_id IS NOT NULL";
            //$search_deadline = $_GET['deadline'];
            if($search_deadline=='Ongoing' || $search_deadline=='ASAP' || $search_deadline=='Today'){
                $task_search="and task_content.com_date='".$_GET['deadline']."' and task_content.ticket_id IS NOT NULL";
            }else{
                //$query .= "and ( com_data BETWEEN '".$_REQUEST['start_date']."%' AND '".$_REQUEST['end_date']."%' )";
                $task_search="and ( com_data BETWEEN '".$_REQUEST['start_date']."%' AND '".$_REQUEST['end_date']."%' ) AND task_content.ticket_id IS NOT NULL";
            }
        }
        
        if($task_search!=''){
            $task_query = 'LEFT JOIN task_content ON task_content.ticket_id = support_tktdetails.tkt_id';
        }
	 // $task_query = 'LEFT JOIN task_content ON task_content.ticket_id = support_tktdetails.tkt_id';

        $aaa = "where date between '" . $s_date . "' and '" . $e_date . "' and tkt_id like '%" . $_GET['ticket_id'] . "%' and support_tktdetails.status like '" . $_GET['status'] . "%' and assign_to like '%" . $_GET['userid'] . "%' and support_tktdetails.cust_id like '%" . $_GET['customers'] . "%' and support_tktdetails.company_id='" . $_SESSION['company_id'] . "' and support_tktdetails.category like '%" . $_GET['category'] . "%' $task_search";
        //                  $aaa="where date between '".$s_date."' and '".$e_date."' and (tkt_id like '%".$_GET['ticket_id']."%' or status like '%".$_GET['ticket_id']."%' or service like '%".$_GET['ticket_id']."%'  ) and status like '".$_GET['status']."%' and assign_to like '%".$_GET['userid']."%' and company_id='".$_SESSION['company_id']."' and category like '%".$_GET['category']."%'";

    } else {
        //                  $aaa="where 1=0";
        $aaa = "where support_tktdetails.company_id='" . $_SESSION['company_id'] . "'";

    }
    ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
    $('#s_date').datepick({
        dateFormat: 'dd-mm-yyyy'
    });
    $('#e_date').datepick({
        dateFormat: 'dd-mm-yyyy'
    });
    $('#s_date').datepick();
    $('#e_date').datepick();
});
</script>
<!-- Content Wrapper. Contains page content -->
<!----- Pagination ---->

	<style>
.sm_dev{
	display:none;
}

@media screen and (max-width:700px){
	.sm_dev{
	display:block;
}
.lg_dev{
	display:none;
}

.res_devv{
		  margin-top:-40px;
	  } 
	  .sm_down{
		  margin-top:15px;
		  margin-left:20px;
	  }

}

</style>

<section class="content-header col-md-12 res_devv">
<div class="row">
<?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="SELECT support_tktdetails.*,tc.sno 
    FROM 
        support_tktdetails 
     Left JOIN 
        task_content as tc 
    ON 
        support_tktdetails.tkt_id = tc.ticket_id $task_query $aaa";
        $result1=  mysqli_query($db, $qrytrans);          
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

<div class="row">
           <div class="col-md-12 pagination_new">
			 <div class="col-md-9 col-sm-7 col-xs-12 no-padding " style="margin:10px 0;">
				<div class="col-md-2  col-xs-3 ">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
          <div class="col-md-7  col-xs-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Contacts: <?=$a;?>)
            </div>
            <div class="col-md-2  col-xs-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-3 col-sm-5 col-xs-12 text-right lg_dev" >
            <div class="row">
                <div class="col-md-12">
                    <form method="post" action="report_select.php" >
                        <div class="form-group">
                            <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                            <?php echo $select_report; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
          </div>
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
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket_and_task_report'";
            $searchList = mysqli_query($db, $searchList) or die (mysqli_error($db));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'ticket_and_task_report' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','ticket_and_task_report', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('ticket_and_task_report.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket_and_task_report'";
        $searchList = mysqli_query($db, $searchList) or die (mysqli_error($db));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>
		
		

<div class="row" style="margin-bottom:10px;">
        <div class="col-md-12">
		<div class="col-md-2 sm_dev">
	  <form method="post" action="report_select.php" >
            <div class="form-group">
                <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                        <?php echo $select_report; ?>
                        </select>
            </div>
			</form>
        </div>
          <section class="search">
          
            <form method="get" action="ticket_and_task_report.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
            <?php if( in_array('1', $searchFiels)){ ?>
            <div class="col-md-2">  
            <div class="form-group">
                <input type="text" name="ticket_id" value="" class="form-control" placeholder="Ticket ID" />
            </div>
            </div>
            <?php } ?>
            
            <?php if( in_array('2', $searchFiels)){ ?>
           <div class="col-md-2">
            <div class="form-group">
                <input type="hidden" name="p" value="1">
                <select name="status" class="form-control">
                    <option value="">Select Status</option><?php echo $status ?>
                </select>
            </div>
            </div>
            <?php } ?>
            
            <?php if( in_array('3', $searchFiels)){ ?>
            <div class="col-md-2">
            <div class="form-group">
                <select name="userid" class="form-control">
                    <option value="">Select User</option><?php echo $user; ?>
                </select>
            </div>
            </div>
            <?php } ?>
            
            <?php if( in_array('4', $searchFiels)){ ?>
            <div class="col-md-2">
            <div class="form-group">
                <select name="category" class="form-control">
                    <option value="">Select Category</option><?php echo $cat ?>
                </select>
                </div>
            </div>
            <?php } ?>
            
            
            
            <?php if( in_array('5', $searchFiels)){ ?>
            <div class="col-md-2">
                <div class="form-group">
                        <select name="creator_name" class="form-control">
                            <option value="">Select Creator Name</option>
                            <?php echo $creator_list ?>
                        </select>
                </div>
            </div>
            <?php } ?>
            <?php if( in_array('6', $searchFiels)){ ?>
            <div class="col-md-2">
                <div class="form-group">
                    <select name="assignee_name" class="form-control">
                        <option value="">Select Assignee Name</option>
                        <?php echo $creator_list ?>
                    </select>
                </div>
            </div>
            <?php } ?>
            <?php if( in_array('7', $searchFiels)){ ?>
           <!-- <div class="col-md-2">
                <div class="form-group">
                    <select name="status_name" class="form-control">
                        <option value=""> Select Status </option>
                        <option value="New Open"> New Open </option>
                        <option value="In Progress"> In Progress </option>
                        <option value="Outsource Task"> Outsource Task </option>
                        <option value="Completed"> Completed </option>
                        <option value="Hold"> Hold </option>
                        <option value="Vendor Pending"> Vendor Pending </option>
                        <option value="Approval Pending"> Approval Pending </option>
                        <option value="Terminated"> Terminated </option>
                        <option value="Still Pending"> Still Pending </option>
                    </select>
                </div>
            </div>-->
            <?php } ?>
			
			<?php 
function get_user_ids($db,$cust_id, $col_n) {
    // Check if cust_id is an email and handle accordingly
    $email = filter_var($cust_id, FILTER_VALIDATE_EMAIL) ? $cust_id : '';
    
    // Query to fetch user details based on email or cust_id
    $qrytrans = "SELECT * FROM customer WHERE MD5(email)='" . MD5($email) . "' OR MD5(userid)='" . MD5($cust_id) . "' AND company='" . $_SESSION['company'] . "'";
    $rstrans_o = mysqli_query($db,$qrytrans) or die(mysqli_error($db));
    $emp_id = "";
    while ($row_o = mysqli_fetch_array($rstrans_o)) {
        $emp_id = $row_o[$col_n];
    }
    return $emp_id;
}

function get_user_email_by_id($db,$cust_id) {
    // Check if cust_id is an email and handle accordingly
    $email = filter_var($cust_id, FILTER_VALIDATE_EMAIL) ? $cust_id : '';
    
    // Query to fetch user email based on email or cust_id
    $qrytrans = "SELECT email FROM customer WHERE MD5(email)='" . MD5($email) . "' OR MD5(userid)='" . MD5($cust_id) . "' AND company='" . $_SESSION['company'] . "'";
    $rstrans_o = mysqli_query($db,$qrytrans) or die(mysqli_error($db));
    $email = "";
    if ($row_o = mysqli_fetch_array($rstrans_o)) {
        $email = $row_o['email'];
    }
    return $email;
}

$qrytranss = "SELECT support_tktdetails.*, tc.sno 
              FROM support_tktdetails 
              LEFT JOIN task_content AS tc 
              ON support_tktdetails.tkt_id = tc.ticket_id $aaa 
              AND support_tktdetails.cust_id != '' 
              GROUP BY support_tktdetails.cust_id";
$rstranss = mysqli_query($db,$qrytranss) or die(mysqli_error($db));

$comp_data = []; // Array to store company data

while ($rowtranss = mysqli_fetch_array($rstranss)) {
    $c_m_id = $rowtranss['cust_id'];
    $comp_name = get_user_ids($c_m_id, 'name');
    $comp_email = get_user_email_by_id($c_m_id);
    
    // Debugging output
   
    
    if (!empty($comp_name) && !empty($comp_email)) {
        $comp_data[] = ['name' => $comp_name, 'email' => $comp_email]; 
    }
    $c_name = get_user_ids($c_m_id, 'userid');
    $j = (($_REQUEST['p'] - 1) * 15) + $i;
    $cno = $rowtranss['sno'];
}
?>

<?php if(in_array('11', $searchFiels)) { ?>
    <div class="col-md-2">
        <div class="form-group">
            <select class="form-control no-border-radius" name="customers">
                <option value=''>Select Customer</option>
                <?php
                // Loop through stored company data and create <option> tags
                foreach ($comp_data as $data) {
                    $name = htmlspecialchars($data['name']);
                    $email = htmlspecialchars($data['email']);
                    echo "<option value='$email'>$name</option>";
                }
                ?>
            </select>
        </div>
    </div>
<?php } ?>




            <?php if( in_array('8', $searchFiels)){ ?>
            <div class="col-md-2 ">
                <div class="form-group">
                    <select id="deadline" class="form-control no-border-radius" name="deadline">
                        <option value=""> Select Deadline </option>
                        <option value="Today"> Today </option>
                        <option value="Ongoing"> Ongoing </option>
                        <option value="ASAP"> ASAP </option>
                        <option value="Custom Date"> Custom Date </option>
                    </select>
                </div>
            </div>
            <?php } ?>
            
              <?php if( in_array('9', $searchFiels)){ ?>
              <div class="col-md-2">  
                  <div class="form-group">
                      <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                  </div>
              </div>
              <?php } ?>
              <?php if( in_array('10', $searchFiels)){ ?>
              <div class="col-md-2">  
                  <div class="form-group">
                      <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                  </div>
              </div>
              <?php } ?>
              
              <div class="col-md-1">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 ">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <!--<li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Status</label></li>-->
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> User</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Category</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Creator Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="8" <?php if( in_array('8', $searchFiels)){ echo "checked"; }?>> Deadline</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="9" <?php if( in_array('9', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="10" <?php if( in_array('10', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
					  <li> <label> <input type="checkbox" name="menu[]" value="11" <?php if( in_array('11', $searchFiels)){ echo "checked"; }?>> Customer</label></li>
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>
 <div class="col-md-12 col-sm-12 col-xs-12 sm_down">
                     <form action="download_task_ticket_details.php" method="get" style="float:right; margin-right:5px; margin-bottom:10px">
					 <input type="hidden" name="keywords" value="<?php echo $_GET['keyword']; ?>">
					 <input type="hidden" name="ticket_id" value="<?php echo $_GET['ticket_id']; ?>">
                        <input type="hidden" name="userid" value="<?php echo $_GET['userid']; ?>">
						 <input type="hidden" name="category" value="<?php echo $_GET['category']; ?>">
						  <input type="hidden" name="creator_name" value="<?php echo $_GET['creator_name']; ?>">
						  <input type="hidden" name="assignee_name" value="<?php echo $_GET['assignee_name']; ?>">
						  <input type="hidden" name="status" value="<?php echo $_GET['status']; ?>">
						   <input type="hidden" name="deadline" value="<?php echo $_GET['deadline']; ?>">
						   <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
						   <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>">
                    <button type="submit" class="dow-btn" value="Export Task Details"><i
                            class="fa fa-download"></i></button>
                </form>
        </div>
            

          </section>
        </div>
     </div>
    
        </div>
        </section>


<!------------>
    
    <?php
   

    $qrytrans1 = "SELECT support_tktdetails.*,tc.sno 
    FROM 
        support_tktdetails 
     Left JOIN 
        task_content as tc 
    ON 
        support_tktdetails.tkt_id = tc.ticket_id $task_query $aaa";
    //echo "@@".$qrytrans1;
    $rstrans1  = mysqli_query($db,$qrytrans1) or die(mysqli_error($db));
    $rowtrans1 = mysqli_num_rows($rstrans1);
    ?>



    <!-- BEGIN TAB INFO-->
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <!--BEGIN SAMPLE TABLE PORTLET-->
                    <!--<div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption pull-left">
                                <i class="fa fa-cogs"></i>Ticket and Task Summary - In details
                            </div>
                            <?php
                                $qry_total     = "select * from support_tktdetails $task_query $aaa";
                                $data          = mysqli_query($db, $qry_total);
                                $total_records = mysqli_num_rows($data);

                            ?>
                            <div class="caption pull-right">
                                Total Records: <?php echo $total_records; ?>
                            </div>
                            <!- -<div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>- ->
                        </div>
                        <div class="portlet-body"> -->
                        <div class="box box-primary">
                        <div class="box-header">
                            <div class="caption pull-left">
                            <h4 class="box-title">Ticket and Task Summary - In details</h4>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="table-scrollable" style="overflow-x:scroll;">
                                <table class="table table-hover" id="lead_info">
                                    <thead>
                                        <tr>
                                            <th>TicketID</th>
											<th>Task Id</th>
                                            <th>Priority</th>
                                            <th>Date & Time</th>
                                            <th>Subject</th>
                                            <th>Status</th>
                                            <th>Department</th>
                                            <th>Assigned to</th>
                                            <th>Contact Person</th>
                                            <th>Company Name</th>
                                            <th>Service</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // --- MAIN QUERY FOR RESULT STARTS HERE
                                            function get_user_id($db,$user_e_to, $col_n)
                                            {
                                                $qrytrans  = "select * from customer where MD5(email)='" . MD5($user_e_to) . "' and company='" . $_SESSION['company'] . "'";
                                                $rstrans_o = mysqli_query($db,$qrytrans) or die(mysqli_error($db));
                                                while ($row_o = mysqli_fetch_array($rstrans_o)) {
                                                    $emp_id = $row_o[$col_n];
                                                }
                                                return $emp_id;
                                            }

                                            
                                         $qrytrans = "SELECT support_tktdetails.*,tc.sno 
    FROM 
        support_tktdetails 
     Left JOIN 
        task_content as tc 
    ON 
        support_tktdetails.tkt_id = tc.ticket_id $task_query $aaa order by tkt_id DESC limit $s,$r_page"; 
                                            $rstrans  = mysqli_query($db,$qrytrans) or die(mysqli_error($db));
                                            $i        = 1;
                                            $o        = 0;
                                            while ($rowtrans = mysqli_fetch_array($rstrans)) {
                                                $c_m_id    = $rowtrans['cust_id'];
                                                $comp_name = get_user_id($c_m_id, 'name');
                                                $c_name    = get_user_id($c_m_id, 'userid');
                                                $j         = (($_REQUEST['p'] - 1) * 15) + $i;
                                                $cno       = $rowtrans['sno'];
                                                echo "<td>" . mb_substr($rowtrans['tkt_id'], 0, 12) . "</td>";
												 echo"<td>" . mb_substr($rowtrans['sno'], 0, 12) . "</td>";
                                                echo "<td>" . mb_substr($rowtrans['level'], 0, 12) . "</td>";
                                                echo "<td>" . date('d-m-Y h:i:sa', strtotime($rowtrans['date'])) . "</td>";
                                                echo "<td>" . $rowtrans['subject'] . "</td>";
                                                echo "<td>" . $rowtrans['status'] . "</td>";
                                                echo "<td>" . $rowtrans['department'] . "</td>";
                                                echo "<td>" . $rowtrans['assign_to'] . "</td>";
                                                echo "<td>" . $c_name . "</td>";
                                                echo "<td>" . $comp_name . "</td>";

                                                echo "<td>" . $rowtrans['service'] . "</td>";
                                                ?>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$rowtrans['tkt_id'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowtrans['tkt_id'];?>">
        <li><a href='edit_ticket.php?id=<?=$rowtrans['tkt_id'];?>' class='' title='View'> <i class='fa fa-pencil'></i> View Ticket History</a></li>
        <li><a  href='delete_list_tickets.php?id=<?php echo $rowtrans['tkt_id']?>' onclick="return confirm('Are You sure to want this data?')" title='Click To Delete' class='' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li>
      </ul>
    </td>
                                                <?php
                                                
                                        //                                                echo"<td>" . $rowtrans['category'] . "</td>";
                                                echo '</tr>';
                                                $i++;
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
    <!--END TAB INFO-->
</div>
<!-- End : Your page Content -->
<?php include "footer.php";?>

<?php
} //end of check login if condition
?>


<script type="text/javascript">
$(function() {
    $(".delbutton").click(function() {
        var element = $(this);
        var del_id = element.attr("id");
        var info = 'id=' + del_id;
        if (confirm("Are you sure you want to delete this Record?")) {
            $.ajax({
                type: "GET",
                url: "support_ticket_delete.php",
                data: info,
                success: function() {}

            });
            $(this).parents(".record").animate({
                    backgroundColor: "#fbc7c7"
                }, "fast")
                .animate({
                    opacity: "hide"
                }, "slow");

            $(element).closest('tr').remove();
        }

        return false;
    });
});
</script>
<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL; ?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#start_date").datetimepicker({format: 'DD-MM-YYYY'});
        $("#end_date").datetimepicker({format: 'DD-MM-YYYY'});

        $("#deadline").change(function(){
            if($(this).val()=="Custom Date"){
                $('.display_date').removeClass('hide');
            }else{
                $('.display_date').addClass('hide');
            }
        });
    });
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