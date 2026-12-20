<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);          

    $qrycat="select distinct(service) from contract where company='".$_SESSION['company']."' order by sno";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $product_name='';
        while($rowcat = mysql_fetch_assoc($rscat))
        {
          $product_name.='<option value="'.$rowcat['service'].'">'.$rowcat['service'].'</option>';
        } 
    $qrycat1="select distinct(distributor) from contract where company='".$_SESSION['company']."' order by distributor ASC";
    $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
    $Distributor='';
        while($rowcat1 = mysql_fetch_assoc($rscat1))
        {
          $Distributor.='<option value="'.$rowcat1['distributor'].'">'.$rowcat1['distributor'].'</option>';
        } 
 
//visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);          
             
$qry_currency = "select currency from company_info where company_name='".$_SESSION['company']."'";
    $rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
    $row_currency = mysql_fetch_assoc($rs_currency);
    $currency = $row_currency['currency']; 
    
    $menu_active="list-amc-dues";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
$total_dues=0;
function get_installment_details($id,$date,$db){
                                     $qrytra="select * from installment_details where amc_id='$id' and status='Due' and inst_date>='$date' limit 1";
                                    $rstr = mysql_query($qrytra) or die (mysql_error($db));
                                    $cr_amt =$dr_amt=0;
                                    while($rst = mysql_fetch_assoc($rstr))
                                    {
                                        $status = $rst['status'];
                                        $cr_amt +=$rst['inst_amt'];
                                        $inst_date = $rst['inst_date'];
                                        $dr_amt += $rst['rcp_amt'];
                                        $qrytra_1="select * from installment_details where amc_id='$id' and status='Due' and inst_date<'$date'";
                                        $rstr_1 = mysql_query($qrytra_1) or die (mysql_error($db));
                                        while($rst_1 = mysql_fetch_assoc($rstr_1))
                                        {
                                            $dr_amt += $rst_1['rcp_amt'];
                                            $cr_amt +=$rst_1['inst_amt'];
                                        }
                                       
                                    }  
                                    $due_amt =$cr_amt-$dr_amt;
                                    $inst_data=array('status'=>$status,'inst_date'=>$inst_date,'due_amt'=>$due_amt);
                                    return $inst_data;
                                }
                                
                                if (isset($_POST['c_search'])) {
 
//                                $aaa="(name like '%".$_POST['keyword']."%' or email like '%". $_POST['keyword']."%' or userid like '%".$_POST['keyword']."%' or contact like '%".$_POST['keyword']."%') and company='".$_SESSION['company'];
                                  $aaa ="(b.inst_date  like '%".$_REQUEST['keyword']."%' or a.c_date like '%".$_REQUEST['keyword']."%' or a.distributor like '%".$_REQUEST['keyword']."%' or a.e_date like '%".$_REQUEST['keyword']."%' or a.service like '%".$_REQUEST['keyword']."%' or a.status like '%".  mysql_real_escape_string($_REQUEST['keyword'])."%') and ";
                                    
                                
                                }  
                               if($_REQUEST['od_status'] != '')
                               {
                                   $aav= "a.status = '".$_REQUEST['od_status']."' and"; 
                               }
                                $s_date = date('Y-m');
                                  $s_date =$s_date."-01";
                                  if($_REQUEST['s_date'] !='')
                                  {
                                   $s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
                                   $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
//                                     $aaa.="((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and";
                                    $aaa.="(b.inst_date between '".$s_date."' and '".$e_date."') and";
                                  } else{
                                      $s_date=date('Y-m-d');
                                      $aaa.="(b.inst_date <= '".$s_date."') and";  
                                  }
                              
                              if(isset($_REQUEST['search']))
                               {
                                $aaa.=" a.distributor like '%".$_REQUEST['Distributor']."%' and ";
                                  
                                          
//                                    $e_date = $e_date = date('Y-m-d',strtotime($_POST['e_date']));
                                   //$cashinv = $_POST['cashinv'] != "" ? ($_POST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
                                   $aaa.=" a.service like '%".$_REQUEST['product_name']."%' and a.status like '%".  mysql_real_escape_string($_REQUEST['status'])."%' and ";
//                                    $aaa="distributor like '%".$_POST['Distributor']."%' and ((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and service like '%".$_POST['product_name']."%' and status like '%".  mysql_real_escape_string($_POST['status'])."%' and company='".$_SESSION['company']."'";

                               }
                                
                                 $qry_total="select sum(b.inst_amt) as i_amt,sum(b.rcp_amt) as r_amt from contract a join installment_details  b on b.amc_id = a.sno where $aav  $aaa  a.company='".$_SESSION['company']."'  and b.status!='received' order by b.inst_date asc ";
                                   $rs_total = mysql_query($qry_total) or die (mysql_error($db));
                                  while($row_t = mysql_fetch_assoc($rs_total))
                                  {
                                    $total_dues= $row_t['i_amt']-$row_t['r_amt'];
                                  }
                                 ?>
<!----------------------- Start : Your page Content ----------------------->
<!----- Pagination ---->

<section class="content-header col-md-12">
<div class="row">
<?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select a.*,b.inst_date,b.inst_amt,b.rcp_amt,b.status as b_status from contract a join installment_details  b on b.amc_id = a.sno where $aav  $aaa  a.company='".$_SESSION['company']."'  and b.status!='received' order by b.inst_date asc";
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
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Contacts: <?=$a;?>)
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
            <form role="form" method="get" action="export_amc.php" >
                <input type="hidden" name="Distributor" value="<?php echo $_REQUEST['Distributor'];?>">
                <input type="hidden" name="product_name" value="<?php echo $_REQUEST['product_name'];?>">
                <input type="hidden" name="status"  value="<?php echo $_REQUEST['status'];?>">
                <input type="hidden" name="s_date" value="<?php echo $_REQUEST['s_date'];?>">
                <input type="hidden" name="e_date" value="<?php echo $_REQUEST['e_date'];?>">
              <!--   <button type="submit" name="export" class="btn_download"  value="Export CDR"><i class="fa fa-download"></i> Download AMC Dues</button> -->

               <a href="export_amc.php" class="btn_download" value="Export CDR"><i
                        class="fa fa-download"></i> Download AMC Dues</a>
            </form>
            
            </li>
          </ul>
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
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'amc_dues'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'amc_dues' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','amc_dues', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('list-amc-dues.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'amc_dues'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="list-amc-dues.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
              
              
              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                    <select name="Distributor"  class="form-control select2">
                    <option value="">Select Customer </option>
                    <?php echo $Distributor ?></select>
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
               
                <select name="product_name"  class="form-control select2">
                <option value="">Select Service Name</option>
                <?php echo $product_name ?></select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('3', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <select name="status"  class="form-control select2">
                        <option value="">Select Status</option>
                        <option value="New-Open">New-Open</option>
                        <option value="Progress">Progress</option>
                        <option value="Renewed">Renewed</option>
                        <option value="Expired">Expired</option>
                        <option value="Closed">Closed</option>
                        <option value="Pause">Pause</option>
                        <option value="Resolved">Resolved</option>
                    
                    </select>
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('4', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('5', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
              <?php } ?>
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option <?php if($_GET['r_page'] == "15"){ echo "selected"; } ?> value="15"> 15 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "30"){ echo "selected"; } ?> value="30"> 30 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "50"){ echo "selected"; } ?> value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Customer Name</label></li>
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


<!--------------->
        
        
        </div>
        </section> 




        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">

                  <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage AMC Dues </h4>
                    </div>
                    <div class="caption pull-right">
                      <h4 class="box-title"> Total AMC Dues: <?php echo $total_dues; ?> </h4>
                    </div>
                  </div>
                    <div class="box-body">


                      <!---<div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption pull-left">
                        <i class="fa fa-cubes"></i>Manage AMC Dues
                      </div>
                        <div class="caption pull-right">
                        Total AMC Dues: <?php echo $total_dues; ?>                    </div>
                        </div>
                           
                     
                    <div class="portlet-body form"> 
                    -->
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
                                    <th>Dues (<?php echo $currency;?>)</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                <?php 
                                
                          
//                            $qrydist="select * from contract where $aav $aaa company='".$_SESSION['company']."' order by sno desc limit $s,15";
//                            $qrydist="select a.* from contract a join installment_details  b on b.amc_id = a.sno where $aav $aaa a.company='".$_SESSION['company']."' group by b.amc_id order by a.sno desc limit $s,15";
//                             $qrydist="select a.*,b.inst_date,b.inst_amt,b.rcp_amt from contract a join installment_details  b on b.amc_id = a.sno where $aav  $aaa  a.company='".$_SESSION['company']."' order by a.sno desc limit $s,15";
                              $qrydist="select a.*,b.inst_date,b.inst_amt,b.rcp_amt,b.status as b_status from contract a join installment_details  b on b.amc_id = a.sno where $aav  $aaa  a.company='".$_SESSION['company']."'  and b.status!='received' order by b.inst_date asc limit $s,$r_page";
//                                 $qrydist="select * from track where company='".$_SESSION['company']."';";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      echo "<tr>";
                                      echo "<td>".$rowdist['sno']."</td>";
                                      echo "<td>".mb_substr($rowdist['distributor'],0,20)."</td>";                                      
                                      echo "<td>"; 
//                                     echo  wordwrap($sdfdf, 2); 
                                     echo mb_substr($rowdist['service'],0,20);
                                     $date =date('Y-m-d');
//                                     $sd =get_installment_details($rowdist['sno'],$date,$db);
//                                     print_r($sd);
                                              echo "</td>";
                                  echo "<td>".$rowdist['c_date']."</td>";
                                  echo "<td>".$rowdist['e_date']."</td>";
                                $sd_due_amt =$rowdist['inst_amt'] -$rowdist['rcp_amt'];
                                      echo "<td>".sprintf('%0.2f', $sd_due_amt)."</td>";                              
//                                      echo "<td>".sprintf('%0.2f', $sd['due_amt'])."</td>";                              
                                        echo "<td>".$rowdist['inst_date']."</td>";
                                        echo "<td>".$rowdist['b_status']."</td>";
//                                      echo "<td>".$sd['status']."</td>";
?>
<td class="text-center">
      <span onclick="displaySubMenu1('<?=$rowdist['sno'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowdist['sno'];?>">
        <li><a href='update_list-amc-dues.php?id=<?=$rowdist['sno'];?>' class=''> <i  class='fa fa-pencil'></i> Edit Contract Dues</a></li>
        <li><a href='contract_log.php?id=<?=$rowdist['sno'];?>&p=1'  class=''  title='Add Log'><i class='fa fa-file-text'></i> View Contract Log</a></li>
      </ul>
    </td>
<?php
                                      
                                      echo "</tr>"; 
                                  $i++;
                                        
                                  }
                                
                                ?>
                            </table>
                        </div>
                            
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