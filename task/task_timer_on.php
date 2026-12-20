<!DOCTYPE html>
<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */


// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

include_once('chklogin.php');
if ($val==1)
{
visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Task Timer on Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      


   
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 
      $emp_array = [];

$qrytra = "SELECT * FROM user WHERE company='".$_SESSION["company"]."' ORDER BY name";
$rstr = mysqli_query($conn, $qrytra) or die(mysqli_error($conn));

while ($rst = mysqli_fetch_assoc($rstr)) {
    $emp_array[$rst["sno"]] = $rst["name"];
}
    //    $a=array("a"=>"red","b"=>"green","c"=>"blue");
    //    print_r($a);
    //    print_r($emp_array);
	
	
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
 
 <style>
  #hideshow {
    display: none; 
}

.content-header{
		margin-top:-10px !important;
		
	}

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
        padding: 10px 12px !important;
        line-height: 1.42857143 !important;
        font-size: 14px;
        vertical-align: middle;
		margin-left:20px;
    }
	
	.content-header{
		margin-top:15px;
	}
}

 </style>

<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
       
    </section>
    <section class="content-header">
        <h1>Task Timer ON</h1>
		 <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
	
		        <ul class="nav navbar-nav navbar-right" style="">
		  <li class="cus-btn"><a href="javascript:void(0)" onclick="openInNewTab('checklist-task1.php')"><i class="fa fa-plus"></i></a></li>
        </ul>
    </section>
	   

<style>
@media only screen and (max-width: 768px) {
.search_icon {
	right: 85px;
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
}

						
</style>

<?php 



?>

    <div class="clearfix"></div>
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12"  style="margin-top: 25px;">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">Task Timer ON</h3>
                            <div class="caption pull-right" style="font-size: 18px;">
								
                               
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
    $user_id = $_SESSION["user_sno"];
    $company_id = $_SESSION["company_id"];
    $level = $_SESSION["level"];

   
    $condition = ($level == 'admin') ? 
        "WHERE tth.company_id = '$company_id'" : 
        "WHERE tth.company_id = '$company_id' AND FIND_IN_SET('$user_id', tc.emp_id)";

  
    $qry_tasktimer = "
        SELECT tth.*, tc.*
        FROM task_timer_history tth
        INNER JOIN task_content tc ON tth.task_id = tc.sno
        $condition AND (tth.end_time IS NULL OR tth.end_time = '')
    ";

    $rowre_tasktimer = mysqli_query($conn, $qry_tasktimer);
    $sno = 1;

   
    while ($row = mysqli_fetch_assoc($rowre_tasktimer)) {
        $task_sno = base64_encode($row['sno']);
        $tas = $row['task'];
        $status = $row['status'];
		
		$color = 'black';
										
									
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
		
		
		$create_Date = formatDateByCompany($row['add_date']);
		$hasTime = (date('H:i:s', strtotime($row['add_date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $create_Date)) {
    $create_Date .= ' ' . date('H:i:s', strtotime($row['add_date']));
}
                                           if (
                                        $row["com_date"] == "Custom Date"
                                    ) {
                                        
										
										$da_c = formatDateByCompany($row["com_data"]);
		$hasTime = (date('H:i:s', strtotime($row["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($row['com_data']));
}

                                    }
									else if($row["com_date"] == "Today"){
									 $da_c = formatDateByCompany($row["com_data"]);
		$hasTime = (date('H:i:s', strtotime($row["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($row['com_data']));
}
									}
									else if($row["com_date"] == "ASAP"){
									$da_c = formatDateByCompany($row["com_data"]);
		$hasTime = (date('H:i:s', strtotime($row["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($row['com_data']));
}
									}
									else{
									 $da_c = $row["com_date"];	
									}
		$emp_name1 =$row['emp_id'];                           
                                        $emp_name_1 =$row['add_by'];                           
$emp_name_ = isset($emp_array[$emp_name_1]) ? $emp_array[$emp_name_1] : '';
$emp_name  = isset($emp_array[$emp_name1]) ? $emp_array[$emp_name1] : '';
        $user_list = '';

        // Generate user list

		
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


 
    ?>
        <tr>
            <td><?= $sno++ ?></td>
            <td><?= htmlspecialchars($row['task_id']) ?></td>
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
            <td style="color: <?= $color ?>">
                <span data-toggle="tooltip" data-placement="left" title="<?= htmlspecialchars($row['category']) ?>">
                    <?= htmlspecialchars(substr($row['category'], 0, 15)) ?>
                </span>
            </td>
            <td style="color: <?= $color ?>" data-placement="left" title="<?= display_usernamebyname($emp_name_) ?>">
                <?= display_usernamebyname($emp_name_) ?>
            </td>
            <td style="color: <?= $color ?>"><?= htmlspecialchars($row['cust_id']) ?></td>
			
			
			
         <td style="color:<?php echo $color?>">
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

            <td style="color: <?= $color ?>"><?= $create_Date ?></td>
            <td style="color: <?= $color ?>" title=""><?= htmlspecialchars(substr($da_c, 0, 50)) ?></td>
			
			<?php
           echo "<td title='" . $status . "' style='background-color: $background_color; color: $text_color'>" . mb_substr($status, 0, 200) . "</td>";
		   ?>

            <?php
            $edit_url = "edit_task.php?sno=$task_sno&r=task_list";
            if (isset($_GET['s_id']) && $_GET['s_id'] !== '') {
                $edit_url .= "&u_s_id=" . $_GET['s_id'];
            }
            ?>
            <td style="width:105px;">
                <a style="margin-right:5px;" class="btn btn-default btn-xs"
                   href="javascript:void(0);" 
                   title="Track" 
                   onclick="openInNewTab('view_task.php?sno=<?= $task_sno ?>')">
                    <i class="fa fa-file-text"></i>
                </a>
                <?php 
											if($row['task_type']=='Yes'){ 
											
												$edit_url_1 = 'edit_checklist_task.php?task_id=' . $row['sno'] 
            . '&redirect_page=' . basename($_SERVER['PHP_SELF'])
            . '&' . $_SERVER['QUERY_STRING'];
												
												?>
											 <a href="javascript:void(0);" 
										   class="btn btn-default btn-xs" 
										   title="Edit" 
										onclick="openInNewTab('<?php echo $edit_url_1; ?>')">
										   <i class="fa fa-pencil"></i>
										</a> 
										<?php
										}
											else{
											?>
											
                                        <a href="javascript:void(0);" 
										   class="btn btn-default btn-xs" 
										   title="Edit" 
										onclick="openInNewTab('<?php echo $edit_url; ?>')">
										   <i class="fa fa-pencil"></i>
										</a>
											<?php } ?>
                <?php if ($_SESSION['level'] === 'admin' || $_SESSION['level'] === 'admin_right') { ?>
                    <a href="javascript:void(0);" 
                       data-sno="<?= $task_sno ?>" 
                       class="btn btn-default btn-xs remove_task" 
                       title="Delete">
                       <i class="fa fa-trash"></i>
                    </a>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</tbody>

                            </table>
                            <div class="clearfix"></div>

                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-md-5 col-sm-12">
                                    <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                        <?php $start = $s + 1;
                                        if ($a > $start + 15) {
                                            $end = $start + 14;
                                        } else {
                                            $end = $a;
                                        } echo "Showing $start to $end of $a entries"; ?>
                                    </div>
                                </div>
                                <div class="col-md-7 col-sm-12">
                                    <div id="sample_1_paginate"
                                        class="dataTables_paginate paging_bootstrap_full_number">
                                        <ul style="visibility: visible;" class="pagination">
                                            <?php
                                              $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$change = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

                                              $pag = 'p=' . $_REQUEST['p'];
                                              $lop = $_REQUEST['p'] - 1;
                                              $pop = $_REQUEST['p'] + 1;
                                              $amla = 'p=' . $lop;
                                              $amlp = 'p=' . $pop;
                                              $frt = 'p=1';
                                              $lst = 'p=' . $max;

                                              echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                              if ($_REQUEST['p'] > 1) {

                                                  echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
                                              }
                                              for ($i = 1; $i <= $max; $i++) {
                                                  if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
                                                      $pag = 'p=' . $_REQUEST['p'];
                                                      $aml = 'p=' . $i;
                                                      if ($i == $_REQUEST['p']) {
                                                          $active = 'active';
                                                      } else {
                                                          $active = '';
                                                      }
                                                      echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
                                                      echo $i;

                                                      echo "</a></li>";
                                                  }
                                              }

                                              if ($_REQUEST['p'] < $max) {
                                                  echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
                                              }

                                              echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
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
<?php include_once("footer.php"); ?>
<script>
function new_modal(obj) {
    var obj_data = $(obj).attr("deta-cnt");
    $('#r_task').html(obj_data);
    $('#taskModal').modal('show');
}
</script>
<div class="modal fade" id="taskModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Task </h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <label id="r_task"> </label>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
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
</script>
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

    window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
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