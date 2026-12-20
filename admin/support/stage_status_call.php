<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:CDR Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
    // BEGIN select reports type
    $number = isset($_GET['number'])
    ? preg_replace('/\D/', '', trim($_GET['number']))
    : '';

	$spoc = isset($_GET['spoc'])
		? preg_replace('/\D/', '', trim($_GET['spoc']))
		: '';

	if (strlen($number) > 10) {
		$number = substr($number, -10);
	}

	if (strlen($spoc) > 10) {
		$spoc = substr($spoc, -10);
	}

	$number = mysql_real_escape_string($number, $db);
	$spoc = mysql_real_escape_string($spoc, $db);
	
  $menu_active = 'cdr';
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar1.php");  /* ---------- */
    //==============================================================// 


    // IVR Accounts
    $acc_activate="0";
    $deskphone="";
    $authcode = "";
    $ivr_acc_type = "";
    $qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysql_query($qry_exist);
    while($info = mysql_fetch_assoc( $dataExist )){
      $acc_activate = $info['acc_activate'];
      $deskphone = $info['deskphone'];
      $authcode = $info['authcode'];
      $ivr_acc_type = $info['acc_type'];
    }

    // if( $acc_activate == '1'){
    //   if($ivr_acc_type == '1'){
    //     $table = 'tbl_call_api_outgoing'; // CallerDesk
    //   } else {
    //     $table = 'tbl_tata_service'; // TataIVR
    //   }
    // } else {
    //   $table = 'tbl_call_api_outgoing'; // CallerDesk
    // }

    $table = 'tbl_tata_ivr';


    if(date("m")>3){
      $year = date("Y");
      $date = $year."-04-01";
      $cdate = date("Y-m-d");
    } else {
      $year = date("Y")-1;
      $date = $year."-04-01";
      $cdate = date("Y-m-d");
    }
    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if(isset($_GET['search'])) {
		$sdate=date('Y-m-d',strtotime($_GET['s_date'])); 
        $edate=date('Y-m-d',strtotime($_GET['e_date']));
        $sqlSrchs = "";
        if(!empty($_GET['type'])){
            $sqlSrchs = " AND direction = '".$_GET['type']."'";
        }
        $aaa=" and  (source_no like '%".$_GET['keywords']."%' OR destination_no like '%". mysql_real_escape_string($_GET['keywords'])."%' OR dial_whom like '". mysql_real_escape_string($_GET['keywords'])."%' OR status like '%".$_GET['keywords']."%' OR agent_name like '%".$_GET['keywords']."%' ) {$sqlSrchs} AND company='".$_SESSION['company']."' AND call_group = 'Service Team' ";
    } else {
        $aaa=" and   company_id='".$_SESSION['company_id']."'  ";
    }
    
    /*******************************
     * End Search Condition Code 
     ********************************/

   
    ?>
    <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
});
</script>
    <!-- Content Wrapper. Contains page content -->
    <!----- Pagination ---->

<section class="content-header col-md-12">
<div class="row">
<?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
		if($spoc != ''){
			$qrytrans="select * from {$table} where 1 $aaa and (dial_whom = '".$number."' OR dial_whom = '".$spoc."' ) ";
		}else{
			$qrytrans="select * from {$table} where 1 $aaa and (dial_whom = '".$number."'  ) ";
		}
			
			
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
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
          <div class="col-md-5 ">
            <div class="col-md-3">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total CDR: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-7 text-right">
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            
            <li>
            <form role="form" method="get" action="#">
                <input type="hidden" name="p" value="1">
                
                <!--<input type="hidden" name="product_name" value="<?php echo $_REQUEST['product_name'];?>">
                <input type="hidden" name="status"  value="<?php echo $_REQUEST['status'];?>">
                <input type="hidden" name="s_date" value="<?php echo $_REQUEST['s_date'];?>">
                <input type="hidden" name="e_date" value="<?php echo $_REQUEST['e_date'];?>">
                <input type="hidden" name="search" value="<?php echo $_REQUEST['search'];?>">-->
                <button type="submit" name="export" class="btn_download"  value="Export CDR"><i class="fa fa-download"></i> Download CDR</button>
            </form>
            
            </li>
          </ul>
          </div>
        </div>
        <!--- Pagination #END --->
        

     <!--    <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="stage_status_call.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="type">
                    <option value=""> Select Call Type</option>
                    <option value="IVR"> Inbound Call</option>
                    <option value="WEBOBD"> Outbond Call</option>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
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
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                
                </div>
              </div>

            

          </section>
        </div> -->


<!--------------->
                </div>
                </section>
        
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <!--<div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Call Details Report
                                </div>
                                
                            </div>
                            <div class="portlet-body">-->

                            <div class="box box-primary">
                                <div class="box-header">
                                    <div class="caption pull-left">
                                    <h4 class="box-title">Call Details Report</h4>
                                    </div>
                                </div>
                                    <div class="box-body">

                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr> 
                                              <th>Sno</th>
                                              <th>From</th>
                                              <th>To</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Result</th>
                                                <th>Direction</th>
                                                <!-- <th>Call ID</th> -->
                                                <th>Duration</th>
                                                <th width="1">Recording</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
    if($spoc != ''){
		$qrytrans = "select * from {$table} where 1 $aaa and (exective_no  = '".$number."' OR exective_no  = '".$spoc."' ) order by id DESC limit $s,$r_page";
	}else{
		$qrytrans = "select * from {$table} where 1 $aaa and (exective_no  = '".$number."'  ) order by id DESC limit $s,$r_page";
	}
		

    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
        echo"<tr><td>".$i."</td>";
        echo"<td>".$rowtrans['test']."</td>";
        echo"<td>".$rowtrans['exective_no']."</td>";
        echo"<td>".date('d-m-Y',strtotime($rowtrans['test_date']))."</td>"; ?>
        <td><?php echo date('H:i:s',strtotime($rowtrans['call_start_time']));?></td>
		<td>Call <?=$rowtrans['status'];?> By <?=$rowtrans['agent_name'];?> </td> 
        <?php 
        // echo"<td>" .$rowtrans['call_sid']. "</td>";
		echo "<td>";
        echo ($rowtrans['direction'] == '') ? 'Outbound' : $rowtrans['direction'];
		echo "</td>";
        echo"<td>" .$rowtrans['duration']. "</td>";
        echo"<td><pre style='margin:0px; height:100%;'><audio controls style='height: 10px;'>
			<source src=". $rowtrans['recording_url'] ." type='audio/ogg'>
			<source src=". $rowtrans['recording_url'] ." type='audio/mpeg'>
			<source src=". $rowtrans['recording_url'] ." type='audio/wav'>
			Your browser does not support the audio element.
		</audio></pre></td>";
        echo '</tr>';
        $i++;
    }
    ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Model for tacking log entry -->
                                <!-- Download Modal -->
                                <div class="modal fade" id="chatmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /Model for tracking log entry -->

                                
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>


                </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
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

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>