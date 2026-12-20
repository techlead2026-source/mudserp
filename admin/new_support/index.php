<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

  // === Admin Rights -========
  $account_right="";$lead_right="";$support_right="";
  $inventory_right=""; $hr_right="";$task_m_right="";$production_right="";
  $queryck="select * from user_admin_right where userid= '".$_SESSION['user_id']."'";
  $rsck = mysqli_query($db,$queryck) or die (mysqli_error($db));
  while ($rowRsk = mysqli_fetch_array($rsck)){
    $account_right=$rowRsk['account'];
    $lead_right=$rowRsk['lead'];
    $support_right=$rowRsk['support'];
    $inventory_right=$rowRsk['inventory'];
    $hr_right=$rowRsk['hr'];
    $task_m_right=$rowRsk['task_m'];
    $production_right=$rowRsk['production'];
  }
  // if(logged_userdata('level') == 'admin_right'){
    // if($support_right != 'yes'){
      // logged_userdata('level') = "user";
      // echo "<script type='text/javascript'>
        // window.location.assign('../../".logged_userdata('level')."/support/index.php');
      // </script>";
    // }
  // }
  // === Admin Rights #END -========
       
        $qrytransv="select * from user where userid='".$_SESSION['user_id']."'";
        $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
        $rowre = mysqli_fetch_assoc($rstransv);
        $_SESSION['rollno']= $rowre['sno'];  
        ///-------setting for chat 
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 


    $menu_active="index";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
       /*********
      * calculation of Total Tickets
      */
		if(logged_userdata('level') == 'user'){
			$qry_tkt_ttl="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."'";

			if($user_esc_lvl == '2'){
				$qry_tkt_ttl= $qry_tkt_ttl. " and assign_to = '".$_SESSION['user_id']."'";
			}

			if($user_esc_lvl == '3'){ 
				$qry_tkt_ttl= $qry_tkt_ttl. " and assign_to = '".$_SESSION['user_id']."'";
			}

			$rs_tkt_ttl=$conn->query($qry_tkt_ttl);
			$tkt_ttl = $rs_tkt_ttl->fetch_assoc();
			
			$tkt_ttl_close="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and status != 'Closed'";
			
			if($user_esc_lvl == '2'){
				$tkt_ttl_close= $tkt_ttl_close. " and assign_to = '".$_SESSION['user_id']."'";
			}

			if($user_esc_lvl == '3'){
				$tkt_ttl_close= $tkt_ttl_close. " and assign_to = '".$_SESSION['user_id']."'";
			}
			
			
			$tkt_ttl_close=$conn->query($tkt_ttl_close);
			$tkt_ttl_close = $tkt_ttl_close->fetch_assoc();
			
		}else{
			$qry_tkt_ttl="select count(*) as total from support_tktdetails where company_id='".$_SESSION['company_id']."'";
			$rs_tkt_ttl=$conn->query($qry_tkt_ttl);
			$tkt_ttl = $rs_tkt_ttl->fetch_assoc();

			$tkt_ttl_close="select count(*) as total from support_tktdetails where company_id='".$_SESSION['company_id']."' and status != 'Closed'";
			$tkt_ttl_close=$conn->query($tkt_ttl_close);
			$tkt_ttl_close = $tkt_ttl_close->fetch_assoc();
			
		}
      /*********
      * calculation of Critical Tickets
      */
		if(logged_userdata('level') == 'user'){
			$qry_tkt_crit="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='Critical'";
			if($user_esc_lvl == '2'){
				$qry_tkt_crit= $qry_tkt_crit. " and assign_to = '".$_SESSION['user_id']."'";
			}

			if($user_esc_lvl == '3'){
				$qry_tkt_crit= $qry_tkt_crit. " and assign_to = '".$_SESSION['user_id']."'";
			}
			$rs_tkt_crit=$conn->query($qry_tkt_crit);
			$tkt_critical = $rs_tkt_crit->fetch_assoc();
		}else{
			$qry_tkt_high="select count(*) as total from support_tktdetails where company_id='".$_SESSION['company_id']."' and level='Critical'";
			$rs_tkt_crit=$conn->query($qry_tkt_high);
			$tkt_critical = $rs_tkt_crit->fetch_assoc(); 
		}
     
	
	if(logged_userdata('level') == 'user'){
		$qry_tkt_crit="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='Critical' and status != 'Closed'";
		if($user_esc_lvl == '2'){
			$qry_tkt_crit= $qry_tkt_crit. " and assign_to = '".$_SESSION['user_id']."'";
		}

		if($user_esc_lvl == '3'){
			$qry_tkt_crit= $qry_tkt_crit. " and assign_to = '".$_SESSION['user_id']."'";
		}
		$rs_tkt_crit=$conn->query($qry_tkt_crit);
		$qry_tkt_high_close = $rs_tkt_crit->fetch_assoc();
		
	}else{
		$qry_tkt_high_close="select count(*) as total from support_tktdetails where company_id='".$_SESSION['company_id']."' and level='Critical'";
		$qry_tkt_high_close=$conn->query($qry_tkt_high_close);
		$qry_tkt_high_close = $qry_tkt_high_close->fetch_assoc();	
	}
         
		 
	/*********
      * calculation of High Priority Tickets
      */
	if(logged_userdata('level') == 'user'){
		$qry_tkt_high="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='High'";
		if($user_esc_lvl == '2'){
			$qry_tkt_high= $qry_tkt_high. " and assign_to = '".$_SESSION['user_id']."'";
		}

		if($user_esc_lvl == '3'){
			$qry_tkt_high= $qry_tkt_high. " and assign_to = '".$_SESSION['user_id']."'";
		}
		$rs_tkt_high=$conn->query($qry_tkt_high); 
		$tkt_high = $rs_tkt_high->fetch_assoc();
	}else{ 
		$qry_tkt_high="select count(*) as total from support_tktdetails where company_id='".$_SESSION['company_id']."' and level='High'";
		$rs_tkt_high=$conn->query($qry_tkt_high);
		$tkt_high = $rs_tkt_high->fetch_assoc();
	}
	
	if(logged_userdata('level') == 'user'){
		$qry_tkt_high="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and level='High'";
		if($user_esc_lvl == '2'){
			$qry_tkt_high= $qry_tkt_high. " and assign_to = '".$_SESSION['user_id']."'";
		}

		if($user_esc_lvl == '3'){
			$qry_tkt_high= $qry_tkt_high. " and assign_to = '".$_SESSION['user_id']."'";
		}
		$rs_tkt_high=$conn->query($qry_tkt_high); 
		$qry_tkt_high_cloe = $rs_tkt_high->fetch_assoc();
	}else{ 
	 $qry_tkt_high_cloe="select count(*) as total from support_tktdetails where company_id='".$_SESSION['company_id']."' and level='High'";
		 $qry_tkt_high_cloe=$conn->query($qry_tkt_high_cloe);
		 $qry_tkt_high_cloe = $qry_tkt_high_cloe->fetch_assoc();
	}

         	 
 /*********
      * calculation of Medium Priority Tickets
      */
		if(logged_userdata('level') == 'user'){
			$qry_tkt_st_open="select count(*) as total from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' and status='Open'";

			if($user_esc_lvl == '2'){
				$qry_tkt_st_open= $qry_tkt_st_open. " and assign_to = '".$_SESSION['user_id']."'";
			}

			if($user_esc_lvl == '3'){
				$qry_tkt_st_open= $qry_tkt_st_open. " and assign_to = '".$_SESSION['user_id']."'";
			}

			 $rs_tkt_st_open=$conn->query($qry_tkt_st_open);
			 $tkt_st_open= $rs_tkt_st_open->fetch_assoc();
		  
		}else{
			$qry_tkt_st_open="select count(*) as total from support_tktdetails where company_id='".$_SESSION['company_id']."' and status='New Open'";
			$rs_tkt_st_open=$conn->query($qry_tkt_st_open); 
			$tkt_st_open= $rs_tkt_st_open->fetch_assoc(); 
		}

     $qry_tkt_st_open_close="select count(*) as total from support_tktdetails where company_id='".$_SESSION['company_id']."' and status='Open' and status = 'Closed'";
     $qry_tkt_st_open_close=$conn->query($qry_tkt_st_open_close);
     $qry_tkt_st_open_close= $qry_tkt_st_open_close->fetch_assoc();
	   
	?>
	         

     


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
	  
	  <style>
	  @media screen and (max-width:700px){
		  
		  .container-fluid{
			  padding-right: 0px; 
				padding-left: 0px;
		  }
	  }
	  </style>
      
        
        <section class="content-header col-md-12 sm_dev">
        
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
                     <?php echo $tkt_ttl['total']; ?> 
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
                  <div class="number" style="display:flex; align-items: center;">
                     <?php echo $tkt_st_open['total']."/".$tkt_ttl['total']; ?>  <span style="font-size:20px; margin-left:5px">(<?php echo ($tkt_ttl['total'] == 0)? 0 : round(($tkt_st_open['total']/$tkt_ttl['total'])*100).'%'; ?>)  </span> <!-- converted leads count -->
                  </div>
                 <div class="desc">
                     New Open TICKETS
                  </div>
                </div>
                <a class="more" href="list_ticket.php?p=1&status=New Open&search=Filter">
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
                  <div class="number" style="display:flex; align-items: center;">
                    <?php echo $qry_tkt_high_close['total']."/".$tkt_ttl['total']; ?> <span style="font-size:20px;margin-left:5px">(<?php echo ($tkt_ttl['total'] == 0)? 0 : round(($qry_tkt_high_close['total']/$tkt_ttl['total'])*100).'%'; ?>)  </span> <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                     CRITICAL PRIORITY
                  </div>
                </div>
                <a class="more" href="list_ticket.php?p=1&level=Critical&search=Filter">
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
                  <div class="number" style="display:flex; align-items: center;">
                     <?php echo $qry_tkt_high_cloe['total']."/".$tkt_ttl['total']; ?>  <span style="font-size:20px;margin-left:5px">(<?php echo ($tkt_ttl['total'] == 0)? 0 : round(($qry_tkt_high_cloe['total']/$tkt_ttl['total'])*100).'%'; ?>) </span> <!--- New leads count -->
                  </div>
                  <div class="desc">
                     HIGH PRIORITY
                  </div>
                </div>
                <a class="more" href="list_ticket.php?p=1&level=High&search=Filter">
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
                  <h3 class="box-title">Recently News</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                    <?php
					$qry_news="select * from support_news where company_id='".$_SESSION['company_id']."' order by date desc limit 4";
					$rs_news=$conn->query($qry_news);
					while($row_news=$rs_news->fetch_assoc())
					{
					echo "<p class='list-group-item'><a data-toggle='modal' href='news_view.php?id=".$row_news['news_id']."' data-target='#ModalViewNews' data-backdrop='static' data-keyboard='false' style='text-decoration:none;'><b>".$row_news['heading']."</b><br /><small>Last Updated: ".formatDateByCompany($row_news['date'])."</small></a><a href='news_dlt.php?id=".$row_news['news_id']."' style='float:right;'><span class='fa fa-remove'></span></a> <a data-toggle='modal' href='news_edit.php?id=".$row_news['news_id']."' data-target='#ModalEditNews' data-backdrop='static' data-keyboard='false' style='float:right; margin-right:10px;'><span class='fa fa-edit'></span></a></p>";
					}
					?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a data-toggle='modal' href='news_add.php' data-target='#ModalAddNews' data-backdrop='static' data-keyboard='false' class="btn btn-default pull-right">
                            <i class="fa fa-plus"></i>Add New
                           
                        </a>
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
				if(logged_userdata('level') == 'user'){
					$qry_tkt="select * from support_tktdetails where department like '".$user_department."' and esc_lvl like '%".$user_esc_lvl."%' and company_id='".$_SESSION['company_id']."' order by tkt_id desc limit 4";
				}else{
					$qry_tkt="select * from support_tktdetails where company_id='".$_SESSION['company_id']."' order by tkt_id desc limit 4";
				}
                $rs_tkt=$conn->query($qry_tkt);
                while($row_tkt=$rs_tkt->fetch_assoc())
                {
                echo "<a href='list_ticket.php?p=1' class='list-group-item'><strong>#".$row_tkt['tkt_id']." -  ".$row_tkt['subject']." </strong> <label class='label status-closed' style='background-color: grey;'>".$row_tkt['status']."</label><br /><small>Last Updated: ".formatDateByCompany($row_tkt['date'])."</small></a>";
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
<div style="margin-top: 85px;" class="modal fade" id="ModalAddNews" tabindex="-1" role="dialog" aria-labelledby="ModalAddNews" aria-hidden="true">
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