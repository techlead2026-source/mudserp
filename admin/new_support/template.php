<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val==1)
    {
		 if (!has_permissions('SD_11')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
	
     visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Template Details Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

      
        if(!empty($_GET['del'])){
            $sql = "DELETE FROM `tbl_sev_template` WHERE id=".$_GET['del'];
            $rstransv = mysqli_query($db, $sql) or die (mysqli_error($db));
			     visited($_SERVER['REMOTE_ADDR'], 'Deleted:Help Desk Management/Deleted Template', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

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
	     visited($_SERVER['REMOTE_ADDR'], 'Searched:Help Desk Management/Searched Template Details', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		$search_keyword = $_REQUEST["keyword"];
$search_flexible = str_replace(' ', '%', $search_keyword);
  $agg="where (name like '%".$search_flexible."%' or content like '%". $search_flexible."%') and company_id='".$_SESSION['company_id']."'";
} else{
  $agg = "where company_id='".$_SESSION['company_id']."'";
}

?>
<!----------------------- Start : Your page Content ----------------------->
<!----- Pagination ---->

 <style>
	  @media screen and (max-width:700px){
		 .res_dev{
		  margin-top:10px;
	  } 
	  }
	 
	  </style>

<section class="content-header col-md-12 res_dev">
<div class="row" style="margin-bottom: 12px;">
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

      $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$change = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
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
        Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Templates: <?=$a;?>)
        </div>
        <div class="col-md-2  col-xs-3 text-right">
            <?php if ($_REQUEST['p']<$max) {  ?>
                <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
            <?php } ?>
            &nbsp;&nbsp;&nbsp;&nbsp;
            <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
        </div>
    </div>
    <div class="col-md-3 col-sm-5 col-xs-12 text-right" style="padding: 5px 0;">
	 <button id="open_srch"style="margin: 0px 4px;width: auto;height: 30px;background-color:#337ab7;border:4px solid #337ab7;border-radius: 4px;"><i class="fa fa-search" style="color:white;"></i></button> 
    <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
    <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
        <li class="cus-btn"><a href="#" onclick="openTemplate()"><i class="fa fa-plus"></i> Add New Template</a></li>
    </ul>
    </div>
    </div>
    </div>
    <!--- Pagination #END --->
   <div class="row">
    <div class="col-md-12">
    <section class="search" id="hideshow">
    
        <form method="get" action="template.php?p=1" name="seach-box" id="search-box">
        <div class="col-md-2 no-padding-left">
            <div class="form-group">
                <input type="hidden" name="p" value="1">
            <input type="text" name="keyword" class="form-control" placeholder="Keywords">
            </div>
        </div>
        
        <div class="col-md-2 no-padding-left">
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
								
								 <div class="caption pull-right"> 
                                <h4 class="box-title">Total Records: <?php echo $a; ?></h4>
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
                                                    <th>Sno</th>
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
                                                        <td><?=$i++;?></td>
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