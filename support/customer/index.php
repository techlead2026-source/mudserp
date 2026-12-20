<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
      
      /*********
      * calculation of Total Tickets
      */
     $qry_tkt_ttl="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."'";
     $rs_tkt_ttl=$conn->query($qry_tkt_ttl);
     $tkt_ttl = $rs_tkt_ttl->fetch_assoc();
     
     
    /*********
      * calculation of critical Priority Tickets
      */
     $qry_tkt_crit="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='Critical'";
     $rs_tkt_crit=$conn->query($qry_tkt_crit);
     $tkt_critical = $rs_tkt_crit->fetch_assoc();

     /*********
      * calculation of High Priority Tickets
      */
     $qry_tkt_high="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='High'";
     $rs_tkt_high=$conn->query($qry_tkt_high);
     $tkt_high = $rs_tkt_high->fetch_assoc();
         
     
     /*********
      * calculation of Medium Priority Tickets
      */
     $qry_tkt_medium="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='Medium'";
     $rs_tkt_medium=$conn->query($qry_tkt_medium);
     $tkt_medium = $rs_tkt_medium->fetch_assoc();
     
     
     /*********
      * calculation of Low Priority Tickets
      */
     $qry_tkt_low="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='Low'";
     $rs_tkt_low=$conn->query($qry_tkt_low);
     $tkt_Low = $rs_tkt_low->fetch_assoc();

     /*********
      * calculation of Very Low Priority Tickets
      */
     $qry_tkt_vlow="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='Very Low'";
     $rs_tkt_vlow=$conn->query($qry_tkt_vlow);
     $tkt_veryLow = $rs_tkt_vlow->fetch_assoc();
    
	?>
	         

     


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			
          </ol>
        </section>
        <section class="content-header">
          <h1>Dashboard</h1>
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
                     <?php echo $tkt_ttl['total']; ?> <!--- Total number of leads count -->
                  </div>
                  <div class="desc">
                   TOTAL TICKETS
                  </div>
                </div>
                <a class="more" href="javascript:;">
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
                    <?php echo $tkt_critical['total']; ?> <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                     CRITICAL PRIORITY
                  </div>
                </div>
                <a class="more" href="javascript:;">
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
                     <?php echo $tkt_high['total']; ?> <!--- New leads count -->
                  </div>
                  <div class="desc">
                     HIGH PRIORITY
                  </div>
                </div>
                <a class="more" href="javascript:;">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $tkt_medium['total']; ?> <!-- converted leads count -->
                  </div>
                  <div class="desc">
                     MEDIUM PRIORITY
                  </div>
                </div>
                <a class="more" href="javascript:;">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recent News / Notifications</h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="height: 230px; overflow-y: scroll;">
                  <ul class="todo-list ui-sortable">
                    <?php
                $qry_news="select * from support_news where company_id='".$_SESSION['company_id']."' order by news_id desc limit 10";
                $rs_news=$conn->query($qry_news);
                while($row_news=$rs_news->fetch_assoc())
                {
                echo "<p class='list-group-item'><a data-toggle='modal' href='news_view.php?id=".$row_news['news_id']."' data-target='#ModalViewNews' data-backdrop='static' data-keyboard='false' style='text-decoration:none;'><b>".$row_news['heading']."</b><br /><small>Last Updated: ".$row_news['date']."</small></a></p>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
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
                $qry_tkt="select * from support_tktdetails where cust_id='".$row_name['email']."' order by tkt_id desc limit 4";
                $rs_tkt=$conn->query($qry_tkt);
                while($row_tkt=$rs_tkt->fetch_assoc())
                {
                echo "<a href='list_ticket.php?p=1' class='list-group-item'><strong>#".$row_tkt['tkt_id']." -  ".$row_tkt['subject']." </strong> <label class='label status-closed' style='background-color: grey;'>".$row_tkt['status']."</label><br /><small>Last Updated: ".$row_tkt['date']."</small></a>";
                }
                ?>
				
                </div>
				<div class="box-footer clearfix no-border">
                  <a href="add_ticket.php?p=1" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Open New TICKET</a>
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



 
 
 


<?php
}

	 ?>