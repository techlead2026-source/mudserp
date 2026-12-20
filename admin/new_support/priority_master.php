<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	 

visited($_SERVER['REMOTE_ADDR'], 'Visited:Manage Priority Master/Manage Priority Master ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);


  







  
  if(isset($_GET['del'])){
	 
	  $id = $_GET['del'];
	  
	  //check first use me to ni hia khi 
	  
	  $qry_chk = "select * from tbl_sla_matrix where priority='$id' AND company_id ='".$_SESSION['company_id']."'";
	  $rs_chk = mysqli_query($db,$qry_chk);
	  if(mysqli_num_rows($rs_chk)>0){
		// echo "yes"; die;
		echo "<script>alert('Priority is in use and cannot deleted ');window.location.href='priority_master.php?p=1';</script>";  
		exit;
	  }
	  else{
	 
	  $qry_dlt = "delete from tbl_priority_master where id ='$id'";
	  mysqli_query($db,$qry_dlt);
	  echo "<script>alert('SLA Title Deleted Successfully');window.location.href='priority_master.php?p=1';</script>";
	  }
	  
  }
  
    include_once("head.php");
  include_once("header.php");
  include_once("sidebar1.php");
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

  <section class="content-header" style="margin-top:0px;">
    <h1>Manage Priority Master</h1>
	<a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
	<ul class="nav navbar-nav navbar-right">
         <li class="bul-btn"><a data-toggle="modal" title="Add Priority Master" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-plus"></i></a>
		 
		 
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document" style="">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" style="padding-top: 25px" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel" style="padding-top: 25px">Add New Priority</h4>
                                </div>
								<?php 
								
if(isset($_POST['submit'])){

    $priority = mysqli_real_escape_string($db, trim($_POST['priority']));
    $company_id = $_SESSION['company_id'];
	
    $checkQry = "SELECT id FROM tbl_priority_master 
                 WHERE priority = '$priority' AND company_id = '$company_id'";
    $checkResult = mysqli_query($db, $checkQry);

    if(mysqli_num_rows($checkResult) > 0){
        echo "<script>alert('This Priority already exists!');window.location.href='priority_master.php?p=1';</script>";
    } else {
        // Insert new category
        $qryloc= "INSERT INTO `tbl_priority_master` (`id`, `priority`,`display_priority`,`company_id`) 
                  VALUES (NULL, '$priority', '$priority','$company_id')";
        mysqli_query($db, $qryloc);
visited($_SERVER['REMOTE_ADDR'], 'Added:Priority Module/Added Priority ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

        echo "<script>alert('Priority Added Successfully');window.location.href='priority_master.php?p=1';</script>";
    }
}
?>

								
          
<div class="modal-body mart15 text-left">
    <form class="form-horizontal" method="post"
          action="priority_master.php?p=1"
          enctype="multipart/form-data">

        <div class="form-body padlr20">

            <div class="form-group row">

                <div class="col-md-12">
                    <label>Enter Priority *</label>
                    <input type="text"
                           class="form-control"
                           name="priority"
                           placeholder="e.g. Very Low"
                           required>
                </div>

                <div class="col-md-12" style="margin-top:10px;">
                    <label>Enter Weight *</label>
                    <input type="number"
                           class="form-control"
                           name="weight"
                           placeholder="Enter priority weight e.g. 5"
                           min="1"
                           step="1"
                           required>
                </div>

            </div>

            <div class="footer float-right" style="margin-top:10px;">
                <input class="btn btn-primary"
                       name="submit"
                       type="submit"
                       value="Save">
            </div>

        </div>
    </form>
</div>

                            </div>
                        </div>
                    </div>
                </li>
   </ul>
  </section>
  
  
  <section class="tab-info">
  
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption pull-left">
                <i class="fa fa-cubes"></i>
                Manage Priority Master
              </div>
            </div>
            <div class="portlet-body">
              <div class="table-scrollable">
			  
			  
<table class="table table-hover">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Priority Name</th>
            <th>Priority Display Name</th>
            <th>Weight</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php

        $d = 1;
        $company_id = (int)$_SESSION['company_id'];

        // Total SLA titles
        $qry_count = "
            SELECT COUNT(*) AS total
            FROM tbl_priority_master
            WHERE company_id = '$company_id'
        ";

        $result_count = mysqli_query($db, $qry_count)
            or die(mysqli_error($db));

        $row_count = mysqli_fetch_assoc($result_count);
        $a = (int)$row_count['total'];

        $max = ceil($a / 15);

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

        // Fetch SLA titles
        $qrytrans = "
            SELECT *
            FROM tbl_priority_master
            WHERE company_id = '$company_id'
            ORDER BY display_priority ASC
            LIMIT $s, 15
        ";

        $result1 = mysqli_query($db, $qrytrans)
            or die(mysqli_error($db));

        if (mysqli_num_rows($result1) == 0) {
        ?>
            <tr>
                <td colspan="3" class="text-center">
                    No Priority Found
                </td>
            </tr>
        <?php
        }

        while ($rowtrans = mysqli_fetch_assoc($result1)) {

            $j = (($p - 1) * 15) + $d;

            $priority = htmlspecialchars(
                $rowtrans['priority'],
                ENT_QUOTES,
                'UTF-8'
            );
			
			 $display_priority = htmlspecialchars(
                $rowtrans['display_priority'],
                ENT_QUOTES,
                'UTF-8'
            );
        ?>

            <tr data-id="<?php echo (int)$rowtrans['id']; ?>">

                <!-- S.No -->
                <td>
                    <?php echo $j; ?>
                </td>

                <td><?php echo $priority?></td>
				
				 <td class="display_priority">
                    <span class="text">
                        <?php echo $display_priority; ?>
                    </span>

                    <input
                        type="text"
                        class="form-control editInput"
                        value="<?php echo $display_priority; ?>"
                        style="display:none;"
                    >
                </td>
				
				
<td class="weight">
    <span class="text">
        <?php echo htmlspecialchars($rowtrans['weight'], ENT_QUOTES, 'UTF-8'); ?>
    </span>

    <input
        type="number"
        class="form-control editWeight"
        value="<?php echo htmlspecialchars($rowtrans['weight'], ENT_QUOTES, 'UTF-8'); ?>"
        min="1"
        step="1"
        style="display:none; width:100px;"
    >
</td>


                <!-- Action -->
                <td>
                    <a href="javascript:void(0);" 
                       class="editBtn"
                       title="Edit">
                        <i class="fa fa-pencil text-primary"></i>
                    </a>

                    <a href="javascript:void(0);" 
                       class="saveBtn"
                       style="display:none;"
                       title="Save">
                        <i class="fa fa-check text-success"></i>
                    </a>

                    <a
                        href="priority_master.php?del=<?php echo (int)$rowtrans['id']; ?>&p=<?php echo $p; ?>"
                        onclick="return confirm('Are you sure you want to delete this Priority?');"
                        class="btn btn-default btn-xs"
                        title="Delete"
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
              <div class="row">
                <div class="col-md-5 col-sm-12">
                  <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                    <?php $start = $s + 1;
                      if ($a > $start + 15) {
                        $end = $start + 14;
                      } else {
                        $end = $a;
                      }
                      echo "Showing $start to $end of $a entries"; ?>
                  </div>
                </div>
                <div class="col-md-7 col-sm-12">
                  <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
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

                          echo "<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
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
                            echo "<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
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
              <!-- Pagination code ends -->
            </div>
          </div>

      </div>
  </section>
</div>

<script>

$(document).on('click', '.editBtn', function () {
    var row = $(this).closest('tr');

    row.find('.display_priority .text').hide();
    row.find('.display_priority .editInput').show().focus();

    row.find('.weight .text').hide();
    row.find('.weight .editWeight').show();

    row.find('.editBtn').hide();
    row.find('.saveBtn').show();
});

$(document).on('click', '.saveBtn', function () {
    var saveButton = $(this);
    var row = saveButton.closest('tr');

    var priorityId = row.attr('data-id');

    var inputBox = row.find('.display_priority .editInput');
    var displayPriority = $.trim(inputBox.val());

    var weightInput = row.find('.weight .editWeight');
    var weight = $.trim(weightInput.val());

    if (displayPriority === '') {
        alert('Please enter Priority Display Name.');
        inputBox.focus();
        return false;
    }

    if (weight === '' || !/^[1-9]\d*$/.test(weight)) {
        alert('Please enter a valid positive integer weight.');
        weightInput.focus();
        return false;
    }

    saveButton.css('pointer-events', 'none');
    saveButton.find('i')
        .removeClass('fa-check')
        .addClass('fa-spinner fa-spin');

    $.ajax({
        url: 'priority_display_update.php',
        type: 'POST',
        dataType: 'json',
        data: {
            priority_id: priorityId,
            display_priority: displayPriority,
            weight: weight
        },

        success: function (response) {
            if (response.status == true) {

                row.find('.display_priority .text')
                    .text(response.display_priority)
                    .show();

                inputBox.val(response.display_priority).hide();

                row.find('.weight .text')
                    .text(response.weight)
                    .show();

                weightInput.val(response.weight).hide();

                row.find('.editBtn').show();
                saveButton.hide();

                alert(response.message);

            } else {
                alert(response.message);
            }
        },

        error: function (xhr) {
            console.log(xhr.responseText);
            alert('Unable to update priority. Please try again.');
        },

        complete: function () {
            saveButton.css('pointer-events', 'auto');

            saveButton.find('i')
                .removeClass('fa-spinner fa-spin')
                .addClass('fa-check');
        }
    });
});

// Press Enter to save
$(document).on('keypress', '.editInput, .editWeight', function (e) {
    if (e.which == 13) {
        e.preventDefault();
        $(this).closest('tr').find('.saveBtn').click();
    }
});

// Press Esc to cancel editing
$(document).on('keydown', '.editInput, .editWeight', function (e) {
    if (e.which == 27) {
        var row = $(this).closest('tr');

        var displayText = row.find('.display_priority .text').text().trim();
        var weightText = row.find('.weight .text').text().trim();

        row.find('.display_priority .editInput')
            .val(displayText).hide();

        row.find('.display_priority .text').show();

        row.find('.weight .editWeight')
            .val(weightText).hide();

        row.find('.weight .text').show();

        row.find('.saveBtn').hide();
        row.find('.editBtn').show();
    }
});

</script>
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