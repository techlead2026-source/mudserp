<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val==1)
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

      
        if(!empty($_GET['del'])){
            $sql = "DELETE FROM `template_stage2` WHERE id=".$_GET['del'];
            $rstransv = mysql_query($sql, $db) or die (mysql_error($db));
            print'<script>alert ("Template Delete successfully");</script>';
        }
        $menu_active="template";
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar1.php");    /*----------*/
        //==============================================================// 
         
    ?>

<?php

if (isset($_GET['search'])) {
	if($_GET['stage'] != ''){
		$stage_t = " AND stage='".$_GET['stage']."'" ;
	}
  $agg="where (type like '%".$_GET['keyword']."%' or stage like '%". $_GET['keyword']."%') and  status = '1' and company_id='".$_SESSION['company_id']."' $stage_t";
} else{
  $agg = "where company_id='".$_SESSION['company_id']."' and  status = '1' ";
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
    // $qrytrans="select * from tbl_sev_template $agg";
    $qrytrans="select id from template_stage2 $agg";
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
    
    <div class="col-md-12">
    <section class="search">
    
        <form method="get" action="template_stage.php?p=1" name="seach-box" id="search-box">
        <div class="col-md-2 no-padding-left">
            <div class="form-group">
                <input type="hidden" name="p" value="1">
            <input type="text" name="keyword" class="form-control" placeholder="Keywords">
            </div>
        </div>
        
        <div class="col-md-1 no-padding-left">
            <div class="form-group">
            <select class="form-control select2" name="stage">
                <option value="">Select Stage</option>
                <option value="1">Stage 1</option>
                <option value="2">Stage 2</option>
                <option value="3">Stage 3</option>
            </select>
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
                            <div class="box-body">
                            <div class="table-scrollable">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        
                                        
                                        <!--  <div class="portlet-body">
                                        <div class="table-scrollable" style="overflow-x:scroll;">  -->
                                        <table class="table table-hover table-bordered" id="list_Ticket">
                                            <thead>
                                                <tr>
                                                    <th>Temp ID</th>
                                                    <th>Stage Type</th>
                                                    <th>Order</th>
                                                    <th>Status</th>
                                                    <th>Template Name</th>
                                                    <th>Content</th>
                                                    <th width="8%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    
                                                    $qrytrans="select * from template_stage2 $agg order by id DESC limit $s,$r_page";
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
                                                        <td><?=$row['stage'];?></td>
                                                        <td><?=$row['order_no'];?></td>
                                                        <td><?=$row['active_status'];?></td>
                                                        <td><?=$row['type'];?></td>
                                                        <td>
															<iframe
																srcdoc="<?php echo htmlspecialchars($row['text'], ENT_QUOTES, 'UTF-8'); ?>"
																style="width:100%; height:300px; border:1px solid #ccc;">
															</iframe>
                                                        </td>
<td class="text-center">
      <span onclick="displaySubMenu1('<?=$row['id'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$row['id'];?>">
        <li><a href="edit_template_stage.php?id=<?=$row['id'];?>" class="" title="Edit"><i class="fa fa-pencil"></i> Edit Templates</a> </li>
        <li><a onclick="return confirm('Are you sure you want to delete this item?');" href="template_stage.php?del=<?=$row['id'];?>" class="" title="Delete"><i class="fa fa-trash"></i> Delete Templates</a> </li>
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
    <?php include_once('add_template_stage.php'); ?>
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