<!DOCTYPE html>
<?php
include "chklogin.php";
if ($val == 1) {

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:Task Management/Dashboard Page ",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /*-------------*/ include "head.php"; /*----------*/
    /*-------------*/ include "header.php"; /*----------*/
    /*-------------*/ include "sidebar.php"; /*----------*/
    //==============================================================//
    $emp_array = [];
    $qrytra =
        "select * from user where company='" .
        $_SESSION["company"] .
        "' order by name";
    ($rstr = mysqli_query($db,$qrytra)) or die(mysqli_error($db));
    $assign = "";
    while ($rst = mysqli_fetch_assoc($rstr)) {
        $rst1 = $rst["name"];
        $rst2 = $rst["sno"];
        $emp_array[$rst1] = $rst2;
    }

    // BEGIN select list code of reports
    $qry_report = "select report_name,page_name from task_report_select";
    ($rs_report = mysqli_query($db,$qry_report)) or die(mysqli_error($db));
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
	.content-header{
	 margin-top:50px;
 }
}
</style>
<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Today Updated Task</li>
        </ol>
    </section>
    <section class="content-header">
        <div class="row">
            <div class="col-md-5 col-sm-12 col-xs-12">
                <h1 style="float:left;">Today Updated Task </h1>
				<a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
            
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
         <!--    <div class="col-md-7 col-sm-12 col-xs-12 m_dev">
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
            <div class="col-md-11 ">
                     
                    </div>
                                         <div class="col-md-1 col-sm-1 col-xs-12 ">

                            <button id="open_srch"style="margin: 0px 0px;height: 48px;background-color:#337ab7;border:4px solid #337ab7;width: 48px"><i class="fa fa-search" style="color:white;"></i></button>
        </div>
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
                           $exe_tkt= mysqli_query($db,$qry_tkt);

         //$exe_tkt = $conn->query($qry_tkt);
     } else {
         $qry_tkt =
             "insert into tbl_search_fields (search_field, page_name, company_id) values ('" .
             $menu .
             "','updated_task', '" .
             $_SESSION["company_id"] .
             "')";
                           $exe_tkt= mysqli_query($db,$qry_tkt);

         //$exe_tkt = $conn->query($qry_tkt);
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
                <div class="col-md-12 col-sm-12 col-xs-12"id="hideshow">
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
                                    ($rstr = mysqli_query($db,$qrytra)) or
                                        die(mysqli_error($db));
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
                                                    "display_username"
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
                                    ($rstr = mysqli_query($db,$qrytra)) or
                                        die(mysqli_error($db));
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
                                                    "display_username"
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
                                <select id="category" class="form-control no-border-radius" name="search_category_id">
                                    <option value=""> - Select Category - </option>
                                </select>
                            </div>
                        </div>
                    <?php } ?>

                        <?php if (in_array("4", $searchFiels)) { ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select id="" class="form-control no-border-radius" name="search_status_id">
                                    <option value=""> - Select Status - </option>
                                    <option value="New Open"> New Open </option>
                                    <option value="In Progress"> In Progress </option>
                                    <option value="Outsource Task"> Outsource Task </option>
                                    <option value="Completed"> Completed </option>
                                    <option value="Hold"> Hold </option>
                                    <option value="Vendor Pending"> Vendor Pending </option>
                                    <option value="Approval Pending"> Approval Pending </option>
                                    <option value="Terminated"> Terminated </option>
                                    <option value="Still Pending"> Still Pending </option>
                                    <option value="Technically Done">Technically Done</option>

                                </select>
                            </div>
                        </div>
                    <?php } ?>

                        <?php if (in_array("5", $searchFiels)) { ?>
                        <div class="col-md-1 no-padding-left">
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
						
						<?php if( in_array('6', $searchFiels)){ ?>
						<div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                
                               <select  class="form-control no-border-radius" name="customers">
                                <option value=''>Select Customer</option>
                                               
                                            <?php
                                            $qrytra =
                                                "select distinct(cust_id) from task_content where company_id='" .
                                                $_SESSION["company_id"] .
                                                "' AND cust_id <> '' AND cust_id NOT REGEXP '^[0-9]+$' ORDER BY cust_id ASC";
                                            ($rstr = mysqli_query($db,$qrytra)) or
                                                die(mysqli_error($db));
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
    if (!empty($_GET["start_date"])) {
        $task_update_at =
            " ( task_update_at BETWEEN '" .
            date("Y-m-d", strtotime($_REQUEST["start_date"])) .
            "%' AND '" .
            date("Y-m-d", strtotime($_REQUEST["end_date"])) .
            "%' ) ";
        //$task_update_at = " task_update_at like '".date("Y-m-d", strtotime($_GET['update_date']) )."%'";
    } else {
        $task_update_at = " task_update_at like '" . date("Y-m-d") . "%'";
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
                $_REQUEST["keyword"] .
                "%' or task like '%" .
                $_REQUEST["keyword"] .
                "%' or status like '%" .
                $_REQUEST["keyword"] .
                "%' or com_date like '%" .
                $_REQUEST["keyword"] .
                "%' or com_data like '%" .
                $_REQUEST["keyword"] .
                "%' or content like '%" .
                $_REQUEST["keyword"] .
                "%' $erer) and $s_id company_id='" .
                $_SESSION["company_id"];
        } else {
            $agg =
                "where $task_update_at and (sno like '%" .
                $_REQUEST["keyword"] .
                "%' or task like '%" .
                $_REQUEST["keyword"] .
                "%' or status like '%" .
                $_REQUEST["keyword"] .
                "%' or com_date like '%" .
                $_REQUEST["keyword"] .
                "%' or com_data like '%" .
                $_REQUEST["keyword"] .
                "%' or content like '%" .
                $_REQUEST["keyword"] .
                "%' $erer) and $s_id $user_id company_id='" .
                $_SESSION["company_id"];
        }
    } elseif (isset($_REQUEST["search"])) {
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
                $_GET["keywords"] .
                "%' or task like '%" .
                $_GET["keywords"] .
                "%' or status like '%" .
                $_GET["keywords"] .
                "%' or category like '%" .
                $_GET["keywords"] .
                "%' or cust_id like '%" .
                $_GET["keywords"] .
                "%' or content like '%" .
                $_GET["keywords"] .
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
    $result1 = mysqli_query($db,$qrytrans);
    $total_cus = mysqli_num_rows($result1);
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
                                        <th>Customer</th>
                                        <th>Category</th>
                                        <th>Creator</th>
                                        <th>Assignee</th>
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
                                ($rstrans = mysqli_query($db,$qrytrans)) or
                                    die(mysqli_error($db));

                                $i = 1;
                                $o = 0;
                                while (
                                    $rowtrans = mysqli_fetch_array($rstrans)
                                ) {
									
									$create_Date = formatDateByCompany($rowtrans['add_date']);
		$hasTime = (date('H:i:s', strtotime($rowtrans['add_date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $create_Date)) {
    $create_Date .= ' ' . date('H:i:s', strtotime($rowtrans['add_date']));
}


                                    $user_list = "";
                                    $task_sno = base64_encode($rowtrans["sno"]);
                                    $da_c = $rowtrans["com_date"];
                                   if (
                                        $rowtrans["com_date"] == "Custom Date"
                                    ) {
                                        
										
										$da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}

                                    }
									else if($rowtrans["com_date"] == "Today"){
									 $da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}
									}
									else if($rowtrans["com_date"] == "ASAP"){
									$da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}
									}
									else{
									 $da_c = $rowtrans["com_date"];	
									}
                                    $j = ($_REQUEST["p"] - 1) * 15 + $i;
                                    $emp_name1 = $rowtrans["emp_id"];
                                    $emp_name_1 = $rowtrans["add_by"];
                                    $emp_name_ = array_search(
                                        $emp_name_1,
                                        $emp_array
                                    );
                                    $emp_name = array_search(
                                        $emp_name1,
                                        $emp_array
                                    );
                                    $a_down_link = "&nbsp;&nbsp;&nbsp;";
                                    $status = $rowtrans["status"];
                                    $sno = $rowtrans["sno"];

                           $user_id_arr = explode(",", $emp_name1);
if (is_array($user_id_arr)) {
    $user_list .= "<ul class='assignee_pad'>";
    foreach ($user_id_arr as $user_id) {
        $display_name = get_display_username_by_id($user_id);
        $display_name = mb_substr($display_name, 0, 15);
        $user_list .= "<li>" . $display_name . "</li>";
    }
    $user_list .= "</ul>";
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
                                    if (
                                        $_SESSION["level"] == "admin" ||
                                        $_SESSION["level"] == "admin_right"
                                    ) {
                                        echo '<td>
												<a style="margin-right:5px;" 
												   class="" 
												   href="javascript:void(0);" 
												   onclick="openInNewTab(\'view_task.php?sno=' . $task_sno . '\')" 
												   title="Task Log"> 
												   <span data-toggle="tooltip" data-placement="right" title="' . $tas . '">' . substr($tas, 0, 50) . '</span>
												</a>
											  </td>';
                                    } else {
                                        echo '<td><span data-toggle="tooltip" data-placement="right" title="' .
                                            $tas .
                                            '">' .
                                            substr($tas, 0, 50) .
                                            "</span></td>";
                                    }
                                    // echo '<td>'.$a_down_link.'</td>';
                                   
                                        echo '<td style="color:blue"><span data-toggle="tooltip" data-placement="left" title="' .
                                            $rowtrans["category"] .
                                            '">' .
                                            substr(
                                                $rowtrans["category"],
                                                0,
                                                15
                                            ) .
                                            "</td>";
                                        echo '<td style="color:blue" data-placement="left" title="' .
                                            display_usernamebyname($emp_name_) .
                                            '">' .
                                            display_usernamebyname(substr($emp_name_, 0, 15)) .
                                            "</td>";
                                        /*echo '<td>'.$emp_name.'</td>';*/
                                        if ($rowtrans["cust_id"]) {
                                            # code...

                                            echo '<td style="color:blue">' .
                                                $rowtrans["cust_id"] .
                                                "</td>";
                                        } else {
                                            echo '<td style="color:bliue">Not Set.</td>';
                                        }
                                        echo '<td style="color:blue" title="' .
                                            strip_tags($user_list) .
                                            '">' .
                                            $user_list .
                                            "</td>";

                                        echo '<td style="color:blue">' .
                                            $create_Date .
                                            "</td>";
                                        echo '<td style="color:blue" title="' .
                                            $da_c .
                                            '">' .
                                            substr($da_c, 0, 50) .
                                            "</td>";
                                        echo '<td style="color:blue;">' .
                                            $status .
                                            "</td>";
                                   
                                    // color code ends

                                    // echo '<td title="'.$status.'">'.substr($status,0,15).'</td>';
                                    ?>
                                          <?php if (
                                              isset($_GET["s_id"]) &&
                                              $_GET["s_id"] != ""
                                          ) {
                                              $edit_url =
                                                  "../../task/edit_task.php?sno=" .
                                                  $task_sno .
                                                  "&s_id=" .
                                                  $_GET["s_id"];
                                          } else {
                                              $edit_url =
                                                  "../../task/edit_task.php?sno=" .
                                                  $task_sno;
                                          } ?>
                                            <td style="width:105px;">
                                                <a style="margin-right:5px;" class="btn btn-default btn-xs"
											   href="javascript:void(0);" 
											   title="Track" 
											   onclick="openInNewTab('view_task.php?sno=<?php echo $task_sno; ?>')">
												<i class="fa fa-file-text"></i>
											</a>
                                              <!-- <a href="javascript:void(0);" 
										   class="btn btn-default btn-xs" 
										   title="Edit" 
										onclick="openInNewTab('../../task/<?php echo $edit_url; ?>')">
										   <i class="fa fa-pencil"></i>
										</a> -->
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

                                                   <!-- <a href='javascript:void(0);' data-sno="<?php echo $task_sno; ?>" class="btn btn-default btn-xs remove_task" title="Delete"><i class="fa fa-trash"></i></a>-->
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
                                        $change =
                                            "http://" .
                                            $_SERVER["SERVER_NAME"] .
                                            $_SERVER["REQUEST_URI"];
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

<script type="text/javascript">
list_category();

function list_category() {
    // var t_category =$('#category').val();
    var dt = "c_type=list";
    $.ajax({
        url: 'list_category.php',
        type: 'GET',
        cache: false,
        contentType: false,
        processData: false,
        data: dt,
        success: function(result) {
            $('#category').html('<option value=""> - Select Category - </option>')
            $('#category').append(result.cat_msg);
        },
        error: function(e) {
            alert(JSON.stringify(e));
        }
    });
}
</script>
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