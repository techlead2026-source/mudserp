<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited Change Currency Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		 
	  
	  
	 	
	  $qry_info = "select * from company_info where company_name='".$_SESSION['company']."'";
      $rs_info = mysql_query($qry_info,$db) or die (mysql_error($db));
      $row_info = mysql_fetch_array($rs_info);	
 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
 
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">License Info</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>License Info</h1>
        </section>
          <?php  
                        $agg = "where company='".$_SESSION['company'];
                        $qrytrans = "select * from user ".$agg."' and user_status='Inactive' and (level='user' or level='distributor' or level='admin_right')";
                        $result1=  mysql_query($qrytrans);   
                       $total_cus2=  mysql_num_rows($result1);  ?>


  <?php  
                        $agg = "where company='".$_SESSION['company'];
                        $qrytrans = "select * from user ".$agg."' and user_status='Active' and (level='user' or level='distributor' or level='admin_right')";
                        $result1=  mysql_query($qrytrans);   
                       $total_cus1=  mysql_num_rows($result1);  ?>
        <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
            <div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-key"></i>
                  Licenses Key Summary:
                </div>
              </div>
              <div class="portlet-body form">
                  <div class="form-body">                      
                    <div class="row">
                        <?php
                 
                 
                $qrytrans="select * from user_license_info where company='".$_SESSION['company']."' order by sno";
      $rstranqs = mysql_query($qrytrans, $db) or die (mysql_error($db));
      
//      $result1=  mysql_query($qrytrans);   
//    $total_cus=  mysql_num_rows($rstranqs); // $result1->num_rows;mysql_num_rows

    $a = mysql_num_rows($rstranqs);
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
    $qrytrans="select * from user_license_info where company='".$_SESSION['company']."' order by expired_date DESC limit $s,15";
      
//    $qrytrans = "select * from user ".$agg."' and (level='user' or level='admin_right') order by sno limit $s,15";  
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));

      
      echo "<table class='table table-responsive' >"
      . "<tr style=''>";
      ?>
      <th>Sno </th>
      <?php
      echo "<th>Date</th>"
            . "<th>License Key</th>"
            . "<th>Expiry Date</th>"
            . "<th>License Status</th>"             
            . "<th>Expiry Status</th>"             
              . "</tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo "<tr";
      if ($o==0)
    {
//        echo' style="background-color:#cfeafc; "';
    
        $o=1;
    }
    else{
        $o=0;
    }
    $e_date = date('Y-m-d',strtotime($rowtrans['expired_date']));
    $dat  =date('Y-m-d');
    $yday=date("Y-m-d",strtotime($rowtrans['cre_date']));
    echo"><td>".$i."</td>"
            . "<td >".$yday."</td>"
            . "<td>".$rowtrans['lic_key']."</td>"
            . "<td>".$rowtrans['expired_date']."</td>";
     echo "<td>".$rowtrans['status']."</td>";
            echo '<td>';
             if($e_date>=$dat) {  echo "Live";  } else{  echo "Expired"; }
             echo '</td>';
           
   
    $i++;
}
echo '</table>';
                ?>
              
                    </div>
                  </div>
                  <div class="">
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
						  </div>
                  </div>
                
              </div>
            </div>
          </div>
              
              
            <div class="col-md-4">
                <div class="row">
                    <div class="col-md-12">
                            <div class="portlet box yellow">
                              <div class="portlet-title">
                                <div class="caption"> 
                                 User / Distributor Accounts Summary:
                                </div>
                              </div>
                              <div class="portlet-body form">
                                  <div class="form-body">                      
                                      <div class="row">
                                          <table class="table table-responsive">
                              <?php  
                               $agg = "where company='".$_SESSION['company'];
                              $qrytrans = "select * from user ".$agg."' and (level='user' or level='distributor' or level='admin_right')";
                              $result1=  mysql_query($qrytrans);   
                             $total_cus=  mysql_num_rows($result1); // $result1->num_rows;mysql_num_rows

                              ?>
                                  <tr>
                                      <th>Total User Accounts: </th>
                                      <td><?php echo $total_cus; ?></td>
                                  </tr>

                                  <tr>
                                      <th>Active Users:</th>
                                      <td><?php echo $total_cus1;?></td>
                                  </tr>

                                  <tr>
                                      <th>Inactive Users:</th>
                                      <td><?php echo $total_cus2;?></td>
                                  </tr> 
                                  <?php  
                                  $agg = "where company='".$_SESSION['company'];
                                  $qrytrans = "select * from user ".$agg."' and user_status='Disabled' and (level='user' or level='distributor' or level='admin_right')";
                                  $result1=  mysql_query($qrytrans);   
                                 $total_cus=  mysql_num_rows($result1);  ?>
                                  <tr>
                                      <th>Disabled Users:</th>
                                      <td><?php echo $total_cus;?></td>
                                  </tr>  
                                  <?php  
                                  $agg = "where company='".$_SESSION['company'];
                                  $qrytrans = "select * from user ".$agg."' and user_status='Expired' and (level='user' or level='distributor' or level='admin_right')";
                                  $result1=  mysql_query($qrytrans);   
                                 $total_cus=  mysql_num_rows($result1);  ?>
                                  <tr>
                                      <th>Expired Users:</th>
                                      <td><?php echo $total_cus;?></td>
                                  </tr> 
                              </table>
                                      </div>
                                      </div>
                            </div>
                        </div>
                </div>
                      <!-----------License Key Code------------------------>
                    <?php 
                    
                       function details_lic($lic_status)
                            {
                           if($lic_status == 1)
                           {
//                               echo "dewe";
                               $ak = "SELECT * FROM user_license_info WHERE company='".$_SESSION['company']."'";
                              $check = mysql_query($ak)or die(mysql_error());
                           }
//                           elseif($lic_status == 2){
//                               $ak = "SELECT * FROM user_license_info WHERE company='".$_SESSION['company']."' and expired_date>=now()";
//                              $check = mysql_query($ak)or die(mysql_error()); 
//                           }
                           elseif($lic_status == 3){
                               $ak = "SELECT * FROM user_license_info WHERE company='".$_SESSION['company']."' and status='Unused' and expired_date<=now()";
                              $check = mysql_query($ak)or die(mysql_error()); 
                           }
                           else {
                                $check = mysql_query("SELECT * FROM user_license_info WHERE status='".$lic_status."' and company='".$_SESSION['company']."' and expired_date>=now() ")or die(mysql_error());
  
                           } 
                              return mysql_num_rows($check);  
                        }
                    ?>
                    <!----------------------------------->
                    <div class="col-md-12">
                            <div class="portlet box yellow">
                              <div class="portlet-title">
                                <div class="caption">
                                  <i class="fa fa-key"></i>
                                  Licenses Transaction Summary:
                                </div>
                              </div>
                              <div class="portlet-body form">
                                  <div class="form-body">                      
                                      <div class="row">
<table class="table table-responsive">
                                  <tr>
                                      <th>Total Licenses Credited : </th>
                                      <?php $ad=1; ?>
                                      <td><?php echo details_lic($ad); ?></td>
                                  </tr> 
                                  <tr>
                                      <th>Total Licenses Available : </th>
                                      <td><?php echo details_lic('Unused'); ?></td>
                                  </tr> 
                                  <tr>
                                      <th>Total Licenses Used : </th>
                                      <td><?php echo details_lic('Used');  ?></td>
                                  </tr> 
                                  <tr>
                                      <th>Total Licenses Expired : </th>
                                      <td><?php echo details_lic('3');  ?></td>
                                  </tr> 
                              </table>
                                      </div>
                                      </div>
                            </div>
                        </div>
                </div>
                     
                </div>
            </div>
        </div>
      </div>
      </div>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>