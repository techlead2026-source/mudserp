<?php 
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		
		//=================================================================================// 
		/*--------------  Start: code for register customer using excel/csv file ----------*/
		/*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
		//=================================================================================// 

		if (isset($_POST['upload']))
		{
			$filename=$_FILES["file"]["tmp_name"];
			$target_file = basename($_FILES["file"]["name"]);
			$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
			if($FileType != "csv") 
			{
				echo"<script>alert('Sorry, only csv files are allowed.')</script>";    
			}
			elseif($_FILES["file"]["size"] > 0)
			{
				$file = fopen($filename, "r");
				$count = 0; 
				while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
				{
					$count++;                                     

					if($count>1)
					{
						$queryck="select * from customer where name= '".mysql_real_escape_string($emapData[0])."' and company_id='".$_SESSION['company_id']."'";
						$rstrans = $conn->query($queryck);
						$num=  $rstrans->num_rows;

						if ($num==0 && $emapData[0]!='' && $emapData[0]!=' ')
						{

							$qry_email="select * from customer where email='".$emapData[3]."'";
							$rs_email=$conn->query($qry_email);
							$num_email=$rs_email->num_rows;
							if($num_email==0)
							{
							$query1="insert into customer (name,userid,contact,email,password,address,company,company_id) 
							values ('".mysql_real_escape_string($emapData[0])."','".mysql_real_escape_string($emapData[1])."',
								'".mysql_real_escape_string($emapData[2])."' ,'".mysql_real_escape_string($emapData[3])."','NA','".mysql_real_escape_string($emapData[4])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
							$rstrans = $conn->query($query1);
							}

						}
					}
				}
				print'<script>alert ("Customers successfully added");window.location="customers.php?p=1";</script>';  
			}
				else { print'<script>alert ("Please first select customer details file for upload");</script>'; }
		}

		//=================================================================================// 
		/*--------------  End: code for register customer using excel/csv file ----------*/
		/*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
		//=================================================================================// 
		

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
			<li><a href="index.php">Service Desk</a></li>
            <li class="active">Customer Management</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Customer Management</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li class="cus-btn"><a data-toggle="modal" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
             
			 <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">ADD New Customer</h4>
                    </div>
                    <div class="modal-body">
                      <form class="form-horizontal" id="cusRes" action="customers.php?p=1" method="post"><!----------- STARTS : ADD CUSTOMER FORM ----------->
                        <div class="form-body">
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Company Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input  type="text" class="form-control input-circle-right" id="cmpny_name"  placeholder="Enter Company Name" required>
								<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 25px; top: 5px;" id="span_name"></span><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Contact Person Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-user"></i>
                                </span>
                                <input class="form-control input-circle-right" id="cmpny_userid" type="text" placeholder="Enter Person Name" required>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Mobile No</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-mobile"></i>
                                </span>
                                <input class="form-control input-circle-right" id="cmpny_contact" type="text" pattern="{0-9}" placeholder="Enter Mobile No.." min="7000000000" max="9999999999" required>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Email Address</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-envelope"></i>
                                </span>
                                <input class="form-control input-circle-right" id="cmpny_email" type="text" placeholder="Enter Email Address.." required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Billing Address</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-envelope-o"></i>
                                </span>
                                <input class="form-control input-circle-right" id="cmpny_address" type="text" placeholder="Enter Billing Address..">
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_address"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-4 col-md-9">
							   <input type="button" style="width:150px;" class="btn btn-circle blue" value="Add Customer" onclick="formValidJson()" />
                                <input type="reset" id="reset" class="btn btn-circle default">
                               
                              </div>
                            </div>
                          </div>
                        </div>
                      </form><!----------------------------- End : ADD CUSTOMER FORM ----------------->
                    </div>
                  </div>
                </div>
              </div>
            </li>
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
              <!-- Download Modal -->
              <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Register Customer using Excel file</h4>
                    </div>
                    <div class="modal-body" style="width:598px;">
                      <form class="form-horizontal" method="post" action="customers.php?p=1" enctype="multipart/form-data">
                        <div class="form-body padlr20">
                          <div class="form-group text-center">
                            <input id="exampleInputFile1" type="file" name="file" title="Example : filename.csv " required>
                          </div>
                          <div class="form-group mart30">
                              <div class="form-action">
                              <div class="">
							  <input type="submit" name="upload" value="Upload File" class="btn btn-circle btn-info">
                                <input type="reset" name="reset" value="Reset" class="btn btn-circle btn-successs">
                                
                              </div>
                            </div>
                          </div>
                          <div class="form-group mart30">
                            <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                          </div>
                          <div class="form-group">
							<a class="btn btn-default btn-outline" href="sample customer.csv">Click here to download sample CSV file.</a>
                          </div> 
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>
      <!--     <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
			  <!--     <form action="download_cus.php" method="get">
					<input type="hidden" name="userid" value="'.$_GET['userid'].'">
					<input type="hidden" name="mobile" value="'.$_GET['mobile'].'">
					<button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
				</form>
			</li> -->
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Customer Management
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" >
                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Cust.ID</th>
                            <th>Company Name</th>
                            <th>Contact Person</th>
                            <th>Password</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Action</th>
                            
                          </tr>
                        </thead>
                        <tbody class="bg-same">
						
						<?php
							
							$qrytrans="select * from customer where company='".$_SESSION['company']."'";
							$result1 = $conn->query($qrytrans);
							$total_cus=  $result1->num_rows;
							
															 
							$a = $total_cus;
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
								$qrytrans="select * from customer where company='".$_SESSION['company']."' order by sno limit $s,15";
								$rstrans = $conn->query($qrytrans);
															 
							$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = $rstrans->fetch_assoc())
							{
							   
								$name = $rowtrans['name'];
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
								echo '<td id="cus_id'.$j.'">'.$rowtrans['sno'].'</td>';
								echo '<td>'.$rowtrans['name'].'</td>';
								echo '<td><input class="wd100" type="text" readonly="readonly" name="userid'.$j.'" id="userid'.$j.'" value ="'.$rowtrans['userid'].'"></td>';
								echo '<td><input class="wd50" type="text" readonly="readonly"  name="password'.$j.'" id="password'.$j.'" value ="'.$rowtrans['password'].'"></td>';
								echo '<td><input type="text" readonly="readonly" name="mobile'.$j.'" id="mobile'.$j.'" value ="'.$rowtrans['contact'].'"></td>';
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="email'.$j.'" id="email'.$j.'" value ="'.$rowtrans['email'].'"></td>';

                echo '<td >'
                . "<a href='../accounts/debtor_log.php?id=".$rowtrans['sno']."&name=".$rowtrans['name']."&p=1'  class='btn btn-default btn-xs'  title='Add Log'><i class='fa fa-file-text'></i></a>".'</td>';

								/*
                echo '<td ><button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i></button>'
                . "&nbsp;<a href='../accounts/debtor_log.php?id=".$rowtrans['sno']."&name=".$rowtrans['name']."&p=1'  class='btn btn-default btn-xs'  title='Add Log'><i class='fa fa-file-text'></i></a>"
                                                                        . '</td>';
                */								
								echo '</tr>';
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
      
<!----------------------- End : Your page Content ----------------------->
<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
    