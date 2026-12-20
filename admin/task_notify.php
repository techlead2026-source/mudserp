<!DOCTYPE html>
<?php
include_once($_SERVER['DOCUMENT_ROOT']."/admin/chklogin.php");

if ($val==1)
    {
		
	$company_id = intval($_SESSION['company_id']);
$module = 'Task';


  	visited($_SERVER['REMOTE_ADDR'], 'Visited:Task/Manage Email Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

      
        if(!empty($_GET['del'])){
            $sql = "DELETE FROM `stage_email_template` WHERE sno=".$_GET['del'];
            $rstransv = mysqli_query($db,$sql) or die (mysqli_error($db));
            print'<script>alert ("Template Delete successfully");</script>';
        }
        $menu_active="template";
    //---------------------------------------------------------------// 
      /*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/head.php");/*---------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/header.php");/*-------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/sidebar.php");/*------*/
         
    ?>

<?php

if (isset($_GET['search'])) {
  $agg="where (sender_name like '%".$_GET['keyword']."%' or template_name like '%".$_GET['keyword']."%' or text like '%".$_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or sender_email like '%". $_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else{
  $agg = "where company_id='".$_SESSION['company_id']."' ";
}

?>
<!----------------------- Start : Your page Content ----------------------->
<!----- Pagination ---->

<style>

.content-header{
		  margin-top:0px;
	  }
	  @media screen and (max-width:700px){
		
	  .content-header{
		  margin-top:40px;
	  }
	  }
	 
	  </style>
	  
	  
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Email Engine</a></li>
            <li class="active">Transactions</li>
          </ol>
        </section>
        
     <div class="container-fluid">
            <div class="row">
<section class="content-header col-md-12">
<div class="row">
<?php 
    if(!empty($_GET['r_page'])){
        $r_page = $_GET['r_page'];
    } else {
        $r_page = "15";
    }
    $qrytrans="SELECT 
    COALESCE(c.id, s.id) AS id,
    COALESCE(c.type, s.type) AS type,
    COALESCE(c.subject, s.subject) AS subject,
    COALESCE(c.content, s.content) AS content,
    COALESCE(c.company_id, s.company_id) AS company_id
FROM email_template AS s
LEFT JOIN email_template AS c
    ON c.module = s.module
   AND c.type = s.type
   AND c.company_id = '$company_id'
WHERE s.company_id = 0
  AND s.module = '$module'
ORDER BY COALESCE(c.id, s.id)";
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

    <div class="col-md-12 pagination_new">
    <div class="col-md-5 ">
        
        
        
    </div>
	
	
   <!-- <div class="col-md-7 text-right">
    <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
    <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
        <li class="cus-btn"><a href="add_email_template.php" ><i class="fa fa-plus"></i> Add New Email Template</a></li>
    </ul>
    </div>
    </div>-->
    <!--- Pagination #END --->
	
	  <section class="content-header" style="">
		<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-12">
            <h1></h1>
			
		</div>	 
			<div class="col-md-6 col-sm-6 col-xs-12 all-btn">
            <ul class="nav navbar-nav navbar-right">
          
                    <!-- <li class="cus-btn"> <a href="#" onclick="openInNewTab('add_task_email_template.php')" style=""><i class="fa fa-plus"></i></a> </li>  -->  
                

             
            </ul>
			</div>
			</div>
        </section>
    

    
    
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
                        <!--<div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Manage Email Template </h4>
                                </div>
                                
                            </div>-->
							
							<div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          Manage Email Template
                        </div>
                      </div>
					 
                            <div class="box-body">
                            <div class="table-scrollable">
                               
                                        
                                        
                                        <!--  <div class="portlet-body">
                                        <div class="table-scrollable" style="overflow-x:scroll;">  -->
                                        <table class="table table-hover table-bordered" id="list_Ticket">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Type</th>
                                                    <th>Email Subject</th>
                                                    <th>Content</th>
                                                    <th width="8%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
												 mysqli_set_charset($conn, "utf8mb4");
                                                    
                                                                                                          $qrytrans ="
SELECT 
    COALESCE(c.id, s.id) AS id,
    COALESCE(c.type, s.type) AS type,
    COALESCE(c.subject, s.subject) AS subject,
    COALESCE(c.content, s.content) AS content,
    COALESCE(c.company_id, s.company_id) AS company_id
FROM email_template AS s
LEFT JOIN email_template AS c
    ON c.module = s.module
   AND c.type = s.type
   AND c.company_id = '$company_id'
WHERE s.company_id = 0
  AND s.module = '$module'
ORDER BY COALESCE(c.id, s.id) ASC
LIMIT $s, $r_page";
                                                    // echo $qrytrans;
                                                    // die;
                                                    $rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


                                                    //$rstrans = $conn->query($qrytrans);
                                                    $i=1;
                                                    $o=0;
													$i= 1;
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
                                                        <td><?=$i?></td>
                                                        
                                                        <td><?=$row['type'];?></td>
                                                      
                                                        <td><?=$row['subject'];?></td>
                                                        <td>
                                                            <div style="max-height: 200px; overflow: auto;">
                                                                <?=$row['content'];?>
                                                            </div>
                                                        </td>
<td class="text-center">
      <span onclick="displaySubMenu1('<?php echo $row['id']; ?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$row['id'];?>">
        <li><a href="#" onclick="openWindow('task_email_edit_templates.php?id=<?=$row['id'];?>')" class="" title="Edit"><i class="fa fa-pencil"></i> Edit Template</a> </li>
      
      </ul>
</td>
                                                        
                                                    </tr>
                                                    <?php $i++;} ?>
                                                
                                            </tbody>
                                        </table>
                            </div>
							
							 <div class="row">
                      <div class="col-md-5 col-sm-6">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                         <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-6">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                          <ul style="visibility: visible;" class="pagination">
                            <?php
                                    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$change = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                                  $pag='p='.$_REQUEST['p'];
                                  $lop=$_REQUEST['p']-1;
                                  $pop=$_REQUEST['p']+1;
                                  $amla='p='.$lop;
                                  $amlp='p='.$pop;
                                  $frt ='p=1';
                                  $lst='p='.$max;

                                  echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                  if ($_REQUEST['p']>1)
                                  { 

                                  echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
                                  }
                                  for($i=1; $i<=$max; $i++)
                                  { 
                                     if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
                                      {
                                    $pag='p='.$_REQUEST['p'];
                                      $aml='p='.$i;
                                      if($i==$_REQUEST['p'])
                                      {
                                      $active='active';
                                      }
                                      else{$active='';}
                                     echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
                                      echo $i;
                                      
                                      echo "</a></li>";
                                    }
                                    }

                                  if ($_REQUEST['p']<$max)
                                  { 
                                  echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
                                  }

                                   echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

                                    ?>
                          </ul>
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



		<!-- /Important Note about page -->
		  </div>
        </section>
      </div>

<section class="addTemplatePage" id="addTemplatePage">
    <?php include_once('add_template_stage.php'); ?>
</section>

<!-- End : Your page Content -->
<?php include_once($_SERVER['DOCUMENT_ROOT']."/admin/footer.php"); ?>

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
    function openWindow(url) {
  
        const width = window.screen.width * 0.75;
        const height = window.screen.height * 0.75;

       
       

               window.open(
            url,
            '_blank',
            `width=${width},height=${height},resizable=yes,scrollbars=yes`
        );
    }
  
</script>