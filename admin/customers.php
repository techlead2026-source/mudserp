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
                                $success_count=0;
                                $SERVER_DATE=  date('Y-m-d H:i:s');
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


      if (isset($_POST['upload1']))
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


          // die;

          $count++;                                     

          if($count>1)
          
          {

            $queryck="select * from customer where sno= '".mysql_real_escape_string($emapData[0])."' and company_id='".$_SESSION['company_id']."'";
            $rstrans = $conn->query($queryck);
            $num =  $rstrans->num_rows;
  $row_name = mysqli_fetch_array($rstrans);

            if ($num==1)
            
            {

              if (!empty($emapData[3])) {
                
              $value = $emapData[13];

                $follio = "folio".$value;
                $shares = "shares".$value;
                $name_of_script = "name_of_script".$value;
                $no_of_shares = "no_of_shares".$value;
                $price_of_shares = "price_of_shares".$value;
                $value_of_shares = "value_of_shares".$value;
                $muds_fee_option = "muds_fee_option".$value;
                $percentage = "percentage".$value;
                $fixed_fee = "fixed_fee".$value;
                $on_account = "on_account".$value;
                $milestone_date = "milestone_date".$value;
                $Drive_Link = "Drive_Link".$value;

                 if (empty($row_name[$follio])) {
                
                  $date = date("Y-m-d h:i:sa");

                  $query1="insert into agreement_variable (cust_id,folio,shares,name_of_script,no_of_shares,price_of_shares,value_of_shares,muds_fee_option,percentage,fixed_fee,on_account,milestone_date,Drive_Link,broker) 
              values ('".mysql_real_escape_string($emapData[0])."','".mysql_real_escape_string($emapData[1])."',
                '".mysql_real_escape_string($emapData[2])."' ,'".mysql_real_escape_string($emapData[3])."',"."'".mysql_real_escape_string($emapData[4])."','".$emapData[5]."','".$emapData[6]."','".mysql_real_escape_string($emapData[7])."','".mysql_real_escape_string($emapData[8])."','".mysql_real_escape_string($emapData[9])."','".mysql_real_escape_string($emapData[10])."','".mysql_real_escape_string($emapData[11])."','".mysql_real_escape_string($emapData[12])."','".mysql_real_escape_string($emapData[13])."')";



              //     $query1="Insert customer set ".$follio."='".mysql_real_escape_string($emapData[2])."',
              //      ".$shares."='".mysql_real_escape_string($emapData[3])."',
              //      ".$name_of_script."='".mysql_real_escape_string($emapData[4])."',
              //      ".$no_of_shares."='".mysql_real_escape_string($emapData[5])."',
              //      ".$price_of_shares."='".mysql_real_escape_string($emapData[6])."',
              //      ".$value_of_shares."='".mysql_real_escape_string($emapData[7])."',
              //      ".$muds_fee_option."='".mysql_real_escape_string($emapData[8])."',
              //      ".$percentage."='".mysql_real_escape_string($emapData[9])."',
              //      ".$fixed_fee."='".mysql_real_escape_string($emapData[10])."',
              //      ".$on_account."='".mysql_real_escape_string($emapData[11])."',
              //      ".$Drive_Link."='".mysql_real_escape_string($emapData[14])."',
              //      last_updated='".$date."',
              //      ".$milestone_date."='".mysql_real_escape_string($emapData[12])."' where sno= '".mysql_real_escape_string($emapData[0])."' ";
              $rstrans = $conn->query($query1);       
             //     print_r($query1);
             // die;  
               $success_count++;        
             
             // die;
            
              }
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
                }else
                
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
            <li class="active">Customer Register</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Customer Register</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li>
                <form class="form-inline" method='get' action='customers.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group"> 
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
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
            <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
              <!-- Download Modal -->
              <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Register Customer using Excel file</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" method="post" action="customers.php?p=1" enctype="multipart/form-data">
                        <div class="form-body padlr20">
                          <div class="form-group text-center">
                            <input id="exampleInputFile1" type="file" name="file" title="Example : filename.csv " required>
                          </div>
                          <div class="form-group mart30">
                              <div class="form-action">
                              <div class="">
                                
                                <input type="submit" name="upload" value="Upload File" class="btn btn-circle btn-success">
                <input type="reset" name="reset" value="Reset" class="btn btn-circle btn-info">
                              </div>
                            </div>
                          </div>
                          <div class="form-group mart30">
                            <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                          </div>
                         <div class="form-group">
                            <a class="btn btn-default btn-outline" href="sample_customer.csv">Click here to download sample CSV file.</a>
                         
              
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>



            <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal1" href=""><i class="fa fa-upload"></i></a>
              <!-- Download Modal -->
              <div class="modal fade" id="bulkmodal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Register Aggrement data using Excel file</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" method="post" action="customers.php?p=1" enctype="multipart/form-data">
                        <div class="form-body padlr20">
                          <div class="form-group text-center">
                            <input id="exampleInputFile1" type="file" name="file" title="Example : filename.csv " required>
                          </div>
                          <div class="form-group mart30">
                              <div class="form-action">
                              <div class="">
                                
                                <input type="submit" name="upload1" value="Upload File" class="btn btn-circle btn-success">
                                <input type="reset" name="reset" value="Reset" class="btn btn-circle btn-info">
                              </div>
                            </div>
                          </div>
                          <div class="form-group mart30">
                            <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                          </div>
                         <div class="form-group">
                       
                          </div>
                        </div>
                      </form>

                      <form action="download_cus1.php" method="get">
          <button type="submit" class="btn btn-default btn-outline"  value="Export Customer Details">Click here to download sample CSV file.</button>
        </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>


            <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
          <form action="download_cus.php" method="get">
          <button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
        </form>
      </li>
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
                      <i class="fa fa-cogs"></i>Customer List Management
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
                            <th>Distributor</th>
                            <th>Password</th>
							
							<?php 
							if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							?>
                            <th>Mobile</th>
                            <th>Email</th>
							<?php 
							}
							?>
                            <th>Agreement</th>
                            <th>Agreement New</th>
                            <th style="    width: 130px;">Action</th>
                          </tr>
                        </thead>
                        <tbody class="bg-same">
            
            <?php
          if (isset($_GET['c_search'])) {
              $erer='';
              $key_data=$_GET['keyword'];
              if($key_data){
                $erer .=" or c_dob like '%".$key_data."%'";
                $erer .=" or c_dom like '%".$key_data."%'";
                $erer .=" or extra_col1 like '%".$key_data."%'";
                $erer .=" or extra_col2 like '%".$key_data."%'";
                $erer .=" or extra_col3 like '%".$key_data."%'";
                $erer .=" or extra_col4 like '%".$key_data."%'";
                $erer .=" or extra_col5 like '%".$key_data."%'";
                $erer .=" or extra_col6 like '%".$key_data."%'";
                $erer .=" or extra_col7 like '%".$key_data."%'";
                $erer .=" or extra_col8 like '%".$key_data."%'";
                $erer .=" or extra_col9 like '%".$key_data."%'";
                $erer .=" or extra_col10 like '%".$key_data."%'";
                $erer .=" or extra_col11 like '%".$key_data."%'";
                $erer .=" or extra_col12 like '%".$key_data."%'";
                $erer .=" or extra_col13 like '%".$key_data."%'";
                $erer .=" or extra_col14 like '%".$key_data."%'";
                $erer .=" or extra_col15 like '%".$key_data."%'";
                $erer .=" or lead_col1 like '%".$key_data."%'";
                $erer .=" or lead_col2 like '%".$key_data."%'";
                $erer .=" or lead_col3 like '%".$key_data."%'";
                $erer .=" or lead_col4 like '%".$key_data."%'";
                $erer .=" or lead_col5 like '%".$key_data."%'";
                $erer .=" or lead_col6 like '%".$key_data."%'";
                $erer .=" or lead_col7 like '%".$key_data."%'";
                $erer .=" or lead_col8 like '%".$key_data."%'";
                $erer .=" or lead_col9 like '%".$key_data."%'"; 
                $erer .=" or lead_col10 like '%".$key_data."%'";
                $erer .=" or lead_col11 like '%".$key_data."%'";
                $erer .=" or lead_col12 like '%".$key_data."%'";
                $erer .=" or lead_col13 like '%".$key_data."%'";
                $erer .=" or lead_col14 like '%".$key_data."%'";
                $erer .=" or lead_col15 like '%".$key_data."%'";
              }
                     $agg="where (name like '%".$_GET['keyword']."%' or destributer like '%".$_GET['keyword']."%' or email like '%". $_GET['keyword']."%' or userid like '%".$_GET['keyword']."%' or contact like '%".$_GET['keyword']."%' $erer) and company='".$_SESSION['company'];
                } 
                else{
                   $agg = "where company='".$_SESSION['company'];
                }
      $qrytrans = "select * from customer ".$agg."'";
//              $qrytrans="select * from customer where company='".$_SESSION['company']."'";
              $result1=  mysql_query($qrytrans);   
              $total_cus=  mysql_num_rows($result1); // $result1->num_rows;mysql_num_rows
                 
                $a = mysql_num_rows($result1);
              $max = ceil($a / 15);
						if (isset($_GET['p'])) {
							if ($_GET['p'] < 1) {
								$p = 1;
							} else {
								$p = $_REQUEST['p'];
							}
						} else {
							$p = 1;
						}

						if ($p >= $max) {
							if ($p == 1) {
								$q = $r = 1;
							} else {
								$q = $p - 1;
								$r = $p;
							}
						} elseif ($p == "1") {
							$q = $p;
							$r = $p;
						} else {
							$q = $p - 1;
							$r = $p;
						}

						$s = ($p - 1) * 15;
						$t = ($r * 15);
                       $qrytrans = "select * from customer ".$agg."' order by name ASC limit $s,15";   
			//              $qrytrans="select * from customer where company='".$_SESSION['company']."' order by sno limit $s,15";
							  $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
							 
						  $i=1; /// intializing for row generation
						  $o=0;
							  while ($rowtrans = mysql_fetch_array($rstrans))
						  {
							  $cust_id = $rowtrans['sno'];
							  $qry_av = "SELECT id FROM stage_milestone where cust_id = '$cust_id'";
							 $results = $conn->query($qry_av);
							 // echo $results->num_rows;
							 
							 $qry_re = "SELECT id FROM regulatory_expenses where cust_id = '$cust_id'";
							 $results_re = $conn->query($qry_re);

							 
							 
							 if ($results->num_rows > 0 && $results_re->num_rows > 0) {
								 $show_gen_ag = 1;
							 }else{
								 $show_gen_ag = 0;
							 }
							 
							 
							 
							 //suppory sla 
								
								$support_sla_qry = "SELECT sno FROM support_sla WHERE user_id='$cust_id'";
   $rstrans_sla = mysql_query($support_sla_qry, $db);
 // $sla_rows = (mysql_num_rows($rstrans_sla) > 0) ? 1 : 0;

// echo $sla_rows;

//check supporttkt_details 

$support_tktdet = "SELECT tkt_id FROM support_tktdetails WHERE cust_id='".$rowtrans['email']."' and assign_to != 'Not Assigned'";
   $rstrans_support_tktdet = mysql_query($support_tktdet, $db);
  $tkt_rows = (mysql_num_rows($rstrans_support_tktdet) > 0) ? 1 : 0;
  
  
							 
							$name = $rowtrans['name'];
							$cus_sno = base64_encode($rowtrans['sno']);
							//echo $name;
							$j = (($_REQUEST['p'] - 1) * 15) + $i;
							echo '<tr id="row'.$j.'">';
							  echo '<td>'.$j.'</td>';
							echo '<td><a href="customer_invoices.php?customer_id='.$cus_sno.'">'.$rowtrans['sno'].'</a></td>';
							echo '<td>'.$rowtrans['name'].'<span style="display:none;" id="cus_id'.$j.'">'.$rowtrans['sno'].' </span></td>';
							echo '<td><input class="wd150" type="text" readonly="readonly" name="userid'.$j.'" id="userid'.$j.'" value ="'.$rowtrans['userid'].'"></td>';
							echo '<td><input class="wd150" type="text" readonly="readonly" name="destributer'.$j.'" id="destributer'.$j.'" value ="'.$rowtrans['destributer'].'"></td>';
							echo '<td><input class="wd50" type="text" readonly="readonly"  name="password'.$j.'" id="password'.$j.'" value ="'.$rowtrans['password'].'"></td>';
							
							if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							
							echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$j.'" id="mobile'.$j.'" value ="'.$rowtrans['contact'].'"></td>';
							echo '<td><input class="wd200" type="text" readonly="readonly"  name="email'.$j.'" id="email'.$j.'" value ="'.$rowtrans['email'].'"></td>';
							}
							echo "<td><center>";
							echo "<a style='margin-right:5px;' title='Add milestone & Requlatory Expenses'  class='btn btn-default btn-xs' href='support/view_all_scripts.php?id=" . $rowtrans['sno'] . "&p=1'><i class='fa fa-cubes'></i></a>";
							
							
if ($show_gen_ag == 1) {
    if (mysql_num_rows($rstrans_sla) > 0) {
        while ($sla_row = mysql_fetch_assoc($rstrans_sla)) {
            $sla_id = $sla_row['sno'];
			
			$cust_id = urlencode(trim($cust_id));
$sla_id  = urlencode(trim($sla_id));
$p       = urlencode($_REQUEST['p']);

            echo "<a style='margin-right:5px;'
      class='btn btn-warning btn-xs'
      href='edit_agreement1.php?customer_id={$cust_id}&sla_id={$sla_id}&p={$p}'
      title='Edit Agreement (SLA ID: {$sla_id})'>
      <i class='fa fa-edit'></i>
      </a>";
        }
        if ($tkt_rows == 1) {
           // echo "<a style='margin-right:5px;' 
                  // class='btn btn-default btn-xs' 
                  // href='support/agreement1.php?customer_id=".$cust_id."&p=".$_REQUEST['p']."' 
                  // title='Generate New Agreement'>
                  // <i class='fa fa-file'></i>
                  // </a>";
        }

    }
  

        echo "<a style='margin-right:5px;' 
              class='btn btn-default btn-xs' 
              href='support/agreement1.php?customer_id=".$cust_id."&p=".$_REQUEST['p']."' 
              title='Generate Agreement'>
              <i class='fa fa-file'></i>
              </a>";
   

}
else {
	
	 if (mysql_num_rows($rstrans_sla) > 0) {
        while ($sla_row = mysql_fetch_assoc($rstrans_sla)) {
            $sla_id = $sla_row['sno'];
			
			$cust_id = urlencode(trim($cust_id));
$sla_id  = urlencode(trim($sla_id));
$p       = urlencode($_REQUEST['p']);

            echo "<a style='margin-right:5px;'
      class='btn btn-warning btn-xs'
      href='edit_agreement1.php?customer_id={$cust_id}&sla_id={$sla_id}&p={$p}'
      title='Edit Agreement (SLA ID: {$sla_id})'>
      <i class='fa fa-edit'></i>
      </a>";
        }
        if ($tkt_rows == 1) {
           // echo "<a style='margin-right:5px;' 
                  // class='btn btn-default btn-xs' 
                  // href='support/agreement1.php?customer_id=".$cust_id."&p=".$_REQUEST['p']."' 
                  // title='Generate New Agreement'>
                  // <i class='fa fa-file'></i>
                  // </a>";
        }

    }

    echo "<a style='margin-right:5px;' 
          class='btn btn-default btn-xs' 
          href='support/view_all_scripts.php?id=".$rowtrans['sno']."&p=1' 
          title='Generate Agreement' 
          onclick='return checkAgreementDetails();'>
          <i class='fa fa-file'></i>
          </a>";
}

echo "</center></td>";
echo "<td> <a style='margin-right:5px;' 
              class='btn btn-default btn-xs' 
              href='support/agreement_variable_list.php?customer_id=".$cust_id."&p=".$_REQUEST['p']."' 
              title='New Generate Agreement'>
              <i class='fa fa-file-text-o'></i> 
              </a> </td>"; 

							
							echo '<td style="width:105px;">';
							echo "<a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='view_customer.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
			//              echo '<a href="view_customer.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-eye"></i></a> ';
							echo '<a href="edit_customer_new.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
							echo "<a href='accounts/debtor_log.php?id=".$rowtrans['sno']."&name=".$rowtrans['name']."&p=1'  class='btn btn-default btn-xs'  title='Add Log'><i class='fa fa-file-text'></i></a>";
			//              . '<button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i></button>';
							echo '<button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-default btn-xs"><i class="fa fa-close"></i></button>
								<button title="Delete" id="delbtn'.$j.'" onclick=delbtn('.$j.',\'delbtn'.$j.'\')  type="button" class="btn btn-default btn-xs"><i class="fa fa-trash"></i></button>
								</td>';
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
<!----------------------- End : Your page Content ----------------------->
<script>
function checkAgreementDetails() {
   
        alert('Please fill in the milestone & Regulatory Expenses details first.');
        return true; // Prevent navigation 
}
</script>

<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>
    <?php include_once("footer.php");
  }

 ?>
