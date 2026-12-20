<!DOCTYPE html>
<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
include_once "chklogin.php";
if ($val == 1) {

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:Task Management/Dashboard Page ",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /*-------------*/ include_once "head.php"; /*----------*/
    /*-------------*/ include_once "header.php"; /*----------*/
    /*-------------*/ include_once "sidebar.php"; /*----------*/
    //==============================================================//
   $emp_array = [];

$qrytra = "SELECT * FROM user WHERE company='".$_SESSION["company"]."' ORDER BY name";
$rstr = mysqli_query($conn, $qrytra) or die(mysqli_error($conn));

while ($rst = mysqli_fetch_assoc($rstr)) {
    $emp_array[$rst["sno"]] = $rst["name"];
}

    // BEGIN select list code of reports
    $qry_report = "select report_name,page_name from task_report_select";
    ($rs_report = mysqli_query($conn,$qry_report)) or die(mysqli_error($conn));
    $select_report = '<option value="">Select Report Type</option>';
    while ($row_report = mysqli_fetch_assoc($rs_report)) {
        $select_report .=
            '<option value="' .
            $row_report["page_name"] .
            '">' .
            $row_report["report_name"] .
            "</option>";
    }

    // END select list code of reports
    ?>
<style>
.s_dev{
	display:none;
}
@media only screen and (max-width: 768px) {
	.search_icon {
		right: 85px;
	}
}

@media only screen and (min-device-width: 769px) and (max-width: 1024px) {
	.search_icon {
		right: -25px;
		top:0 ; 
	}
}
/* Default behavior for larger devices */
.box-body.table-scrollable {
    white-space: normal;
}

/* Apply white-space: nowrap on small devices */
@media (max-width: 768px) {
    .box-body.table-scrollable {
        white-space: nowrap;
    }
	.m_dev{
		display:none;
	}
	.s_dev{
		display:block;
		margin-bottom:-15px;
	}
	.search_icon{
		left:70%;
		position:relative;
	}
}

.content-header{
	margin-top:-10px !important;
}
@media only screen and (max-width: 900px) {
	
	.content-header{
		margin-top:20px !important;
		text-align:left;
	}
}
</style>
<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
       
    </section>
    <section class="content-header">
        <div class="row">
            <div class="col-md-5 col-sm-12 col-xs-12">
                <h1 style="float:left;">Today Updated Task </h1>
				<a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
            </div>
            <!--- <div class="col-md-4 col-sm-4 col-xs-4">
               
            <form class="form-inline" method="get" action="today_update_task.php?p=1" style="float:right; padding-right:30px;">
                    <div class="form-group">
                        <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;"
                            placeholder="Search by Keyword">
                        <input type="hidden" name="p" value="1">
                        <?php if (
                            isset($_GET["s_id"]) &&
                            $_GET["s_id"] != ""
                        ) { ?>
                                <input type="hidden" name="s_id" value="<?php echo $_GET[
                                    "s_id"
                                ]; ?>">
                            <?php } ?>
                        
                    </div>
                    <div class="form-group">
                        <button class="btn blue" type="submit" name="c_search">Search</button>
                    </div>
                </form>
               
            </div>  -->
           <!--  <div class="col-md-7 col-sm-12 col-xs-12 m_dev">
                <form class="mart15" method="post" action="report_select.php" style="float:right;">
                    <div class="col-md-9">
                        <div class="form-group">
                            <select name="select_report" class="form-control" style="width:270px" onchange="this.form.submit()" required>
                            <?php // echo $select_report; ?>
                            </select>
                        </div>
                    </div>
                </form>
            </div> -->
			
			        <ul class="nav navbar-nav navbar-right" style="margin:0px 20px;">
		
		
		  <li class="cus-btn"><a href="javascript:void(0)" onclick="openInNewTab('checklist-task1.php')"><i class="fa fa-plus"></i></a></li>
		 
        </ul>
			 <div class=" col-md-12 col-sm-12 col-xs-12 s_dev">
			  
                <form class="mart15" method="post" action="report_select.php" style="">
                  
					 <div class="col-md-12 no-padding-left">
                        <div class="form-group">
                            <select name="select_report" class="form-control" style="" onchange="this.form.submit()" required>
                            <?php echo $select_report; ?>
                            </select>
                        </div>
                    </div>
                </form>
				
            </div>
        </div>
        
        <?php if (isset($_GET["s_id"]) && $_GET["s_id"] != "") { ?>
            &nbsp;&nbsp;<strong> <a href="<?php echo SITE_URL .
                "admin/support/edit_ticket.php?id=" .
                $_GET["s_id"]; ?>"> ( Ticket ID : <?php echo $_GET[
    "s_id"
]; ?> ) </a></strong>
            <?php } ?>
        <!-- <ul class="nav navbar-nav navbar-right">
            <li>
                <form class="form-inline" method="get" action="today_update_task.php?p=1" style="float:right; padding-right:30px;">
                    <div class="form-group">
                        <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;"
                            placeholder="Search by Keyword">
                        <input type="hidden" name="p" value="1">
                        <?php if (
                            isset($_GET["s_id"]) &&
                            $_GET["s_id"] != ""
                        ) { ?>
                                <input type="hidden" name="s_id" value="<?php echo $_GET[
                                    "s_id"
                                ]; ?>">
                            <?php } ?>
                        
                    </div>
                    <div class="form-group">
                        <button class="btn blue" type="submit" name="c_search">Search</button>
                    </div>
                </form>
            </li>
        </ul> -->

    </section>
    
    <?php
 if (isset($_POST["search_field_update"])) {

     if (!empty($_POST["menu"])) {
         $menu = implode(",", $_POST["menu"]);
     } else {
         $menu = "";
     }
     $searchList =
         "SELECT search_field FROM tbl_search_fields WHERE company_id = " .
         $_SESSION["company_id"] .
         " AND page_name = 'updated_task'";
     ($searchList = mysqli_query($conn, $searchList)) or
         die(mysqli_error($conn));
     if (mysqli_num_rows($searchList) > 0) {
         $qry_tkt =
             "UPDATE `tbl_search_fields` SET `search_field`='" .
             $menu .
             "' WHERE page_name = 'updated_task' AND company_id = '" .
             $_SESSION["company_id"] .
             "'";
         $exe_tkt = $conn->query($qry_tkt);
     } else {
         $qry_tkt =
             "insert into tbl_search_fields (search_field, page_name, company_id) values ('" .
             $menu .
             "','updated_task', '" .
             $_SESSION["company_id"] .
             "')";
         $exe_tkt = $conn->query($qry_tkt);
     }
     ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('today_update_task.php?p=1'); 
            </script>
            <?php
 }
 $searchFiels = "";
 $searchList =
     "SELECT search_field FROM tbl_search_fields WHERE company_id = " .
     $_SESSION["company_id"] .
     " AND page_name = 'updated_task'";
 ($searchList = mysqli_query($conn, $searchList)) or die(mysqli_error($conn));
 while ($searchListR = mysqli_fetch_assoc($searchList)) {
     $searchFiels = $searchListR["search_field"];
 }
 $searchFiels = explode(",", $searchFiels);
 ?>

    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?php if (isset($_GET["s_id"]) && $_GET["s_id"] != "") {
                        $url =
                            "today_update_task.php?p=1&s_id=" . $_GET["s_id"];
                    } else {
                        $url = "today_update_task.php?p=1";
                    } ?>
                    <form class="mart15" method="get" action="today_update_task.php">
                        <input type="hidden" name="p" value="<?= $_GET["p"] ?>">
                        
                        <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keywords" class="form-control" placeholder="Keywords">
                </div>
              </div>
              
                        <?php if (in_array("1", $searchFiels)) { ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select id="" class="form-control no-border-radius" name="search_user_id">
                                    <option value=""> - Select Assignee - </option>
                                    <?php
                                    //$search_user_id = $_GET['search_user_id'];
                                    $qrytra =
                                        "select * from user where company='" .
                                        $_SESSION["company"] .
                                        "' and user_status='Active' order by name";
                                    ($rstr = mysqli_query($conn,$qrytra)) or
                                        die(mysqli_error($conn));
                                    while ($rst = mysqli_fetch_assoc($rstr)) {
                                        $selected = "";
                                        /*if($search_user_id==$rst['sno']){
                                                  $selected = 'selected';
                                              }*/
                                        ?>
                                            <option value="<?php echo $rst[
                                                "sno"
                                            ]; ?>" <?php echo $selected; ?>>
                                                <?php echo $rst[
                                                    "name"
                                                ]; ?></option>
                                            <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                            <?php } ?>

                        <?php if (in_array("2", $searchFiels)) { ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select id="" class="form-control no-border-radius" name="search_creator_id">
                                    <option value=""> - Select Creator - </option>
                                    <?php
                                    //$search_creator_id = $_GET['search_creator_id'];
                                    $qrytra =
                                        "select * from user where company='" .
                                        $_SESSION["company"] .
                                        "' and user_status='Active' order by name";
                                    ($rstr = mysqli_query($conn,$qrytra)) or
                                        die(mysqli_error($conn));
                                    while ($rst = mysqli_fetch_assoc($rstr)) {
                                        $selected = "";
                                        /*if($search_creator_id==$rst['sno']){
                                              $selected = 'selected';
                                            }*/
                                        ?>
                                            <option value="<?php echo $rst[
                                                "sno"
                                            ]; ?>" <?php echo $selected; ?>>
                                                <?php echo $rst[
                                                    "name"
                                                ]; ?></option>
                                            <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                            <?php } ?>

                         <?php if (in_array("3", $searchFiels)) { ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select id="" class="form-control no-border-radius" name="search_category_id">
                                    <option value=""> - Select Category - </option>
									<?php
                                           
                                            $qrytransv="select * from task_category_normalized where company_id='".$_SESSION['company_id']."'";
    $rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
      while($rowre= mysqli_fetch_assoc($rstransv)){
   
        ?>
		<option value="<?php echo $rowre['category_name']?>"><?php echo $rowre['category_name']?></option>
		<?php
    }
   
    ?>
                                </select>
                            </div>
                        </div>
                    <?php } ?>

                        <?php if (in_array("4", $searchFiels)) { ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                               <select id="" class="form-control no-border-radius" name="search_status_id">
                                    <option selected disabled> - Select Status - </option>
                                     
								   <?php 
								   $qry_task_status = "select distinct(status) from task_content where company_id='".$_SESSION['company_id']."' and status!=''";
								   $rowre_task_qry = mysqli_query($conn,$qry_task_status);
								   while($row_task= mysqli_fetch_assoc($rowre_task_qry)){
									   ?>
									   <option value="<?php echo $row_task['status']?>"><?php echo $row_task['status']?></option>
									   <?php
								   }
								   ?>
									
                                </select>
                            </div>
                        </div>
                    <?php } ?>

                        <?php if (in_array("5", $searchFiels)) { ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <!-- <input type="text" name="search_deadline" value="" class="form-control no-border-radius" placeholder="Seach by deadline"> -->
                                <select id="search_deadline" class="form-control no-border-radius" name="search_deadline">
                                    <option value=""> - Select Deadline - </option>
                                    <option value="Today"> Today </option>
                                    <option value="Ongoing"> Ongoing </option>
                                    <option value="ASAP"> ASAP </option>
                                    <option value="Custom Date"> Custom Date </option>
                                </select>
                            </div>
                        </div>

                        <?php } ?>
                        
                        <div class="col-md-2 no-padding-left hide display_date">
                            <div class="form-group">
                                <input class="form-control no-border-radius" type="text" name="start_date" id="start_date" autocomplete="off" placeholder="Start Date">
                            </div>
                        </div>
                        <div class="col-md-2 no-padding-left hide display_date">
                            <div class="form-group">
                                <input class="form-control no-border-radius" type="text" name="end_date" id="end_date" autocomplete="off" placeholder="End Date">
                            </div>
                        </div>
						
						
						  <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <input class="form-control no-border-radius" type="text" name="s_update" id="s_update" autocomplete="off" placeholder="Task Updated from">
                            </div>
                        </div>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <input class="form-control no-border-radius" type="text" name="e_update" id="e_update" autocomplete="off" placeholder="Task Updated To">
                            </div>
                        </div>
						
						
						<?php if( in_array('6', $searchFiels)){ ?>
						<div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                
                               <select  class="form-control no-border-radius" name="customers">
                                <option value=''>Select Customer</option>
                                               
                                            <?php
                                            $qrytra =
                                                "select distinct(cust_id) from task_content where company_id='" .
                                                $_SESSION["company_id"] .
                                                "' AND cust_id <> ''";
                                            ($rstr = mysqli_query($conn,$qrytra)) or
                                                die(mysqli_error($conn));
                                            //$assign='';
                                            while (
                                                $rst = mysqli_fetch_assoc($rstr)
                                            ) { ?>
                                                    <option value="<?php echo $rst[
                                                        "cust_id"
                                                    ]; ?>"><?php echo $rst[
    "cust_id"
]; ?></option>
                                                <?php }
                                            ?>
                                            </select>
                            </div>
                        </div>
						<?php } ?>
                        
                        <div class="col-md-1 no-padding-left">
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="search">Search</button>
                            
                        
                        

                        
                    </form>
                    
                    <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                    
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if (
           in_array("1", $searchFiels)
       ) {
           echo "checked";
       } ?>>Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if (
                          in_array("2", $searchFiels)
                      ) {
                          echo "checked";
                      } ?>>Creator</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if (
                          in_array("3", $searchFiels)
                      ) {
                          echo "checked";
                      } ?>>Category</label></li>
                       <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if (
            in_array("4", $searchFiels)
        ) {
            echo "checked";
        } ?>>Status</label></li>
                        <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if (
             in_array("5", $searchFiels)
         ) {
             echo "checked";
         } ?>>Deadline</label></li>
		  <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Customer</label></li>
                       
                  
                    
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
        </div>
        </div>
                </div>
                 <!--<div class="col-md-12 col-sm-12 col-xs-12">
                       
                        <form class="form-inline" method='get' action='today_update_task.php?p=1' style="float:right; margin-bottom:10px; margin-right:5px;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
                        </form>
        </div>
            </div>-->
        </div>
    </section>

    <?php if (isset($_SESSION["success"]) && $_SESSION["success"] != "") { ?>
        <div class="col-md-12 success_alert">
            <div class="alert alert-success">
                <?php echo $_SESSION["success"]; ?>
            </div>
        </div><?php unset($_SESSION["success"]);} ?>

    <div class="clearfix"></div>

    <?php
    $user_sno = $_SESSION["user_sno"];

if (!empty($_GET["s_update"]) && !empty($_GET["e_update"])) {

    $start = date("Y-m-d 00:00:00", strtotime($_GET["s_update"]));
    $end   = date("Y-m-d 23:59:59", strtotime($_GET["e_update"]));

    $task_update_at = " task_update_at BETWEEN '$start' AND '$end' ";

} else {

    $today_start = date("Y-m-d 00:00:00");
    $today_end   = date("Y-m-d 23:59:59");

    $task_update_at = " task_update_at BETWEEN '$today_start' AND '$today_end' ";
}

    // echo $userid_;
    /*if($userid_) {
        $user_id="add_by IN (".$user_sno.") and";
    }*/
    $user_id = "";
    if ($user_sno) {
        $user_id =
            "(add_by='" .
            $user_sno .
            "' OR FIND_IN_SET('" .
            $user_sno .
            "',emp_id) ) and";
    }
    if (isset($_GET["s_id"]) && $_GET["s_id"] != "") {
        $s_id = "ticket_id='" . $_GET["s_id"] . "' and ";
    }

    if (isset($_REQUEST["c_search"])) {
        if (isset($_GET["s_id"]) && $_GET["s_id"] != "") {
            $s_id = "ticket_id='" . $_GET["s_id"] . "' and ";
        }
        $erer = "";
        $key_data = $_REQUEST["keyword"];
        $search_user_id = $_REQUEST["search_user_id"];
        $seach_by_user = "";
        if (!empty($search_user_id)) {
            $seach_by_user .=
                "and FIND_IN_SET('" . $search_user_id . "',emp_id) ";
        }
        if ($key_data) {
            $erer .= " or category like '%" . $key_data . "%'";
        }

        if ($_SESSION["level"] == "admin") {
            $agg =
                "where $task_update_at and (sno like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or task like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or status like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or com_date like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or com_data like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or content like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' $erer) and $s_id company_id='" .
                $_SESSION["company_id"];
        } else {
            $agg =
                "where $task_update_at and (sno like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or task like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or status like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or com_date like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or com_data like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' or content like '%" .
                mysqli_real_escape_string($conn,$_REQUEST["keyword"]) .
                "%' $erer) and $s_id $user_id company_id='" .
                $_SESSION["company_id"];
        }
    } elseif (isset($_REQUEST["search"])) {
				visited($_SERVER['REMOTE_ADDR'], 'Searched:Task Management/Searched Today Updated Task ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

        if (isset($_GET["s_id"]) && $_GET["s_id"] != "") {
            $s_id = "and ticket_id='" . $_GET["s_id"] . "'";
        }
        $search_user_id = $_REQUEST["search_user_id"];
        $search_creator_id = $_REQUEST["search_creator_id"];
        $search_category_id = $_REQUEST["search_category_id"];
        $search_status_id = $_REQUEST["search_status_id"];
        $search_deadline = $_REQUEST["search_deadline"];
	$customers = $_REQUEST["customers"];
        if ($_GET["keywords"]) {
            $query .=
                " and (sno like '%" .
                mysqli_real_escape_string($conn,$_GET["keywords"]) .
                "%' or task like '%" .
                mysqli_real_escape_string($conn,$_GET["keywords"]) .
                "%' or status like '%" .
                mysqli_real_escape_string($conn,$_GET["keywords"]) .
                "%' or category like '%" .
                mysqli_real_escape_string($conn,$_GET["keywords"]) .
                "%' or cust_id like '%" .
                mysqli_real_escape_string($conn,$_GET["keywords"]) .
                "%' or content like '%" .
                mysqli_real_escape_string($conn,$_GET["keywords"]) .
                "%')";
        }
if (isset($customers)) {
            $query .=
                "and cust_id like '%" . $_REQUEST["customers"] . "%' ";
        }
        if (
            isset($search_user_id) &&
            $search_user_id != "" &&
            !is_null($search_user_id)
        ) {
            $query = "and FIND_IN_SET('" . $search_user_id . "',emp_id) ";
        }
        if (
            isset($search_creator_id) &&
            $search_creator_id != "" &&
            !is_null($search_creator_id)
        ) {
            $query .= "and add_by = '" . $_REQUEST["search_creator_id"] . "' ";
        }
        if (
            isset($search_category_id) &&
            $search_category_id != "" &&
            !is_null($search_category_id)
        ) {
            $query .=
                "and category like '%" .
                $_REQUEST["search_category_id"] .
                "%' ";
        }
        if (
            isset($search_status_id) &&
            $search_status_id != "" &&
            !is_null($search_status_id)
        ) {
            $query .=
                "and status like '%" . $_REQUEST["search_status_id"] . "%' ";
        }
        if (
            isset($search_deadline) &&
            $search_deadline != "" &&
            !is_null($search_deadline)
        ) {
            if (
                $search_deadline == "Ongoing" ||
                $search_deadline == "ASAP" ||
                $search_deadline == "Today"
            ) {
                $query .=
                    "and com_date like '%" .
                    $_REQUEST["search_deadline"] .
                    "%' ";
            } else {
                $query .=
                    "and ( com_data BETWEEN '" .
                    date("Y-m-d 00:00:00", strtotime($_REQUEST["start_date"])) .
                    "%' AND '" .
                    date("Y-m-d 23:59:00", strtotime($_REQUEST["end_date"])) .
                    "%' )";
            }
        }

        if ($_SESSION["level"] == "admin") {
            $agg =
                "where $task_update_at $s_id $query and company_id='" .
                $_SESSION["company_id"];
        } else {
            $agg =
                "where $task_update_at $s_id $query and $user_id company_id='" .
                $_SESSION["company_id"];
        }
    } else {
        if ($_SESSION["level"] == "admin") {
            $agg =
                "where $task_update_at and $s_id company_id='" .
                $_SESSION["company_id"];
        } else {
            $agg =
                "where $task_update_at and $s_id $user_id company_id='" .
                $_SESSION["company_id"];
        }
    }

    $qrytrans = "select * from task_content " . $agg . "'";
    //echo "@@".$qrytrans;
    $result1 = mysqli_query($conn,$qrytrans);
    $total_cus = mysqli_num_rows($result1);
	
	
	//for colors 
	
$qry_fixed_color= "select * from fixed_status_color";
	$rowre_color = mysqli_query($conn,$qry_fixed_color);
	$rows_color = mysqli_fetch_assoc($rowre_color);
	$new_open = $rows_color['new_open'];
	$in_progress = $rows_color['in_progress'];
	$completed = $rows_color['completed'];
	
$permanent_status_color = [
    "New Open" => $new_open,      // Blue
    "In Progress" => $in_progress,   // Orange
    "Completed" => $completed      // Green
];

// 2️⃣ Custom statuses (fetch from DB)
$company_id = $_SESSION['company_id'];
$custom_list = [];
$status_color_array = $permanent_status_color; // start with permanent

$q = mysqli_query($conn, "SELECT status_data, status_color FROM custom_task_status WHERE company_id='$company_id'");
if(mysqli_num_rows($q) > 0){
    $row = mysqli_fetch_assoc($q);

    // custom status names
    $custom_list = json_decode($row['status_data'], true);

    // custom colors
    if(!empty($row['status_color'])){
        $custom_colors = explode(',', $row['status_color']);
        foreach($custom_colors as $item){
            list($name, $color) = explode(':', $item);
            $status_color_array[$name] = $color;
        }
    }
}
    ?>
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12" style='    margin-top: 12px;'>
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Today Updated Task </h3>
                            <div class="caption pull-right" style="font-size: 18px;">
                                Total Records: <?php echo $total_cus; ?>
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body table-scrollable" style="overflow-x:scroll;">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Task ID</th>
                                        <th style="width:15%">Task Headline</th>
                                        <!--<th>Attachment</th>-->
                                        <th>Category</th>
                                        <th>Creator</th>
                                        <th>Customer</th>
                                        <th>Assignee</th>
                                        <th>Create Date</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                        <th style="width:8%">Action</th>

                                    </tr>
                                </thead>
                                <tbody class="bg-same">

                                <?php
                                $a = mysqli_num_rows($result1);
                                $max = ceil($a / 15);
                                if (isset($_GET["p"])) {
                                    if ($_GET["p"] < 1) {
                                        $p = 1;
                                    } else {
                                        $p = $_REQUEST["p"];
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
                                $t = $r * 15;
                                 $qrytrans =
                                    "select * from task_content " .
                                    $agg .
                                    "' order by task_update_at desc limit $s,15";
                                ($rstrans = mysqli_query($conn,$qrytrans)) or
                                    die(mysqli_error($conn));

                                $i = 1;
                                $o = 0;
                                while (
                                    $rowtrans = mysqli_fetch_array($rstrans)
                                ) {
									
								$color = 'black';
										
									$status = $rowtrans['status'];
									$background_color = "white";   
    $background_color = isset($status_color_array[$status]) ? $status_color_array[$status] : "white"; 



// 3️⃣ Function to get contrasting text color
if (!function_exists('getTextColor')) {
    function getTextColor($bgColor) {
        if (empty($bgColor)) return 'black';
        if (strpos($bgColor, '#') === 0 && strlen($bgColor) == 7) {
            $r = hexdec(substr($bgColor, 1, 2));
            $g = hexdec(substr($bgColor, 3, 2));
            $b = hexdec(substr($bgColor, 5, 2));
            $brightness = ($r * 299 + $g * 587 + $b * 114) / 1000;
            return ($brightness < 128) ? 'white' : 'black';
        }
        return 'black';
    }
}

$text_color = getTextColor($background_color);

                                    $user_list = "";
                                    $task_sno = base64_encode($rowtrans["sno"]);
                                    $da_c = $rowtrans["com_date"];
                                    if (
                                        $rowtrans["com_date"] == "Custom Date"
                                    ) {
                                        $da_c = $rowtrans["com_data"];
                                    }
                                    $j = ($_REQUEST["p"] - 1) * 15 + $i;
                                    $emp_name1 = $rowtrans["emp_id"];
                                    $emp_name_1 = $rowtrans["add_by"];
                                    // $emp_name_ = array_search(
                                        // $emp_name_1,
                                        // $emp_array
                                    // );
                                    // $emp_name = array_search(
                                        // $emp_name1,
                                        // $emp_array
                                    // );
									
									$emp_name_ = isset($emp_array[$emp_name_1]) ? $emp_array[$emp_name_1] : '';
$emp_name  = isset($emp_array[$emp_name1]) ? $emp_array[$emp_name1] : '';
                                    $a_down_link = "&nbsp;&nbsp;&nbsp;";
                                    
                                    $sno = $rowtrans["sno"];

                           $user_id_arr = explode(",", $emp_name1);

$full_user_list = "<ul class='assignee_pad'>";  // Full list HTML
$first_two_list = "<ul class='assignee_pad'>";  // First 2 HTML

if (is_array($user_id_arr)) {
    $count = 0;
    foreach ($user_id_arr as $user_id) {
        $display_name = get_display_username_by_id($user_id);
        $display_name = mb_substr($display_name, 0, 20);

        // Full list
        $full_user_list .= "<li>" . $display_name . "</li>";

        // First 2
        if ($count < 2) {
            $first_two_list .= "<li>" . $display_name . "</li>";
        }

        $count++;
    }
    $full_user_list .= "</ul>";
    $first_two_list .= "</ul>";
}

                                    if ($rowtrans["task_file"]) {
                                        $link_file =
                                            "//" .
                                            $_SERVER["HTTP_HOST"] .
                                            "/task_manage/" .
                                            $rowtrans["task_file"];
                                        $a_down_link = "<a href='$link_file' download>Download</a>";
                                    }
                                    $tas = $rowtrans["task"];
                                    echo '<tr id="row' . $i . '">';
                                    echo "<td>" . ($s + 1) . "</td>";
                                    echo "<td>" . $sno . "</td>";
									?>
									                                 <td style="color:blue">
 <div onclick="openInNewTab('view_task.php?sno=<?php echo $task_sno; ?>')" 
         style="cursor:pointer;">
    <div class="task-text" 
         data-full="<?php echo htmlspecialchars($tas); ?>" 
         style="font-size:16px; line-height:1.4;">
        <?php echo substr($tas, 0, 40); ?>...
    </div>
    </div>

    <a href="javascript:void(0);" 
       onclick="toggleTaskContent(this)" 
       class="text-primary task-toggle" 
       style="font-size:13px; text-decoration:underline; display:inline-block; margin-top:5px;">
       View More
    </a>
</td>
									
                                   <?php
                                        echo '<td style="color:black"><span data-toggle="tooltip" data-placement="left" title="' .
                                            $rowtrans["category"] .
                                            '">' .
                                            substr(
                                                $rowtrans["category"],
                                                0,
                                                15
                                            ) .
                                            "</td>";
                                        echo '<td style="color:black" data-placement="left" title="' .
                                            $emp_name_ .
                                            '">' .
                                            substr($emp_name_, 0, 15) .
                                            "</td>";
                                        /*echo '<td>'.$emp_name.'</td>';*/
                                        if ($rowtrans["cust_id"]) {
                                            # code...

                                            echo '<td style="color:black">' .
                                                $rowtrans["cust_id"] .
                                                "</td>";
                                        } else {
                                            echo '<td style="color:bliue">Not Set.</td>';
                                        }
										
										?>
										
									<td style="color:black">
    <div class="assignee-container" 
         data-full="<?php echo htmlspecialchars($full_user_list); ?>" 
         data-short="<?php echo htmlspecialchars($first_two_list); ?>">
        <?php echo $first_two_list; ?>
    </div>

    <?php if(php8_count($user_id_arr) > 2) { ?>
        <a href="javascript:void(0);" 
           onclick="toggleAssignees(this)" 
           class="text-primary" 
           style="font-size:13px; text-decoration:underline; display:inline-block; margin-top:5px;">
           View More
        </a>
    <?php } ?>
</td>
											
											<?php

                                        echo '<td style="color:black">' .
                                            $rowtrans["add_date"] .
                                            "</td>";
                                        echo '<td style="color:black" title="' .
                                            $da_c .
                                            '">' .
                                            substr($da_c, 0, 18) .
                                            "</td>";
                                       echo "<td title='" . $status . "' style='background-color: $background_color; color: $text_color'>" . mb_substr($status, 0, 200) . "</td>";
                                   
                                    // color code ends

                                    // echo '<td title="'.$status.'">'.substr($status,0,15).'</td>';
                                    ?>
                                          <?php if (
                                              isset($_GET["s_id"]) &&
                                              $_GET["s_id"] != ""
                                          ) {
                                              $edit_url =
                                                  "edit_task.php?sno=" .
                                                  $task_sno .
                                                  "&s_id=" .
                                                  $_GET["s_id"];
                                          } else {
                                             $edit_url = 'edit_checklist_task.php?task_id=' . $rowtrans['sno'] 
            . '&redirect_page=' . basename($_SERVER['PHP_SELF'])
            . '&' . $_SERVER['QUERY_STRING'];
                                          } ?>
                                            <td style="width:105px;">
                                                <a style="margin-right:5px;" class="btn btn-default btn-xs"
                                                    href="view_task.php?sno=<?php echo $task_sno; ?>" title="Track"><i
                                                        class="fa fa-file-text"></i></a>
                                                <a href="<?php echo $edit_url; ?>"
                                                    class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a>
                                                <?php if (
                                                    $_SESSION["level"] ==
                                                        "admin" ||
                                                    $_SESSION["level"] ==
                                                        "admin_right"
                                                ) { ?>
                                                    <!-- <a
                                                    onclick="return confirm('Are you sure you want to Remove?');"
                                                    href='delete_task.php?sno=<?php echo $task_sno; ?>'
                                                    class="btn btn-default btn-xs"><i class="fa fa-trash"></i></a> --> 

                                                    <a href='javascript:void(0);' data-sno="<?php echo $task_sno; ?>" class="btn btn-default btn-xs remove_task" title="Delete"><i class="fa fa-trash"></i></a>
                                                    <?php } ?>

                                                    
                                                </td>
                                                
                                            <?php
                                            echo "</tr>";
                                            $i++;
                                            ++$s;

                                }
                                ?>
                                </tbody>
                            </table>
                            <div class="clearfix"></div>

                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-md-5 col-sm-12">
                                    <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                        <?php
                                        $start = $s + 1;
                                        if ($a > $start + 15) {
                                            $end = $start + 14;
                                        } else {
                                            $end = $a;
                                        }
                                        echo "Showing $start to $end of $a entries";
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-7 col-sm-12">
                                    <div id="sample_1_paginate"
                                        class="dataTables_paginate paging_bootstrap_full_number">
                                        <ul style="visibility: visible;" class="pagination">
                                        <?php
                                        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$change = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; 

                                        $pag = "p=" . $_REQUEST["p"];
                                        $lop = $_REQUEST["p"] - 1;
                                        $pop = $_REQUEST["p"] + 1;
                                        $amla = "p=" . $lop;
                                        $amlp = "p=" . $pop;
                                        $frt = "p=1";
                                        $lst = "p=" . $max;

                                        echo "<li class='prev'><a href='" .
                                            str_replace($pag, $frt, $change) .
                                            "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                        if ($_REQUEST["p"] > 1) {
                                            echo "<li class='prev'><a href='" .
                                                str_replace(
                                                    $pag,
                                                    $amla,
                                                    $change
                                                ) .
                                                "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
                                        }
                                        for ($i = 1; $i <= $max; $i++) {
                                            if (
                                                $i >= $_REQUEST["p"] - 4 &&
                                                $i <= $_REQUEST["p"] + 4
                                            ) {
                                                $pag = "p=" . $_REQUEST["p"];
                                                $aml = "p=" . $i;
                                                if ($i == $_REQUEST["p"]) {
                                                    $active = "active";
                                                } else {
                                                    $active = "";
                                                }
                                                echo "<li class=$active><a href='" .
                                                    str_replace(
                                                        $pag,
                                                        $aml,
                                                        $change
                                                    ) .
                                                    "'>";
                                                echo $i;

                                                echo "</a></li>";
                                            }
                                        }

                                        if ($_REQUEST["p"] < $max) {
                                            echo "<li class='next'><a href='" .
                                                str_replace(
                                                    $pag,
                                                    $amlp,
                                                    $change
                                                ) .
                                                "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
                                        }

                                        echo "<li class='next'><a href='" .
                                            str_replace($pag, $lst, $change) .
                                            "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
                                        ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL; ?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#start_date").datetimepicker({format: 'DD-MM-YYYY'});
        $("#end_date").datetimepicker({format: 'DD-MM-YYYY'});

        $("#search_deadline").change(function(){
            if($(this).val()=="Custom Date"){
                $('.display_date').removeClass('hide');
            }else{
                $('.display_date').addClass('hide');
            }
        }); 
    });
	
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
<?php include_once "footer.php"; ?>

<?php
}
?>

<script>
function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }
</script>

	<script>
function toggleTaskContent(el) {
    const container = el.closest('td').querySelector('.task-text');
    const fullContent = container.getAttribute('data-full');
    const shortContent = fullContent.substring(0, 40) + "...";

    if(el.getAttribute('data-expanded') === 'true') {
        // Collapse to short content
        container.innerText = shortContent;
        el.innerText = "View More";
        el.setAttribute('data-expanded', 'false');
    } else {
        // Expand to full content
        container.innerText = fullContent;
        el.innerText = "View Less";
        el.setAttribute('data-expanded', 'true');
    }
}
</script>

<script>
function toggleAssignees(el) {
    const container = el.closest('td').querySelector('.assignee-container');
    const fullContent = container.getAttribute('data-full');
    const shortContent = container.getAttribute('data-short');

    if(el.getAttribute('data-expanded') === 'true') {
        // Collapse to first 2 (short)
        container.innerHTML = shortContent;
        el.innerText = "View More";
        el.setAttribute('data-expanded', 'false');
    } else {
        // Expand to full
        container.innerHTML = fullContent;
        el.innerText = "View Less";
        el.setAttribute('data-expanded', 'true');
    }
}
</script>