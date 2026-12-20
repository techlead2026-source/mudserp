<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val==1)
    {
		
		// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

      //visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Whatsapp Template Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 



if (isset($_GET['del']) && $_GET['del'] != '') {

    $del_id = intval($_GET['del']); 

    // Check if template is used in any campaign
    $qry_sel = "SELECT temp_id FROM tbl_wttsup_campaigns WHERE temp_id = '$del_id'";
    $rs_camp = mysqli_query($conn, $qry_sel);

    if ($rs_camp && mysqli_num_rows($rs_camp) > 0) {
        echo "<script>
                alert('This template is in use in whatsapp campaigns, please delete campaign first');
                window.location.href = 'wttsup_automation_template.php?p=1';
              </script>";
        exit;
    }

    // Delete template
    $sql = "DELETE FROM tbl_wttsup_automation_template WHERE id = '$del_id'";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));

    // Log activity
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Deleted: Push Alerts Management / Deleted Whatsapp Template',
        $_SERVER['REQUEST_URI'],
        isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
    );

    echo "<script>
            alert('Template deleted successfully');
            window.location.href = 'wttsup_automation_template.php?p=1';
          </script>";
}


       

 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");    /*----------*/
        //==============================================================// 
         
    ?>

<?php

if (isset($_GET['search'])) {
  $agg="where (name like '%".$_GET['keyword']."%' or content like '%". $_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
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
	   .content-header a{
		  margin-top:-50px;
	  }
	  }
	 
	  </style>

<div style="min-height: 903px;" class="content-wrapper">
<section class="content-header">
<div class="row" style="margin-bottom: 12px;">
<?php 
    if(!empty($_GET['r_page'])){
        $r_page = $_GET['r_page'];
    } else {
        $r_page = "15";
    }
    $qrytrans="select * from tbl_wttsup_automation_template $agg";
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

    <!--- Pagination #END --->
	
	 <section class="content-header" style="">
		<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-12">
            <h1></h1>
			
		</div>	 
			<div class="col-md-6 col-sm-6 col-xs-12 all-btn">
            <ul class="nav navbar-nav navbar-right">
          
                     <li class="cus-btn"> <a href="#" onclick="openInNewTab('add_template.php')" style=""><i class="fa fa-plus"></i></a> </li>  
                
            </ul>
			</div>
			</div>
        </section>
		
	   <div class="container-fluid" style="">
   <div class="row">
    <div class="col-md-12">
    <section class="search" id="hideshow">
    
        <form method="get" action="wttsup_automation_template.php?p=1" name="seach-box" id="search-box">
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
	
	
		  
    
    
    </div>
    </section>
	
	
	<!-- Modal -->
<div class="modal fade" id="templateModal" tabindex="-1" role="dialog" aria-labelledby="templateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document"> <!-- Made modal large -->
    <form id="templateForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="templateModalLabel">Add New Template</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="templateName">Template Name</label>
                <input type="text" class="form-control" id="templateName" name="template_name" required>
            </div>
            <div class="form-group">
                <label for="templateContent">Template Content</label>
                <textarea class="form-control" id="templateContent" name="template_content" rows="4" required></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="reset" class="btn btn-secondary">Reset</button>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </div>
    </form>
  </div>
</div>

    <section class="cus-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Manage Whatsapp Template </h4>
                                </div>
                                
                            </div>
                            <div class="box-body">
                            <div class="table-scrollable">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <table class="table table-hover table-bordered" id="list_Ticket">
                                            <thead>
                                                <tr>
                                                    <th>Temp ID</th>
                                                    <th>Template Name</th>
                                                    <th>Label Name</th>
                                                   <!-- <th>Content</th>-->
                                                    <th width="8%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                            mysqli_set_charset($conn, "utf8mb4");
                                        $qrytrans="select * from tbl_wttsup_automation_template $agg order by id DESC limit $s,$r_page";
                                                    //echo $qrytrans;
                                        $rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));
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
                                                        <td><?=$row['template_name'];?></td>
                                                      

                                                        </td>
<td class="text-center">
      <span onclick="displaySubMenu1('<?=$row['id'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$row['id'];?>">
       <li>
    <a href="javascript:void(0);" title="Edit"
       onclick='openInNewTab("edit_template.php?id=<?= $row["id"]; ?>"); return false;'>
       <i class="fa fa-pencil"></i> Edit Templates
    </a>
</li>

        <li><a onclick="return confirm('Are you sure you want to delete this template?');" href="wttsup_automation_template.php?del=<?=$row['id'];?>" class="" title="Delete"><i class="fa fa-trash"></i> Delete Templates</a> </li>
      </ul>
</td>
                                                        
                                                    </tr>
                                                    <?php } ?>
                                                
                                            </tbody>
                                        </table>
                            </div>

                            
							        <div class="row">
            <div class="col-md-12">
                <div class="box box-default no-border-radius">
                    <div style="cursor: move;" class="box-header ui-sortable-handle">
                        <h3 class="box-title">Important Note-</h3>
                    </div>
                    <div class="box-body">
This WhatsApp template is dynamic and supports the following variables only:
<h3>Lead Nurturing Template Variable</h3>
<ul>
<li>#lead_name-Name of the lead</li>
<li>#product_category-Category of the lead</li>
<li>#product_service-Service of the lead</li>
<li>#lead_source-Source of the lead</li>
<li>#lead_status-status of the lead</li>
</ul>



⚠️ Please do not modify or add any other placeholders. These variables will be automatically replaced with actual lead data during message delivery.


                    </div>
                </div>
            </div>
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

  function openchatTemplate(){
    var x = document.getElementById("addTemplatePage");
    if (x.style.display === "block") {
      $("#addTemplatePage").slideUp("slow");
    } else {
      $("#addTemplatePage").slideDown("slow");
    }
  }
		function openInNewTab(url) {
    var height = window.innerHeight;
    var width;

    // Set width based on screen size
    if (window.innerWidth < 1024) {
        width = 840; // Tablet landscape
    } else if (window.innerWidth < 1280) {
        width = 1080; // Small laptop
    } else if (window.innerWidth < 1440) {
        width = 1150; // Medium laptop
    } else if (window.innerWidth < 1680) {
        width = 1320; // Large laptop
    } else if (window.innerWidth < 1920) {
        width = 1400; // Small desktop
    } else if (window.innerWidth < 2560) {
        width = 1600; // Large desktop
    } else {
        width = 1800; // Ultra-wide desktop
    }

    window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
}
  
</script>