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
	
	
	 $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cusss.='<option value="'.$rst['sno'].'">'.$rst['name'].'</option>';
     
      }
	  
	  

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
                                $success_count=0;
                                $SERVER_DATE=  date('Y-m-d H:i:s');
        while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
        {
//                                   echo "<pre>";
//                                    print_r($emapData);
//                                   echo "</pre>";
          $count++;                                     

          if($count>1)
          {
            $queryck="select * from customer where name= '".mysql_real_escape_string($emapData[0])."' and company_id='".$_SESSION['company_id']."'";
            $rstrans = $conn->query($queryck);
            $num=  $rstrans->num_rows;

            if ($num==0 && $emapData[0]!='' && $emapData[0]!=' ')
            {
                                                      if($emapData[3]==''){
                                                      $num_email=0;
                                                            }
                                                            else{
                                                             $qry_email="select * from customer where email='".$emapData[3]."' and company_id='".$_SESSION['company_id']."'";
              $rs_email=$conn->query($qry_email);
              $num_email=$rs_email->num_rows;
                                                            }
              
              if($num_email==0)
              {
              $query1="insert into customer (name,userid,contact,email,password,address,company,company_id,pan,gst,statecode,shipped_to,datestamp) 
              values ('".mysql_real_escape_string($emapData[0])."','".mysql_real_escape_string($emapData[1])."',
                '".mysql_real_escape_string($emapData[2])."' ,'".mysql_real_escape_string($emapData[3])."','1234',"
                                                                . "'".mysql_real_escape_string($emapData[4])."','".$_SESSION['company']."','".$_SESSION['company_id']."',"
                                                                . "'".mysql_real_escape_string($emapData[5])."','".mysql_real_escape_string($emapData[6])."',"
                                                                . "'".mysql_real_escape_string($emapData[7])."','".mysql_real_escape_string($emapData[8])."','".$SERVER_DATE."')";
              $rstrans = $conn->query($query1);
                                                        $success_count++;
                                                                
              }

            }
          }
        }
                                print'<script>alert ("Customers successfully added \r\n Contacts uploaded = '. $success_count .'");window.location="customers.php?p=1";</script>';  
                                
      }
        else { print'<script>alert ("Please first select customer details file for upload");</script>'; }
    }

    //=================================================================================// 
    /*--------------  End: code for register customer using excel/csv file ----------*/
    /*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
    //=================================================================================// 
    

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 
                 if (isset($_POST['new_customer']))
                {
                $queryck="select * from customer where name= '".mysql_real_escape_string($_POST['ename'])."' and company_id='".$_SESSION['company_id']."'";
                $rstrans = $conn->query($queryck);
                $num=  $rstrans->num_rows;

                if ($num==0 && $_POST['ename']!='' && $_POST['ename']!=' ')
                {  

                         $qry_email="select * from customer where email='".$_POST['e_email']."'";
                        $rs_email=$conn->query($qry_email);
                         $num_email=$rs_email->num_rows;
                        if($num_email==0)
                        {
                            $SERVER_DATE=  date('Y-m-d H:i:s');
                          $query1="insert into customer (name,userid,contact,email,gst,
                            tin,address,pan,company,company_id,datestamp) 
                        values ('".mysql_real_escape_string($_POST['ename'])."','".mysql_real_escape_string($_POST['name'])."',
                                '".mysql_real_escape_string($_POST['phone'])."' ,'".mysql_real_escape_string($_POST['e_email'])."' ,"
                            . "'".mysql_real_escape_string($_POST['gst_no'])."' ,"
                                  . "'".mysql_real_escape_string($_POST['tin_no'])."' ,"
                                  . "'".mysql_real_escape_string($_POST['address'])."' ,"
                                . "'".mysql_real_escape_string($_POST['pan_no'])."','".$_SESSION['company']."','".$_SESSION['company_id']."','".$SERVER_DATE."')";

                                        $conn->query($query1);
                                visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add customers/customers Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 
//                                print "Vendor successfully added"; 
                                print'<script>alert ("Customer successfully added");window.location="customers.php?p=1";</script>';  
                        }
                        else
                        {                               
                            print'<script>alert ("This email is already exists, use another email");window.location="customers.php?p=1";</script>';  
//                            print "This email is already exists, use another email.";  
                        } 
                }
                else
                {
//                        print "Vendor already exists"; 
                        print'<script>alert ("Customer already exists");window.location="customers.php?p=1";</script>'; 
                }    
                }
 ?>

<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Agreement List</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Agreement List</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li>
                <!--<form class="form-inline" method='post' action='agreement_list.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>-->
								   
           </li>
           <li class="cus-btn"><a  href="add_customer.php"><i class="fa fa-plus"></i></a></li>
            <!--<li class="cus-btn"><a data-toggle="modal" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>-->
              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">ADD New Customer</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" id="cusRes" action="customers.php?p=1" method="post"><!----------- STARTS : ADD CUSTOMER FORM ----------->
                        <div class="form-body">
                            <div class="form-group">
                                <div class="col-md-6">
                                    <label class="col-md-12 text-left">Company Name</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                          <i class="fa fa-building"></i>
                                        </span>
                                        <input  type="text" class="form-control input-circle-right"  name="ename" placeholder="Enter Company Name" required>
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 25px; top: 5px;" id="span_name"></span><!---Alredy exists  ! -->
                                      </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                     <label class="col-md-12 text-left">Contact Person Name</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-user"></i>
                                        </span>
                                          <input class="form-control input-circle-right" type="text" name="name" placeholder="Enter Person Name" required>
                                                                        <span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                                      </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-6">
                                    <label class="col-md-12 text-left">Mobile No</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-mobile"></i>
                                        </span>
                                          <input class="form-control input-circle-right" name="phone" type="number"   placeholder="Enter Mobile No.."   required>
                                        <span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                                      </div>
                                    </div> 
                                </div>
                                <div class="col-md-6">
                                    <label class="col-md-12  text-left">Email Address</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-envelope"></i>
                                        </span>
                                          <input class="form-control input-circle-right" name="e_email" type="text" placeholder="Enter Email Address.." required>
                                        <span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                                      </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                
                                <div class="col-md-6">
                                    <label class="col-md-12 text-left">PAN No</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-shield"></i>
                                        </span>
                                          <input class="form-control input-circle-right" type="text" name="pan_no" placeholder="PAN No" required>
                                      </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                        <label class="col-md-12 text-left">State Code</label>
                                         <div class="col-md-12">
                                           <div class="input-group padr20">
                                             <span class="input-group-addon input-circle-left">
                                             <i class="fa fa-shield"></i>
                                             </span>
                                            <input class="form-control input-circle-right" type="text" name="tin_no" placeholder="State Code" required>
                                           </div>
                                         </div>
                                   </div>
                            </div> 
                            <div class="form-group">
                                <div class="col-md-6">
                                     <label class="col-md-12 text-left">GSTIN No</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-shield"></i>
                                        </span>
                                          <input class="form-control input-circle-right" type="text" name="gst_no" placeholder="GSTIN No" required>
                                      </div>
                                    </div>
                                </div>
                                 
                                <div class="col-md-6">
                                     <label class="col-md-12 text-left">Billing Address</label>
                                    <div class="col-md-12">
                                      <div class=""> 
                                          <textarea class="form-control" style="width: 100%" name="address" placeholder="Enter Billing Address.."></textarea>
                                        
                                                                        <span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_address"></span>
                                      </div>
                                    </div>
                                </div>
                            </div> 
                          
                           
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                <input type="submit" class="btn btn-circle blue"  name="new_customer" value="Submit" />
                                <!--<input type="button" class="btn btn-circle blue" value="Add Customer" onclick="formValidJson()" style="width:120px;"/>-->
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
              <!-- Download Modal -->
             
           
            <!---/ bulk Modal box-->
          </ul>
		  
		  
		  
								               <form method="get" action="agreement_list.php?p=1" name="seach-box" id="search-box">
             <!-- <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>-->
			  
			   <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics">
                    <option value="">Select Customer Name</option><?php echo $cusss ?>
                  </select>
                </div> 
              </div>
              
              
           
            
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
        </section>


        <?php 
		
		 if(isset($_REQUEST['search']))
    {
     $aaa="user_id like '%".$_REQUEST['userid']."%' and";
                                              

    }else{
		$aaa='';
	}
	
	
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }

        $qrytrans="select * from support_sla where $aav $aaa approve_by='".$_SESSION['user']."' order by sno desc";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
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

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>

          
               
          
          
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Agreement List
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
                             <th>Id</th>
                                    <th>Customer</th>                                    
                                    <th>Contact</th>                                    
                                    <th>Address</th>                                    
                                    <th>Created By</th>
                                    <th>AMC ID</th>                                    
                                    <th>Ticket ID</th>                                    
                                    <th>IP Address</th>
                                    <th>Approved Date</th>

                                    <th>Status</th>
                                    <th>Payement Status</th>
                                    
                                    
                                    <th>Action</th>
                            
                          </tr>
                         <?php
                               
                       
                            $qrydist="select * from support_sla where $aaa company_id='".$_SESSION['company_id']."' and approve_by='".$_SESSION['user']."' order by sno desc limit $s,$r_page";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));

                              
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $qrydist1="select * from customer where company_id='".$_SESSION['company_id']."' and sno = '".$rowdist['user_id']."' ";

                                $rsdist1 = mysql_query($qrydist1) or die (mysql_error($db));

                                $data = mysql_fetch_assoc($rsdist1);


                                $qrydist3="select * from support_tktdetails where subject = '".$data['name']."' ";

                                $rsdist3 = mysql_query($qrydist3) or die (mysql_error($db));

                                $data3 = mysql_fetch_assoc($rsdist3);

                                $qrydist2="select * from contract where  distributor = '".$data['name']."' ";

                                  $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db));
                                    // print_r($qrydist2);

                                    // die;
                                $data1 = mysql_fetch_assoc($rsdist2);



                                if($data){




                                // print_r($data);
                                // die;

                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      echo "<tr>";
                                      echo "<td>".$rowdist['sno']."</td>";
                                      echo "<td>".mb_substr($data['name'],0,20)."</td>";      
                                                 $var = $data['contact'];
$newstring = substr($var, -6);
$var = str_replace($newstring, "XXXXXX", $var);   
                                      echo "<td>".mb_substr($var,0,20)."</td>";     

                                      echo "<td>".mb_substr($data['address'],0,20)."</td>";                                          
                                      echo "<td>".mb_substr(display_usernamebyuserid($rowdist['approve_by']),0,20)."</td>";                                      
                                      echo "<td>".mb_substr($data1['sno'],0,20)."</td>";                                      
                                      echo "<td>".mb_substr($data3['tkt_id'],0,20)."</td>";                                      
                                      echo "<td>".mb_substr($rowdist['ip'],0,20)."</td>";                                      
                                      echo "<td>"; 
                                     // echo mb_substr($rowdist['aproval_date'],0,20);

                                       echo date('d-m-Y h:i:sa',strtotime($rowdist['aproval_date']));

                                     
                                              echo "</td>";
                                              if($rowdist['approve'] == 1){
                                            echo "<td>"."Approved"."</td>";
                                              }         else{
                                                echo "<td>"."Pending"."</td>";
                                              }   


                                              if( $rowdist['payment_status'] == 1)  {
                                                  echo "<td>"."Received"."</td>";  
                                              }else{
                                                 echo "<td>"."Pending"."</td>";  
                                              }


                                                      
                                      // echo "<td>".$rowdist['status']."</td>";
                                    

  

  echo '<td style="width:105px;">';
                                                                // echo "<a href="agreement_pdf.php?id='$rowdist['sno'];'" class=''> <i  class='fa fa-download'></i></a>";
//                                                                echo '<a href="view_customer.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-eye"></i></a> ';
    echo '<a href="agreement_genrate_list.php?id='.$rowdist['user_id'].'" class="btn btn-default btn-xs" title="Download  "><i class="fa fa-download" Download></i></a> ';
      echo '<a href="invoice1.php?id='.$rowdist['user_id'].'" class="btn btn-default btn-xs" title="PI "><i class="fa fa-file"></i></a> ';
      echo '<a  class="dangerous-link"  href="amc_invoice_new.php?id='.$rowdist['user_id'].'" title="AMC Genrate" ><i class="fa fa-file"></i></a> ';

echo '<a class="dangerous-link"  href="ticket_invoice.php?id='.$rowdist['user_id'].'" class="btn btn-default btn-xs" title="Ticket Genrate"><i class="fa fa-ticket"></i></a> ';






                                      echo "</tr>"; 
                                    }
                                  $i++;
                                        
                                  }
                                
                                ?>
                            </table>
                    </div>
                     <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            } echo "Showing $start to $end of $a entries"; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
    $pag = 'p=' . $_REQUEST['p'];
    $lop = $_REQUEST['p'] - 1;
    $pop = $_REQUEST['p'] + 1;
    $amla = 'p=' . $lop;
    $amlp = 'p=' . $pop;
    $frt = 'p=1';
    $lst = 'p=' . $max;

    echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
    if ($_REQUEST['p'] > 1) {

        echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
    }
    for ($i = 1; $i <= $max; $i++) {
        if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
            $pag = 'p=' . $_REQUEST['p'];
            $aml = 'p=' . $i;
            if ($i == $_REQUEST['p']) {
                $active = 'active';
            } else {
                $active = '';
            }
            echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
            echo $i;

            echo "</a></li>";
        }
    }

    if ($_REQUEST['p'] < $max) {
        echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
    }

    echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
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
       <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <script>
                                  $(document).ready(function() {

                                    console.log("pokjnb ")
  let unsaved = false;
  // detect changes in all input fields and set the 'unsaved' flag
  // trigger popup on click
  $('.dangerous-link').click(function() {
    // if (window.confirm("Are you sure to genrate ticket")) {
    //   return; // user didn't confirm
    // }
    let text = "Are you sure ?";
  if (confirm(text) == true) {
      window.location.href = $(this).data('destination');
    }
    // either there are no unsaved changes or the user confirmed
    
  });
});
                                </script>
<!----------------------- End : Your page Content ----------------------->
<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>
    <?php include_once("footer.php");
  }

 ?>
    
<script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>