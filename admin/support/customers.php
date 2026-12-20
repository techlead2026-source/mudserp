<?php 
include_once('chklogin.php');
if ($val==1)
    {
     visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/customers Details', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		 	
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
                                 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/customers Details/Customers successfully added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

				print'<script>alert ("Customers successfully added");window.location="customers.php?p=1";</script>';  
			}
				else { print'<script>alert ("Please first select customer details file for upload");</script>'; }
		}

		//=================================================================================// 
		/*--------------  End: code for register customer using excel/csv file ----------*/
		/*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
		//=================================================================================// 
		
    $menu_active="customers";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content -->

<!----- Pagination ---->

<section class="content-header col-md-12">
<div class="row">
<?php 

if (isset($_GET['search'])) {

  $agg="where (name like '%".$_GET['keyword']."%' or email like '%". $_GET['keyword']."%' or userid like '%".$_GET['keyword']."%' or contact like '%".$_GET['keyword']."%') and company='".$_SESSION['company'];
} 
else{
$agg = "where company='".$_SESSION['company'];
}

        if(!empty($_GET['r_page'])){
          $r_page = $_GET['r_page'];
      } else {
          $r_page = "15";
      }
      
      $qrytrans = "select * from customer ".$agg."'";
       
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

        <div class="col-md-12 pagination_new">
          <div class="col-md-5 ">
            <div class="col-md-3">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Contacts: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-7 text-right">
            <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
            <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            
              
              <!--Add Customer Modal box-->
              <li><a data-toggle="modal" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i> Add New</a>
              
        <!-- Modal -->
                <div class="modal fade text-left" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
                                      <input type="button" style="" class="btn btn-circle blue" value="Add Customer" onclick="formValidJson()" />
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
              <li>
                <a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i> Upload Customer</a>
                <!-- Download Modal -->
                <div class="modal fade text-left" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
              <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                  <form action="download_cus.php" method="get">
                  <input type="hidden" name="userid" value="'.$_GET['userid'].'">
                  <input type="hidden" name="mobile" value="'.$_GET['mobile'].'">
                  <button type="submit" class="btn_download"  value="Export Customer Details"><i class="fa fa-download"></i> Export Customer Details</button>
                </form>
              </li>
            </ul>
          </div>
        </div>
        <!--- Pagination #END --->
       

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="customers.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                
                </div>
              </div>

            

          </section>
        </div>


<!--------------->
        
        
        </div>
        </section> 


      
        
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <!--<div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Customer Lists
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                -->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage Customers </h4>
                    </div>
                    
                  </div>
                    <div class="box-body">
                    <div class="table-scrollable" >
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Cust.ID</th>
                            <th>Company Name</th>
                            <th>Contact Person</th>
                            <th>Password</th>
							
							<?php 
							if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							?>
                            <th>Mobile</th>
                            <th>Email</th>
							<?php } ?>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody class="bg-same">
						
						<?php
						     
                $qrytrans = "select * from customer ".$agg."' order by sno limit $s,$r_page";
//							$qrytrans="select * from customer where company='".$_SESSION['company']."' order by sno limit $s,15";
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
								echo '<td><a href="../customer_invoices.php?customer_id='.$cus_sno.'">'.$rowtrans['sno'].'</a></td>';
								
								echo '<td>'.$rowtrans['name'].'<span style="display:none;" id="cus_id'.$j.'">'.$rowtrans['sno'].' </span></td>';
								echo '<td><input class="wd150" type="text" readonly="readonly" name="userid'.$j.'" id="userid'.$j.'" value ="'.$rowtrans['userid'].'"></td>';
								echo '<td><input class="wd50" type="text" readonly="readonly"  name="password'.$j.'" id="password'.$j.'" value ="'.$rowtrans['password'].'"></td>';
								
							if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							
								echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$j.'" id="mobile'.$j.'" value ="'.$rowtrans['contact'].'"></td>';
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="email'.$j.'" id="email'.$j.'" value ="'.$rowtrans['email'].'"></td>';
							}
                ?>
<td class="text-center">
    <span onclick="displaySubMenu1('<?=$rowtrans['sno'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
    <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowtrans['sno'];?>">
      <li><a class='' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='../view_customer.php?id=<?=$rowtrans['sno'];?>&p=<?=$_REQUEST['p'];?>' title='View'><i class='fa fa-eye'></i> View Customer Details</a></li>
      <li><a href="../edit_customer_new.php?id=<?=$rowtrans['sno'];?>&p=<?=$_REQUEST['p'];?>" class="" title="Edit"><i class="fa fa-pencil"></i> Edit Customer</a></li>
			<!--<li><button id="cancel<?=$j;?>" onclick="rowCancel('<?=$j;?>','nwbtn<?=$j;?>')" type="button" class="hide-btn btn btn-default btn-xs"><i class="fa fa-close"></i> Close</button></li>-->
			<li><button title="Delete" id="delbtn<?=$j;?>" onclick="delbtn('<?=$j;?>','delbtn<?=$j;?>')"  type="button" class="btn_download"><i class="fa fa-trash"></i> Delete</button></li>
    </ul>
</td>
                <?php
                /*
								echo '<td style="width:105px;">';
                                                                echo "<a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='../view_customer.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
//                                                                echo '<a href="view_customer.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-eye"></i></a> ';
                                                                echo '<a href="../edit_customer.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
//                                                                . '<button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i></button>';
								echo '<button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-default btn-xs"><i class="fa fa-close"></i></button>
										<button title="Delete" id="delbtn'.$j.'" onclick=delbtn('.$j.',\'delbtn'.$j.'\')  type="button" class="btn btn-default btn-xs"><i class="fa fa-trash"></i></button>
									  </td>';
                    */
								echo '</tr>';
								$i++;
							}
						?>
						
                        </tbody>
                      </table>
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