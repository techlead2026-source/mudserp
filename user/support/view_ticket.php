<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
       
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
 

                        

	?>
  <?php

  $id = $_GET['id'];

  $sql_ticket = "select * from support_tktdetails where tkt_id = '$id' ";

  $data = mysqli_query($conn, $sql_ticket);
  $row = mysqli_fetch_array($data);
  

  $tkt_id = $row['tkt_id'];
  $subject = $row['subject'];
  $department = $row['department'];
  $date = date('d-m-Y h:i:sa',strtotime($row['date']));
  $level = $row['level'];
  $esc_lvl = $row['esc_lvl'];
  $status = $row['status'];
  $service = $row['service'];
  $category = $row['category'];
  $status = $row['status'];
  $description =$row['description'];
  //$description =$row['description'];

  $qry_name = "select name, userid from customer where email='".$row['cust_id']."'";
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];

  ?>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: auto;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Service Desk</a></li>
			<li><a href="list_ticket.php">Manage Ticket</a></li>
            <li class="active">Ticket Detail</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Ticket Detail</h1>
        </section>
  <form method="post" action="view_ticket.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-8">
                <div class="box-info text-center user-profile-2">
                  <h4> Ticket ID: <?php echo $tkt_id; ?> </h4>
                  <h5>Subject: <?php echo $subject; ?></h5>
                  <h5>by <strong>Company Name:</strong> <?php echo $customer_name; ?></h5>
                  <h6><strong>Contach Person:</strong> <?php echo $contact_person; ?></strong></h6>
                  <ul class="list-group">

                    <li class="list-group-item">
                    <span class="badge badge-success"><?php echo $date; ?></span>
                    Generated On
                    </li>

                    <li class="list-group-item">
                      <span class="label label-sm label-warning pull-right"><?php echo $subject; ?></span>
                    Subject
                    </li>
                    
                    <li class="list-group-item">
                    <span class="label label-sm label-warning pull-right"><?php echo $level; ?></span>
                    Ticket Priority
                    </li>

                    <li class="list-group-item">
                    <span class="label label-sm label-warning pull-right"><?php echo $status; ?></span>
                    Ticket Status
                    </li>

                    <li class="list-group-item">
                    <span class="label label-sm label-warning pull-right"><?php echo $department; ?></span>
                    Department
                    </li>

                    <li class="list-group-item">
                    <span class="label label-sm label-warning pull-right"><?php echo "Level-" . $esc_lvl; ?></span>
                    Escalation
                    </li>

                    <!--<li class="list-group-item">
                      <span class="label label-sm label-warning pull-right"><?php echo $status; ?></span>
                    Ticket Status
                    </li>-->

                    <li class="list-group-item">
                      <span class="label label-sm label-warning pull-right"><?php echo $service; ?></span>
                    Service
                    </li>

                    <li class="list-group-item">
                      <span class="label label-sm label-warning pull-right"><?php echo $category; ?></span>
                    Category
                    </li>

                    <li class="list-group-item">
                      <span class="label label-sm label-warning pull-right"><?php echo $description; ?></span>
                    Description
                    </li>
                  </ul>
                </div>
				</div>
              </div>
              </div>             
			 </section>
			 </form>
 
              
                      </div>
     

        
  
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>


<?php
}

	 ?>