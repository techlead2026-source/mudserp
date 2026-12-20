<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	 

visited($_SERVER['REMOTE_ADDR'], 'Visited:Manage SLA Title Master/Manage SLA Title Master ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);


  




  
  if(isset($_GET['del'])){
	 
	  $id = $_GET['del'];
	  
	  //check first use me to ni hia khi 
	  
	  $qry_chk = "select * from tbl_sla_matrix where sla_title_id='$id'";
	  $rs_chk = mysqli_query($db,$qry_chk);
	  if(mysqli_num_rows($rs_chk)>0){
		// echo "yes"; die;
		echo "<script>alert('SLA Title is in use and cannot deleted ');window.location.href='sla_title_master.php?p=1';</script>";  
		exit;
	  }
	  else{
	 
	  $qry_dlt = "delete from tbl_sla_title where id ='$id'";
	  mysqli_query($db,$qry_dlt);
	  echo "<script>alert('SLA Title Deleted Successfully');window.location.href='sla_title_master.php?p=1';</script>";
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
  <section class="content-bar">
    <ol class="breadcrumb">
      <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
      <li class="active">View Products</li>
    </ol>
  </section>
  <section class="content-header" >
    <h1>Manage SLA Title Master</h1>
	<a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
	<ul class="nav navbar-nav navbar-right">
         <li class="bul-btn"><a data-toggle="modal" title="Add SLA Title" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-plus"></i></a>
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document" style="">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" style="padding-top: 25px" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel" style="padding-top: 25px">Add New SLA Title</h4>
                                </div>
								<?php 
								
if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string($db, trim($_POST['title']));
    $company_id = $_SESSION['company_id'];
    $checkQry = "SELECT id FROM tbl_sla_title 
                 WHERE title = '$title' AND company_id = '$company_id'";
    $checkResult = mysqli_query($db, $checkQry);

    if(mysqli_num_rows($checkResult) > 0){
        echo "<script>alert('This SLA Title already exists!');window.location.href='sla_title_master.php?p=1';</script>";
    } else {
        // Insert new category
        $qryloc= "INSERT INTO `tbl_sla_title` (`id`, `title`, `company_id`) 
                  VALUES (NULL, '$title', '$company_id')";
        mysqli_query($db, $qryloc);
visited($_SERVER['REMOTE_ADDR'], 'Added:SLA Title Module/Added SLA Type ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

        echo "<script>alert('SLA Title Added Successfully');window.location.href='sla_title_master.php?p=1';</script>";
    }
}
?>

								
                                <div class="modal-body mart15 text-left">
                                   <form class="form-horizontal" method="post" action="sla_title_master.php?p=1" enctype="multipart/form-data">
    <div class="form-body padlr20">
        

        <div class="form-group row">
    
            <div class="col-md-12">
                <label>SLA Title</label>
                <input type="text" class="form-control" name="title" placeholder="Enter SLA Title" required>
            </div>
        </div>
        <div class="footer float-right" style="margin-top:10px;">
            <input class="btn btn-primary" name="submit" type="submit">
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
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption pull-left">
                <i class="fa fa-cubes"></i>
                Manage SLA Title Master
              </div>
            </div>
            <div class="portlet-body">
              <div class="table-scrollable">
			  
			  
<table class="table table-hover">
    <thead>
        <tr>
            <th>S.No</th>
            <th>SLA Title (Heading)</th>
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
            FROM tbl_sla_title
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
            SELECT id, title
            FROM tbl_sla_title
            WHERE company_id = '$company_id'
            ORDER BY title ASC
            LIMIT $s, 15
        ";

        $result1 = mysqli_query($db, $qrytrans)
            or die(mysqli_error($db));

        if (mysqli_num_rows($result1) == 0) {
        ?>
            <tr>
                <td colspan="3" class="text-center">
                    No SLA Title Found
                </td>
            </tr>
        <?php
        }

        while ($rowtrans = mysqli_fetch_assoc($result1)) {

            $j = (($p - 1) * 15) + $d;

            $sla_title = htmlspecialchars(
                $rowtrans['title'],
                ENT_QUOTES,
                'UTF-8'
            );
        ?>

            <tr data-id="<?php echo (int)$rowtrans['id']; ?>">

                <!-- S.No -->
                <td>
                    <?php echo $j; ?>
                </td>

                <!-- SLA Title -->
                <td class="sla_title">
                    <span class="text">
                        <?php echo $sla_title; ?>
                    </span>

                    <input
                        type="text"
                        class="form-control editInput"
                        value="<?php echo $sla_title; ?>"
                        style="display:none;"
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
                        href="sla_title_master.php?del=<?php echo (int)$rowtrans['id']; ?>&p=<?php echo $p; ?>"
                        onclick="return confirm('Are you sure you want to delete this SLA title?');"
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
      </div>
  </section>
</div>

<script>
$(document).ready(function () {

    // Open inline edit
    $(document).on('click', '.editBtn', function () {

        var tr = $(this).closest('tr');

        tr.find('.text').hide();
        tr.find('.editInput').show().focus();

        tr.find('.editBtn').hide();
        tr.find('.saveBtn').show();
    });

    // Save SLA title
    $(document).on('click', '.saveBtn', function () {

        var tr = $(this).closest('tr');
        var id = tr.data('id');
        var sla_title = $.trim(tr.find('.editInput').val());

        if (sla_title === '') {
            alert('Please enter SLA Title.');
            tr.find('.editInput').focus();
            return false;
        }

        $.ajax({
            url: 'update_sla_title.php',
            type: 'POST',

            data: {
                id: id,
                sla_title: sla_title
            },

            beforeSend: function () {
                tr.find('.saveBtn').css('pointer-events', 'none');
            },

            success: function (res) {

                res = $.trim(res);

                if (res === '1') {

                    tr.find('.text').text(sla_title).show();
                    tr.find('.editInput').val(sla_title).hide();

                    tr.find('.saveBtn').hide();
                    tr.find('.editBtn').show();

                    alert('SLA Title updated successfully.');

                } else {
                    alert(res);
                }
            },

            error: function () {
                alert('Unable to update SLA Title. Please try again.');
            },

            complete: function () {
                tr.find('.saveBtn').css('pointer-events', 'auto');
            }
        });
    });

    // Enter key se save
    $(document).on('keydown', '.editInput', function (e) {

        if (e.keyCode === 13) {
            e.preventDefault();
            $(this).closest('tr').find('.saveBtn').trigger('click');
        }
    });

    // Escape key se edit cancel
    $(document).on('keydown', '.editInput', function (e) {

        if (e.keyCode === 27) {

            var tr = $(this).closest('tr');
            var oldTitle = $.trim(tr.find('.text').text());

            $(this).val(oldTitle).hide();
            tr.find('.text').show();

            tr.find('.saveBtn').hide();
            tr.find('.editBtn').show();
        }
    });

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