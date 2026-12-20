<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	 $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cusss.='<option value="'.$rst['sno'].'">'.$rst['name'].'</option>';
     
      }
	
	  
	  
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 

  if (isset($_GET['del'])) {

    $protransv="delete from support_sla where sno='".$_GET['del']."' and company_id='".$_SESSION['company_id']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
      
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/Agreement /Deleted Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

 echo "<script language=javascript>window.location = 'agreement_list.php?p=1'</script>"; 
         # code...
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
			 

// $menu_active="list_contract";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
//==============================================================// 
 ?>
 <?php



  // if (isset($_POST['c_search'])) {

      // $aaa ="(sno like '%".$_REQUEST['keyword']."%' or c_date like '%".$_REQUEST['keyword']."%' or distributor like '%".$_REQUEST['keyword']."%' or e_date like '%".$_REQUEST['keyword']."%' or service like '%".$_REQUEST['keyword']."%' or status like '%".  mysql_real_escape_string($_REQUEST['keyword'])."%') and ";
        
    
     // }  
    // if($_REQUEST['od_status'] != '')
    // {
        // $aav= "status = '".$_REQUEST['od_status']."' and"; 
    // }
   if(isset($_REQUEST['search']))
    {
     $aaa="user_id like '%".$_REQUEST['userid']."%' and";
                                              

    }else{
		$aaa='';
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
       $qrytrans="select * from support_sla  where $aaa company_id='".$_SESSION['company_id']."' order by sno desc";
        $rsdist1 = mysql_query($qrytrans) or die (mysql_error($db));

        // $result1=  mysqli_query($conn, $qrytrans);          
        // $a = mysqli_num_rows($result1);
        $a = 0;
        while($rowdist = mysql_fetch_assoc($rsdist1))
         {
         $qrydist1="select * from customer where company_id='".$_SESSION['company_id']."' and sno = '".$rowdist['user_id']."' ";


         // print_r($qrydist1);

         // die;
           
         $result1=  mysqli_query($conn, $qrydist1); 
                 $b = mysqli_num_rows($result1); 
				 
                 if ($b == 1) {
                   # code...
                  $a += 1;
                 }
         }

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

        <div class="col-md-12">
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
          <br><br>
          <section class="search">
          
            <form method="get" action="agreement_list.php?p=1" name="seach-box" id="search-box">
             <!-- <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>-->
			  
			   <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics select2">
                    <option value="">Select Customer Name</option><?php echo $cusss ?>
                  </select>
                </div> 
              </div>
              
              
           
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records </option>
                    <option value="30"> 30 Records </option>
                    <option value="50"> 50 Records </option>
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
        



<?php
  // Totals
  $total_amc=0;
  $qrytransT="select SUM(sno) as sno from support_sla where  company_id='".$_SESSION['company_id']."'";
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
                      <h4 class="box-title">Agreement List </h4>
                    </div>
                  </div>
                    <div class="box-body">
                    
                    <div class=" form">
                    <form method="post" action="neworder.php?p=1" class="form-horizontal">
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr> 
                                    <th>Id</th>
                                    <th>Customer</th>
									<?php 
									if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
										?>
                                    <th>Contact</th>   
									<?php } ?>									
                                    <th>Created Date</th>                                    
                                    <th>Last Updated</th> 
                                      <th>Approved Date</th>                                   
                                    <th>Created By</th>
                                    <th>AMC ID</th>                                    
                                    <th>Ticket ID</th>                                    
                                    <th>IP Address</th>
                                  

                                    <th>Status</th>
                                    <th>Payement Status</th>
                                    
                                    
                                    <th>Action</th>
                                </tr>
                                <?php
                               
                        // if ($_GET['keyword'] != "") {
                          
                        
                            // $qrydist="select * from support_sla where company_id='".$_SESSION['company_id']."' order by sno desc ";
                          // }else{
							  
							  // }
							  
                            $qrydist="select * from support_sla where $aaa company_id='".$_SESSION['company_id']."' order by sno desc limit $s,$r_page";
                          
//                                 $qrydist="select * from track where company='".$_SESSION['company']."';";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;


                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                    
                                      // $qrydist1="select * from customer  join support_tktdetails on support_tktdetails.subject =  customer.name  join contract on contract.distributor = customer.name    where $aaa company_id='".$_SESSION['company_id']."' and sno = '".$rowdist['user_id']."' ";
                                      $qrydist1="select name,contact from customer  where company_id='".$_SESSION['company_id']."' and sno = '".$rowdist['user_id']."' ";

                                      // print($qrydist1);

                                $rsdist1 = mysql_query($qrydist1) or die (mysql_error($db));

                                $data = mysql_fetch_assoc($rsdist1);

 
                                $qrydist3="select tkt_id,script_id from support_tktdetails where subject = '".$data['name']."' ";

                                $rsdist3 = mysql_query($qrydist3) or die (mysql_error($db));

                                $data3 = mysql_fetch_assoc($rsdist3);

                                $qrydist2="select sno from contract where  distributor = '".$data['name']."' ";

                                  $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db));
                                    // print_r($qrydist2);

                                    // die;
                                $data1 = mysql_fetch_assoc($rsdist2);



                                if($data){




                                // print_r($data);
                                // die;

                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      echo "<tr>";
                                      echo "<td>".$rowdist['sno']."</td>";
                                      echo "<td>".mb_substr($data['name'],0,20)."</td>";  

									if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
																	  
                                      echo "<td>".mb_substr($data['contact'],0,20)."</td>";   
									}
									
                                      echo "<td>".mb_substr($rowdist['created_date'],0,20)."</td>";                                      
                                      echo "<td>".mb_substr($rowdist['update_date'],0,20)."</td>";          echo "<td>";                                   
                                          echo date('d-m-Y h:i:sa',strtotime($rowdist['aproval_date']));  echo "</td>";

                                      echo "<td>".mb_substr(display_usernamebyuserid($rowdist['approve_by']),0,20)."</td>";                                      
                                      echo "<td>".mb_substr($data1['sno'],0,20)."</td>";                                      
                                      echo "<td>".mb_substr($data3['tkt_id'],0,20)."</td>";                                      
                                      echo "<td>".mb_substr($rowdist['ip'],0,20)."</td>";                                      
                                
//                                     echo  wordwrap($sdfdf, 2);
                                     // echo mb_substr($rowdist['aproval_date'],0,20);

                                   
                                     
                                            
                                              if($rowdist['approve'] == 1){
echo "<td>"."Approved"."</td>";
                                              }         else{
                                                echo "<td>"."Pending"."</td>";
                                              }   


                                              if( $rowdist['payment_status'] == 1)  {
                                                  echo "<td>"."Received"."</td>";  
                                              }else{
                                                 echo "<td>"."Pending"."</td>";  
                                              }


                                                      
                                      // echo "<td>".$rowdist['status']."</td>";
                                      ?>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$rowdist['sno'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowdist['sno'];?>">
        <!-- <li><a href='agreement_pdf.php?id=<?=$rowdist['sno'];?>' class=''> <i  class='fa fa-download'></i> Download PDF</a></li> -->
		
		<!--<li><a href='add_milestone.php?id=<?=$rowdist['user_id'];?>' class=''> <i  class='fa fa-file'></i>Add Milestone</a></li> 
		<li><a href='view_all_scripts.php?id=<?=$rowdist['user_id'];?>' class=''> <i  class='fa fa-file'></i>View all Scripts</a></li> -->
		
		
        <li><a href='agreement_genrate_list.php?id=<?=$rowdist['user_id'];?>' class=''> <i  class='fa fa-download'></i> Download PDF</a></li>
         <li><a href='invoice1.php?id=<?=$rowdist['user_id'];?>' class=''> <i  class='fa fa-file'></i> Generate PI</a></li>
         
         <li><a href='amc_invoice1.php?id=<?=$rowdist['user_id'];?>' class=''> <i  class='fa fa-file'></i> Generate AMC</a></li>

         <li><a href='ticket_invoice.php?id=<?=$rowdist['user_id'];?>' class=''> <i  class='fa fa-ticket'></i> Generate Ticket</a></li>
        <li><a href='agreement_list.php?del=<?=$rowdist['sno'];?>' class='' title='Delete'><i  class='fa fa-trash'></i> Delete Contact</a></li>
      </ul>
    </td>
                                      <?php
                                      echo "</tr>"; 
                                    }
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