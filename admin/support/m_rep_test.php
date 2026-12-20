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
	

// BEGIN select list code of reports
$qry_report="select report_name,page_name from support_report_select";
$rs_report = mysql_query($qry_report) or die (mysql_error($db));
$select_report='<option value="">Select Report Type</option>';
 while($row_report = mysql_fetch_assoc($rs_report))
 {
 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
 }
// END select list code of reports

$menu_active="";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
//==============================================================// 
 ?>
 <script>
function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
</script>
 <?php


function get_user_name_7($id,$conn)
{
    $name='';
    $qry_name="select * from user where userid='".$id."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
    if($rs_name)
    {
       $row_nam=mysqli_fetch_array($rs_name);   
        $name= $row_nam['name'];  
    } 
    return $name;
}
    
    $aaaM="";$aaaM1="";$aaa="";
    if($_REQUEST['od_status'] != ''){
        $aav= "status = '".$_REQUEST['od_status']."' and"; 
    }
    if(isset($_REQUEST['search'])){
      $aaa.="distributor like '%".$_REQUEST['Distributor']."%' and ";
      $s_date = date('Y-m');
      $s_date =$s_date."-01";
      if($_REQUEST['s_date'] !=''){
        $s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
        $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
        ##$aaa.="((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and";
        $aaa.=" (c_date between '".$s_date."' and '".$e_date."') AND";
        $aaaM .= "p_date between '".$s_date."' and '".$e_date."' AND ";
        $aaaM1 .= "AND date between '".$s_date."' and '".$e_date."'";
        //$aaaM .= "p_date between '".$start_date."' and '".$end_date."' AND ";
      }
      $aaa.=" service like '%".$_REQUEST['product_name']."%' and status like '%".  mysql_real_escape_string($_REQUEST['status'])."%' and ";
    } else {
      $s_date = date("Y-m-01");
      $e_date = date("Y-m-d"); 
      $aaa.=" (c_date between '".$s_date."' and '".$e_date."') AND ";
      $aaaM .= "p_date between '".$s_date."' and '".$e_date."' AND ";
      $aaaM1 .= "AND date between '".$s_date."' and '".$e_date."'";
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
        $qrytrans="select * from contract where $aav $aaa company='".$_SESSION['company']."' order by sno desc";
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
            <div class="row">
                <div class="col-md-5">

                </div>
                <div class="col-md-5">
                    <form method="post" action="report_select.php" >
                        <div class="form-group mar-b-0">
                            <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                            <?php echo $select_report; ?>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="col-md-2">
                  <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
                  <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
                    <li>
                      <form role="form" method="get" action="m_reports_exports.php">
                          <input type="hidden" name="p" value="1">
                          <input type="hidden" name="Distributor" value="<?php echo $_REQUEST['Distributor'];?>">
                          <input type="hidden" name="product_name" value="<?php echo $_REQUEST['product_name'];?>">
                          <input type="hidden" name="status"  value="<?php echo $_REQUEST['status'];?>">
                          <input type="hidden" name="s_date" value="<?php echo $_REQUEST['s_date'];?>">
                          <input type="hidden" name="e_date" value="<?php echo $_REQUEST['e_date'];?>">
                          <input type="hidden" name="search" value="<?php echo $_REQUEST['search'];?>">
                          <button type="submit" name="export" class="btn_download"  value="Export CDR"><i class="fa fa-download"></i> Download Excel</button>
                      </form>
                    </li>
                  </ul>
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
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'm_reports'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'm_reports' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','m_reports', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('m_reports.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'm_reports'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="m_reports.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      <select name="Distributor"  class="form-control">
                      <option value="">Select Customer </option>
                      <?php echo $Distributor ?></select>
                  </div>
              </div>
              <?php } ?>
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      <select name="product_name"  class="form-control">
                      <option value="">Select Service Name</option>
                      <?php echo $product_name ?></select>
                  </div>
              </div>
              <?php } ?>
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      <select name="status"  class="form-control">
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
                      <input type="text" name="s_date" onclick="cha()" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
                  </div>
              </div>
              <?php } ?>
              <?php if( in_array('5', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      <input type="text" name="e_date" onclick="des()" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date" autocomplete="off">
                  </div>
              </div>
              <?php } ?>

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
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Customer</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Service</label></li>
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
        </section>


<!------------>
        
        
        



<?php
  // Totals
  $total_amc=0;
  $qrytransT="select SUM(receivable_amt) as tot_amount from contract where $aav $aaa company='".$_SESSION['company']."'";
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
                              <h4 class="box-title">Manage AMC Contract</h4>
                            </div>
                            <div class="caption pull-right">
                              Total AMC Contract: <?php echo $total_amc; ?>
                            </div>
                        </div>
                        <div class="box-body">
                      <!-- BEGIN FORM-->
                      <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover ">
                                
                                <tr> 
                                    <th>Contract Id</th>
                                    <th>Ticket Id</th>
									 <th>Sub-Ticket</th>
                                    <th>Customer</th>                                    
                                    <th>Service Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Assignment Closure Month</th>
                                   <th>Contract Value(<?php echo $currency; ?>)</th>
                                   <th>Expense(<?php echo $currency; ?>)</th>
                                    <th>status</th>
                                    
                                    <th>Apr</th>
                                    <th>May</th>
                                    <th>June</th>
                                    <th>July</th>
                                    <th>Aug</th>
                                    <th>Sep</th>
                                    <th>Oct</th>
                                    <th>Nov</th>
                                    <th>Dec</th>
                                    <th>Jan</th>
                                    <th>Feb</th>
                                    <th>March</th>
                                    <th>Recovery Status</th>
                                    <th>Next Milestone</th>
                                    <th>Assigned</th>
                                    <th>Sales/Account Manager</th>
                                    
                                    
                                </tr>
                                <?php
                               
                       
 $qrydist="select * from contract where $aav $aaa company='".$_SESSION['company']."' order by sno desc limit $s,$r_page";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                ?>
                  <tr>
                      <td><?=$rowdist['sno'];?></td>
                      <td>
                          <?php
              $sql="select email, converter from customer where name='".$rowdist['distributor']."' AND company_id = '".$_SESSION['company_id']."'";
              $sqlRun = mysql_query($sql) or die (mysql_error($db));
              while($rowS = mysql_fetch_assoc($sqlRun)){
                $customer_email = $rowS['email'];
                $converterR = $rowS['converter'];
              }

              $sql1="select sub_ticket,tkt_id, assign_to from support_tktdetails WHERE cust_id = '".$customer_email."' AND service = '".$rowdist['service']."' AND company_id = '".$_SESSION['company_id']."' order by tkt_id DESC LIMIT 0,1";
              $sql1Run = mysql_query($sql1) or die (mysqli_error($db));
              while($rowS1 = mysql_fetch_assoc($sql1Run)){
                echo $rowS1['tkt_id'];
				 
              }
			  
			  
                          ?>
                      </td>
					  
					  <td>
                          <?php
              $sql="select email, converter from customer where name='".$rowdist['distributor']."' AND company_id = '".$_SESSION['company_id']."'";
              $sqlRun = mysql_query($sql) or die (mysql_error($db));
              while($rowS = mysql_fetch_assoc($sqlRun)){
                $customer_email = $rowS['email'];
                $converterR = $rowS['converter'];
              }

              $sql1="select sub_ticket,tkt_id, assign_to from support_tktdetails WHERE cust_id = '".$customer_email."' AND service = '".$rowdist['service']."' AND company_id = '".$_SESSION['company_id']."' order by tkt_id DESC LIMIT 0,1";
              $sql1Run = mysql_query($sql1) or die (mysqli_error($db));
              while($rowS1 = mysql_fetch_assoc($sql1Run)){
                echo $rowS1['sub_ticket'];
				 
              }
			  
			  
                          ?>
                      </td>
                      <td><?=mb_substr($rowdist['distributor'],0,20);?></td>                                      
                      <td> <?php echo mb_substr($rowdist['service'],0,20); ?></td>
                      <td> <?=$rowdist['c_date'];?></td>
                      <td><?=$rowdist['e_date'];?></td>
                      <td>
                          <?php
                            $time=strtotime($rowdist['e_date']);
                            echo $month=date("F",$time);
                          ?>
                      </td>
                      <td><?=$rowdist['receivable_amt'];?></td>   
                      <td>
                        <?php
                          //$exps = "select SUM(total) as total from emp_expenses WHERE date >= '".$rowdist['c_date']."' AND date <= '".$rowdist['e_date']."' AND sel_acc_t = '".$rowdist['distributor']."' AND pro_service = '".$rowdist['service']."' ";
                          $exps = "select SUM(total) as total from emp_expenses WHERE sel_acc_t = '".$rowdist['distributor']."' AND pro_service = '".$rowdist['service']."' ";
                          $expsRun = mysql_query($exps, $db) or die(mysql_error($db));
                          while ($rowExp = mysql_fetch_array($expsRun)) {
                            echo $rowExp['total'];
                          }
                        ?>
                      </td>
                      
                      <td><?=$rowdist['status'];?></td>
                      
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='4' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $apr = $rowSApr['total'];
      if(!empty($apr)){
        echo $apr = $apr;
      } else {
        echo $apr = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='5' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $may = $rowSApr['total'];
      if(!empty($may)){
        echo $may = $may;
      } else {
        echo $may = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='6' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jun = $rowSApr['total'];
      if(!empty($jun)){
        echo $jun = $jun;
      } else {
        echo $jun = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='7' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jul = $rowSApr['total'];
      if(!empty($jul)){
        echo $jul = $jul;
      } else {
        echo $jul = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='8' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $aug = $rowSApr['total'];
      if(!empty($aug)){
        echo $aug = $aug;
      } else {
        echo $aug = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='9' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $sep = $rowSApr['total'];
      if(!empty($sep)){
        echo $sep = $sep;
      } else {
        echo $sep = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='10' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $oct = $rowSApr['total'];
      if(!empty($oct)){
        echo $oct = $oct;
      } else {
        echo $oct = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='11' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $nov = $rowSApr['total'];
      if(!empty($nov)){
        echo $nov = $nov;
      } else {
        echo $nov = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='12' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $dec = $rowSApr['total'];
      if(!empty($dec)){
        echo $dec = $dec;
      } else {
        echo $dec = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='1' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jan = $rowSApr['total'];
      if(!empty($jan)){
        echo $jan = $jan;
      } else {
        echo $jan = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='2' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $feb = $rowSApr['total'];
      if(!empty($feb)){
        echo $feb = $feb;
      } else {
        echo $feb = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='3' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $mar = $rowSApr['total'];
      if(!empty($mar)){
        echo $mar = $mar;
      } else {
        echo $mar = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
$recovery_status=0;
$r_status = "select SUM(credit) as credit from bank_trans where (credit <> 0 or debit <> 0) AND name = '".$rowdist['distributor']."' $aaaM1 GROUP BY name";
$r_statusRun = mysql_query($r_status, $db) or die(mysql_error($db));
while ($rowRS = mysql_fetch_array($r_statusRun)) {
  $recovery_status = $rowRS['credit'];
}
echo $recovery_status;
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
                      echo (($jan+$feb+$mar+$apr+$may+$jun+$jul+$aug+$sep+$oct+$nov+$dec)-$recovery_status);
                      ?>
                      </td>
                      <!---
                      <td class="text-center">
                      <?php
                      echo ($rowdist['receivable_amt']-($jan+$feb+$mar+$apr+$may+$jun+$jul+$aug+$sep+$oct+$nov+$dec));
                      ?>
                      </td>
                      
                      <td>
                      <?php
$qry_ins="select SUM(rcp_amt) as rcp_amt  from installment_details where amc_id='".$rowdist['sno']."' and company_id='".$_SESSION['company_id']."'";
$rs_inst = mysql_query($qry_ins) or die (mysql_error($db));
while($row_i = mysql_fetch_assoc($rs_inst)){
  echo $row_i['rcp_amt'];
}
                      ?>
                      </td>
                      -->
                      
                      <td>
                      
                      <?php
              
              $sql1="select assign_to from support_tktdetails WHERE cust_id = '".$customer_email."' AND service = '".$rowdist['service']."' AND company_id = '".$_SESSION['company_id']."' order by tkt_id DESC LIMIT 0,1";
              $sql1Run = mysql_query($sql1) or die (mysqli_error($db));
              while($rowS1 = mysql_fetch_assoc($sql1Run)){
                $userNames = get_user_name_7($rowS1['assign_to'],$conn);
                if(!empty($userNames)){
                  echo $userNames;
                } else {
                  echo "Not Assigned";
                }
              }
                          ?>
                      </td>
                      <td>
                      <?php
$access="select name from user where userid = '".$converterR."' AND lead = 'yes' AND company='".$_SESSION['company']."'";
$result2=  mysql_query($access);
while ($rowCnvt = mysql_fetch_array($result2)){ 
  echo $rowCnvt['name'];
} 
                      ?>
                      </td>
                  </tr>
                <?php $i++; } ?>
                          </table>
                        </div>
                            
                        </div>
                      
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
      <script src="https://momentjs.com/downloads/moment.min.js"></script>

      <script>
$(function() {

  $('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});





$('#e_date').datepick();


  var e_date  = $("#e_date").val();


  var d = new Date(e_date);

  // var month = d.getMonth()+1;
  // var year = d.getFullYear();
  // var day = d.getDate();

  var tdate= e_date;
  var dtarr = tdate.split("-");
  //var dt=new Date(tdate.split("-").reverse().join("-"));
  // alert(dt);
  var dd=dtarr[0];
  var mm=dtarr[1];
  var yy=dtarr[2];

  var newdate=mm+"-"+dd+"-"+yy;


  var d = new Date(newdate);
  console.log(d.toLocaleDateString());
  d.setMonth(d.getMonth() - 3);
  var change = d.toLocaleDateString();


$('#s_date').datepick({dateFormat: 'dd-mm-yyyy',
  minDate: new Date(change)
});

$('#s_date').datepick();


});



function des(){
  $("#s_date" ).datepick( "destroy" );

}


function cha(){

  var e_date  = $("#e_date").val();

  var set = new Date(e_date);
   // var month = d.getMonth()+1;
  // var year = d.getFullYear();
  // var day = d.getDate();

  var tdate= e_date;
  var dtarr = tdate.split("-");
  //var dt=new Date(tdate.split("-").reverse().join("-"));
  // alert(dt);
  var dd=dtarr[0];
  var mm=dtarr[1];
  var yy=dtarr[2];

  var newdate=mm+"-"+dd+"-"+yy;


  var d = new Date(newdate);
  console.log(d.toLocaleDateString());
  d.setMonth(d.getMonth() - 3);
  var change = d.toLocaleDateString();


$('#s_date').datepick({dateFormat: 'dd-mm-yyyy',
  minDate: new Date(change)
});

$('#s_date').datepick();


  


}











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