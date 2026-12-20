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
            <li class="active">New Licence Trasection</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>New Licence Trasection</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        New Licence Trasection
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
                          <input type="text" class="form-control" name="key" placeholder="Partner Id" value="<?=$_GET['key'];?>">
                          </div>
                          <div class="col-md-4">
                          <input type="submit" class="btn btn-primary" value="Search">
                          </div>
                        </div>
                        
                        
                      </form>
                      <?php
             
$qrytrans="select * from  partner_license_info WHERE partner_id like '%".$_GET['key']."%'";
$result1=  mysql_query($qrytrans);   

echo '<div class="col-md-12" style="overflow-x:scroll;">';       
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
$qrytrans="select * from  partner_license_info WHERE partner_id like '%".$_GET['key']."%' order by sno DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table class='table table-responsive table-bordered table-hover ' cellspacing=0px cellpadding=4px width=100% align=center style='border:1px solid lightgrey; margin:15px 0; text-align:center;'>"
      . "<tr>"
      . "<th>Sno</th>"
              . "<th>Partner ID</th>"
              . "<th>Company</th>"
              . "<th>Part.License Status</th>"
              . "<th>Comp.License Status</th>"
              . "<th>License Key  </th>"
              . "<th>License Price </th>"
              . "<th>Expiry date</th>"
              . "<th>License Type</th>"
              . "<th>Product Type</th>"
              . "<th>Assigned date</th>"
              . "</tr>";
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
    
    echo"><td>".$i."</td>"
. "<td>".$rowtrans['partner_id']."</td>";
    $partner_id = $rowtrans['partner_id'];
    $lic_key=$rowtrans['lic_key'];
echo "<td>";  
 $qrytran2s="select * from user_license_info where partner_id='".$partner_id."' and lic_key='".$lic_key."'";
     $rstr2ans = mysql_query($qrytran2s, $db) or die (mysql_error($db));
     if(!empty($rstr2ans))
     {
       while ($rowt2rans = mysql_fetch_array($rstr2ans))
       {
           echo $company_na= $rowt2rans['company']; 
       }  
     }
     else{
         
     }
//echo compnayname($partner_id,$lic_key);
echo"</td>";
echo "<td>".$rowtrans['status']."</td>";
echo "<td>";
$qrytran2s="select * from user_license_info where partner_id='".$partner_id."' and lic_key='".$lic_key."'";
     $rstr2ans = mysql_query($qrytran2s, $db) or die (mysql_error($db));
     if(!empty($rstr2ans))
     {
       while ($rowt2rans = mysql_fetch_array($rstr2ans))
       {
           echo $company_na= $rowt2rans['status']; 
       }  
     }
     else{
         
     }
        echo"</td>";
echo "<td>".$rowtrans['lic_key']."</td>";
echo "<td>".$rowtrans['lic_price']."</td>";
echo "<td>".$rowtrans['expired_date']."</td>";

echo "<td>".$rowtrans['comp_type']."</td>";
echo "<td>".$rowtrans['product_type']."</td>";echo "<td>".date("Y-m-d",strtotime($rowtrans['cre_date']))."</td>"; 
echo "<tr>";

    $i++;
}
echo '</table></div>';

?>
                    <div>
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
									$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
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
