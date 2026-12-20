<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 visited($_SERVER['REMOTE_ADDR'], 'Visited:View Product Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	
	 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
			<li class="active">View Product</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>View Product</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                    <a href="product_list.php?p=1">View product</a>
                  </li>
                  <li class="">
                    <a href="product_add.php">Add New Product</a>
                  </li>
               </ul>
              </div>
            </div>
          </div>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div>
                  <section class="pro-list">
                    <div class="container-fluid">
                      <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                           <!--BEGIN SAMPLE TABLE PORTLET-->
                          <div class="portlet box yellow">
                            <div class="portlet-title">
                              <div class="caption pull-left">
                                <i class="fa fa-cogs"></i>View Product
                              </div>
                              <div class="tools pull-right">
                                <a title="" data-original-title="" href="javascript:;" class="reload">
                                  <i class="fa fa-refresh"></i>
                                </a>
                              </div>
                            </div>
                            <div class="portlet-body" style="display: block;">
                              <div class="table-scrollable">
                                <table class="table table-hover">
                                  <thead>
                                    <tr>
                                      <th>S.No</th>
                                      <th>Product Category</th>
                                      <th>Product Name</th>
                                      <th>Remark</th>
                                      <th>ACTION</th>
                                    </tr>
                                  </thead>
                                  <tbody>
<?php
$qrytrans="select * from products where company='".$_SESSION['company']."'";
$result1=  mysql_query($qrytrans);          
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
$qrytrans="select * from products where company='".$_SESSION['company']."' order by sno limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      
$i=1;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
	$j=(($_REQUEST['p']-1)*15)+$i;
    echo"<tr class='jqte-test'><td>".$j."</td><td>".$rowtrans['category']."</td><td>".$rowtrans['product']."</td><td>".$rowtrans['remark']."</td><td><a href=edit_pro.php?id=".$rowtrans['sno']." class='btn btn-default btn-xs' title='Edit'><i class='fa fa-pencil'></i></a></td></tr>";
    $i++;
}

?>
                                                                        
                                  </tbody>
                                </table>
                              </div>
                              <div class="row">
                                <div class="col-md-5 col-sm-12">
                                  <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                    <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                                  </div>
                                </div>
                                <div class="col-md-7 col-sm-12">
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
                              </div>
                            </div>
                          </div>
                          <!--END SAMPLE TABLE PORTLET-->
                        </div>
                      </div>
                    </div>
                  </section>
                </div>
              
            </div>
          </div>
        </section>
		
		<!-- Important Note about page -->
        <div class="container-fluid">
		<div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Based on nature of business, Enterprise can define either products or services or both.  Example: Enterprises which are not dealing with products can leave products as optional.
		<br>2.	Select  the defined category &  name the products belonging to the same.
		<br>3.	Brief description & features of Product  is needed to generate quote/proposal  to share with prospects.
		
		</div>
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page -->
		
      </div>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>