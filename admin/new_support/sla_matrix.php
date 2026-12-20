<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	  // ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

visited($_SERVER['REMOTE_ADDR'], 'Visited:Manage SLA Matrix Master/Manage SLA Matrix Master ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);


  



  include_once("head.php");
  include_once("header.php");
  include_once("sidebar1.php");
  
  
    if(isset($_GET['del'])){
	 
	  $id = $_GET['del'];
	  
	  
	 
	  $qry_dlt = "delete from tbl_sla_matrix where id ='$id'";
	  mysqli_query($db,$qry_dlt);
	  echo "<script>alert('SLA Matrix Deleted Successfully');window.location.href='sla_matrix.php?p=1';</script>";
	  
	  
  }
  
    
  ?>
  
  <style>
	
	.content-header{
			margin-top:-20px;
		}
		
	@media screen and (max-width:700px){
		.content-header{
			margin-top:20px;
		}
		
	}
	

	
	</style>

<!----------------------- Start : Your page Content ----------------------->

<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="">
  <!--<section class="content-bar">
    <ol class="breadcrumb">
      <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
      <li class="active">View Products</li>
    </ol>
  </section>-->
  <section class="content-header" >
    <h1>Manage SLA Matrix Master</h1>
	<a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
	<ul class="nav navbar-nav navbar-right">
   <li class="bul-btn">
    <a href="javascript:openInNewTab('add_sla_matrix.php');">
        <i class="fa fa-plus"></i>
    </a>
</li>
   </ul>
  </section>
  
  
  <section class="tab-info">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption pull-left">
                <i class="fa fa-cubes"></i>
               Manage SLA Matrix Master
              </div>
			  <div class="caption pull-right" style="font-size: 18px;">


</div>
            </div>
            <div class="portlet-body">
              <div class="table-scrollable">
			  
			  
<?php

if (!function_exists('format_sla_duration')) {
    function format_sla_duration($minutes)
    {
        $minutes = (int)$minutes;

        if ($minutes <= 0) {
            return '-';
        }

        $hours = floor($minutes / 60);
        $remaining_minutes = $minutes % 60;

        if ($hours > 0 && $remaining_minutes > 0) {
            return $hours . ' hrs ' . $remaining_minutes . ' min';
        }

        if ($hours > 0) {
            return $hours . ' hrs';
        }

        return $remaining_minutes . ' min';
    }
}
?>

<table class="table table-hover">
    <thead>
        <tr>
            <th>S.No</th>
            <th>SLA Title</th>
            <th>Priority</th>
            <th>Example</th>
            <th>Response</th>
            <th>Action</th>
            <th>Resolution</th>
            <th>Escalation (If Any)</th>
            <th>Manage</th>
        </tr>
    </thead>

    <tbody>
        <?php

        $d = 1;
        $company_id = (int)$_SESSION['company_id'];

        // Total SLA matrix records
        $qry_count = "
            SELECT COUNT(*) AS total
            FROM tbl_sla_matrix
            WHERE company_id = '$company_id'
        ";

        $result_count = mysqli_query($db, $qry_count)
            or die(mysqli_error($db));

        $row_count = mysqli_fetch_assoc($result_count);
        $total_records = (int)$row_count['total'];

        $max = ceil($total_records / 15);

        // Pagination
        if (isset($_GET['p']) && (int)$_GET['p'] > 0) {
            $p = (int)$_GET['p'];
        } else {
            $p = 1;
        }

        if ($max > 0 && $p > $max) {
            $p = $max;
        }

        $s = ($p - 1) * 15;

        // SLA matrix data with SLA title
        $qrytrans = "
            SELECT
                sm.id,
                sm.sla_title_id,
                sm.priority,
                sm.example,
                sm.response_minutes,
                sm.action_minutes,
                sm.resolution_minutes,
                sm.escalation_minutes,
                st.title AS sla_title
            FROM tbl_sla_matrix AS sm
            LEFT JOIN tbl_sla_title AS st
                ON st.id = sm.sla_title_id
                AND st.company_id = sm.company_id
            WHERE sm.company_id = '$company_id'
            ORDER BY st.title ASC, sm.id ASC
            LIMIT $s, 15
        ";

        $result1 = mysqli_query($db, $qrytrans)
            or die(mysqli_error($db));
			$shown_duplicate_titles = array();

        if (mysqli_num_rows($result1) == 0) {
        ?>
            <tr>
                <td colspan="9" class="text-center">
                    No SLA Matrix Found.
                </td>
            </tr>
        <?php
        }

        while ($rowtrans = mysqli_fetch_assoc($result1)) {

            $j = (($p - 1) * 15) + $d;

            $sla_title = htmlspecialchars(
                $rowtrans['sla_title'],
                ENT_QUOTES,
                'UTF-8'
            );

            $priority = display_priority_name($rowtrans['priority']);

            $example = htmlspecialchars(
                $rowtrans['example'],
                ENT_QUOTES,
                'UTF-8'
            );
        ?>

            <tr>

                <!-- S.No -->
                <td>
                    <?php echo $j; ?>
                </td>

                <!-- SLA Title -->
                <td>
                    <?php echo $sla_title != '' ? $sla_title : '-'; ?>
                </td>

                <!-- Priority -->
                <td>
                    <?php echo $priority != '' ? $priority : '-'; ?>
                </td>

                <!-- Example -->
                <td>
                    <?php echo $example != '' ? $example : '-'; ?>
                </td>

                <!-- Response -->
                <td>
                    <?php
                    echo format_sla_duration(
                        $rowtrans['response_minutes']
                    );
                    ?>
                </td>

                <!-- Action -->
                <td>
                    <?php
                    echo format_sla_duration(
                        $rowtrans['action_minutes']
                    );
                    ?>
                </td>

                <!-- Resolution -->
                <td>
                    <?php
                    echo format_sla_duration(
                        $rowtrans['resolution_minutes']
                    );
                    ?>
                </td>

                <!-- Escalation -->
                <td>
                    <?php
                    echo format_sla_duration(
                        $rowtrans['escalation_minutes']
                    );
                    ?>
                </td>

                <!-- Manage -->
                <td>
				
				  <?php
    $current_title_id = (int)$rowtrans['sla_title_id'];

    if (!in_array($current_title_id, $shown_duplicate_titles)) {

        $shown_duplicate_titles[] = $current_title_id;
    ?>
        <a
            href="duplicate_sla_matrix.php?sla_title_id=<?php echo $current_title_id; ?>"
            class="btn btn-default btn-xs"
            title="Duplicate Complete SLA Matrix"
            onclick="return confirm('This will create a new SLA Title and copy all its matrix rules. Continue?');"
        >
            <i class="fa fa-copy"></i>
        </a>
    <?php
    }
    ?>
	
                    <a
                        href="edit_sla_matrix.php?id=<?php echo (int)$rowtrans['id']; ?>&p=<?php echo $p; ?>"
                        class="btn btn-default btn-xs"
                        title="Edit SLA Matrix"
                    >
                        <i class="fa fa-pencil"></i>
                    </a>

                    <a
                        href="sla_matrix.php?del=<?php echo (int)$rowtrans['id']; ?>&p=<?php echo $p; ?>"
                        onclick="return confirm('Are you sure you want to delete this SLA matrix?');"
                        class="btn btn-default btn-xs"
                        title="Delete SLA Matrix"
                    >
                        <i class="fa fa-trash"></i>
                    </a>
                </td>

            </tr>

        <?php
            $d++;
        }
        ?>
    </tbody>
</table>   
              </div>
			  
		

              <!-- Pagination code starts-->
      <!-- Pagination starts -->
<div class="row">

    <div class="col-md-5 col-sm-12">
        <div aria-live="polite"
             role="status"
             class="dataTables_info">

            <?php
            if ($total_records > 0) {

                $start_record = $s + 1;
                $end_record = $s + 15;

                if ($end_record > $total_records) {
                    $end_record = $total_records;
                }

                echo "Showing " .
                     $start_record .
                     " to " .
                     $end_record .
                     " of " .
                     $total_records .
                     " entries";

            } else {

                echo "Showing 0 to 0 of 0 entries";
            }
            ?>

        </div>
    </div>

    <div class="col-md-7 col-sm-12">

        <?php if ($max > 0) { ?>

            <div class="dataTables_paginate paging_bootstrap_full_number">

                <ul class="pagination" style="visibility:visible;">

                    <?php

                    /*
                     * Current GET parameters preserve rahenge.
                     * Sirf p ki value change hogi.
                     */
                    $page_params = $_GET;


                    // =====================================
                    // First page
                    // =====================================

                    $page_params['p'] = 1;
                    $first_url = '?' . http_build_query($page_params);

                    if ($p > 1) {
                    ?>
                        <li class="prev">
                            <a href="<?php echo htmlspecialchars($first_url); ?>"
                               title="First">
                                <i class="fa fa-angle-double-left"></i>
                            </a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="prev disabled">
                            <a href="javascript:void(0);" title="First">
                                <i class="fa fa-angle-double-left"></i>
                            </a>
                        </li>
                    <?php
                    }


                    // =====================================
                    // Previous page
                    // =====================================

                    if ($p > 1) {

                        $page_params['p'] = $p - 1;
                        $previous_url = '?' . http_build_query($page_params);
                    ?>
                        <li class="prev">
                            <a href="<?php echo htmlspecialchars($previous_url); ?>"
                               title="Previous">
                                <i class="fa fa-angle-left"></i>
                            </a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="prev disabled">
                            <a href="javascript:void(0);" title="Previous">
                                <i class="fa fa-angle-left"></i>
                            </a>
                        </li>
                    <?php
                    }


                    // =====================================
                    // Page numbers
                    // =====================================

                    $start_page = $p - 4;
                    $end_page = $p + 4;

                    if ($start_page < 1) {
                        $start_page = 1;
                    }

                    if ($end_page > $max) {
                        $end_page = $max;
                    }

                    for ($i = $start_page; $i <= $end_page; $i++) {

                        $page_params['p'] = $i;
                        $page_url = '?' . http_build_query($page_params);

                        $active = ($i == $p) ? 'active' : '';
                    ?>

                        <li class="<?php echo $active; ?>">
                            <a href="<?php echo htmlspecialchars($page_url); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>

                    <?php
                    }


                    // =====================================
                    // Next page
                    // =====================================

                    if ($p < $max) {

                        $page_params['p'] = $p + 1;
                        $next_url = '?' . http_build_query($page_params);
                    ?>
                        <li class="next">
                            <a href="<?php echo htmlspecialchars($next_url); ?>"
                               title="Next">
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="next disabled">
                            <a href="javascript:void(0);" title="Next">
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    <?php
                    }


                    // =====================================
                    // Last page
                    // =====================================

                    $page_params['p'] = $max;
                    $last_url = '?' . http_build_query($page_params);

                    if ($p < $max) {
                    ?>
                        <li class="next">
                            <a href="<?php echo htmlspecialchars($last_url); ?>"
                               title="Last">
                                <i class="fa fa-angle-double-right"></i>
                            </a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="next disabled">
                            <a href="javascript:void(0);" title="Last">
                                <i class="fa fa-angle-double-right"></i>
                            </a>
                        </li>
                    <?php
                    }
                    ?>

                </ul>
            </div>

        <?php } ?>

    </div>
</div>
<!-- Pagination ends -->
              <!-- Pagination code ends -->
            </div>
          </div>
        </div>
      </div>
  </section>
</div>
</div>
<!----------------------- End : Your page Content ---------------------->
<?php include_once("footer.php"); ?>
<script type="text/javascript">
  $(document).ready(function() {
        $("#tip1").attr("aria-hidden", "true");
        $("#tip2").attr("aria-hidden", "true");
        $("#tip1").addClass("hidden");
        $("#tip2").addClass("hidden");
</script>
<?php
} //end of check login if condition
?>