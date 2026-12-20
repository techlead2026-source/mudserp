<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    

visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 




  $qrycat="select distinct(name) from user where company_id='".$_SESSION['company_id']."'  order by sno";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $created_by='';
        while($rowcat3 = mysql_fetch_assoc($rscat))
        {
          $created_by.='<option value="'.$rowcat3['name'].'">'.display_usernamebyuserid($rowcat3['name']).'</option>';
        } 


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
			 

$menu_active="list_contract";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
//==============================================================// 
 ?>
 <?php

if (isset($_GET['keyword'])) {

      $aaa ="(sno like '%".$_GET['keyword']."%' or c_date like '%".$_GET['keyword']."%' or distributor like '%".$_GET['keyword']."%' or e_date like '%".$_GET['keyword']."%' or service like '%".$_GET['keyword']."%' or status like '%".  mysql_real_escape_string($_GET['keyword'])."%') and ";
        
    
     }  
    if($_REQUEST['od_status'] != '')
    {
        $aav= "status = '".$_REQUEST['od_status']."' and"; 
    }
   if(isset($_REQUEST['search']))
    {
     $aaa.="distributor like '%".$_REQUEST['Distributor']."%' and ";
        $s_date = date('Y-m');
       $s_date =$s_date."-01";
       if($_REQUEST['s_date'] !='')
       {
        $s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
        $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
         $aaa.="((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and";
       }


      
               

        $aaa.=" service like '%".$_REQUEST['product_name']."%' and status like '%".  mysql_real_escape_string($_REQUEST['status'])."%' and ";                                    

    }

     if ($_REQUEST['created_by']) {
        $aaa.= "created_by = '".$_REQUEST['created_by']."' and"; 
         # code...
       }

       if ($_REQUEST['Distributor']) {
        $aaa.= "distributor = '".$_REQUEST['Distributor']."' and"; 
         # code...
       }
  if ($_REQUEST['product_name']) {
        $aaa.= "service = '".$_REQUEST['product_name']."' and"; 
         # code...
       } if ($_REQUEST['status']) {
        $aaa.= "status = '".$_REQUEST['status']."' and"; 
         # code...
       }



        $s_date = date('Y-m');
       $s_date =$s_date."-01";
       if($_REQUEST['s_date'] !='')
       {
        $s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
        $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
         $aaa.="((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and";
       }

    // print_r($aaa);
    // die;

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
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <li><a href="<?php echo $page_link; ?>amc-dues.php?p=1"><span class="fa fa-plus"></span> Add New Contract</a></li>
            <li>
            <form role="form" method="get" action="export_contract.php">
                <input type="hidden" name="p" value="1">
                <input type="hidden" name="Distributor" value="<?php echo $_REQUEST['Distributor'];?>">
                <input type="hidden" name="product_name" value="<?php echo $_REQUEST['product_name'];?>">
                <input type="hidden" name="status"  value="<?php echo $_REQUEST['status'];?>">
                <input type="hidden" name="s_date" value="<?php echo $_REQUEST['s_date'];?>">
                <input type="hidden" name="e_date" value="<?php echo $_REQUEST['e_date'];?>">
                <input type="hidden" name="search" value="<?php echo $_REQUEST['search'];?>">
                <button type="submit" name="export" class="btn_download"  value="Export CDR"><i class="fa fa-download"></i> Download Contract</button>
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
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'contract'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'contract' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','contract', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('list_contract.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'contract'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="list_contract.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>


                <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                    <select name="created_by"  class="select2 form-control">
                    <option value="">Created By </option>
                    <?php echo $created_by ?></select>
                </div>
              </div>
              <?php } ?>

              
              
              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                    <select name="Distributor"  class="select2 form-control">
                    <option value="">Select Customer </option>
                    <?php echo $Distributor ?></select>
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
               
                <select name="product_name"  class="select2 form-control">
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
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="c_search" value="Filter" class="btn blue">
                </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('0', $searchFiels)){ echo "checked"; }?>> Created By</label></li>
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
                      <h4 class="box-title">Manage AMC Contacts </h4>
                    </div>
                    <div class="caption pull-right">
                      <h4 class="box-title">Total AMC Contract: <?php echo $total_amc; ?> </h4>
                    </div>
                  </div>
                    <div class="box-body">
                    
                    <div class=" form">
                      <!-- BEGIN FORM-->
                    <form method="post" action="neworder.php?p=1" class="form-horizontal">
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr> 
                                    <th>Contract Id</th>
                                    <th>Sub Contract</th>  
									
                                    <th>Customer</th>    
								<?php 
							if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							?>									
                                    <th>Contact</th>
							<?php  } ?>                                    
                                    <th>Service Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                   <th>Contract Value(<?php echo $currency; ?>)</th>
                                    <th>status</th>
                                    <th>Created By</th>
									<th>Ticket Id</th>
                                    <th>Action</th>
                                </tr>
                                <?php
                               
                       
                          $qrydist="select * from contract where $aav $aaa company='".$_SESSION['company']."' order by sno desc limit $s,$r_page";

                            // print_r($qrydist);
                            // die;
//                                 $qrydist="select * from track where company='".$_SESSION['company']."';";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                $s = "";
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      echo "<tr>";

                                      if ($rowdist['sub_contract']) {
                                        $s = "";
                                        if ($rowdist['sub_contract'] == " A" ) {
                                          # code...
                                          echo "<td>".$rowdist['sno'] ."</td>";
                                          // echo "<td>".$rowdist['sno']. $rowdist['sub_contract'] ."</td>";
                                        }else{

                                          // echo "<td>". $rowdist['sub_contract'] ."</td>";
                                          echo "<td>". $rowdist['sno'] ."</td>";
                                        }

                                      }else{
                                    echo "<td>".$rowdist['sno'] ."</td>";

                                      }
									  
									  
										if ($rowdist['sub_contract']) {
											if ($rowdist['sub_contract'] == ' A') {
												$sub_contract = $rowdist['sno'].$rowdist['sub_contract'];
											}else{
												$sub_contract = $rowdist['sub_contract'];
											}
										}else{
											$sub_contract = $rowdist['sno'];
										}
										
										echo "<td>".$sub_contract."</td>";
									  
                                      echo "<td>".mb_substr($rowdist['distributor'],0,20)."</td>";  
									  
									  
							if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
								
                                      if ($rowdist['contact_number']) {
                                        # code...
                                        echo "<td>".mb_substr($rowdist['contact_number'],0,20)."</td>";
                                      }else{
                                        echo "<td>".'---'."</td>";
                                      }
							}
                                                                                  
                                      echo "<td>"; 
//                                     echo  wordwrap($sdfdf, 2);
                                     echo mb_substr($rowdist['service'],0,20);
                                              echo "</td>";
                                              
                                  echo "<td>".$rowdist['c_date']."</td>";
                                  echo "<td>".$rowdist['e_date']."</td>";
                                      echo "<td>".$rowdist['receivable_amt']."</td>";                              
                                      echo "<td>".$rowdist['status']."</td>";
                                      if ($rowdist['created_by']) {
                                        # code...
                                        echo "<td>".display_usernamebyuserid($rowdist['created_by'])."</td>";
                                      }else{
                                        echo "<td>".'----'."</td>";
                                       
                                      }
									  
									  $tkt_text_val = strtoupper(
											preg_replace('/[0-9\s]+/', '', trim($rowdist['sub_contract']))
										);

										if ($tkt_text_val != '' && preg_match('/^[A-Z]+$/', $tkt_text_val)) {

											$pattern = '^[0-9[:space:]]*'
													 . $tkt_text_val
													 . '[0-9[:space:]]*$';

											$pattern_sql = mysqli_real_escape_string($conn, $pattern);

											$distributor_sql = mysqli_real_escape_string(
												$conn,
												$rowdist['distributor']
											);

											$company_id = (int) $_SESSION['company_id'];

											$qry_tkt = "
												SELECT st.tkt_id, st.sub_ticket
												FROM support_tktdetails AS st
												INNER JOIN customer AS c
													ON c.email = st.cust_id
												WHERE st.company_id = '$company_id'
												  AND c.name = '$distributor_sql'
												  AND UPPER(TRIM(st.sub_ticket)) REGEXP '$pattern_sql'
												ORDER BY st.tkt_id DESC
											";

										} else {

											// No valid alphabet: return no tickets.
											$qry_tkt = "
												SELECT st.tkt_id, st.sub_ticket
												FROM support_tktdetails AS st
												WHERE 1 = 0
											";
										}
										$rs_tkt = mysql_query($qry_tkt) or die (mysql_error($db));
										$row_tkt = mysql_fetch_assoc($rs_tkt);
										
										if ($row_tkt['sub_ticket']) {
											if ($row_tkt['sub_ticket'] == ' A') {
												$tkt_id = $row_tkt['tkt_id'].$row_tkt['sub_ticket'];
											}else{
												$tkt_id = $row_tkt['sub_ticket'];
											}
										}else{
											$tkt_id = $row_tkt['tkt_id'];
										}
								
									   echo "<td>".$tkt_id ."</td>";
                                      ?>
                                      
										<td class="text-center">
										  <span onclick="displaySubMenu1('<?=$rowdist['sno'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
										  <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowdist['sno'];?>">
											<li><a href='update_list_contract.php?id=<?=$rowdist['sno'];?>' class=''> <i  class='fa fa-pencil'></i> Edit Contract</a></li>
											<li><a href='delete_list_contract.php?id=<?=$rowdist['sno'];?>' class='' title='Delete'><i  class='fa fa-trash'></i> Delete Contract</a></li>
											<li><a data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='view_customer.php?id=<?=$rowdist['sno'];?>&p=1' title='View'><i class='fa fa-eye'></i> View Contract</a>

											</li>
											
											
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

       <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document"  style="width: 900px;">
                                        <div class="modal-content" >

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