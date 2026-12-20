<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    $qrycat="select distinct(service) from contract where company='".$_SESSION['company']."' order by sno";
    $rscat = mysqli_query($qrycat) or die (mysqli_error($db));
    $product_name='';
        while($rowcat = mysqli_fetch_assoc($rscat))
        {
          $product_name.='<option value="'.$rowcat['service'].'">'.$rowcat['service'].'</option>';
        } 
    $qrycat1="select distinct(distributor) from contract where company='".$_SESSION['company']."' order by sno";
    $rscat1 = mysqli_query($qrycat1) or die (mysqli_error($db));
    $Distributor='';
        while($rowcat1 = mysqli_fetch_assoc($rscat1))
        {
          $Distributor.='<option value="'.$rowcat1['distributor'].'">'.$rowcat1['distributor'].'</option>';
        } 
 // BEGIN select list code of reports
  $qry_report="select report_name,page_name from support_report_select";
  $rs_report = mysqli_query($qry_report) or die (mysqli_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysqli_fetch_assoc($rs_report))
   {
	 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
// END select list code of reports
//visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			 

$menu_active="";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
//==============================================================// 
 
if(isset($_REQUEST['search']))
{
$aaa.="distributor like '%".$_REQUEST['Distributor']."%' and ";
$s_date = date('Y-m');
$s_date =$s_date."-01";
if($_REQUEST['s_date'] !='')
{
$s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
$e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
$aaa.="(c_date between '".$s_date."' and '".$e_date."') and";
}


//                                    $e_date = $e_date = date('Y-m-d',strtotime($_POST['e_date']));
//$cashinv = $_POST['cashinv'] != "" ? ($_POST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
$aaa.=" service like '%".$_REQUEST['product_name']."%' and status like '%".  mysqli_real_escape_string($_REQUEST['status'])."%' and company='".$_SESSION['company']."'";
//                                    $aaa="distributor like '%".$_POST['Distributor']."%' and ((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and service like '%".$_POST['product_name']."%' and status like '%".  mysqli_real_escape_string($_POST['status'])."%' and company='".$_SESSION['company']."'";

}
else {
$aaa="company='".$_SESSION['company']."'";

}
 
 ?>
<!----------------------- Start : Your page Content ----------------------->
 
<!----- Pagination ---->

	<style>
.sm_dev{
	display:none;
}

@media screen and (max-width:700px){
	.sm_dev{
	display:block;
}
.lg_dev{
	display:none;
}
.res_devv{
		  margin-top:-40px;
	  } 

}

</style>

<section class="content-header col-md-12 res_devv">
<div class="row">
<?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from contract where $aav $aaa  order by sno desc";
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
<div class="row">
       <div class="col-md-12 pagination_new">
          <div class="col-md-9 col-sm-7 col-xs-12 no-padding " style="margin:10px 0;">
            <div class="col-md-2  col-xs-3 ">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-7  col-xs-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Contacts: <?=$a;?>)
            </div>
            <div class="col-md-2  col-xs-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-3 col-sm-5 col-xs-12 text-right lg_dev" >
            <div class="row">
                <div class="col-md-12">
                    <form method="post" action="report_select.php" >
                        <div class="form-group">
                            <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                            <?php echo $select_report; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
          </div>
        </div>
    </div>
        <!--- Pagination #END --->
        <?php
        if(isset($_POST['search_field_update'])){
            if(!empty($_POST['menu'])){
                $menu = implode(",",$_POST['menu']);
            } else {
                $menu = "";
            }
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'amc_signup_report'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'amc_signup_report' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','amc_signup_report', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('amc_signup_report.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'amc_signup_report'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>
<div class="row" style="margin-bottom:10px;">
        <div class="col-md-12">
		
		 <div class="col-md-2 sm_dev">
	  <form method="post" action="report_select.php" >
            <div class="form-group">
                <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                        <?php echo $select_report; ?>
                        </select>
            </div>
			</form>
        </div>
          <section class="search">
          
            <form method="get" action="amc_signup_report.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 ">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>

              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 ">  
                  <div class="form-group">
                      <select name="Distributor"  class="form-control">
                      <option value="">Select Customer </option>
                      <?php echo $Distributor ?></select>
                  </div>
              </div>
              <?php } ?>
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 ">  
                  <div class="form-group">
                      <select name="product_name"  class="form-control">
                      <option value="">Select Service Name</option>
                      <?php echo $product_name ?></select>
                  </div>
              </div>
              <?php } ?>
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 ">  
                  <div class="form-group">
                      <select name="status"  class="form-control">
                          <option value="">Select Status</option>
                          <option value="New-Open">New-Open</option>
                          <option value="Progress">Progress</option>
                          <option value="Renewed">Renewed</option>
                          <option value="Expired">Expired</option>
                          <option value="Closed">Closed</option>
                          <option value="Pause">Pause</option>
                        
                      </select>
                  </div>
              </div>
              <?php } ?>
              <?php if( in_array('4', $searchFiels)){ ?>
              <div class="col-md-2 ">  
                  <div class="form-group">
                      <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                  </div>
              </div>
              <?php } ?>
              <?php if( in_array('5', $searchFiels)){ ?>
              <div class="col-md-2 ">  
                  <div class="form-group">
                      <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                  </div>
              </div>
              <?php } ?>
              
              <div class="col-md-1">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Customer</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Service Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>

            

          </section>
        </div>
     </div>
    
        </div>
        </section>



        
        
      
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <!--<div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>AMC Signup Report
                      </div>
                      <?php
                    $qry_total="select * from contract WHERE $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                     <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>
                    </div>
                    <div class="portlet-body form">-->
                    <div class="box box-primary">
                        <div class="box-header">
                            <div class="caption pull-left">
                            <h4 class="box-title">AMC Signup Report</h4>
                            </div>
                            
                        </div>
                        <div class="box-body">
                      <!-- BEGIN FORM-->
                    <form method="post" action="neworder.php?p=1" class="form-horizontal">
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr> 
                                    <th>Contract Id</th>
                                    <th>Customer</th>                                    
                                    <th>Service Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                   <th>Receivable Amount</th>
                                    <th>status</th>
                                    <th>Action</th>
                                </tr>
                                <?php 
                                
                               
                       
                         $qrydist="select * from contract where $aav $aaa order by sno desc limit $s,$r_page";
                                $rsdist = mysqli_query($qrydist) or die (mysqli_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysqli_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      echo "<tr>";
                                      echo "<td>".$rowdist['sno']."</td>";
                                      echo "<td>".mb_substr($rowdist['distributor'],0,20)."</td>";                                      
                                      echo "<td>"; 
//                                     echo  wordwrap($sdfdf, 2);
                                     echo mb_substr($rowdist['service'],0,20);
                                              echo "</td>";
                                  echo "<td>".$rowdist['c_date']."</td>";
                                  echo "<td>".$rowdist['e_date']."</td>";
                                      echo "<td>".$rowdist['receivable_amt']."</td>";                              
                                      echo "<td>".$rowdist['status']."</td>";
                                      ?>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$rowdist['sno'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowdist['sno'];?>">
        <li><a href='update_list_contract.php?id=<?=$rowdist['sno'];?>' class=''><i  class='fa fa-pencil'></i> Edit Contract</a></li>
        <li><a href='delete_list_contract.php?id=<?=$rowdist['sno'];?>' class=''><i  class='fa fa-trash-o'></i> Delete Contract</a></li>
      </ul>
    </td>
                                      <?php
                                      
                                      echo "</tr>"; 
                                  $i++;
                                        
                                  }
                                
                                ?>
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
                                            } echo "Showing $start to $end of $a entries"; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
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
                          <!-- Pagination code ends -->
                        </div>
                      </form>
                      <!-- END FORM-->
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