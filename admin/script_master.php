<?php 
include_once('chklogin.php');
if ($val==1)
    {
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
      

	if (isset($_POST['check_list'])) {
		foreach ($_POST['check_list'] as $value) {
			$protransv="delete from script_master where sno='".$value."'";
			$proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
		}
		print'<script>alert ("Delete Successfully !!");</script>';
		echo "<script language=javascript>window.location = 'script_master.php?p=1'</script>";
	}




	if(isset($_GET['del'])) {
		$protransv="delete from script_master where sno='".$_GET['del']."'";
		$proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
		echo "<script language=javascript>window.location = 'script_master.php?p=1'</script>";
   }


//========================Upload bulk Script upload START==========================//
	if (isset($_POST['upload'])){
		$filename=$_FILES["file"]["tmp_name"];
		$target_file = basename($_FILES["file"]["name"]);
		$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
		if($FileType != "csv"){
			echo"<script>alert('Sorry, only csv files are allowed.')</script>";    
		}elseif($_FILES["file"]["size"] > 0){
			$file = fopen($filename, "r");
			$count = 0; 
			$success_count=0;
			$update_count = 0;
			$SERVER_DATE=  date('Y-m-d H:i:s');
			while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE){
				$count++;                                     
				if($count > 1){ 
					$emapData[0] = str_replace("'", "",$emapData[0]);
					
					$queryck="select * from script_master where script_name= '".mysql_real_escape_string($emapData[0])."' and company='".$_SESSION['company']."'";
					$rstrans = $conn->query($queryck);
					$num=  $rstrans->num_rows;
					
					if ($emapData[0] != '' && $emapData[0] != ' '){
						
						if ($emapData[3] == '') {
							$num_email = 0;
						} else {
							 $qry_email = "SELECT sno FROM script_master 
										  WHERE script_name='" . $conn->real_escape_string($emapData[0]) . "' 
										  AND company='" . $_SESSION['company'] . "'";
							$rs_email = $conn->query($qry_email);
							$num_email = $rs_email->num_rows;
						}
					
						if ($num_email == 0) {
							// INSERT new record
							
							
							
							$query1 = "INSERT INTO script_master 
								(script_name, registered_address, script_code, price_base, rta_name, rta_contact, rta_email, rta_address, rta_pin_code, company)
								VALUES (
									'" . $conn->real_escape_string($emapData[0]) . "',
									'" . $conn->real_escape_string($emapData[1]) . "',
									'" . $conn->real_escape_string($emapData[2]) . "',
									'" . $conn->real_escape_string($emapData[3]) . "',
									'" . $conn->real_escape_string($emapData[4]) . "',
									'" . $conn->real_escape_string($emapData[5]) . "',
									'" . $conn->real_escape_string($emapData[6]) . "',
									'" . $conn->real_escape_string($emapData[7]) . "',
									'" . $conn->real_escape_string($emapData[8]) . "',
									'" . $_SESSION['company'] . "'
								)";
							$rstrans = $conn->query($query1);
							$success_count++;
						} else { 
							// UPDATE existing record
							echo $query1 = "UPDATE script_master SET
								registered_address='" . $conn->real_escape_string($emapData[1]) . "',
								script_code='" . $conn->real_escape_string($emapData[2]) . "',
								price_base='" . $conn->real_escape_string($emapData[3]) . "',
								rta_name='" . $conn->real_escape_string($emapData[4]) . "',
								rta_contact='" . $conn->real_escape_string($emapData[5]) . "',
								rta_email='" . $conn->real_escape_string($emapData[6]) . "',
								rta_address='" . $conn->real_escape_string($emapData[7]) . "',
								rta_pin_code='" . $conn->real_escape_string($emapData[8]) . "'
							WHERE script_name='" . $conn->real_escape_string($emapData[0]) . "'
							AND company='" . $_SESSION['company'] . "'";
							
							$rstrans = $conn->query($query1);
							$update_count++;
						} 
							
					}
				}
			}
			print'<script>alert ("Script successfully added \r\n Contacts uploaded = '. $success_count .'Contacts Updated count '.$update_count.'"); 							window.location="script_master.php?p=1"; </script>';
		}else{ 
			print'<script>alert ("Please first select customer details file for upload");</script>'; 
		}
    }
//========================Upload bulk Script upload END==========================// 




		if(isset($_POST['upload1'])){
			$filename=$_FILES["file"]["tmp_name"];
			$target_file = basename($_FILES["file"]["name"]);
			$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
			if($FileType != "csv") {
				echo"<script>alert('Sorry, only csv files are allowed.')</script>";    
			}elseif($_FILES["file"]["size"] > 0){
				$file = fopen($filename, "r");
				$count = 0; 
				$success_count=0;
				$SERVER_DATE=  date('Y-m-d H:i:s');
			while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE){
				$count++;                                     
				if($count>1){
					$protransv1="select * from script_master_bouns_year where script_namee='".$emapData[3]."'";
					$proftransv1 = mysql_query($protransv1, $db) or die (mysql_error($db));
					$rowcat1 = mysql_fetch_assoc($proftransv1);

			if ($rowcat1) {

				$queryck="update script_master_bouns_year  set last_pricee = '".mysql_real_escape_string($emapData[4])."',rta_name = '".mysql_real_escape_string($emapData[5])."' where script_namee= '".mysql_real_escape_string($emapData[3])."' and script_no= '".mysql_real_escape_string($emapData[1])."' ";
				$rstrans = $conn->query($queryck);

			}else{
            // echo "string"; 

				$queryck="insert script_master_bouns_year  set last_pricee = '".mysql_real_escape_string($emapData[4])."' ,rta_name = '".mysql_real_escape_string($emapData[5])."', script_namee= '".mysql_real_escape_string($emapData[3])."' , script_no= '".mysql_real_escape_string($emapData[1])."' ";
				$rstrans = $conn->query($queryck);
			}


            if ($rstrans) {
				$success_count++;
            } 
          }
        }


        // die;


        // die;
                                print'<script>alert ("Script successfully added \r\n Script uploaded = '. $success_count .'");window.location="script_master.php?p=1";</script>';  
                                
      }
        else { print'<script>alert ("Please first select Script details file for upload");</script>'; }
    }



    $tday=date("Y-m-d");
    $yday=date("Y-m-d",strtotime("-1 days"));
    //-------------------------------------------------------//
    //************** Service Category List ******************//  
    //-------------------------------------------------------// 
    $qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $cat='<option value="" > Select any category</option>';
    while($rowcat = mysql_fetch_assoc($rscat))
    {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
    }
    //===========================Close===============================// 
    
    
    //-------------------------------------------------------//
    //************** Service UOM List ******************//  
    //-------------------------------------------------------// 
  
    //===========================Close===============================// 
    
    
    
    //-------------------------------------------------------//
    //************** Service Category List ******************//  
    //-------------------------------------------------------// 
    
    //===========================Close===============================// 
    
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //============================Close===============================// 
 ?>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

            <script>
                          function script_update(id,j,script_id,script_name){
                            console.log("okk")

                              if (id == 'last_pricee') {
                                    var f1985 = $("#last_pricee"+j).val();
                                  $.ajax({
                                    url: "script_update_ajax.php",
                                    type: "POST",
                                    data: {
                                      sno : script_id,
                                        id : 'last_pricee',
                                        dataa : f1985,
                                        script_name : script_name,
                                    },
                                  })
                              }else{

                                  var f1985 = $("#"+id+j).val();
                                  $.ajax({
                                    url: "script_update_ajax.php",
                                    type: "POST",
                                    data: {
                                      sno : script_id,
                                        id : id,
                                        dataa : f1985,
                                        script_name : script_name,
                                    },

                                  })
                                   

                                }

                                 
                                }
                              </script>
<style>
.new-uom {
    width: 25px;
    height: 25px;
    line-height: 25px;
    text-align: center;
    display: inline-block;
}

.add-new_uom {
    display: none;
}
</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Scripts Lists</li>
          </ol>
        </section>
                    <script>
              $(document).ready(function(){
                $("#add_script").hide();
              })

              function sh1(){
                $("#add_script").show();
              }
            </script>
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Scripts Lists</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box--> 
            <li>
                <form class="form-inline" method='post' action='script_master.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </li>   

           <script>
             function closee(){
              $("#add_script").hide();
             }
			   function cl(){
              $("#bulkmodal1").hide();
             }
			 function closeeee(){
              $("#bulkmodal").hide();
             }
           </script>
            <li class="cus-btn"><a onclick="sh11()"  ><i class="fa fa-plus"></i></a>
              <!-- Modal -->
              <div class="modal" id="add_script" >
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button onclick="closee()" type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add New Script </h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal"  action="add_script.php?p=1" method="post"><!----------- Form Starts here ----------------->
                        <div class="form-body">
                           <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Script Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="script_name" id="script_name" placeholder="SAC ID" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Registered Address</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="registered_address" id="sac" placeholder="registered_address" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Script Code</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="script_code" id="sac" placeholder="script_code" type="text" >
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Base on formula</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="price_base" id="sac" placeholder="price_base" type="text" >
                              </div>
                            </div>
                          </div>


                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_name" id="sac" placeholder="rta_name" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Contact</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_contact" id="sac" placeholder="rta_contact" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Email ID</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_email" id="sac" placeholder="rta_email" type="text" >
                              </div>
                            </div>
                          </div>

                         <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Address</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_address" id="sac" placeholder="rta_address" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">RTA Pin Code</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_pin_code" id="gst" placeholder="rta_pin_code" type="text" >
                              </div>
                            </div>
                          </div>      
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="submit" class="btn btn-circle blue" value="Add Script" />
                <input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>       <!----------- Form Ends here ----------------->
                    </div>
                  </div>
                </div>
              </div>
            </li>

            <script>
              $(document).ready(function(){
                $("#bulkmodal").hide();
                $("#bulkmodal1").hide();
              })

              function sh(){
                $("#bulkmodal").show();
              }function sh1(){
                $("#bulkmodal1").show();
              }
              function sh11(){
                $("#add_script").show();
              }
			  
    $('#close').click(function() {
		alert('abc');
        $('#bulkmodal1').hide();
    });


            </script>


             <li class="bul-btn"><a  onclick="sh()"  ><i class="fa fa-upload"></i></a>
              <!-- Download Modal -->
              <div class="modal" id="bulkmodal" >
                <div class="modal-dialog" id="bulkmodal" role="document">
                  <div class="modal-content">
                    <div class="modal-header buk-bg">
                      <button type="button" onclick="closeeee()" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel"> Script add using Excel file</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" method="post" action="script_master.php?p=1" enctype="multipart/form-data">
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
              <a class="btn btn-default btn-outline" href="sample_script.csv">Click here to download sample CSV file.</a>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>


             <li class="bul-btn"><a  onclick="sh1()"  ><i class="fa fa-upload"></i></a>
              <!-- Download Modal -->
              <div class="modal" id="bulkmodal1" >
                <div class="modal-dialog" id="bulkmodal" role="document">
                  <div class="modal-content">
                    <div class="modal-header buk-bg">
                      <button type="button" onclick="cl()" class="close" data-bs-dismiss="modal" aria-label="Close" id="close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel"> Script Price using Excel file</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" method="post" action="script_master.php?p=1" enctype="multipart/form-data">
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
						<a class="btn btn-default btn-outline" href="script_download.php">Click here to all script download sample CSV file.</a>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>
			
			<li> <a style="hover:none" href="script_download_excel.php" class="dow-btn" value="Export CDR"><i class="fa fa-download"></i> </a></li>

 
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <!--CONTENT HEADER ENDS-->

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Scripts Lists
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <table class="table table-bordered  table-hover" id="example1">
                        <thead>
                          <tr>
                            <th>S.No <input type="checkbox" value="checkall" id="setall"></th>
                            <th>Script code</th>
                            <th>Script Name</th>
                            <th>Registered Address</th>
                            <th>RTA Pincode</th>
                            <th>RTA Name</th>
                            <th>RTA Address</th>
                            <th>RTA Contact</th>
                            <th>RTA Email</th>
                            <th>Price</th>
							<th >Bonus (1985)  </th>
							<th id="sh2">Bonus (1986)</th>
							<th id="sh3">Bonus (1987)</th>
							<th id="sh4">Bonus (1988)</th>
							<th id="sh5">Bonus (1989)</th>
							<th id="sh6">Bonus (1990)</th>
							<th id="sh7">Bonus (1991)</th>
							<th id="sh8">Bonus (1992)</th>
							<th id="sh9">Bonus (1993)</th>
							<th id="sh10">Bonus (1994)</th>
							<th id="sh11">Bonus (1995)</th>
							<th id="sh12">Bonus (1996)</th>
							<th id="sh13">Bonus (1997)</th>
							<th id="sh14">Bonus (1998)</th>
							<th id="sh15">Bonus (1999)</th>
							<th id="sh16">Bonus (2000)</th>
							<th id="sh17">Bonus (2001)</th>
							<th id="sh18">Bonus (2002)</th>
							<th id="sh19">Bonus (2003)</th>
							<th id="sh20">Bonus (2004)</th>
							<th id="sh21">Bonus (2005)</th>
							<th id="sh22">Bonus (2006)</th>
							<th id="sh23">Bonus (2007)</th>
							<th id="sh24">Bonus (2008)</th>
							<th id="sh25">Bonus (2009)</th>
							<th id="sh26">Bonus (2010)</th>
							<th id="sh27">Bonus (2011)</th>
							<th id="sh28">Bonus (2012)</th>
							<th id="sh29">Bonus (2013)</th>
							<th id="sh30">Bonus (2014)</th>
							<th id="sh31">Bonus (2015)</th>
							<th id="sh32">Bonus (2016)</th>
							<th id="sh33">Bonus (2017)</th>
							<th id="sh34">Bonus (2018)</th>
							<th id="sh35">Bonus (2019)</th>
							<th id="sh36">Bonus (2020)</th>
							<th id="sh37">Bonus (2021)</th>
							<th id="sh38">Bonus (2022)</th>
							<th id="sh39">Bonus (2023)</th>
							<th id="sh40">Bonus (2024)</th>
                            <th>Action</th>
                        
                          </tr> 

						<script type="text/javascript">
						$(document).ready(function(){   
							$('#setall').click(function(){
								var checkedStatus = this.checked;
									$('#example1 tbody tr').find('td input[name="check_list[]"]').each(function() {
									$(this).prop('checked', checkedStatus);
								});
							});
						});
						</script>


                        </thead>
                        <form action="script_master.php" method="POST">
                        <tbody class="bg-same">
							<?php
								if (isset($_POST['c_search'])) {
									$agg .= ' LEFT join  script_master_bouns_year  on script_master_bouns_year.script_no =  script_master.sno ';
		  
									$agg.="where (script_master.script_name like '%".$_POST['keyword']."%' or registered_address like '%". $_POST['keyword']."%' or rta_contact like '%".$_POST['keyword']."%' or script_master.rta_name like '%".$_POST['keyword']."%' or script_master.script_code like '%".$_POST['keyword']."%') and company='".$_SESSION['company']."' " ;
								}else{
									$agg .= ' LEFT join  script_master_bouns_year  on script_master_bouns_year.script_no =  script_master.sno ';
									$agg .= "where company='".$_SESSION['company']."' ";
								}
				   
								$qrytrans = "select * from script_master ".$agg."  ";
								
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
								$qrytrans = "select *,script_master.rta_name as sc_rta_name from script_master ".$agg."  order by script_master.sno ASC limit $s,15";

								$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								 
								$i=1; 
								$o=0;
								while ($rowtrans = mysql_fetch_array($rstrans)){

								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';   //---Row Started 
								echo '<td><input type="checkbox" id="check_list" name="check_list[]" value=" '. $rowtrans['sno'].' "  > '.$j.'</td>';    //--- serial Number
								echo '<td id="ser_idd'.$j.'">'.$rowtrans['script_code'].'</td>';      //--- service unique sno
								echo '<td id="ser_id'.$j.'">'.$rowtrans['script_name'].'</td>';      //--- service unique sno
								echo '<td class="wd200" id="service'.$j.'">'.$rowtrans['registered_address'].'</td>';  //--- service name
								echo '<td class="" id="'.$j.'">'.$rowtrans['rta_pin_code'].'</td>';  //--- service name
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="category'.$j.'" id="category'.$j.'" value ="'.$rowtrans['sc_rta_name'].'"></td>';             //--- service catagory name  
								
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="rta_address'.$j.'" id="rta_address'.$j.'" value ="'.$rowtrans['rta_address'].'"></td>'; 
								
								echo '<td><input class="wd150" type="text" readonly="readonly"  name="remark'.$j.'" id="remark'.$j.'" value ="'.$rowtrans['rta_contact'].'"></td>'; //--remark
								echo '<td><input class="wd150" type="text" readonly="readonly"  name="rta_email'.$j.'" id="rta_email'.$j.'" value ="'.$rowtrans['rta_email'].'"></td>'; //--sac
								echo '<td><input class="wd150" type="text" onkeyup="script_update(`last_pricee`,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="last_pricee'.$j.'" id="last_pricee'.$j.'" value ="'.$rowtrans['last_pricee'].'"></td>';

								echo '<td><input class="wd150" type="text" onkeyup="script_update(1985,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1985'.$j.'" id="1985'.$j.'" value ="'.$rowtrans['1985'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1986,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1986'.$j.'" id="1986'.$j.'" value ="'.$rowtrans['1986'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1987,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1987'.$j.'" id="1987'.$j.'" value ="'.$rowtrans['1987'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1988,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1988'.$j.'" id="1988'.$j.'" value ="'.$rowtrans['1988'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1989,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1989'.$j.'" id="1989'.$j.'" value ="'.$rowtrans['1989'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1990,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1990'.$j.'" id="1990'.$j.'" value ="'.$rowtrans['1990'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1991,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1991'.$j.'" id="1991'.$j.'" value ="'.$rowtrans['1991'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1992,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1992'.$j.'" id="1992'.$j.'" value ="'.$rowtrans['1992'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1993,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1993'.$j.'" id="1993'.$j.'" value ="'.$rowtrans['1993'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1994,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1994'.$j.'" id="1994'.$j.'" value ="'.$rowtrans['1994'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1995,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1995'.$j.'" id="1995'.$j.'" value ="'.$rowtrans['1995'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1996,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1996'.$j.'" id="1996'.$j.'" value ="'.$rowtrans['1996'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1997,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1997'.$j.'" id="1997'.$j.'" value ="'.$rowtrans['1997'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1998,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1998'.$j.'" id="1998'.$j.'" value ="'.$rowtrans['1998'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(1999,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="1999'.$j.'" id="1999'.$j.'" value ="'.$rowtrans['1999'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2000,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2000'.$j.'" id="2000'.$j.'" value ="'.$rowtrans['2000'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2001,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2001'.$j.'" id="2001'.$j.'" value ="'.$rowtrans['2001'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2002,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2002'.$j.'" id="2002'.$j.'" value ="'.$rowtrans['2002'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2003,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2003'.$j.'" id="2003'.$j.'" value ="'.$rowtrans['2003'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2004,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2004'.$j.'" id="2004'.$j.'" value ="'.$rowtrans['2004'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2005,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2005'.$j.'" id="2005'.$j.'" value ="'.$rowtrans['2005'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2006,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2006'.$j.'" id="2006'.$j.'" value ="'.$rowtrans['2006'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2007,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2007'.$j.'" id="2007'.$j.'" value ="'.$rowtrans['2007'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2008,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2008'.$j.'" id="2008'.$j.'" value ="'.$rowtrans['2008'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2009,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2009'.$j.'" id="2009'.$j.'" value ="'.$rowtrans['2009'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2010,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2010'.$j.'" id="2010'.$j.'" value ="'.$rowtrans['2010'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2011,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2011'.$j.'" id="2011'.$j.'" value ="'.$rowtrans['2011'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2012,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2012'.$j.'" id="2012'.$j.'" value ="'.$rowtrans['2012'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2013,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2013'.$j.'" id="2013'.$j.'" value ="'.$rowtrans['2013'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2014,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2014'.$j.'" id="2014'.$j.'" value ="'.$rowtrans['2014'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2015,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)  name="2015'.$j.'" id="2015'.$j.'" value ="'.$rowtrans['2015'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2016,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2016'.$j.'" id="2016'.$j.'" value ="'.$rowtrans['2016'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2017,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2017'.$j.'" id="2017'.$j.'" value ="'.$rowtrans['2017'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2018,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2018'.$j.'" id="2018'.$j.'" value ="'.$rowtrans['2018'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2019,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2019'.$j.'" id="2019'.$j.'" value ="'.$rowtrans['2019'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2020,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2020'.$j.'" id="2020'.$j.'" value ="'.$rowtrans['2020'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2021,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2021'.$j.'" id="2021'.$j.'" value ="'.$rowtrans['2021'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2022,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2022'.$j.'" id="2022'.$j.'" value ="'.$rowtrans['2022'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2023,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2023'.$j.'" id="2023'.$j.'" value ="'.$rowtrans['2023'].'"></td>';
								echo '<td><input class="wd150" type="text" onkeyup="script_update(2024,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="2024'.$j.'" id="2024'.$j.'" value ="'.$rowtrans['2024'].'"></td>';
								//--sac
								echo '<td style="width=70px;">'. '<a class="btn btn-default btn-xs" href="edit_script.php?id='.$rowtrans['sno'].' " title="Edit"><i class="fa fa-pencil"></i></a>';
								echo '<a href="script_master.php?del='.$rowtrans['sno'].'&p='.$_REQUEST['ticket_id'].'" class="btn btn-default btn-xs" title="Delete" ><i class="fa fa-trash"></i></a></td> ';
								echo '</tr>';
								$i++;
							  }
							?>
                        </tbody>
                      </table>
                    </div>
                    <button class="btn btn-danger">Delete</button>
					</form> 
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
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
        <!--ENDS SERVICES LISTS-->
    
    <!-- Important Note about page -->
        <section class="content-header">
    <div class="row">
    <div class="col-md-12">
    <div class="box box-default no-border-radius">
    <div style="cursor: move;" class="box-header ui-sortable-handle">
    <h3 class="box-title">User Guidelines:</h3>
    </div>
    <div class="box-body" >
    1.  Based on nature of business, Enterprise can define either products or services or both.  Example: Enterprises which are not dealing with Services can leave Services as optional.
    <br>2.  Select  the defined category &  name the Service belonging to the same.
    <br>3.  Brief description & features of Service is needed to generate quote/proposal  to share with prospects.
    </div>
    </div>
    </div>
    </div>
    </section>
    <!-- /Important Note about page -->
    
      </div>
      
<!----------------------- End : Your page Content ----------------------->
<script src="js/servicesScript.js"></script>  <!------------Customers Page Script ------------>
    <?php include_once("footer.php");
  }

 ?>
 <script type="text/javascript">
 $(document).ready(function(){      //------- To show New Catgory Box 
    $(".new-cat").click(function(){
        $(".add-new").show();
    
    });
  
  $(".new-uom").click(function(){  //------- To show New UOM Box 
        $(".add-new_uom").show();
    
    });
  
  
  
  $('#n_cat').keyup( function() {   //------- To reset Cataegory List on choosing new category
    $("select#category > option:first").prop( 'selected', 'selected' );
    

  });
  
  $("#category").on('change',function(){//------- To hide New Catgory Box after selecting category
        category_value = $(this).val();
    if(category_value != ""){
      $('#n_cat').val("");
      $(".add-new").hide();
    }
    });
  
  
  
  $('#n_uom').keyup( function() {   //------- To reset Cataegory List on choosing new category
    $("select#uom > option:first").prop( 'selected', 'selected' );
    

  });
  
  
  $("#uom").on('change',function(){ //------- To hide New UOM Box after selecting category
        uom_value = $(this).val();
    if(uom_value != ""){
      $('#n_uom').val("");
      $(".add-new_uom").hide();
    }
    });
  
});



 </script>
 