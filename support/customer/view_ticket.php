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
  $date = $row['date'];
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
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="list_ticket.php">View Ticket</a></li>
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
              </form>
                <!--<div class="box-info">
                  <h2><strong>Update Ticket</strong> Status</h2>
                    <form method="POST" action="http://ss.wmlab.in/updateTicketStatus" accept-charset="UTF-8" role="form" class="ticket-status-form form-horizontal"><input name="_token" value="CcKum2MOjAp1hYB2GHPA2Od5EUWp5gWccqFbf4cx" type="hidden">
                      <div class="form-group">
                        <label for="ticket_status" class="control-label col-sm-3">Status</label>
                        <div class="col-sm-9">
                      <select title="Status" tabindex="-1" class="form-control input-xlarge select2me select2-offscreen" placeholder="Select Status" onchange="this.form.submit()" id="ticket_status" name="ticket_status">
                        <option value="">Select One</option>
                        <option value="open" selected="selected">Open</option>
                        <option value="closed">Close</option>
                      </select>
                        <div class="help-box">Note: Client can itself close the ticket.</div>
                        </div>
                      </div>
                      <input name="ticket_id" value="1" type="hidden">
                    </form>
                </div>-->
              </div>
              
           <!--   <div class="col-md-8">
                <div class="box-info full">
                  <ul class="nav nav-tabs nav-justified">
                    <li class="active"><a href="#detail" data-toggle="tab"><i class="fa fa-arrows"></i> Detail</a></li>
                    <li class=""><a href="#assign" data-toggle="tab"><i class="fa fa-plus"></i> Assign</a></li>
                    <li><a href="#note" data-toggle="tab"><i class="fa fa-pencil"></i> Note</a></li>
                    <li><a href="#attachment" data-toggle="tab"><i class="fa fa-paperclip"></i> Attachment</a></li>
                  </ul>
                  <div class="tab-content">

                    <!--tab no 1-->
                   <!-- <div id="detail" class="tab-pane animated fadeInRight active">
                      <div class="user-profile-content">
                        <h5><strong>Ticket</strong> Description</h5>
                        <p></p>
                        <p>Hello, I just bought your application. Couldn't found any installation guide. Please help me in installation.</p>
                        <p></p>
                        <div class="summernote"></div>
                        <hr>
                        <h2>
                          <strong>Comment</strong>
                          List
                        </h2>
                        <div class="slimScrollDiv" style="position: relative; overflow: hidden; width: auto; height: 325px;">
                          <div style="overflow: hidden; width: auto; height: 325px;" class="scroll-widget">
                            <ul class="media-list">
                              <li class="media">
                                <a class="pull-left" href="#fakelink">
                                  <img class="media-object" src="http://ss.wmlab.in/assets/user/client.jpg" alt="Avatar">
                                </a>
                                <div class="media-body">
                                  <a href="http://ss.wmlab.in/comment/3/delete/CcKum2MOjAp1hYB2GHPA2Od5EUWp5gWccqFbf4cx" class="DTTT_button_small alert_delete pull-right"> <i class="fa fa-trash-o"></i> Delete</a>
                                  <h4 class="media-heading"><a href="#fakelink">Client (client)</a> <small>01 Aug 2015,06:05 AM</small></h4>
                                  <p></p><p>Hey, thanks for your quick reply.</p><p></p>
                                </div>
                              </li>
                              <li class="media">
                                <a class="pull-left" href="#fakelink">
                                  <img class="media-object" src="http://ss.wmlab.in/assets/user/robert.jpg" alt="Avatar">
                                </a>
                                <div class="media-body">
                                  <a href="http://ss.wmlab.in/comment/1/delete/CcKum2MOjAp1hYB2GHPA2Od5EUWp5gWccqFbf4cx" class="DTTT_button_small alert_delete pull-right"> <i class="fa fa-trash-o"></i> Delete</a>
                                  <h4 class="media-heading"><a href="#fakelink">Robert William (staff)</a> <small>01 Aug 2015,06:03 AM</small></h4>
                                  <p></p><p>Hello, I am looking into the matter please be patient.</p><p></p>
                                </div>
                              </li>
                            </ul>
                          </div>
                          <div style="background: rgb(134, 134, 134) none repeat scroll 0% 0%; width: 3px; position: absolute; top: 0px; opacity: 0.4; display: none; border-radius: 7px; z-index: 99; left: 1px; height: 325px;" class="slimScrollBar"> 
                          </div>
                          <div style="width: 3px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51) none repeat scroll 0% 0%; opacity: 0.3; z-index: 90; left: 1px;" class="slimScrollRail">
                          </div>
                        </div>
                      </div>
                    </div>

                    <!--tab no 2-->
                    <!--<div class="tab-pane animated fadeInRight" id="assign">
                      <div class="user-profile-content">
                        <form>
                          <div class="form-group">
                            <label>Staff</label>
                            <select class="form-control">
                              <option>Staff</option>
                              <option>Staff</option>
                              <option>Staff</option>
                              <option>Staff</option>
                            </select>
                          </div>
                          <div class="form-group">
                            <input class="btn btn-primary no-border-radius" value="Assign" type="submit">
                          </div>
                        </form>
                        <h2>Staff Assigned</h2>
                        <ul class="media-list">
                          <li class="media">
                            <a class="pull-left" href="#">
                              <img class="media-object" src="http://ss.wmlab.in/assets/user/robert.jpg" alt="Avatar">
                            </a>
                            <div class="media-body">
                              <h4 class="media-heading"><a href="#">Robert William (staff)</a> </h4>
                              <p>Support Department</p>
                            </div>
                          </li>
                        </ul>
                      </div>
                    </div>

                    <!--tab no 3-->
                    <!--<div class="tab-pane animated fadeInRight" id="note">
                      <div class="user-profile-content">
                        <div class="summernote"></div>
                        <div class="form-group">
                          <input class="btn btn-primary no-border-radius" value="Save" type="submit">
                        </div>
                      </div>
                    </div>
                    <!--tab no 4-->   
                    <!--<div class="tab-pane animated fadeInRight" id="attachment">
                      <div class="user-profile-content">
                        <form>
                          <div class="form-group">
                            <label for="attachment_title">Title</label>
                            <input class="form-control" placeholder="Enter Title" name="attachment_title" value="" id="attachment_title" type="text">
                          </div>
                          <div class="form-group relative">
                            <a class="file-input-wrapper btn btn btn-form">Select File<input style="left: -181.333px; top: 10.9333px;" name="attachment" id="attachment" class="btn btn-default" title="Select File" type="file"></a>
                          </div>
                          <div class="form-group">
                            <div class="summernote"></div>
                          </div>
                            <div class="form-group">
                              <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Save" type="submit">
                            </div>
                          <h2><strong>Attachment</strong> List</h2>
                          <div class="table-responsive">
                            <table class="table table-hover table-striped">
                              <thead>
                                <tr>
                                  <th>Uploaded by</th>
                                  <th>Title</th>
                                  <th>Description</th>
                                  <th>File</th>
                                  <th>Date &amp; Time</th>
                                  <th>Option</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr>
                                  <td>John Doe (admin)</td>
                                  <td>Installation Guide</td>
                                  <td><p>Installation guide attatched</p></td>
                                  <td><a href="http://ss.wmlab.in/assets/attachment_files/55bce9a371aee.jpg">Click Here</a></td>
                                  <td>01 Aug 2015, 06:15 AM</td>
                                  <td>
                                    <a href="http://ss.wmlab.in/attachment/1/delete/CcKum2MOjAp1hYB2GHPA2Od5EUWp5gWccqFbf4cx" class="DTTT_button_small alert_delete pull-right"> <i class="fa fa-trash-o"></i> Delete</a>
                                  </td>
                                </tr>
                              </tbody>
                            </table>-->
                          </div>
                        </div>
                      </div>
                    </div>                 
                  </div>
                </div> 
          
              </div>
        </section>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
<script src="https://www.amcharts.com/lib/3/pie.js"></script>
<script src="https://www.amcharts.com/lib/3/themes/light.js"></script>
<script type="text/javascript" src="libs/jquery.slimscroll.min.js"></script>

<?php
}

	 ?>