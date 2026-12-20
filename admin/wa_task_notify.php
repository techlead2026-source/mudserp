<!DOCTYPE html>
<?php
include_once($_SERVER['DOCUMENT_ROOT']."/admin/chklogin.php");

if ($val==1)
    {
  	visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Manage Default Whatsapp Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

       
   mysqli_set_charset($conn, "utf8mb4");
   mysqli_set_charset($db, "utf8mb4");
   
        $menu_active="template";
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
       /*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/head.php");/*---------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/header.php");/*-------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/sidebar.php");/*------*/
        //==============================================================// 
		
		
	
	$qry_insert_def_temp= "select * from interakt_template where company_id='0' and module_type='Task'";
	$rowre_qry= mysqli_query($db,$qry_insert_def_temp);
	
	while($rowdata= mysqli_fetch_assoc($rowre_qry)){
		
				$lable_name= mysqli_real_escape_string($db,$rowdata['lable_name']);
		$template_name= mysqli_real_escape_string($db,$rowdata['template_name']);
		$content= mysqli_real_escape_string($db,$rowdata['content']);
		$module_type= $rowdata['module_type'];
		$company_id= $_SESSION['company_id'];
		
		
		$qry_check = "SELECT id FROM interakt_template 
                  WHERE lable_name = '$lable_name' 
                  AND module_type = '$module_type' 
                  AND company_id = '$company_id' 
                  LIMIT 1";

    $res_check = mysqli_query($db, $qry_check);

    if (mysqli_num_rows($res_check) == 0) {
        // Agar nahi hai tabhi insert karo
        $qry_insert = "INSERT INTO interakt_template 
                       SET lable_name = '$lable_name',
                           template_name = '$template_name',
                           content = '$content',
                           module_type = '$module_type',
                           company_id = '$company_id'";
        mysqli_query($db, $qry_insert);
    }
		
		
	}
		
		
         
    ?>


<!----------------------- Start : Your page Content ----------------------->
<!----- Pagination ---->


<div style="min-height: 903px;" class="content-wrapper">
<section class="content-header">
<div class="row" style="margin-bottom: 12px;">
<?php 
    if(!empty($_GET['r_page'])){
        $r_page = $_GET['r_page'];
    } else {
        $r_page = "15";
    }
     $qrytrans="select * from whatsapp_template where company_id='".$_SESSION['company_id']."' and template_name NOT IN('cp_7_days_template','customer_pending1')";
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

    <!--- Pagination #END --->
	

		

	
		  
    
    
    </div>
    </section>
	
	


    <section class="cus-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Manage Default Whatsapp Template </h4>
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
                                                    <th>Lable Name</th>
                                                    <th>Content</th>
                                                    <th width="8%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    mysqli_set_charset($conn, "utf8mb4");
                                                    $qrytrans="select * from whatsapp_template where company_id='".$_SESSION['company_id']."' and template_name NOT IN('cp_7_days_template','customer_pending1') order by id desc limit $s,$r_page";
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
                                                        <td><?=$row['template_name'];?></td>
                                                        <td><?=$row['label'];?></td>
                                                       
                                                       <td>
    <div style="max-height: 200px; overflow: auto;">
        <?php echo nl2br($row['content']); ?>
    </div> 
</td>

                                                        </td>
<td class="text-center">
      <span onclick="displaySubMenu1('<?=$row['id'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$row['id'];?>">
       <li>
    <a href="javascript:void(0);" title="Edit"
       onclick='openInNewTab("edit_template.php?id=<?= $row["id"]; ?>"); return false;'>
       <i class="fa fa-pencil"></i> Edit Template
    </a>
</li>

        <!--<li><a onclick="return confirm('Are you sure you want to delete this template?');" href="wttsup_automation_template.php?del=<?=$row['id'];?>" class="" title="Delete"><i class="fa fa-trash"></i> Delete Templates</a> </li>-->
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
<?php include_once($_SERVER['DOCUMENT_ROOT']."/admin/lead/footer.php"); ?>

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
        width = 1300; // Tablet landscape
    } else if (window.innerWidth < 1280) {
        width = 1300; // Small laptop
    } else if (window.innerWidth < 1440) {
        width = 1300; // Medium laptop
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