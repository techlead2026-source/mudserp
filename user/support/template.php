<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val==1)
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

      
        if(!empty($_GET['del'])){
            $sql = "DELETE FROM `tbl_sev_template` WHERE id=".$_GET['del'];
            $rstransv = mysql_query($sql, $db) or die (mysql_error($db));
            print'<script>alert ("Template Delete successfully");</script>';
        }
        $menu_active="template";
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");    /*----------*/
        //==============================================================// 
         
    ?>
<!-- <script type="text/javascript">
  window.history.pushState("", "", '/template.html');
</script> -->

<?php

if (isset($_GET['search'])) {
  $agg="where (name like '%".$_GET['keyword']."%' or content like '%". $_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else{
  $agg = "where company_id='".$_SESSION['company_id']."'";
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
    $qrytrans="select * from tbl_sev_template $agg";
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
        Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Templates: <?=$a;?>)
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
        <li class="cus-btn"><a href="#" onclick="openTemplate()"><i class="fa fa-plus"></i> Add New Template</a></li>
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
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'user_template'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'user_template' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','user_template', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('template.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'user_template'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>
    
    <div class="col-md-12">
    <section class="search">
    
        <form method="get" action="template.php?p=1" name="seach-box" id="search-box">
        <div class="col-md-2 no-padding-left">
            <div class="form-group">
                <input type="hidden" name="p" value="1">
            <input type="text" name="keyword" class="form-control" placeholder="Keywords">
            </div>
        </div>
            <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <!-- <input type="hidden" name="p" value="1">  -->
                   <input type="text" name="tkt_id" class="form-control" placeholder="Template ID">
                </div>
              </div>
              <?php } ?>


               <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-right">  
                <div class="form-group">
                  <select name="template" id="template" class="form-control select2" placeholder="Bank Details">
                    <option value="">Template Name</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <?php } ?>

             

              <?php if( in_array('3', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-right">
                <div class="form-group">
                  <select class="form-control js-example-diacritics select2" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>



        <div class="col-md-2 no-padding-left">
            <div class="form-group">
            <select class="form-control select2" name="r_page">
                <option  <?php if($_GET['r_page'] == "15"){ echo "selected"; } ?>value="15"> 15 Records Per Page</option>
                <option  <?php if($_GET['r_page'] == "30"){ echo "selected"; } ?>value="30"> 30 Records Per Page</option>
                <option <?php if($_GET['r_page'] == "50"){ echo "selected"; } ?> value="50"> 50 Records Per Page</option>
            </select>
            </div>
        </div>
    <!-- </form> -->
        
        <div class="col-md-1 no-padding-left">
            <div class="form-group">
            <input type="submit" name="search" value="Filter" class="btn blue">
           
     </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1"  <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>>Template ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Template Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Content</label></li>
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
<!-- Content Wrapper. Contains page content -->

    



    <section class="cus-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <!--BEGIN SAMPLE TABLE PORTLET-->
                    <!--<div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption pull-left">
                                <i class="fa fa-cogs"></i>Manage Template
                            </div>

                            
                            <div class="caption pull-right">
                                Total Records: <?php echo $total_records; ?>
                            </div>

                        </div>
                        <!-code start for ticket view->
                        <div class="portlet-body" style="display: block;">
                        -->
                        <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Manage Template </h4>
                                </div>
                                
                            </div>
                            <div class="">
                            <div class="table-scrollable">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        
                                        
                                        <!--  <div class="portlet-body">
                                        <div class="table-scrollable" style="overflow-x:scroll;">  -->
                                        <table class="table table-hover" id="list_Ticket">
                                            <thead>
                                                <tr>
                                                    <th>Temp ID</th>
                                                    <th>Template Name</th>
                                                    <th>Content</th>
                                                    <th width="8%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    
                                                    $qrytrans="select * from tbl_sev_template $agg order by id DESC limit $s,$r_page";
                                                    //echo $qrytrans;
                                                    $rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


                                                    //$rstrans = $conn->query($qrytrans);
                                                    $i=1;
                                                    $o=0;
                                                    while ($row = mysqli_fetch_array($rstrans))
                                                    {
                                                        echo "<tr";
                                                        if ($o==0)
                                                        {
                                                            
                                                        
                                                            $o=1;
                                                        }
                                                        else
                                                        {
                                                        
                                                            $o=0;
                                                        }
                                                        
                                                        ?>
                                                        
                                                    <tr>
                                                        <td><?=$row['id'];?></td>
                                                        <td><?=$row['name'];?></td>
                                                        <td>
                                                            <div style="max-height: 200px; overflow: auto;">
                                                                <?=$row['content'];?>
                                                            </div>
                                                        </td>
<td class="text-center">
      <span onclick="displaySubMenu1('<?=$row['id'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$row['id'];?>">
        <li><a href="edit_template.php?id=<?=$row['id'];?>" class="" title="Edit"><i class="fa fa-pencil"></i> Edit Templates</a> </li>
     <li><a onclick="return confirm('Are you sure you want to delete this item?');" href="template.php?del=<?=$row['id'];?>" class="" title="Delete"><i class="fa fa-trash"></i> Delete Templates</a> </li>
      </ul>
</td>
                                                        
                                                    </tr>
                                                    <?php } ?>
                                                
                                            </tbody>
                                        </table>
                            </div>

                            
                            </div>
                        </div>
                    </div>
                    <!--END SAMPLE TABLE PORTLET-->
                </div>
            </div>
        </div>
    </section>
</div>

<section class="addTemplatePage" id="addTemplatePage">
    <?php include_once('add_template.php'); ?>
</section>

<!-- End : Your page Content -->
<?php include_once("footer.php"); ?>

<?php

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

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  function openTemplate(){
    var x = document.getElementById("addTemplatePage");
    if (x.style.display === "block") {
      $("#addTemplatePage").slideUp("slow");
    } else {
      $("#addTemplatePage").slideDown("slow");
    }
  }

  
</script>