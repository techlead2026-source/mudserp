<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	

 
//visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			 

// $menu_active="list_contract";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
 ?>
 <?php



 

?>
<!----------------------- Start : Your page Content ----------------------->
 
<!----- Pagination ---->


        



<?php

?>

 <div style="min-height: 903px;" class="content-wrapper">
  <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Customer Script</li>
          </ol>
        </section>
        <section class="tab-info" style="margin-top:20px">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">

                  <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Script List </h4>
                    </div>
                  </div>
                    <div class="box-body">
                    
                    <div class=" form">
                    <form method="post" action="neworder.php?p=1" class="form-horizontal">
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr> 
                                    <th>S.no</th>
                                    <th>Product/Service</th>
                                    <th>Folio no.</th>                                    
                                    <th>Name of Script</th>                                    
                                    <th>Action</th>                                    
                                    
                                    
                                   
                                </tr>
                                <?php
                               
                        
							  
                            $qrydist="select * from agreement_variable where cust_id ='".$_GET['id']."'";
                          
//                                 $qrydist="select * from track where company='".$_SESSION['company']."';";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;


                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  { 
                                   

                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                        echo "<tr>";
										echo "<td>".$i."</td>";
										echo "<td>".($rowdist['shares'] !== '' && $rowdist['shares'] !== null ? $rowdist['shares'] : 'NA')."</td>";
										echo "<td>".($rowdist['folio'] !== '' && $rowdist['folio'] !== null ? $rowdist['folio'] : 'NA')."</td>";
										echo "<td>".($rowdist['name_of_script'] !== '' && $rowdist['name_of_script'] !== null ? $rowdist['name_of_script'] : 'NA')."</td>"; 
											?>
											
											
                                     
                                    <td>
										<a href='add_milestone.php?id=<?=$rowdist['sno'];?>' class='btn btn-primary'>Add Milestone</a>
										<a href='add_regulatory_expenses.php?id=<?=$rowdist['sno'];?>&cust_id=<?=$rowdist['cust_id'];?>' class='btn btn-info'>Add Regulatory expenses</a>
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