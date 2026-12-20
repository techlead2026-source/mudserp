<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
       
    $qrytransv="select * from user where userid='".$_SESSION['user_id']."'";
    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowre = mysql_fetch_assoc($rstransv);
    $_SESSION['rollno']= $rowre['sno'];  ///-------setting for chat 
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 


		$menu_active="index";    

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
      
          /*********
      * calculation of Total Tickets
      */
    $qry_tkt_ttl="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."'";

    if($user_esc_lvl == '2'){
        $qry_tkt_ttl= $qry_tkt_ttl. " and assign_to = '".$_SESSION['user_id']."'";
    }

    if($user_esc_lvl == '3'){
        $qry_tkt_ttl= $qry_tkt_ttl. " and assign_to = '".$_SESSION['user_id']."'";
    }


    $rs_tkt_ttl=$conn->query($qry_tkt_ttl);
    $tkt_ttl = $rs_tkt_ttl->fetch_assoc();
     

    /*********
    * calculation of Critical Priority Tickets
    */
    $qry_tkt_crit="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='Critical'";
    if($user_esc_lvl == '2'){
        $qry_tkt_crit= $qry_tkt_crit. " and assign_to = '".$_SESSION['user_id']."'";
    }

    if($user_esc_lvl == '3'){
        $qry_tkt_crit= $qry_tkt_crit. " and assign_to = '".$_SESSION['user_id']."'";
    }
    $rs_tkt_crit=$conn->query($qry_tkt_crit);
    $tkt_critical = $rs_tkt_crit->fetch_assoc();
         
     
    /*********
    * calculation of High Priority Tickets
    */
    $qry_tkt_high="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='High'";
    if($user_esc_lvl == '2'){
        $qry_tkt_high= $qry_tkt_high. " and assign_to = '".$_SESSION['user_id']."'";
    }

    if($user_esc_lvl == '3'){
        $qry_tkt_high= $qry_tkt_high. " and assign_to = '".$_SESSION['user_id']."'";
    }
    $rs_tkt_high=$conn->query($qry_tkt_high);
    $tkt_high = $rs_tkt_high->fetch_assoc();
         
     
     /*********
      * calculation of Medium Priority Tickets
      */
    $qry_tkt_medium="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='Medium'";
    $rs_tkt_medium=$conn->query($qry_tkt_medium);
    $tkt_medium = $rs_tkt_medium->fetch_assoc();
    
    $qry_tkt_st_open="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and status='Open'";

    if($user_esc_lvl == '2'){
        $qry_tkt_st_open= $qry_tkt_st_open. " and assign_to = '".$_SESSION['user_id']."'";
    }

    if($user_esc_lvl == '3'){
        $qry_tkt_st_open= $qry_tkt_st_open. " and assign_to = '".$_SESSION['user_id']."'";
    }

     $rs_tkt_st_open=$conn->query($qry_tkt_st_open);
     $tkt_st_open= $rs_tkt_st_open->fetch_assoc();
     /*********
      * calculation of Low Priority Tickets
      */
     $qry_tkt_low="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='Low'";
     $rs_tkt_low=$conn->query($qry_tkt_low);
     $tkt_low = $rs_tkt_low->fetch_assoc();


     /*********
      * calculation of Very Low Priority Tickets
      */
     $qry_tkt_vlow="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='Very Low'";
     $rs_tkt_vlow=$conn->query($qry_tkt_vlow);
     $tkt_veryLow = $rs_tkt_vlow->fetch_assoc();
    
  ?>
     

     


<!----------------------- Start : Your page Content ----------------------->

    <!--  <div style="min-height: 903px;" class="content-wrapper">
 -->     <section class="content-bar" style="height: 50px !important;">
          <!-- <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Service Desk</a></li>
            <li><a href="list_contract.php">Manage Contract</a></li>
            <li><a href="amc-dues.php">Add New AMC</a></li>
            <li class="active">Manage AMC Dues</li>
          </ol> -->
        </section> 
        <section class="content-header">
          <!-- <h1>Dashboard</h1> -->
        </section>
                <div class="container-fluid">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-cube"></i>
                </div>
                <div class="details">
                  <div class="number">
                    <?php
                  //    $aaa="where company_id='".$_SESSION['company_id']."'" ;
                  //   $qry_total="select * from support_tktdetails $aaa";
                  //   $data = mysqli_query($conn, $qry_total);
                  //   $total_records = mysqli_num_rows($data);
                  // echo $total_records;
                    ?>
                     <?php echo $tkt_ttl['total']; ?>  <!--- Total number of leads count -->
                  </div>
                  <div class="desc">
                   TOTAL TICKETS
                  </div>
                </div>
                <a class="more" href="list_ticket.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                  <div class="number">
                    <?php
                  //    $aaa="where company_id='".$_SESSION['company_id']."'" . "and status='open'" ;
                  //   $qry_total="select * from support_tktdetails $aaa";
                  //   $data = mysqli_query($conn, $qry_total);
                  //   $total_records = mysqli_num_rows($data);
                  // echo $total_records;
                    ?>
                     <?php echo $tkt_st_open['total']; ?> <!-- converted leads count -->
                  </div>
                  <div class="desc">
                     OPEN TICKETS
                  </div>
                </div>
                <a class="more" href="list_ticket.php?p=1&status=Open&search=Search">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-comment"></i>
                </div>
                <div class="details">
                  <div class="number">

                    <?php
                  //    $aaa="where company_id='".$_SESSION['company_id']."'" . "and level='critical'" ;
                  //   $qry_total="select * from support_tktdetails $aaa";
                  //   $data = mysqli_query($conn, $qry_total);
                  //   $total_records = mysqli_num_rows($data);
                  // echo $total_records;
                    ?>
                     <?php echo $tkt_critical['total']; ?>  <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                     CRITICAL PRIORITY
                  </div>
                </div>
                <a class="more" href="list_ticket.php?p=1&level=Critical&search=Search">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-thumbs-up"></i>
                </div>
                <div class="details">
                  <div class="number">

                    <?php
                  //    $aaa="where company_id='".$_SESSION['company_id']."'" . "and level='high'" ;
                  //   $qry_total="select * from support_tktdetails $aaa";
                  //   $data = mysqli_query($conn, $qry_total);
                  //   $total_records = mysqli_num_rows($data);
                  // echo $total_records;
                    ?>
                      <?php echo $tkt_high['total']; ?> <!--- New leads count -->
                  </div>
                  <div class="desc">
                     HIGH PRIORITY
                  </div>
                </div>
                <a class="more" href="list_ticket.php?p=1&level=High&search=Search">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
<!--            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $tkt_medium['total']; ?>  converted leads count 
                  </div>
                  <div class="desc">
                     MEDIUM PRIORITY
                  </div>
                </div>
                <a class="more" href="list_ticket.php?p=1&level=Medium&search=Search">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>-->
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recent News</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                    <?php
                $qry_news="select * from support_news where company_id='".$_SESSION['company_id']."' order by date desc limit 4";
                $rs_news=$conn->query($qry_news);
                while($row_news=$rs_news->fetch_assoc())
                {
                echo "<p class='list-group-item'><a data-toggle='modal' href='news_view.php?id=".$row_news['news_id']."' data-target='#ModalViewNews' data-backdrop='static' data-keyboard='false' style='text-decoration:none;'><b>".$row_news['heading']."</b><br /><small>Last Updated: ".$row_news['date']."</small></a></p>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a data-toggle='modal' href='news_add.php' data-target='#ModalAddNews' data-backdrop='static' data-keyboard='false' class="btn btn-default pull-right">
                  <i class="fa fa-plus"></i>Add New       
                    </a>
                </div>


                

                <div class="box-footer clearfix no-border">
                  
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
              <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recent Helpdesk Tickets</h3>
                </div>
                <div class="list-group" style="height: 180px; overflow-y: scroll;">
                
                <?php
                $qry_tkt="select * from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' order by tkt_id desc limit 4";
                $rs_tkt=$conn->query($qry_tkt);
                while($row_tkt=$rs_tkt->fetch_assoc())
                {
                echo "<a href='list_ticket.php?p=1' class='list-group-item'><strong>#".$row_tkt['tkt_id']." -  ".$row_tkt['subject']." </strong> <label class='label status-closed' style='background-color: grey;'>".$row_tkt['status']."</label><br /><small>Last Updated: ".$row_tkt['date']."</small></a>";
                }
                ?>
				
                </div>
				      <div class="box-footer clearfix no-border">
                 <a href="#" onclick="openTicket()" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Open New TICKET</a>
                </div>
                <div class="panel-footer1"></div>
                </div>  
            </div>
          </div>
        </div>
      </div>
	  <?php include_once("footer.php"); ?>
	        <!-- Modal for Adding news -->

 <!-- /.modal -->
<!-- End : Your page Content -->
<div class="modal fade" id="ModalAddNews" tabindex="-1" role="dialog" aria-labelledby="ModalAddNews" aria-hidden="true">
   <div class="modal-dialog modal-md">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
</div>
 <!-- /.modal -->
 
<!-- Modal for View news -->
<div class="modal fade" id="ModalViewNews" tabindex="-1" role="dialog" aria-labelledby="ModalViewNews" aria-hidden="true">
   <div class="modal-dialog modal-md">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal for Edit news -->
<div class="modal fade" id="ModalEditNews" tabindex="-1" role="dialog" aria-labelledby="ModalEditNews" aria-hidden="true">
   <div class="modal-dialog modal-md">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
</div>

 
 
 


<?php
}

	 ?>