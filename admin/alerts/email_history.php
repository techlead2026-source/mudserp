<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	// error_reporting(E_ALL);
// ini_set('display_errors', 1);

	visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Email History Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
  $temp_list = '';
  $comp_list = array('0', $_SESSION['company_id']);
  $comp_li = implode("','", $comp_list);



$apply_filter = "company_id = '" . mysqli_real_escape_string($conn, $_SESSION['company_id']) . "'"; 
if (isset($_GET['s_date']) && !empty($_GET['s_date'])) {
    $s_date = date('Y-m-d', strtotime($_GET['s_date']));
} else {
    $s_date = '1970-01-01';
}

if (isset($_GET['e_date']) && !empty($_GET['e_date'])) {
    $e_date = date('Y-m-d', strtotime($_GET['e_date']));
} else {
    $e_date = date('Y-m-d');
}

if (isset($_GET['submit'])) {
		visited($_SERVER['REMOTE_ADDR'], 'Searched:Push Alerts Management/Searched Email History ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

    if (!empty($keyword)) {
        $keyword_escaped = mysqli_real_escape_string($conn, $keyword);
        $apply_filter = "
            (to_email LIKE '%$keyword_escaped%' or sender_email LIKE '%$keyword_escaped%' or subject LIKE '%$keyword_escaped%') 
            AND DATE(date_time) BETWEEN '$s_date' AND '$e_date' 
            AND company_id = '" . mysqli_real_escape_string($conn, $_SESSION['company_id']) . "'";
    } else {
        $apply_filter = "
            DATE(date_time) BETWEEN '$s_date' AND '$e_date' 
            AND company_id = '" . mysqli_real_escape_string($conn, $_SESSION['company_id']) . "'";
    }
}







  //---------------------------------------------------------------// 
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================// 

?>
  <!----------------------- Start : Your page Content ----------------------->

  <!-- Content Wrapper. Contains page content -->

<style>
	  @media screen and (max-width:700px){
		 .res_dev{
		  margin-top:10px;
	  } 
	  .content-header{
		  margin-top:50px;
	  }
	  }
	 
	  </style>

  <div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
      <ol class="breadcrumb">
        <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
        <!--- <li><a href="index.php">Marketing & Sales</a></li>  -->
        <li class="active">Email History</li>



      </ol>
    </section>
    <section class="content-header">
      <h1>Email History</h1>
	  
       <form class="form-inline" method='get' action='email_history.php?p=1' style="">
	    <input type="hidden" name="p" value="1">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by keyword">
                            </div>
							<div class="form-group">
                                <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date">
                            </div>
							<div class="form-group">
                              <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="submit">Search</button>
                            </div>
            </form>
    </section>

    <section class="tab-info">
      <div class="container-fluid">
        <div class="row">
          <div id="home" class="tab-pane fade in active">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                  <div class="caption">
                    <i class="fa fa-gift"></i>Email History
                  </div>
        
                </div>


        <!-- Important Note about page -->
        <div class="row">
          <div class="col-md-12">
            <div class="box box-default no-border-radius">
              <div style="cursor: move;" class="box-header ui-sortable-handle">
              </div>
              <div class="box-body">
                <div class="table-scrollable">
                  <table class="table table-bordered ">
                    <tbody>
                      <tr>
                        <th>Sno</th>
                        <th>C.ID</th>
                        <th>From Mail</th>
                        <th>To Mail</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>
                      </tr>  


                        <?php

                        mysqli_set_charset($conn, 'utf8mb4');
                        
      $qrytrans = "select * from mudsborg_ps_alert.email_history_bulk_camp where $apply_filter";
              $result1=  mysqli_query($conn,$qrytrans);          
              $a = mysqli_num_rows($result1);
              $max= ceil($a/15);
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

              $s=($p-1)*15;
              $t=($r*15);

                    $qrytransv = "select * from mudsborg_ps_alert.email_history_bulk_camp where $apply_filter order by sno DESC limit $s,15  ";
                  $rstransv = mysqli_query($conn,$qrytransv) or die(mysqli_error($conn));

                  $i = 1;
                  while ($rowre = mysqli_fetch_assoc($rstransv)) {

					$formatted = $rowre['date_time'];
		
                    

                  ?>
                      <tr id="row1">
                       <td><?php echo $i; ?></td>
                       <td><?php echo $rowre['camp_id']; ?></td>
                      <td><?php echo $rowre['sender_email']; ?></td>
                      <td><?php echo $rowre['to_email']; ?></td>
                      <td title="<?php echo htmlentities($rowre['subject'])?>"><?php echo mb_substr($rowre['subject'],0,10).'...'; ?></td>
                      
                      <td><?php echo $rowre['status']; ?></td> 
                      <td><?php echo $formatted; ?></td>
                      <td><a class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='view_email_history.php?id=<?php echo $rowre['sno']?>' title='View'><i class='fa fa-eye'></i></a></td>


                      
                     
                      </tr>
                          <?php
                    $i++;
                  }

                  ?>
                      
                    </tbody>
                  </table>
                </div>
				
				<style>
				.modal .modal-dialog{
					width:900px;
				}
				@media screen and (max-width:700px){
					.modal .modal-dialog{
					width:320px;
					margin-top:80px;
				}
				}  
				</style>
				
				
				<div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal_document_set" role="document" style="">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>


                 <div class="row">
                      <div class="col-md-5 col-sm-6">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                         <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-6">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                          <ul style="visibility: visible;" class="pagination">
                            <?php
                                  $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
                                  $pag='p='.$_REQUEST['p'];
                                  $lop=$_REQUEST['p']-1;
                                  $pop=$_REQUEST['p']+1;
                                  $amla='p='.$lop;
                                  $amlp='p='.$pop;
                                  $frt ='p=1';
                                  $lst='p='.$max;

                                  echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                  if ($_REQUEST['p']>1)
                                  { 

                                  echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
                                  }
                                  for($i=1; $i<=$max; $i++)
                                  { 
                                     if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
                                      {
                                    $pag='p='.$_REQUEST['p'];
                                      $aml='p='.$i;
                                      if($i==$_REQUEST['p'])
                                      {
                                      $active='active';
                                      }
                                      else{$active='';}
                                     echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
                                      echo $i;
                                      
                                      echo "</a></li>";
                                    }
                                    }

                                  if ($_REQUEST['p']<$max)
                                  { 
                                  echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
                                  }

                                   echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

                                    ?>
                          </ul>
                        </div>
                      </div>
                    </div>










              </div>
            </div>
          </div>
        </div>
        <!-- /Important Note about page -->
      </div>

              </div>
            </div>
          </div>

        </div>

    </section>
  </div>
  
  <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>

  <?php include_once("footer.php"); ?>
<?php
}

?>