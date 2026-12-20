<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Catagory_Project/Catagory_List Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
		 $qrytra="select * from lead_info where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $company='';
	  $product='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $company.='<option value="'.$rst['lead_company'].'">'.$rst['lead_company'].'</option>';
		  $product.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
	  
	 $qrycat="select * from pr_category;";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
	 
	 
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
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Category / Project Lists</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Category</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="">
                    <a href="category.php">Add New Category</a>
                  </li>
                  <li class="active">
                    <a href="category_list.php?p=1">View Category</a>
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
                                <i class="fa fa-cogs"></i>View Category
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
                                      <th>Category ID</th>
                                      <th>Category/Project Name</th>
                                      <th>Status</th>
                                    </tr>
                                  </thead>
                                  <tbody>
								  <?php
$qrytrans="select * from pr_category where company='".$_SESSION['company']."'";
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
$qrytrans="select * from pr_category where company='".$_SESSION['company']."' order by id limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
     
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo"<tr class='jqte-test'><td style='text-align:center;'>".$i."</td><td style='text-align:left;'>".$rowtrans['id']."</td><td style='text-align:left;'>".$rowtrans['name']."</td><td style='text-align:left;'><a href=edit_cat.php?id=".$rowtrans['id']."&p=".$_REQUEST['p'].">Update</a></td></tr>";
   $i++;
}


?>
                                    <tr class="jqte-test">
                                      <td>1</td>
                                      <td>10</td>
                                      <td>bulk sms</td>
                                      <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                                    </tr>
                                    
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
      </div>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>