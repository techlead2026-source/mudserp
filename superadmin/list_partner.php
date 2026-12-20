<?php
include_once ('chklogin.php');
if ($val == 1){
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------
    include_once ("inc/head.php");
    include_once ("inc/header.php");
    include_once ("inc/sidebar.php");
    //==============================================================
    
?>
 
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li>Business Partners</li>
            <li class="active">List Partners</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>List Partners</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        List Partners
                      </div>
                    </div>
                      <div class="portlet-body ">
                        <div class="row">
                          <div class="col-md-12">
                      <!------ Main Content Here------>

                      <form method="get" action="">
                        <input type="hidden" name="p" value="1">
                        <div class="row">
                          <div class="col-md-4">
                          <input type="text" class="form-control" name="key" placeholder="Company Name/Partner Id" value="<?=$_GET['key'];?>">
                          </div>
                          <div class="col-md-4">
                          <input type="submit" class="btn btn-primary" value="Search">
                          </div>
                        </div>
                        
                        
                      </form>
<?php
$qrytrans="select * from partners WHERE 1 AND ( company like '%".$_GET['key']."%' OR partner_id like '%".$_GET['key']."%')";
$result1=  mysql_query($qrytrans);   

echo '<div class=" table-scrollable" style="overflow-x:scroll;">';      
$a = mysql_num_rows($result1);
$max= ceil($a/15);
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

$s=($p-1)*15;
$t=($r*15);
$qrytrans="select * from partners WHERE 1 AND ( company like '%".$_GET['key']."%' OR partner_id like '%".$_GET['key']."%') order by sno DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); ?>
<table class="table table-bordered table-hover">
      <?php
      echo "<tr><b><th style='text-align:center'>Sno</th><th style='text-align:left'>Company Name</th><th style='text-align:left'>Contact Person Name</th><th style='text-align:left'>Partner ID</th><th style='text-align:left'>Password</th><th style='text-align:left'>Contact No.</th><th>Email</th><th>Referral</th><th>Referral Email</th><th>No. of Licence</th><th>No. of User Acc</th><!--<th>Edit</th>--></b></tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo "<tr";
      if ($o==0)
    {
        echo' style="background-color:#cfeafc; "';
    
        $o=1;
    }
    else{
        $o=0;
    }
    
    echo"><td style='text-align:center;'>".$i."</td><td style='text-align:left;'>".$rowtrans['company']."</td><td style='text-align:left;'>".$rowtrans['name']."</td><td style='text-align:left;'>".$rowtrans['partner_id']."</td><td style='text-align:left;'>".$rowtrans['password']."</td>";
    echo "<td  style='text-align:left;'>".$rowtrans['contact']."</td><td  style='text-align:left;'>".$rowtrans['email']."</td><td  style='text-align:left;'>".$rowtrans['refral']."</td><td  style='text-align:left;'>".$rowtrans['ref_email']."</td><td  style='text-align:left;'>".$rowtrans['licence_no']."</td><td  style='text-align:left;'>".$rowtrans['user_no']."</td><!--<td style='text-align:left;'><a href=edit_partner.php?id=".$rowtrans['sno'].">Edit</a></td>-->";


    $i++;
}
echo '</table></div>';

?>

<div class="row">
<div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number col-md-12">
  <ul style="visibility: visible;" class="pagination">
<?php
    $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
$pag='p='.$_REQUEST['p'];
$lop=$_REQUEST['p']-1;
$pop=$_REQUEST['p']+1;
$amla='p='.$lop;
$amlp='p='.$pop;
$frt ='p=1';
$lst='p='.$max;
echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."'>First</a></li> ";
//if ($_REQUEST['p']>1)
//{ 
 echo "<li class='prev'><a href='".str_replace($pag, $amla, $change)."'>Previous</a></li> "; 
//}
for($i=1; $i<=$max; $i++)
{ 
	 if($i>=($_REQUEST['p']-3) && $i<=($_REQUEST['p']+8) )
	  {
	$pag='p='.$_REQUEST['p'];
	  $aml='p='.$i; ?>
	  <li class='<?php if($_REQUEST['p'] == $i){ echo "active";} else { echo "prev"; } ?>'><a href='<?=str_replace($pag, $aml, $change);?>'>
	 
	 <?php echo $i;
	  
	  echo "</a></li> ";
	}}

//if ($_REQUEST['p']<$max)
//{ 
 echo "<li class='prev'><a href='".str_replace($pag, $amlp, $change)."'>Next</a></li>  <li class='prev'><a href='".str_replace($pag, $lst, $change)."'>Last</a></li>"; 
//}
    ?></ul>
  </div>
</div>


                      <!------ Main Content Here #END------>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
          </div>
       
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once ("inc/footer.php"); ?>
    <?php
} //end of check login if condition

?>
