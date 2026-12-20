<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	// ini_set('display_errors', '1');
	// ini_set('display_startup_errors', '1');
	// error_reporting(E_ALL); 
	$company = $_SESSION['company'];
	$company_id = $_SESSION['company_id'];
     
	 if(isset($_GET['del']) && $_GET['del'] != ''){
		 $id = $_GET['del'] ;
		 $query2 = "DELETE FROM `milestone_adjustment` where id = '$id' AND company_id = '$company_id'";
		 $result2 = mysqli_query($conn,$query2) or die (mysqli_error($conn));
		 echo "<script>
				alert('Deleted Successfully');
				window.location.href = 'milestone_adjustment.php?p=1';
				</script>";
		 exit;
	 }
	 
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Milestone Adjustment ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 



	$qrycat="select userid,sno from user where company_id='".$_SESSION['company_id']."'  order by sno";
	$rscat = mysql_query($qrycat) or die (mysql_error($db));
	$created_by='';
	while($rowcat3 = mysql_fetch_assoc($rscat)){
		$created_by.='<option value="'.$rowcat3['sno'].'">'.$rowcat3['userid'].'</option>';
	} 
	$customers = "";
	$query1 = "SELECT sno,name FROM customer WHERE 1 AND company = '$company'";
	$result1 = mysqli_query($conn,$query1) or die (mysqli_error($conn));
	while($row1 = mysqli_fetch_assoc($result1)){
		$customers .= "<option value='".$row1['sno']."'>".$row1['name']."</option>";
	}
	


//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
//==============================================================// 
 ?>


<section class="content-header col-md-12">
<div class="row">
<?php 
		$aaa = "company_id ='$company_id'";
		
		if(isset($_GET['c_search'])){
			if(isset($_GET['created_by']) && $_GET['created_by'] != ''){
				$aaa .= " AND created_by = '".$_GET['created_by']."'";
			}
			if(isset($_GET['customer']) && $_GET['customer'] != ''){
				$aaa .= " AND customer_id = '".$_GET['customer']."'";
			}
			if(isset($_GET['settlement_reason']) && $_GET['settlement_reason'] != ''){
				$aaa .= " AND settlement_reason = '".$_GET['settlement_reason']."'";
			}
			
			if(isset($_GET['keyword']) && $_GET['keyword'] != ''){
				$keyword = mysqli_real_escape_string($conn,trim($_GET['keyword']));
				$aaa .= " AND (ticket_id = '$keyword' OR sub_ticket = '$keyword' OR customer_name = '$keyword' OR script_name= '$keyword' OR milestone_stage = '$keyword' OR settlement_reason = '$keyword' OR remark = '$keyword' )";
			} 
			
		}
		
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select id from milestone_adjustment where $aaa";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
		$max = ($max == 0) ? 1 :$max;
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

        <div class="col-md-12 pagination_new">
          <div class="col-md-6 ">
            <div class="col-md-3">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Settlements: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-6 text-right">
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <li><a href="<?php echo $page_link; ?>milestone_adjustment_add.php?p=1"><span class="fa fa-plus"></span> Add Settlement</a></li> 
            <li>
            <form role="form" method="get" action="export_contract.php">
                <input type="hidden" name="p" value="1">
                <input type="hidden" name="Distributor" value="<?php echo $_REQUEST['Distributor'];?>">
                <input type="hidden" name="product_name" value="<?php echo $_REQUEST['product_name'];?>">
                <input type="hidden" name="status"  value="<?php echo $_REQUEST['status'];?>">
                <input type="hidden" name="s_date" value="<?php echo $_REQUEST['s_date'];?>">
                <input type="hidden" name="e_date" value="<?php echo $_REQUEST['e_date'];?>">
                <input type="hidden" name="search" value="<?php echo $_REQUEST['search'];?>">
                <button type="submit" name="export" class="btn_download"  value="Export CDR"><i class="fa fa-download"></i> Download</button>
            </form>
            
            </li>
          </ul>
          </div>
        </div>
 
        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="milestone_adjustment.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>


              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                    <select name="created_by"  class="select2 form-control">
                    <option value="">Created By </option>
                    <?php echo $created_by ?></select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                    <select name="customer"  class="select2 form-control">
                    <option value="">Select Customer </option>
                    <?php echo $customers ?></select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
				 <select name="settlement_reason"  class="form-control no-border-radius select2" >
					<option value="">Select Settlement Reason</option> 
					<option value="Notary Expense">Notary Expense</option> 
					<option value="Stamp Paper Expense">Stamp Paper Expense</option> 
					<option value="Other Legal Expense">Other Legal Expense</option> 
					<option value="Number Of Shares Reduced">Number Of Shares Reduced</option> 
					<option value="Adjusted with Other Scripts">Adjusted with Other Scripts</option> 
					<option value="Nill Holding">Nill Holding</option> 
					<option value="Already Demat">Already Demat</option> 
				  </select>
                </div>
              </div>
			   
             <!-- 
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php // echo date('d-m-Y'); ?>" placeholder="Select End Date" autocomplete="off">
                </div>
              </div> -->
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="c_search" value="Filter" class="btn blue">
                </div>
              </div>
                </form>

          </section>
        </div>


<!--------------->
        
        
        </div>
        </section>
        



<?php
  // Totals
  $total_amc=0;
  $qrytransT="select SUM(settlement_amount) as tot_amount from milestone_adjustment where $aaa";


  $resultT=  mysql_query($qrytransT);

  $resultT = mysql_query($qrytransT) or die (mysql_error($db));
  while($rowdistT = mysql_fetch_assoc($resultT)){
      $total_amc = $rowdistT['tot_amount'];
  }
?>


        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">

                  <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage Settlement</h4>
                    </div>
                    <div class="caption pull-right">
                      <h4 class="box-title">Total Settlement Amount: <?php echo $total_amc; ?> </h4>
                    </div>
                  </div>
                    <div class="box-body">
                    
                    <div class=" form">
                      <!-- BEGIN FORM-->
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr> 
                                    <th>Ticket Id</th>
                                    <th>Customer Name</th>                                    
                                    <th>Script Name</th>                                    
                                    <th>Settlement Amount</th>
                                    <th>Refund Amount</th>
                                    <th>Milestone Stage</th>
									<th>Settlement Reason</th>
									<th>Remark</th>
									<th>Status</th>
									<th>Execute</th>
                                    <th>Action</th>
                                </tr>
                                <?php
                               
                       
								 $qrydist="select * from milestone_adjustment where $aaa order by id desc limit $s,$r_page";

                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                $s = "";
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
									?>
									<tr>
										<td><?= $rowdist['sub_ticket']?></td>
										<td><?= $rowdist['customer_name']?></td>
										<td><?= $rowdist['script_name']?></td>
										<td><?= $rowdist['settlement_amount']?></td>
										<td><?= $rowdist['refund_amt']?></td>
										<td><?= $rowdist['milestone_stage']?></td>
										<td><?= $rowdist['settlement_reason']?></td>
										<td title= "<?= $rowdist['remark']?>"><?= mb_substr($rowdist['remark'],0,20)?></td>
										<td>
											<?php if(has_permissions('edit_settlement_status')){?>
											<select class="form-control" id="status" onchange="update_status(this.value,'<?= $rowdist['id']?>')">
												<option value="" <?= $rowdist['admin_approval'] == "" ? 'selected':'';?>>Select Status</option>
												<option value="1" <?= $rowdist['admin_approval'] == "1" ? 'selected':'';?>>Approved</option>
												<option value="2" <?= $rowdist['admin_approval'] == "2" ? 'selected':'';?>>Not Approved</option> 
											</select>
											<?php }else{
												
												echo $rowdist['admin_approval'] == "1"
												? 'Approved'
												: ($rowdist['admin_approval'] == "2" ? 'Not Approved' : '-');
											}?>
										</td>
										
										<td class="text-center">
											<?php if($rowdist['admin_approval'] == "1" ){ ?>
											
											<?php if( $rowdist['execution'] == "0"){ ?>
											<a href='milestone_adjustment_execute.php?id=<?=$rowdist['id'];?>' class='btn btn-sm btn-primary' title='Execute' onclick="return confirm('Are you sure you want to Execute this record?');"><i class="fa fa-sign-out" aria-hidden="true"></i> Execute</a>
											<?php }else{?>
												<a href='#' class='btn btn-sm btn-primary' title='Executed' disabled>Executed</a>
											<?php }?>
											<?php }else{?>-<?php }?>
										</td>
										
										<td class="text-center">
											<span onclick="displaySubMenu1('<?=$rowdist['id'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
											<ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowdist['id'];?>">
												<li>
													<?php if($rowdist['admin_approval'] == "1"){?>
														<a href='#' class='' onclick="alert('Approved Settlement can not be edit!')"> <i  class='fa fa-pencil'></i> Edit</a>
													<?php }else{?>
														<a href='milestone_adjustment_edit.php?id=<?=$rowdist['id'];?>' class=''> <i  class='fa fa-pencil'></i> Edit</a>
													<?php }?>
												</li>
												<li><a href='milestone_adjustment.php?del=<?=$rowdist['id'];?>' class='' title='Delete' onclick="return confirm('Are you sure you want to delete this record?');"><i  class='fa fa-trash'></i> Delete</a></li>
												<li><a href="view_logs.php?id=<?php echo $rowdist['id']?>" 
										class="btn btn-default btn-xs" 
										data-toggle="modal" 
										data-backdrop="static" 
										data-keyboard="false" 
										data-target="#viewlogs">
										<i class="fa fa-file-text"></i>View Logs</a></li>
											</ul>
										</td>
										
									</tr>
									
									<?php
									$i++;
                                        
                                  }
                                
                                ?>
                            </table>
                        </div>
                        </div>
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>

       <div class="modal fade" id="viewlogs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>

<script>
$(function() {
	$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
 <?php include_once("footer.php"); 
 
} 
?>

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
	function update_status(status,id){
		$.ajax({
			url: "milestone_status_update.php",   // PHP file
			type: "POST",
			data: { status: status ,id:id},
			success: function (response) {
				response = parseFloat(response.trim()); 
			}
		});
	}
</script>