<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
  $temp_list = '';
  $comp_list = array('0', $_SESSION['company_id']);
  $comp_li = implode("','", $comp_list);








  //---------------------------------------------------------------// 
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================// 

?>
  <!----------------------- Start : Your page Content ----------------------->

  <!-- Content Wrapper. Contains page content -->



  <div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
      <ol class="breadcrumb">
        <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
        <!--- <li><a href="index.php">Marketing & Sales</a></li>  -->
        <li class="active">Email Messages</li>



      </ol>
    </section>
    <section class="content-header">
      <h1>Email Messages</h1>
	  
      <!-- <form class="form-inline" method='post' action='email_updates.php?p=1' style="float:right; padding-right:30px;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
            </form>-->
    </section>
	
	        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="email_updates.php?p=1" name="seach-box" id="search-box">
           
               <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
                <div class="col-md-1 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="to_mail" class="form-control" placeholder="To Mail">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
         
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
             
             
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Search" class="btn blue">
                </form>
				
       
                </div>
              </div>
			  
			 
          <form action="download_email_updates.php" method="get">
		  <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
						   <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>">
          <button type="submit" class="dow-btn"  value="Export Customer Details" style="margin-left:400px"><i class="fa fa-download"></i></button>
        </form>
     

              
          </section>
        </div>

    <section class="tab-info">
      <div class="container-fluid">
        <div class="row">
          <div id="home" class="tab-pane fade in active">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                  <div class="caption">
                    <i class="fa fa-gift"></i>Compose Messages
                  </div>
                  <!--  <div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px;"><strong>Available SMS Balance : <?php echo $sms_bal; ?></strong></p></div> -->
                </div>


        <!-- Important Note about page -->
        <div class="row">
          <div class="col-md-12">
            <div class="box box-default no-border-radius">
              <div style="cursor: move;" class="box-header ui-sortable-handle">
              </div>
              <div class="box-body">
                <div class="table-scrollable">
                  <table class="table table-bordered ">
                    <tbody>
                      <tr>
                        <th>Sno</th>
						<?php 
							// if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							?>
                        <th> From Mail</th>
                        <th>To Mail</th>
							<?php //} ?>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Message</th>
                      </tr>


                        <?php

                        // print_r($_SESSION);
                        // die;
						
						if(isset($_GET['s_date'])){
    $s_date = date('Y-m-d',strtotime($_GET['s_date']));
} else {
    $s_date='1970-01-01';
}

if(isset($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
    $dateto=date('Y-m-d');
    $e_date = date('Y-m-d');
}

                        // if (isset($_POST['c_search'])) {
  


                          // if($_POST['keyword'] == 'Delivered'){
                            // $status =   1;
                          // }else{
                            
                            // $status = 0;
                          // }
                          
                     // $agg="where (type like '%".$_POST['keyword']."%'  or status like '%".$status."%' or date like '%".$_POST['keyword']."%') and company_id='".$_SESSION['company_id'];
                // } 
				
				
				
				
				if(isset($_GET['search'])){
					
				 if($_GET['keyword'] == 'Delivered'){
                            $status =   1;
                          }else{
                            
                            $status = 0;
                          }
					
					 if($_GET['keyword']){
        $agg="and (type like '%".$_GET['keyword']."%' or from_email like '%".$_GET['keyword']."%' or to_email like '%".$_GET['keyword']."%'  or status like '%".$status."%')"; 
   }

   else{
	  $agg= "and date between '$s_date' and '$e_date'";
   }
					
					
				}



        if($_GET['to_mail']){
          $agg = "and to_email = '".$_GET['to_mail']."' ";
        }
               
      $qrytrans = "select * from mudsborg_email_history.email_update where company_id='".$_SESSION['company_id']."' $agg  ";


//                $qrytrans="select * from vendor where company='".$_SESSION['company']."'";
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

                 $qrytransv = "select * from mudsborg_email_history.email_update where company_id='".$_SESSION['company_id']."'  $agg ORDER BY sno DESC limit $s,15";

                  // print_r($qrytransv);
                  $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));

                  $i = 1;
                  while ($rowre = mysql_fetch_assoc($rstransv)) {

                  ?>
                      <tr id="row1">
                       <td><?php echo $i; ?></td>
					   <?php 
							//if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							?>
                      <td><?php echo $rowre['from_email']; ?></td>
                      <td><?php echo $rowre['to_email']; ?></td>
							<?php //} ?>
                      <td><?php echo $rowre['type']; ?></td>
                      <td><?php echo $rowre['date']; ?></td>
                      <td><?php echo $rowre['status']; ?></td>
                      <td>
						<iframe
							srcdoc="<?php echo htmlspecialchars($rowre['message'], ENT_QUOTES, 'UTF-8'); ?>"
							style="width:100%; height:300px; border:1px solid #ccc;">
						</iframe>
					</td>
                      </tr>
                          <?php
                    $i++;
                  }

                  ?>
                      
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
        <!-- /Important Note about page -->
      </div>

              </div>
            </div>
          </div>

        </div>

    </section>
  </div>
  <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
  <?php include_once("footer.php"); ?>
<?php
}

?>