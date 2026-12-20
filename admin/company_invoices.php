<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	  // ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin/Manage Task Category Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);


  

if (isset($_GET['search'])) {

    $aaa = "";

    if (!empty($_GET['keywords'])) {

        $search_keyword = mysqli_real_escape_string(
            $conn,
            trim($_GET['keywords'])
        );

        $search_flexible = str_replace(' ', '%', $search_keyword);

        $aaa .= " AND (
            company_name LIKE '%".$search_flexible."%'
            OR registered_office LIKE '%".$search_flexible."%'
            OR gstin LIKE '%".$search_flexible."%'
            OR state_code LIKE '%".$search_flexible."%'
        )";
    }
}

  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /* ------------- */
  include_once("head.php");  /* ---------- */
  /* ------------- */
  include_once("header.php");  /* ---------- */
  /* ------------- */
  include_once("sidebar.php");  /* ---------- */
  //==============================================================// 

  
  ?>
  
  <style>
	
	@media screen and (max-width:700px){
		.content-header{
			margin-top:80px;
		}
		
	}
	

	
	</style>

<!----------------------- Start : Your page Content ----------------------->

<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
  <section class="content-bar">
    <ol class="breadcrumb">
      <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
      <li class="active">View Products</li>
    </ol>
  </section>
  <section class="content-header" >
    <h1>Invoice Company Master</h1>
	
    <ul class="nav navbar-nav navbar-right">
      <li class="cus-btn"><a id="open_srch" style=""><i class="fa fa-search"></i></a></li>
			
		<?PHP IF($_SESSION['ac_type'] !='free') { ?>
                <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-plus"></i></a>
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document" style="">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" style="padding-top: 25px" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel" style="padding-top:25px">
										Add Invoice Company Details
									</h4>
                                </div>
								<?php

if (isset($_POST['company_add'])) {

    $company_id = (int)$_SESSION['company_id'];

    $company_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['company_name'])
    );

    $registered_office = mysqli_real_escape_string(
        $conn,
        trim($_POST['registered_office'])
    );

    $gstin = mysqli_real_escape_string(
        $conn,
        trim($_POST['gstin'])
    );

    $state_code = mysqli_real_escape_string(
        $conn,
        trim($_POST['state_code'])
    );

    $created_by = isset($_SESSION['user_sno'])
        ? (int)$_SESSION['user_sno']
        : 0;


    // Check already exists for company
    $checkQry = "
        SELECT id
        FROM company_invoice_master
        WHERE company_id = '".$company_id."'
        LIMIT 1
    ";

    $checkResult = mysqli_query($conn, $checkQry);


    if (mysqli_num_rows($checkResult) > 0) {

        echo "<script>
            alert('Invoice company details already exist!');
            window.location.href='company_invoice_master.php?p=1';
        </script>";

    } else {

        $qryInsert = "
            INSERT INTO company_invoice_master
            (
                company_id,
                company_name,
                registered_office,
                gstin,
                state_code,
                created_by,
                created_at
            )
            VALUES
            (
                '".$company_id."',
                '".$company_name."',
                '".$registered_office."',
                '".$gstin."',
                '".$state_code."',
                '".$created_by."',
                NOW()
            )
        ";

        mysqli_query($conn, $qryInsert)
            or die(mysqli_error($conn));

        visited(
            $_SERVER['REMOTE_ADDR'],
            'Added: Admin/Invoice Company Master',
            $_SERVER['REQUEST_URI'],
            $_SERVER['HTTP_REFERER']
        );

        echo "<script>
            alert('Invoice Company Details Added Successfully');
            window.location.href='company_invoice_master.php?p=1';
        </script>";
    }
}

?>

								
                                <div class="modal-body mart15 text-left">
                                   <form class="form-horizontal" method="post" action="task_category.php?p=1" enctype="multipart/form-data">
    <div class="form-body padlr20">
        

        <div class="form-group row">
    
            <div class="col-md-12">
                <label>Category Name</label>
                <input type="text" class="form-control" name="category_name" placeholder="Enter Category Name" required>
            </div>
        </div>
        <div class="footer float-right">
            <input class="btn btn-primary" name="category_add" type="submit">
        </div>
    </div>
</form>


                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <?php } ?>
				
        
		
    </ul>

    
  </section>
  <section class="tab-info">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12" id="hideshow">
          <form class="mart15" method="get" action="task_category.php?p=1">
		  
		   <div class="col-md-2 no-padd-rht">
              <div class="form-group">
               <input type="text" class="form-control" name="keywords" placeholder="search by keywords">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <input type="submit" name="search" value="Search" class="btn blue">
              </div>
            </div>
          </form>
        </div>
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption pull-left">
                <i class="fa fa-cubes"></i>
                Manage Task Category
              </div>
            </div>
            <div class="portlet-body">
              <div class="table-scrollable">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>S.no</th>
                      <th>Category Name</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php
					 $d=1;
                      $qrytrans = "select * from task_category_normalized where company_id='".$_SESSION['company_id']."' $aaa";
                      $result1 =  mysqli_query($conn,$qrytrans);
                      $a = mysqli_num_rows($result1);
                      $max = ceil($a / 15);
                      if (isset($_GET['p'])) {
                        if ($_GET['p'] < 1) {
                          $p = 1;
                        } else {
                          $p = $_REQUEST['p'];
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
                      $t = ($r * 15);
					  
					 
                      $i = 1;
                      $o = 0;
                      while ($rowtrans = mysqli_fetch_array($result1)) {
                        $j = (($_REQUEST['p'] - 1) * 15) + $i;
						
						
                      
                      
							$edit = "<a class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='edit_taskcat.php?id=" . $rowtrans['id'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-pencil'></i></a>";
					$delete = "<a href='delete_taskcat.php?del=" . $rowtrans['category_name'] . "' onclick=\"return confirm('Are you sure you want to delete this category?');\" class='btn btn-default btn-xs' title='Delete'><i class='fa fa-trash'></i></a>";

						
						 echo '<tr>';
                        echo "<td>" . $i++ . "</td>" 
							
							. "<td>" . $rowtrans['category_name'] . "</td>"
							. "<td>"
							. $edit
							. $delete
							."<td>";


                       echo '</tr>';
                          ?>

                          <?php

                      }
                      ?>
                  </tbody>
                </table>
              </div>
			  
		<div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document" style="margin-top:80px">
    <div class="modal-content">
      <!-- modal body -->
    </div>
  </div>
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