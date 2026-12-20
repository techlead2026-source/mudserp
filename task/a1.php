<!DOCTYPE html>
<?php
include_once "chklogin.php";
if ($val == 1) {

// print_r($_SESSION);
// die;

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);  


    visited(
        $_SERVER["REMOTE_ADDR"],
         "Visited:Task Management/Manage All Task Page ",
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
    ?>
<style>
.navbar-nav .cus-btn > #close_window {
    background-color: #DD4B39;
   
}

	
.cus-btn a{ 
	margin-bottom:20px;
}
}
.content-bar{
	display:none;
}
.content-header{
	margin-top:-30px;
}
@media screen and (max-width:1024px){
	.i_btn_form, .btn.blue{
		float:right;
	}
	.i_btn_form{
		margin-right:50px;
	}
} 

 #hideshow {
    display: none; 
}

@media only screen and (max-width: 768px) {
	
	.content-header{
		margin-top:15px;
		margin-bottom: -30px;
}

</style>



<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Manage All Task</li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Manage All Task</h1>
		 <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
        <?php if (isset($_GET["s_id"]) && $_GET["s_id"] != "") { ?>
            &nbsp;&nbsp;<strong> <a href="<?php echo SITE_URL .
                "admin/support/edit_ticket.php?id=" .
                $_GET["s_id"]; ?>"> ( Ticket ID : <?php echo $_GET[
    "s_id"
]; ?> ) </a></strong>
            <?php } ?>
        <!--<ul class="nav navbar-nav navbar-right">
           
            <li>
                <form class="form-inline" method="get" action="all_task.php?p=1" style="float:right; padding-right:30px;">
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

        </ul>-->
		
		
		 <ul class="nav navbar-nav navbar-right">
            
            <li>
              
			<?php
			if($_SESSION['level'] == 'admin'){
				
				?>
            <li class="">
                <form action="download_task.php" method="get">
				<input type="hidden" name="keywords" value="<?php echo $_GET['keywords']; ?>">
                        <input type="hidden" name="search_user_id" value="<?php echo $_GET['search_user_id']; ?>">
						 <input type="hidden" name="search_creator_id" value="<?php echo $_GET['search_creator_id']; ?>">
						  <input type="hidden" name="search_category_id" value="<?php echo $_GET['search_category_id']; ?>">
						  <input type="hidden" name="search_status_id" value="<?php echo $_GET['search_status_id']; ?>">
						  <input type="hidden" name="customers" value="<?php echo $_GET['customers']; ?>">
						   <input type="hidden" name="search_deadline" value="<?php echo $_GET['search_deadline']; ?>">
						   <input type="hidden" name="start_date" value="<?php echo $_GET['start_date']; ?>">
						   <input type="hidden" name="end_date" value="<?php echo $_GET['end_date']; ?>">
                    <button type="submit" class="dow-btn" value="Export Task Details"><i
                            class="fa fa-download"></i></button>
                </form>
            </li>
			<?php 
			}
			?>
			
			<style>
			#close_window{
				display:none;
			}
			@media screen and (max-width: 700px) {
    #close_window {
        display: inline-block; /* 'block' can stretch the button full width */
        margin-right: 10px;
        margin-top: 3px;
        width: auto;
        white-space: nowrap;

   margin-bottom:15px;
        padding: 6px 12px !important;
        line-height: 1.42857143 !important;
        font-size: 14px;
        vertical-align: middle;
    }
}
				
			
			</style>
			    
			
			 <li class="cus-btn"><a id="open_srch" style=""><i class="fa fa-search"></i></a></li>
            <!---/ bulk Modal box-->
        </ul>
		
		  
		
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
         " AND page_name = 'all_taskss'";
     ($searchList = mysqli_query($conn, $searchList)) or
         die(mysqli_error($conn));
     if (mysqli_num_rows($searchList) > 0) {
         $qry_tkt =
             "UPDATE `tbl_search_fields` SET `search_field`='" .
             $menu .
             "' WHERE page_name = 'all_taskss' AND company_id = '" .
             $_SESSION["company_id"] .
             "'";
        
		 $exe_tkt = mysqli_query($db,$qry_tkt);
     } else {
         $qry_tkt =
             "insert into tbl_search_fields (search_field, page_name, company_id) values ('" .
             $menu .
             "','all_taskss', '" .
             $_SESSION["company_id"] .
             "')";
        $exe_tkt = mysqli_query($db,$qry_tkt);
     }
     ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('all_task.php?p=1'); 
            </script>
            <?php
 }
 $searchFiels = "";
 $searchList =
     "SELECT search_field FROM tbl_search_fields WHERE company_id = " .
     $_SESSION["company_id"] .
     " AND page_name = 'all_taskss'";
 ($searchList = mysqli_query($conn, $searchList)) or die(mysqli_error($conn));
 while ($searchListR = mysqli_fetch_assoc($searchList)) {
     $searchFiels = $searchListR["search_field"];
 }
 $searchFiels = explode(",", $searchFiels);
 ?>
 

 

    


<div class="card filter-card">
  <div class="card-body">
    <div class="row g-2">

      <div class="col-md-3">
        <input type="text" name="keywords" class="form-control" placeholder="🔍 Keywords">
      </div>

      <div class="col-md-2">
        <select class="form-select">
          <option>- Assignee -</option>
        </select>
      </div>

      <div class="col-md-2">
        <select class="form-select">
          <option>- Creator -</option>
        </select>
      </div>

      <div class="col-md-2">
        <select class="form-select">
          <option>- Status -</option>
        </select>
      </div>

      <div class="col-md-2">
        <input type="date" class="form-control">
      </div>

      <div class="col-md-1 d-grid">
        <button class="btn btn-primary">Search</button>
      </div>

    </div>
  </div>
</div>

	


    <?php
    if (isset($_SESSION["success"]) && $_SESSION["success"] != "") { ?>
     <!--   <div class="col-md-12 success_alert">
            <div class="alert alert-success">
                <?php echo $_SESSION["success"]; ?>
            </div>
        </div>-->
<?php unset($_SESSION["success"]);
		}

	$search_keyword = mysqli_real_escape_string($db,$_REQUEST["keyword"]);
$search_flexible = str_replace(' ', '%', $search_keyword);

 $search_keywords = mysqli_real_escape_string($db,$_REQUEST["keywords"]); 
$search_flexibles = str_replace(' ', '%', $search_keywords);

    $user_sno = $_SESSION["user_sno"];
    //echo "@@@".$userid_;
    $user_id = "";
    /*if($userid_) {
            $user_id="add_by IN (".$user_sno.") and";
        }*/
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
        //$s_id=" sno='".$_GET['keyword']."' and ";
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
		
	

        ###$agg="where (sno like '%".$_REQUEST['keyword']."%' or task like '%".$_REQUEST['keyword']."%' or status like '%". $_REQUEST['keyword']."%' or content like '%".$_REQUEST['keyword']."%' $erer) and $s_id $user_id company_id='".$_SESSION['company_id'];
        if ($_SESSION["level"] == "admin") {
			
            $agg =
                "where (sno like '%" .
                $search_flexible .
                "%' or task like '%" .
                $search_flexible .
                "%' or status like '%" .
                $search_flexible .
                "%' or content like '%" .
                $search_flexible .
                "%' $erer) and $s_id company_id='" .
                $_SESSION["company_id"];
        } else {
            $agg =
                "where (sno like '%" .
                $search_flexible .
                "%'  or task like '%" .
                $search_flexible .
                "%' or status like '%" .
                $search_flexible .
                "%' or category like '%" .
                $search_flexible .
                "%' or cust_id like '%" .
                $search_flexible .
                "%'  or content like '%" .
                $search_flexible .
                "%' $erer) and $s_id $user_id company_id='" .
                $_SESSION["company_id"];
        }
    } elseif (isset($_GET["search"])) {
		visited($_SERVER['REMOTE_ADDR'], 'Searched:Task Management/Searched Manage All Task ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
        if (isset($_GET["s_id"]) && $_GET["s_id"] != "") {
            $s_id = "and ticket_id='" . $_GET["s_id"] . "'";
        }
        $search_user_id = $_REQUEST["search_user_id"];
        $search_creator_id = $_REQUEST["search_creator_id"];
        $search_category_id = $_REQUEST["search_category_id"];
        $search_status_id = $_REQUEST["search_status_id"];
        $search_deadline = $_REQUEST["search_deadline"];
        $customers = $_REQUEST["customers"];
		 $task_type = $_REQUEST["task_type"];
		 
		
		 
		 if($_REQUEST["c_date"]==''){
			  $c_date= '1970-01-01';
		 }
		 else{
			  $c_date=date('Y-m-d',strtotime($_REQUEST["c_date"]));
		 }
		 
		 $ce_date= date('Y-m-d',strtotime($_REQUEST["ce_date"]));  
		 
		 

        if ($_GET["keywords"]) {
            $query .=
                " and (sno like '%" .
                $search_flexibles .
                "%' or task like '%" .
                $search_flexibles .
                "%' or status like '%" .
                $search_flexibles .
                "%' or category like '%" .
                $search_flexibles .
                "%' or cust_id like '%" .
                $search_flexibles .
                "%' or content like '%" .
                $search_flexibles .
                "%')";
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
                mysqli_real_escape_string($db,$_REQUEST["search_category_id"]) .
                "%' ";
        }

			 if (isset($_REQUEST['search_status_id']) && $_REQUEST['search_status_id'] != '') {

    $search_status_id = mysqli_real_escape_string($db,$_REQUEST['search_status_id']);
		 if ($search_status_id == 'Pending Task') {
        $query .= " AND task_content.status <> 'Completed' ";
    } else {
        $query .= " AND task_content.status LIKE '%" . mysqli_real_escape_string($conn, $search_status_id) . "%' ";
    }
	}
			
			
			$query .= " AND ( add_date BETWEEN '" . $c_date . " 00:00:00' AND '" . $ce_date . " 23:59:59' )";

			
        // if (isset($search_status_id)) {
            // $query .=
                // "and status like '%" . $_REQUEST["search_status_id"] . "%' ";
        // }
		
		 if (isset($customers)) {
            $query .=
                "and cust_id like '%" . mysqli_real_escape_string($db,$_REQUEST["customers"]) . "%' ";
        }
		if (isset($task_type)) {
            $query .=
                "and task_type_new like '%" . $_REQUEST["task_type"] . "%' ";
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
                //$query .= "and com_date like '%Custom Date%' and com_data like '%".$_REQUEST['search_deadline']."%' ";
                //$query .= "and ( com_data BETWEEN '".$_REQUEST['start_date']."' AND '".$_REQUEST['end_date']."' )";
                $query .=
                    "and ( com_data BETWEEN '" .
                    date("Y-m-d 00:00:00", strtotime($_REQUEST["start_date"])) .
                    "%' AND '" .
                    date("Y-m-d 23:59:00", strtotime($_REQUEST["end_date"])) .
                    "%' )";
            }
        }

        if ($search_user_id) {
            $query .= " and FIND_IN_SET('" . $search_user_id . "',emp_id)";
            # code...
        }

        ###$agg="where 1 $s_id $query and $user_id company_id='".$_SESSION['company_id'];
        //echo "@@".$agg; die;
        if ($_SESSION["level"] == "admin") {
            $agg =
                "where 1 $s_id $query and company_id='" .
                $_SESSION["company_id"];
        } else {
            $agg =
                "where 1 $s_id $query and $user_id company_id='" .
                $_SESSION["company_id"];
        }
    } else {
        if ($_SESSION["level"] == "admin") {
            $agg = "where $s_id company_id='" . $_SESSION["company_id"];
        } else {
            $agg =
                "where $s_id $user_id company_id='" . $_SESSION["company_id"];
        }

    }

    //$qrytrans = "select * from task_content ".$agg."' order by task_update_at";
     $qrytrans = "select * from task_content " . $agg . "'";

    //echo "@@@".$qrytrans;
    $result1 = mysqli_query($db,$qrytrans);
    $total_cus = mysqli_num_rows($result1); 
	
	
	
	//for colors 
	
$qry_fixed_color= "select * from fixed_status_color";
	$rowre_color = mysqli_query($db,$qry_fixed_color);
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

$q = mysqli_query($db, "SELECT status_data, status_color FROM custom_task_status WHERE company_id='$company_id'");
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


		<style>
/* Card look */
.card {
  border-radius: 14px;
  border: none;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  margin-bottom: 20px;
}

.card-header {
  background: #f8f9fa;
  border-bottom: 1px solid #eee;
  font-weight: 600;
}

/* Filter */
.filter-card .form-control,
.filter-card .form-select {
  border-radius: 10px;
  padding: 10px 12px;
}

/* Table */
.table thead th {
  background: #f1f3f6;
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: 0.4px;
}

.table td {
  font-size: 14px;
}

/* Status */
.status-badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.status-open {
  background: #0d6efd;
  color: #fff;
}

.status-progress {
  background: #ffc107;
  color: #000;
}

.status-hold {
  background: #6c757d;
  color: #fff;
}

/* Action icons */
.action-btn {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: #f1f3f6;
  margin-right: 5px;
}

.action-btn:hover {
  background: #0d6efd;
  color: #fff;
}


						</style>

						
    <div class="clearfix"></div>
   <div class="card task-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Manage All Tasks</h5>
    <span class="badge bg-secondary">Total: <?php echo $total_cus; ?></span>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Task ID</th>
          <th>Headline</th>
          <th>Category</th>
          <th>Creator</th>
          <th>Customer</th>
          <th>Assignee</th>
          <th>Create Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
        <!-- Your PHP while loop stays SAME -->
      </tbody>
    </table>
  </div>
</div>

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
		
		 $("#c_date").datetimepicker({format: 'DD-MM-YYYY'});
        $("#ce_date").datetimepicker({format: 'DD-MM-YYYY'});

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
<script>
/*
	function trackstatus(tract_id,task_status)
	{ //  alert(task_status);  
		var sno=tract_id;
		var task_status=task_status;
		var eleid="trackstatus"+sno;
		
		//alert(eleid);
		
		var data={id:sno,task_status:task_status};
		$.ajax({
			url: "task_status_update.php",
			type: "post",
			data: data,
			success: function(resp) {   
				 resp=parseInt(resp);
                  $("#"+eleid).val(resp);
			}  
		});   
		
	}  */
	
	$(document).ready(function(){
		$('.show_to_customer').change(function(){
			var sno = $(this).val(); 
			if($(this).is(':checked')){
				var task_status = 1;
			} else {
				var task_status = 0;
			}
			var data={id:sno,task_status:task_status};
			$.ajax({
				url: "task_status_update.php",
				type: "post",
				data: data,
				success: function(response) { 
				}  
			});   
		});
	});

</script>

<!--===== Select 2 Function ===== --->
<script>
	$(document).ready(function() {
			$('.search_list').select2();
			$('select').select2();
		}); 
</script>	
<!--===== Select 2 Function ===== --->

<script>
$(document).ready(function() {
    var pageIdentifier = window.location.pathname;  
    if (sessionStorage.getItem('sectionVisible_' + pageIdentifier) === 'true') {
        $('#hideshow').show(); 
    } else {
        $('#hideshow').hide();  
    }
    $('#open_srch').click(function() {
        $('#hideshow').slideToggle();  
        if ($('#hideshow').is(':visible')) {
            sessionStorage.setItem('sectionVisible_' + pageIdentifier, 'true');  
        } else {
            sessionStorage.setItem('sectionVisible_' + pageIdentifier, 'false');  
        }
    });
});
</script>
<script>

let openedTabs = {}; 
function openInNewTab(url) {
    var height = window.innerHeight;
    var width;

    // Set width based on screen size
    if (window.innerWidth < 1024) {
        width = 840; // Tablet landscape
    } else if (window.innerWidth < 1280) {
        width = 1080; // Small laptop
    } else if (window.innerWidth < 1440) {
        width = 1150; // Medium laptop
    } else if (window.innerWidth < 1680) {
        width = 1320; // Large laptop
    } else if (window.innerWidth < 1920) {
        width = 1400; // Small desktop
    } else if (window.innerWidth < 2560) {
        width = 1600; // Large desktop
    } else {
        width = 1800; // Ultra-wide desktop
    }

   if (openedTabs[url] && !openedTabs[url].closed) {
        openedTabs[url].focus(); 
    } else {
        openedTabs[url] = window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
    }
}



$(document).ready(function () {
    $(".checklist_Task").on("change", function () {
        let sno = $(this).val(); 
        let isChecked = $(this).is(":checked") ? 1 : 0; 
		
		 let urlParams = new URLSearchParams(window.location.search);
        let isEditMode = urlParams.has("page") && urlParams.get("page") === "edit" ? "Yes" : "No";
		//alert(isEditMode);
        
        $.ajax({
            url: "insert_checklist_task.php", 
            type: "POST",
            data: {
               sno: sno,
                isChecked: isChecked,
                edit_task: isEditMode
            },
            success: function (response) {
                
                alert(response.trim());
				 if (window.opener) {
                    window.opener.location.reload(); // Refresh the parent window
                }           
            },
            error: function (xhr, status, error) {
               
                console.error("Error: " + error);  
            }
        });
    });
});

</script>
<script>
	 document.getElementById("close_window").addEventListener("click", function() {
    window.close();
});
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